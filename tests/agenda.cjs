const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const { spawn, execFileSync } = require('node:child_process');
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const { once } = require('node:events');
const { randomUUID } = require('node:crypto');

const project = path.resolve(__dirname, '..');
const php = process.env.AGENDA_PHP || 'php';
const extensions = execFileSync(php, ['-m'], { encoding: 'utf8' }).split(/\r?\n/);
const phpArgs = extensions.includes('pdo_sqlite') ? [] : ['-d', 'extension=pdo_sqlite'];
const evidence = path.resolve(process.env.AGENDA_TEST_EVIDENCE || path.join(project, 'data', 'testbewijs'));
fs.mkdirSync(evidence, { recursive: true });
const tempRoot = fs.realpathSync(os.tmpdir());
const database = fs.mkdtempSync(path.join(tempRoot, 'buurtagenda-test-'));
const env = { ...process.env, AGENDA_DB_PATH: path.join(database, 'events.sqlite') };
const secret = randomUUID();
let base;
let server;
let browser;
const runPhp = (args, input) => execFileSync(php, [...phpArgs, ...args], { cwd: project, env, input, encoding: 'utf8' });

async function tabTo(page, expected) {
    for (let index = 0; index < 18; index++) {
        await page.keyboard.press('Tab');
        if (await expected.evaluate(element => element === document.activeElement)) {
            assert.ok(await expected.evaluate(element => {
                if (!element.matches(':focus-visible')) return false;
                return [getComputedStyle(element), getComputedStyle(element, '::after')]
                    .some(style => style.outlineStyle !== 'none' && parseFloat(style.outlineWidth) > 0);
            }), 'Bedieningselement heeft zichtbare toetsenbordfocus');
            return;
        }
    }
    throw new Error('Element niet bereikt via Tab: ' + expected.toString());
}

async function keyboardWalk(page, width) {
    await page.goto(base);
    const cards = page.locator('.event-card');
    const first = await cards.nth(0).boundingBox();
    const second = await cards.nth(1).boundingBox();
    assert.ok(width === 390 ? first.y + first.height <= second.y : first.y === second.y);
    await tabTo(page, page.getByRole('link', { name: 'Buurtmarkt op het plein' }));
    await page.locator('.agenda').screenshot({ path: path.join(evidence, 'agenda-' + width + '.png') });
    await page.keyboard.press('Enter');
    await page.getByRole('heading', { name: 'Buurtmarkt op het plein' }).waitFor();
    await tabTo(page, page.getByRole('link', { name: 'Terug naar de agenda' }));
    await page.locator('.detail').screenshot({ path: path.join(evidence, 'details-' + width + '.png') });
    await page.keyboard.press('Enter');
    await page.getByRole('heading', { name: 'Evenementen', exact: true }).waitFor();
    await tabTo(page, page.getByRole('link', { name: 'Evenement plaatsen' }).first());
    await page.keyboard.press('Enter');
    await page.getByRole('heading', { name: 'Evenement plaatsen' }).waitFor();
    const values = ['Toetsenbordtest ' + width, '2026-12-14', 'Testplein', 'Fictief evenement voor toetsenbordtest.'];
    const inputs = ['Titel', 'Datum', 'Locatie', 'Omschrijving'];
    for (const [index, label] of inputs.entries()) {
        const field = page.getByLabel(label, { exact: true });
        await tabTo(page, field);
        await field.fill(values[index]);
    }
    await tabTo(page, page.getByRole('button', { name: 'Publiceer evenement' }));
    await page.locator('.content-panel').screenshot({ path: path.join(evidence, 'formulier-' + width + '.png') });
    await page.keyboard.press('Enter');
    await page.getByRole('status').getByText('Je evenement staat in de agenda.').waitFor();
    assert.equal(await page.getByRole('link', { name: values[0] }).count(), 1);
}

async function startServer() {
    let output = '';
    server = spawn(php, [...phpArgs, '-S', '127.0.0.1:0', '-t', 'public'], { cwd: project, env, windowsHide: true });
    base = await new Promise((resolve, reject) => {
        server.once('error', reject);
        server.once('exit', () => reject(new Error('PHP-server startte niet: ' + output)));
        server.stderr.on('data', chunk => {
            output = (output + chunk).slice(-2000);
            const started = output.match(/Development Server \((http:\/\/127\.0\.0\.1:\d+)\) started/);
            if (started) resolve(started[1] + '/');
        });
    });
}

async function stopServer() {
    if (!server?.pid || server.exitCode !== null || server.signalCode !== null) return;
    const exited = once(server, 'exit');
    server.kill();
    await exited;
}

async function main() {
    await startServer();
    console.log(runPhp(['-v']).split('\n')[0]);
    assert.match(await (await fetch(base)).text(), /De agenda is nog leeg/);
    browser = await chromium.launch({ executablePath: process.env.AGENDA_CHROME });
    const guest = await browser.newPage({ viewport: { width: 1100, height: 800 } });
    await guest.goto(base);
    await guest.locator('.agenda').screenshot({ path: path.join(evidence, 'lege-agenda.png') });
    runPhp(['scripts/seed.php']);
    runPhp(['scripts/create-account.php', 'testlid', 'member'], secret);
    runPhp(['scripts/create-account.php', 'testbeheerder', 'admin'], secret);
    await guest.reload();
    assert.equal(await guest.locator('.event-card').count(), 3);
    assert.deepEqual(await guest.locator('.event-card h3').allTextContents(), ['Buurtmarkt op het plein', 'Winterwandeling', 'Reparatiecafé']);
    await guest.locator('.agenda').screenshot({ path: path.join(evidence, 'gevulde-agenda.png') });
    await guest.getByRole('link', { name: 'Winterwandeling' }).click();
    assert.match(await guest.locator('main').innerText(), /Stadsbrug[\s\S]*verlichte kade/);
    await guest.getByRole('link', { name: 'Terug naar de agenda' }).click();
    for (const id of ['999999', 'abc']) {
        const notFound = await guest.goto(base + '?pagina=evenement&id=' + id);
        assert.equal(notFound.status(), 404);
        await guest.getByRole('heading', { name: 'Evenement niet gevonden' }).waitFor();
        await guest.locator('main').screenshot({ path: path.join(evidence, '404-' + id + '.png') });
        await guest.locator('main').getByRole('link', { name: /agenda/ }).click();
        await guest.getByRole('heading', { name: 'Evenementen', exact: true }).waitFor();
    }
    assert.equal((await guest.request.post(base + '?pagina=toevoegen', { maxRedirects: 0 })).status(), 403);
    await guest.getByRole('link', { name: 'Evenement plaatsen' }).click();
    assert.match(guest.url(), /pagina=inloggen/);
    await guest.locator('main').screenshot({ path: path.join(evidence, '03-inloggen.png') });

    async function login(page, username) {
        await page.getByLabel('Gebruikersnaam').fill(username);
        await page.getByLabel('Wachtwoord').fill(secret);
        await page.getByRole('button', { name: 'Inloggen' }).click();
        await page.getByRole('button', { name: 'Uitloggen' }).waitFor();
    }

    await guest.getByLabel('Gebruikersnaam').fill('testlid');
    await guest.getByLabel('Wachtwoord').fill('fout-testwachtwoord');
    await guest.getByRole('button', { name: 'Inloggen' }).click();
    await guest.getByRole('alert').getByText('Gebruikersnaam of wachtwoord is onjuist.').waitFor();
    await login(guest, 'testlid');
    assert.match(guest.url(), /pagina=toevoegen/);
    const csrf = await guest.locator('.event-form input[name=csrf]').inputValue();
    const details = {
        title: 'Fictieve buurtmarkt',
        event_date: '2026-12-13',
        location: 'Het Buurtplein',
        description: 'Proef lokale producten en ontmoet buurtgenoten.',
        csrf,
    };
    for (const field of ['title', 'event_date', 'location', 'description']) {
        for (const [key, value] of Object.entries(details)) {
            if (key !== 'csrf') await guest.locator('#' + key).fill(key === field ? '' : value);
        }
        await guest.getByRole('button', { name: 'Publiceer evenement' }).click();
        assert.match(guest.url(), /pagina=toevoegen/);
        assert.ok(await guest.locator('#' + field).evaluate(input => input.validity.valueMissing && input === document.activeElement));
    }
    for (const field of ['title', 'event_date', 'location', 'description']) {
        const response = await guest.request.post(base + '?pagina=toevoegen', { form: { ...details, [field]: '   ' } });
        assert.equal(response.status(), 422);
        assert.match(await response.text(), new RegExp(field + '-error'));
    }
    for (const invalid of [{ event_date: '2026-02-30' }, { title: 'a'.repeat(101) }]) {
        assert.equal((await guest.request.post(base + '?pagina=toevoegen', { form: { ...details, ...invalid } })).status(), 422);
    }
    assert.equal((await guest.request.post(base + '?pagina=toevoegen', { form: { ...details, csrf: 'ongeldig' } })).status(), 403);
    for (const [field, value] of Object.entries(details)) {
        if (field !== 'csrf') await guest.locator('#' + field).fill(value);
    }
    await guest.locator('#title').fill('   ');
    await guest.getByRole('button', { name: 'Publiceer evenement' }).click();
    await guest.getByRole('alert').getByText('Controleer de volgende velden:').waitFor();
    await guest.locator('main').screenshot({ path: path.join(evidence, '01-validatiefout.png') });
    await guest.locator('#title').fill(details.title);
    await guest.getByRole('button', { name: 'Publiceer evenement' }).click();
    await guest.getByRole('status').getByText('Je evenement staat in de agenda.').waitFor();
    assert.equal(await guest.locator('.event-card').count(), 4);
    await guest.locator('main').screenshot({ path: path.join(evidence, '02-publicatie.png') });
    await guest.reload();
    const card = guest.getByRole('link', { name: details.title });
    assert.equal(await card.count(), 1);
    const eventLink = await card.getAttribute('href');
    const id = new URL(eventLink, base).searchParams.get('id');
    await card.click();
    assert.match(await guest.locator('main').innerText(), /13 december 2026[\s\S]*Het Buurtplein[\s\S]*Proef lokale producten/);
    assert.equal(await guest.getByRole('link', { name: 'Evenement verwijderen' }).count(), 0);
    await guest.locator('main').screenshot({ path: path.join(evidence, '04-details.png') });
    assert.equal((await guest.request.post(base + '?pagina=verwijderen&id=' + id, { form: { csrf } })).status(), 403);

    const mobile = await browser.newPage({ viewport: { width: 390, height: 800 } });
    for (const url of [base, base + eventLink]) {
        await mobile.goto(url);
        assert.ok(await mobile.locator('html').evaluate(node => node.scrollWidth <= node.clientWidth));
        await mobile.keyboard.press('Tab');
        assert.equal(await mobile.locator(':focus-visible').count(), 1);
    }
    await mobile.locator('main').screenshot({ path: path.join(evidence, '05-details-mobiel.png') });
    await mobile.goto(base + '?pagina=inloggen&vervolg=plaatsen');
    await login(mobile, 'testlid');
    assert.ok(await mobile.locator('html').evaluate(node => node.scrollWidth <= node.clientWidth));
    await mobile.getByRole('button', { name: 'Uitloggen' }).click();
    await mobile.getByRole('link', { name: 'Inloggen', exact: true }).waitFor();

    const sql = runPhp(['-r', "require 'src/bootstrap.php'; echo json_encode(openDatabase()->query('SELECT title, event_date, location, description FROM events WHERE id = " + Number(id) + "')->fetch());"]);
    assert.deepEqual(JSON.parse(sql), Object.fromEntries(Object.entries(details).filter(([field]) => field !== 'csrf')));
    const dateCheck = runPhp(['-r', "require 'src/bootstrap.php'; try { openDatabase()->exec(\"UPDATE events SET event_date = '2026-02-30' WHERE id = " + Number(id) + "\"); } catch (PDOException $e) { echo 'Afgewezen'; }"]);
    assert.equal(dateCheck, 'Afgewezen');
    await stopServer();
    await startServer();
    assert.equal((await mobile.request.get(base + eventLink)).status(), 200);
    await mobile.goto(base + '?pagina=inloggen');
    await login(mobile, 'testbeheerder');
    await mobile.goto(base + eventLink);
    await mobile.getByRole('link', { name: 'Evenement verwijderen' }).click();
    await mobile.getByRole('button', { name: 'Definitief verwijderen' }).waitFor();
    assert.equal((await mobile.request.get(base + eventLink)).status(), 200);
    await mobile.locator('main').screenshot({ path: path.join(evidence, '06-beheerder-bevestiging.png') });
    await mobile.getByRole('button', { name: 'Definitief verwijderen' }).click();
    await mobile.getByText('Het evenement is verwijderd uit de agenda.').waitFor();
    assert.equal((await mobile.request.get(base + eventLink)).status(), 404);
    assert.equal(await mobile.locator('.event-card').count(), 3);
    await mobile.locator('main').screenshot({ path: path.join(evidence, '07-verwijderd.png') });
    await mobile.getByRole('button', { name: 'Uitloggen' }).click();
    await mobile.goto(base + '?pagina=inloggen');
    await login(mobile, 'testlid');
    for (const [width, page] of [[1100, guest], [390, mobile]]) {
        await keyboardWalk(page, width);
        console.log('T09: ' + width + ' px, focus zichtbaar, details geopend en terug met Enter, formulier via Tab ingevuld en via Enter gepubliceerd.');
    }
    console.log('T01–T09 geslaagd. Twee 404-routes en teruglink, vier verplichte velden in browser en PHP, SQLite na herstart, lid en beheerder.');
    console.log('Chrome ' + browser.version());
}

main().catch(error => { console.error(error); process.exitCode = 1; }).finally(async () => {
    if (browser) await browser.close();
    await stopServer();
    const resolved = fs.realpathSync(database);
    if (path.dirname(resolved) === tempRoot && path.basename(resolved).startsWith('buurtagenda-test-')) {
        fs.rmSync(resolved, { recursive: true });
    }
});
