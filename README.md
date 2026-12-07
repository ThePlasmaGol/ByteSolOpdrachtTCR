# Buurtagenda

Lokaal referentieproject voor stageopdracht 04 van GreenByte Solutions. De app toont evenementen uit SQLite, opent de details van een gekozen evenement en slaat nieuwe evenementen op na servervalidatie. De demonstratiedatabase bevat drie fictieve evenementen.

## Starten in PowerShell

Open deze map in VS Code en start vanuit de projectmap. Op deze computer is PHP beschikbaar via XAMPP.

```powershell
& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite -S 127.0.0.1:8000 -t public
```

Open [Buurtagenda](http://127.0.0.1:8000/). Stop de lokale server met Ctrl+C. Op een andere computer zijn PHP 8.1 of hoger, SQLite 3.37 of hoger en de PHP-modules `pdo_sqlite`, `mbstring` en `intl` nodig. Als PDO SQLite al geladen is, kun je `-d extension=pdo_sqlite` weglaten.

## Database

Standaard opent de app `data/events.sqlite`. Bij afwezigheid maakt PHP het bestand en het schema uit `database/schema.sql` automatisch aan. SQLite draait in PHP, dus er is geen aparte databaseserver nodig. Gebruik `public` als documentroot zodat SQLite en de sessiebestanden buiten het webbereik blijven.

Wil je testen met een lege database, gebruik dan een nieuw pad. Hergebruik het pad als je wilt controleren dat je gegevens een herstart overleven.

```powershell
$env:AGENDA_DB_PATH = Join-Path (Get-Location) 'data/test/events.sqlite'
& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite -S 127.0.0.1:8000 -t public
```

Met `& 'C:/xampp/php/php.exe' -d extension=pdo_sqlite scripts/seed.php` voeg je desgewenst drie voorbeelden toe aan de gekozen lege database. Als je weer naar de standaarddatabase wilt, stop je de server en voer je `Remove-Item Env:AGENDA_DB_PATH` uit.

## Projectbestanden

| Pad | Functie |
|---|---|
| `public/index.php` | HTTP-verzoeken, navigatie, sessiecontrole en verwerking van het formulier |
| `src/EventRepository.php` | Evenementen lezen en opslaan met PDO |
| `src/EventForm.php` | Invoer uitlezen en valideren |
| `views/` | HTML voor overzicht, details, formulier en foutpagina |
| `public/assets/agenda.css` | Vormgeving voor desktop en mobiel |
| `database/schema.sql` | Tabel, beperkingen en datumindex |

## Examen

- [Examenverslag](docs/examenverslag.md) met sprintplanning, acceptatiecriteria, Definition of Done, voorbereid Kanbanbord en invulvelden voor eigen bewijs.
- [Ontwerpdocument](docs/ontwerp.md) met sitemap, desktop- en mobiele wireframes, ERD en flowchart.
- [Testplan en rapport](docs/testplan.md) met fictieve testdata, verwachte resultaten en invulvelden voor je eigen uitvoering.
- [Conceptpresentatie](docs/presentatie.html) met aanwijzingen voor de demo en video. Open het HTML-bestand in je browser. Met Afdrukken kun je een PDF-export maken.

De app, voorbeelddata en voorbereidende stukken zijn referentiemateriaal. De Git-geschiedenis met `referentie/`-branches is achteraf per user story opgebouwd door Codex en laat zien hoe je de wijzigingen kunt ordenen. Leg je eigen werk tijdens de examensprint vast in eigen branches en kleine commits. Voor B1-K2 vul je de notities en reflectie op basis van werkelijke gebeurtenissen in en neem je de video zelf op.
