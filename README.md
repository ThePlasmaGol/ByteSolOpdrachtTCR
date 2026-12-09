# Buurtagenda

Lokaal referentieproject voor stageopdracht 04 van GreenByte Solutions. De app toont evenementen uit SQLite, opent de details van een gekozen evenement en slaat nieuwe evenementen op na servervalidatie. De demonstratiedatabase bevat drie fictieve evenementen.

## Starten in PowerShell

Open deze map in VS Code en start vanuit de projectmap. Op deze computer is PHP beschikbaar via XAMPP.

```powershell
& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite -S 127.0.0.1:8000 -t public
```

Open [Buurtagenda](http://127.0.0.1:8000/). Stop de lokale server met Ctrl+C. Op een andere computer zijn PHP 8.1 of hoger, SQLite 3.37 of hoger en de PHP-modules `pdo_sqlite`, `mbstring` en `intl` nodig. Als PDO SQLite al geladen is, kun je `-d extension=pdo_sqlite` weglaten.

## Accounts en rollen

Iedereen kan de agenda en details bekijken. Een lid kan evenementen plaatsen. Een beheerder kan ook evenementen verwijderen. De server controleert de rol en het sessietoken bij acties die gegevens wijzigen. In SQLite staat alleen de wachtwoordhash.

Maak vanuit de projectmap een lokaal beheeraccount aan. Herhaal het commando met een andere gebruikersnaam en `member` voor een lid. Kies zelf een wachtwoord van 12 tot 72 bytes. Gebruik dezelfde database als de PHP-server.

```powershell
$agendaPassword = Read-Host 'Wachtwoord voor de agenda' -AsSecureString
try {
    [System.Net.NetworkCredential]::new('', $agendaPassword).Password |
        & 'C:/xampp/php/php.exe' -d extension=pdo_sqlite scripts/create-account.php beheerder admin
} finally {
    Remove-Variable agendaPassword
}
```

## Database

In het ERD is `event_date` een DATE. SQLite STRICT gebruikt hiervoor `TEXT` in het formaat `JJJJ-MM-DD`. PHP controleert of de kalenderdatum bestaat. Het SQLite-schema controleert dat ook bij rechtstreeks invoegen of wijzigen.

Standaard opent de app `data/events.sqlite`. Bij afwezigheid maakt PHP het bestand en het schema uit `database/schema.sql` automatisch aan. SQLite draait in PHP, dus er is geen aparte databaseserver nodig. Gebruik `public` als documentroot zodat SQLite en de sessiebestanden buiten het webbereik blijven.

Wil je testen met een lege database, gebruik dan een nieuw pad. Hergebruik het pad als je wilt controleren dat je gegevens een herstart overleven.

```powershell
$env:AGENDA_DB_PATH = Join-Path (Get-Location) 'data/test/events.sqlite'
& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite -S 127.0.0.1:8000 -t public
```

Met `& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite scripts/seed.php` voeg je desgewenst drie voorbeelden toe aan de gekozen lege database. Als je weer naar de standaarddatabase wilt, stop je de server en voer je `Remove-Item Env:AGENDA_DB_PATH` uit.

## Publicatieproces

```mermaid
flowchart TD
    A([Open de agenda]) --> B[Kies Evenement plaatsen]
    B --> C{Ingelogd?}
    C -- Nee --> D[Log in]
    D --> E[Open het formulier]
    C -- Ja --> E
    E --> F[Vul vier verplichte velden in]
    F --> G[Verstuur het formulier]
    G --> H{Is de invoer geldig?}
    H -- Nee --> I[Toon foutmeldingen en behoud de invoer]
    I --> F
    H -- Ja --> J[Sla het evenement op in SQLite]
    J --> K([Toon de agenda met bevestiging])
```

## Projectbestanden

| Pad | Functie |
|---|---|
| `public/index.php` | HTTP-verzoeken, navigatie, sessiecontrole en verwerking van het formulier |
| `src/EventRepository.php` | Evenementen lezen en opslaan met PDO |
| `src/EventForm.php` | Invoer uitlezen en valideren |
| `views/` | HTML voor overzicht, details, formulier en foutpagina |
| `public/assets/agenda.css` | Vormgeving voor desktop en mobiel |
| `database/schema.sql` | Tabel, beperkingen en datumindex |

## Donderdagtests opnieuw uitvoeren

De Playwright-controle voert T01–T09 uit, inclusief de toetsenbordroute op 1100 en 390 pixels. De controle gebruikt een tijdelijke database met fictieve evenementen en tijdelijke gebruikers. Screenshots verschijnen in `data/testbewijs`.

Gebruik Node.js 22 of hoger en PHP met de modules uit de opstartinstructies. Voer dit vanuit de projectmap uit in PowerShell:

```powershell
npm --prefix tests install
npm --prefix tests exec -- playwright install chromium
$env:AGENDA_PHP = 'C:/xampp/php/php.exe'
npm --prefix tests test
```

Laat `AGENDA_PHP` weg als `php` beschikbaar is via je PATH. Gebruik `AGENDA_CHROME` met het pad naar een geïnstalleerde Chrome-browser als je die wilt gebruiken. Met `AGENDA_TEST_EVIDENCE` kies je een andere map voor de screenshots.

## Referentieproject

De app en voorbeelddata dienen als referentie. Codex heeft de Git-geschiedenis in de `referentie/`-branches achteraf per user story opgebouwd. Het invulbare Word-examenverslag wordt lokaal bijgehouden in de map `bewijs`, die buiten Git valt.
