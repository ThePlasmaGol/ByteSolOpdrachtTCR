# Examenverslag Lokale evenementenagenda

**Werkdocument voor de examensprint van 7 tot en met 11 december 2026**  
GreenByte Solutions · SD_SD20_PvB1_B1-K1-2_3v1

Vul tijdens de sprint per onderdeel je eigen uitvoering, besluiten en bewijs aan. Bewaar het officiële kandidaatlogboek en de praktijkobservaties bij je eigen examendossier.

## B1-K1-W1 — Planning en voortgang · 3 uur

### Eisen, wensen en uitgangspunten

| Prioriteit | Story | Acceptatiecriteria |
|---|---|---|
| 1 · verplicht | **US01** · Als bezoeker wil ik alle lokale evenementen kunnen bekijken om activiteiten te ontdekken. | **US01-A** Het overzicht toont de beschikbare lokale evenementen. **US01-B** Elke kaart toont minstens een titel en korte omschrijving. **US01-C** De getoonde gegevens komen uit SQLite. |
| 2 · verplicht | **US03** · Als bezoeker wil ik zelf een evenement kunnen plaatsen om activiteiten te delen. | **US03-A** De bezoeker kan titel, datum, locatie en omschrijving invoeren. **US03-B** De server controleert of alle velden zijn ingevuld voor opslag. **US03-C** Een geldig evenement wordt opgeslagen in SQLite. **US03-D** Het nieuwe evenement verschijnt in het overzicht. |
| 3 · in sprint | **US02** · Als bezoeker wil ik de details van een evenement bekijken voor meer informatie. | **US02-A** Een evenement is selecteerbaar vanuit het overzicht. **US02-B** De gekozen pagina toont de bijbehorende titel, datum, locatie en volledige omschrijving. |
| Productbacklog | **US04** · Reageren op een evenement. | Een reactie kunnen invoeren, aan het juiste evenement koppelen en opslaan. |
| Productbacklog | **US05** · Eigen evenementen beheren. | Eigen evenementen kunnen wijzigen en verwijderen. SQLite verwerkt elke wijziging en verwijdering. |

Technische uitgangspunten zijn PHP met objectgeoriënteerde code en PDO, SQLite, HTML, CSS, een browser, VS Code en Git. De pagina’s werken op mobiel en desktop. De velden gaan over het evenement zelf. Het formulier vraagt om een openbare locatie en laat contactvelden weg.

### Definition of Done

- Alle acceptatiecriteria voor de story zijn gehaald.
- De code staat in Git en de eigen storybranch is samengevoegd in `main`.
- De tests, resultaten en bijbehorende bewijsstukken zijn vastgelegd.

### Tijdverdeling volgens de Examenafspraken

| Datum | Planning | Ontwerp | Realisatie | Testen | Verbeteren | Overleg | Presentatie | Reflectie | Totaal |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| Ma 7 dec | 3 | 4 | | | | 1 | | | 8 |
| Di 8 dec | | 1 | 7 | | | | | | 8 |
| Wo 9 dec | | | 8 | | | | | | 8 |
| Do 10 dec | | | 2 | 5 | | 1 | | | 8 |
| Vr 11 dec | | | | 1 | 3 | | 2 | 2 | 8 |
| **Totaal** | **3** | **5** | **17** | **6** | **3** | **2** | **2** | **2** | **40** |

### Kaarten voor het Kanbanbord

Zet US01 en US03 boven US02. Plaats de sprintkaarten bij de start in **Te doen**, verplaats ze bij uitvoering naar **Bezig** en pas na de Definition of Done naar **Klaar**. Maak een aparte kolom of lijst voor de productbacklog. De taakverdeling hieronder is een voorstel binnen de afgesproken uren.

| Kaart | Dag | Geschat | Afbakening |
|---|---|---:|---|
| PLAN | Ma | 3 u | Eisen, stories, DoD, sprintplanning en startscreenshot. Reserveer binnen dit blok tijd voor de dagelijkse voortgangsregistratie. |
| OVERLEG-1 | Ma | 1 u | Scope, planning, observatie en eventuele knelpunten afstemmen. |
| ONTWERP-1 | Ma | 4 u | Sitemap, zes wireframes, ERD en validatieflow. |
| ONTWERP-2 | Di | 1 u | Ontwerp controleren op acceptatiecriteria, security, privacy en haalbaarheid. |
| US01-1 | Di | 2 u | Database, index en fictieve seeddata. |
| US01-2 | Di | 3 u | SQLite lezen, kaarten en lege toestand. |
| US03-1 | Di | 2 u | Formulier met vier velden en duidelijke labels. |
| US03-2 | Wo | 4 u | Validatie, geparametriseerde INSERT en terugkoppeling. |
| US02-1 | Wo | 4 u | Detailroute, record ophalen, tonen en terugnavigeren. |
| US01-3 | Do | 1 u | Overzicht en mobiele kaartweergave nalopen. |
| US02-2 | Do | 1 u | Onbekend ID afhandelen en details op mobiel nalopen. |
| TEST-1 | Do | 5 u | Testgevallen uitwerken, uitvoeren en resultaat vastleggen. |
| OVERLEG-2 | Do | 1 u | Voortgang, testbevindingen en open punten bespreken. |
| TEST-2 | Vr | 1 u | Hertest of controle na herstart en testconclusie. |
| VERBETER | Vr | 3 u | Bronnen analyseren, voorstellen onderbouwen, backlog bijwerken. |
| DEMO | Vr | 2 u | Presentatiebestand afronden en demonstratievideo opnemen. |
| REFLECTIE | Vr | 2 u | Reflecteren met bord, overlegnotities, testresultaten en feedback. |

| Moment | Bordbewijs | Werkelijk besteed en verschil | Knelpunt of bijstelling |
|---|---|---|---|
| Startplanning | [bestand] | | |
| Maandag | [bestand] | [invullen] | [invullen] |
| Dinsdag | [bestand] | [invullen] | [invullen] |
| Woensdag | [bestand] | [invullen] | [invullen] |
| Donderdag | [bestand] | [invullen] | [invullen] |
| Vrijdag | [bestand] | [invullen] | [invullen] |

## B1-K1-W2 — Ontwerp · 5 uur

Gebruik het [ontwerpdocument](ontwerp.md) als referentie voor je eigen ontwerp. Noteer welke beslissingen je nam en wat door feedback veranderde.

| Ontwerpkeuze | Afgewogen alternatief | Reden en gevolg | Bewijs |
|---|---|---|---|
| [invullen] | [invullen] | [invullen] | [bestand of bordkaart] |

## B1-K1-W3 — Realisatie · 17 uur

Voeg per story je eigen branch, kleine commits, merge en screenshots toe. Leg uit welke code bij de story hoort. Gebruik vier spaties, duidelijke Engelse namen en één taak per methode. Houd databasecode, invoervalidatie en weergave gescheiden.

| Story | Git-branch en commit(s) | Merge naar main | Functie en codebewijs |
|---|---|---|---|
| US01 | [invullen] | [invullen] | [overzicht en SQLite-records] |
| US03 | [invullen] | [invullen] | [formulier, validatie, bevestiging] |
| US02 | [invullen] | [invullen] | [overzicht naar bijbehorende detailpagina] |

Voor een overzicht van je eigen Git-historie kun je `git log --graph --oneline --all` gebruiken. Voeg de broncode, schema en een leesbare opstartinstructie toe aan je inlevering.

## B1-K1-W4 — Testen · 6 uur

Voer je eigen tests uit met het [testplan](testplan.md). Vul de werkelijke uitkomsten, bewijs, fouten en hertests in. Koppel je conclusie aan de acceptatiecriteria.

## B1-K1-W5 — Verbetervoorstellen · 3 uur

Controleer de beschikbare bronnen afzonderlijk en gebruik je eigen bevindingen. Zet uitvoerbare voorstellen op het Kanbanbord en maak een screenshot van de bijgewerkte backlog.

| Bron | Vindplaats | Bevinding en gevolg voor gebruiker of proces |
|---|---|---|
| Testverslag | [test-ID] | [invullen] |
| Bug of issue | [kaart-ID] | [invullen of aangeven dat er geen melding was] |
| Overleg of codefeedback | [datum en actie] | [invullen] |
| Reflectie of reactie op demo | [datum en vindplaats] | [invullen zodra beschikbaar] |

| Voorstel en bron | Taak of story | Verwacht resultaat | Prioriteit en reden | Uren en volgorde |
|---|---|---|---|---|
| [invullen] | [kaart-ID en concrete stappen] | [waarneembare uitkomst] | [invullen] | [volgende sprint, uren en afhankelijkheid] |

## B1-K2-W1 — Overleg · 2 uur

Bereid op maandag vragen over scope, planning en observatie voor. Neem op donderdag het Kanbanbord, testresultaten en open knelpunten mee. Noteer tussentijdse codefeedback zodra die plaatsvindt.

| Datum en deelnemers | Ingebracht onderwerp en gestelde vraag | Besluit | Actie, eigenaar en deadline | Opvolging en bordkaart |
|---|---|---|---|---|
| Ma 7 dec · [deelnemers] | [invullen na gesprek] | [invullen] | [invullen] | [invullen] |
| Do 10 dec · [deelnemers] | [invullen na gesprek] | [invullen] | [invullen] | [invullen] |
| [datum] · [deelnemers] | [eventueel tussentijds overleg] | [invullen] | [invullen] | [invullen] |

## B1-K2-W2 — Presentatie · 2 uur

Lever vrijdag 11 december je presentatiebestand en je eigen demonstratievideo in. Gebruik de [conceptpresentatie](presentatie.html) voor de opbouw. Demonstreer de drie stories, onderbouw minimaal één ontwerpkeuze met een voorbeeld en laat zien wat je daadwerkelijk hebt getest. Noteer gestelde vragen, je onderbouwde antwoorden en eventuele vervolgacties na de demonstratie.

| Presentatiebestand | Video | Vraag of feedback | Antwoord of actie |
|---|---|---|---|
| [bestandsnaam] | [bestandsnaam] | [invullen] | [invullen] |

## B1-K2-W3 — Reflectie · 2 uur

Kijk op vrijdag terug met je werkelijke planning, overlegnotities en testrapport. Beschrijf concreet gedrag en het gevolg daarvan. Leg vast wat je met ontvangen feedback hebt gedaan.

| Onderwerp | Wat ging goed en waar blijkt dat uit? | Wat kon beter? | Welke actie neem je bij een volgende sprint? |
|---|---|---|---|
| Proces en voortgang | [invullen] | [invullen] | [invullen] |
| Samenwerking | [invullen] | [invullen] | [invullen] |
| Eigen werk | [invullen] | [invullen] | [invullen] |

**Ontvangen feedback en mijn reactie**  
[Van wie, wanneer, welk punt, eigen reactie, gekozen actie en welk bewijs laat de opvolging zien.]

## Oplevering en examengesprek

- Vul het officiële logboek per werkdag in met datum, werk, resultaat en werkproces. Laat de velden voor ondertekening aan de betrokkenen.
- De praktijkbeoordelaar legt observaties vast. De beoordelaars verzorgen de formele beoordeling. Het losse evaluatieformulier gaat over de examenmaterialen.
- Lever je eigen applicatie, broncode met database-instructies, verslag, logboek, bewijs, presentatie en video na akkoord van het BPV-bedrijf via Canvas in. De algemene instructie vraagt dat de schoolbeoordelaar de bewijsstukken minstens twee dagen voor de beoordeling heeft.
- Het examengesprek verifieert het uitgevoerde werk. Bereid voorbeelden voor bij vragen zoals welke keus je maakte, hoe je een fout onderzocht en welk bewijs een acceptatiecriterium aantoont.

### Punten om bij de start te verifiëren

De persoonlijke Examenafspraken noemen twee teamleden en het algemene referentiekader noemt minimaal drie. In de bijlage staat handgeschreven inkt bij kandidaat en docent. Het handtekeningvak van de praktijkbegeleider bevat geen zichtbare invulling in het aangeleverde document. Als het akkoord of de teamsamenstelling elders is vastgelegd, noteer de vindplaats in je dossier. Het officiële startsein en eventuele afwijkingen horen bij de beoordelaars.
