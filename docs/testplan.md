# Testplan en testrapport Buurtagenda

Test US01–US03 met fictieve data, een lokaal draaiende PHP-server en een aparte SQLite-database. Noteer PHP-versie, browser, datum, Git-commit, gebruikte database en viewport. Test het normale pad, alternatieve scenario’s en opslag buiten de browsersessie.

## Testgegevens

| Veld | Geldige fictieve invoer |
|---|---|
| Titel | Fictieve buurtmarkt |
| Datum | 13 december 2026 (`2026-12-13`) |
| Locatie | Het Buurtplein |
| Omschrijving | Proef lokale producten en ontmoet buurtgenoten. |

Gebruik voor tests met meer dan één kaart de voorbeelddata uit `scripts/seed.php` in een aparte database. Bij servervalidatie kan een tester de browsercontrole tijdens de test uitschakelen om de servermelding te controleren.

## Scenario’s

| ID | Criteria | Uitvoering | Verwacht resultaat |
|---|---|---|---|
| T01 | US01-A | Start met een nieuwe database en ga naar het overzicht. | De pagina toont een lege agenda en een link naar het formulier. |
| T02 | US01-A/B/C | Gebruik de database met drie fictieve evenementen en open het overzicht. Vergelijk met de rijen in SQLite. | De drie SQLite-records zijn zichtbaar op datum. Elke kaart heeft de juiste titel en een korte omschrijving. |
| T03 | US02-A/B | Open de tweede kaart. Vergelijk titel, datum, locatie en volledige tekst met het gekozen record. Gebruik de teruglink. | De juiste details verschijnen. De teruglink gaat naar de agenda. |
| T04 | US02-B | Open een niet-bestaande positieve ID en daarna een ongeldige ID. | HTTP 404, een heldere melding en een werkende teruglink. |
| T05 | US03-A/C/D, US01-C | Vul alle vier de velden in en verzend. Noteer het aantal kaarten. Herlaad, herstart PHP en open de pagina in een nieuwe browsersessie. | Na opslag verschijnt een bevestiging en precies één nieuwe kaart. SQLite bevat de vier ingevoerde waarden. De kaart blijft na herladen en herstart zichtbaar. |
| T06 | US03-B | Laat achtereenvolgens titel, datum, locatie en omschrijving leeg of gebruik alleen spaties. Controleer browser- én servergedrag. | Browser geeft waar mogelijk waarschuwing. Server weigert elk ongeldig verzoek, toont veldfeedback en slaat niets op. |
| T07 | US03-B | Stuur een ongeldige kalenderdatum en daarna een titel langer dan 100 tekens naar de server. | HTTP 422 met duidelijke veldmelding. Het aantal records wijzigt niet. |
| T08 | US03-B/C | Verstuur een formulier met verlopen of ongeldige sessiecontrole. Herhaal met het nieuwe token van het formulier. | Eerste verzoek geweigerd met een duidelijke melding. Het geldige vervolgverzoek kan opslaan. |
| T09 | US01–US03 | Controleer de drie schermen bij desktopbreedte en 390 px. Gebruik Tab en Enter bij links en velden. | Schermen passen binnen de viewport. Navigatie en formulier zijn bruikbaar met zichtbare focus. |

## Eigen testrapport

**Datum en tester**  
[invullen]

**Versie, browser, database en viewport**  
[invullen]

| ID | Werkelijk resultaat | Status | Bewijs | Bug of vervolgstap | Hertest |
|---|---|---|---|---|---|
| T01 | | | | | |
| T02 | | | | | |
| T03 | | | | | |
| T04 | | | | | |
| T05 | | | | | |
| T06 | | | | | |
| T07 | | | | | |
| T08 | | | | | |
| T09 | | | | | |

Leg bij een afwijking de stappen, testdata, verwachte en werkelijke uitkomst, bijbehorende Git-versie en hertest vast. Gebruik screenshots waarop de functie of melding duidelijk zichtbaar is.

**Conclusie per story**  
US01 [criteria gehaald, openstaande punten en bewijs]  
US02 [criteria gehaald, openstaande punten en bewijs]  
US03 [criteria gehaald, openstaande punten en bewijs]

## Technische controle van het referentieproject

Een browsercontrole op 7 december 2026 met Chrome, PHP 8.5 en een aparte SQLite-database bevestigde het lege overzicht, de drie voorbeeldrecords, de detailroute, 404-afhandeling, verplichte velden, datum- en lengtecontrole, weigering van een ongeldig sessietoken en opslag na een serverherstart. De drie schermen pasten bij 390 px zonder horizontale overflow. Gebruik het invulrapport voor de eigen examenuitvoering, inclusief een volledige toetsenbordcontrole en hertest waar nodig.
