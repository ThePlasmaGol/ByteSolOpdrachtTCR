# Ontwerp Buurtagenda

De bezoeker kan zonder account de agenda bekijken, een kaart openen en een evenement plaatsen. De gekozen pagina’s sluiten aan op de drie uitgewerkte user stories.

## Sitemap

```mermaid
flowchart LR
    U["Overzicht / · US01"] -->|"Kies een evenement"| D["Details /?pagina=evenement&id=… · US02"]
    U -->|"Evenement plaatsen"| F["Formulier /?pagina=toevoegen · US03"]
    D -->|"Terug naar de agenda"| U
    F -->|"Terug of succesvol opgeslagen"| U
```

## Wireframes

### Evenementenoverzicht

```text
Desktop                                        Mobiel
┌─────────────────────────────────────┐        ┌─────────────────────┐
│ Buurtagenda     Agenda   [+ Plaats] │        │ Buurtagenda         │
├─────────────────────────────────────┤        │ Agenda    [+ Plaats]│
│ Wat is er te doen in de buurt?      │        ├─────────────────────┤
│ Korte introductie                   │        │ Wat is er te doen?  │
├─────────────────────────────────────┤        │ Korte introductie   │
│ [Bevestiging na succesvol plaatsen] │        │ [Bevestiging]       │
│ Evenementen                   aantal│        │ Evenementen   aantal│
│ ┌─────────┐ ┌─────────┐ ┌─────────┐ │        │ ┌─────────────────┐ │
│ │ Datum   │ │ Datum   │ │ Datum   │ │        │ │ Datum / titel   │ │
│ │ Titel   │ │ Titel   │ │ Titel   │ │        │ │ Locatie         │ │
│ │ Locatie │ │ Locatie │ │ Locatie │ │        │ │ Korte uitleg    │ │
│ │ Korte   │ │ Korte   │ │ Korte   │ │        │ │ Bekijk evenement│ │
│ │ uitleg ↗│ │ uitleg ↗│ │ uitleg ↗│ │        │ └─────────────────┘ │
│ └─────────┘ └─────────┘ └─────────┘ │        │ [Volgende kaart]    │
└─────────────────────────────────────┘        └─────────────────────┘
```

Bij een lege tabel verschijnt een melding met een link naar het formulier.

### Detailpagina

```text
Desktop                                        Mobiel
┌─────────────────────────────────────┐        ┌─────────────────────┐
│ Buurtagenda     Agenda   [+ Plaats] │        │ Buurtagenda         │
├─────────────────────────────────────┤        │ Agenda    [+ Plaats]│
│    ┌───────────────────────────┐    │        ├─────────────────────┤
│    │ ← Terug naar de agenda    │    │        │ ← Terug naar agenda│
│    │ Titel van evenement       │    │        │ Titel van evenement│
│    │ ┌─────────┬─────────────┐ │    │        │ Datum               │
│    │ │ Datum   │ Locatie     │ │    │        │ Locatie             │
│    │ └─────────┴─────────────┘ │    │        │ Over het evenement  │
│    │ Over het evenement        │    │        │ Volledige tekst     │
│    │ Volledige tekst           │    │        └─────────────────────┘
│    └───────────────────────────┘    │
└─────────────────────────────────────┘
```

Een ongeldige of onbekende ID toont een 404-pagina met een link terug. Titels en omschrijvingen kunnen afbreken over meerdere regels.

### Evenement plaatsen

```text
Desktop                                        Mobiel
┌─────────────────────────────────────┐        ┌─────────────────────┐
│ Buurtagenda     Agenda   [+ Plaats] │        │ Buurtagenda         │
├─────────────────────────────────────┤        │ Agenda    [+ Plaats]│
│    ┌───────────────────────────┐    │        ├─────────────────────┤
│    │ ← Terug naar de agenda    │    │        │ ← Terug naar agenda│
│    │ Evenement plaatsen        │    │        │ Evenement plaatsen  │
│    │ Instructie en foutoverzicht│    │        │ Instructie / fouten │
│    │ Titel         [          ]│    │        │ Titel [            ]│
│    │ Datum         [          ]│    │        │ Datum [            ]│
│    │ Locatie       [          ]│    │        │ Locatie [          ]│
│    │ Omschrijving  [          ]│    │        │ Omschrijving        │
│    │ [Publiceer evenement]     │    │        │ [                  ]│
│    └───────────────────────────┘    │        │ [Publiceer]         │
└─────────────────────────────────────┘        └─────────────────────┘
```

Bij een fout verschijnt een melding bij het betrokken veld. Het formulier bewaart de overige invoer.

## ERD

```mermaid
erDiagram
    EVENTS {
        INTEGER id PK
        TEXT title "Verplicht, maximaal 100 tekens"
        TEXT event_date "Verplicht, YYYY-MM-DD"
        TEXT location "Verplicht, maximaal 150 tekens"
        TEXT description "Verplicht, maximaal 2000 tekens"
    }
```

Elke rij is één evenement. `id` selecteert een evenement op de detailpagina. Er is één entiteit binnen de sprintscope. SQLite sorteert op ISO-datum en vervolgens op ID voor een stabiele volgorde bij gelijke datums. De database borgt type, datumvorm en veldlengte. PHP controleert of de ingevoerde kalenderdatum echt bestaat.

## Flowchart voor US03

```mermaid
flowchart TD
    A["Bezoeker opent het formulier"] --> B["GET toont formulier en sessietoken"]
    B --> C["Bezoeker verstuurt titel, datum, locatie en omschrijving"]
    C --> D{"Sessietoken geldig?"}
    D -->|Nee| E["403 · toon formulier met sessiemelding"]
    D -->|Ja| F{"Verplichte velden en datum geldig?"}
    F -->|Nee| G["422 · toon veldfouten en overige invoer"]
    E --> C
    G --> C
    F -->|Ja| H["Voer geparametriseerde INSERT uit"]
    H --> I{"Opslag gelukt?"}
    I -->|Nee| J["500 · toon algemene foutmelding"]
    I -->|Ja| K["303 · browser gaat naar overzicht"]
    K --> L["Lees SQLite opnieuw en toon kaart en bevestiging"]
```

## Ontwerpkeuzes

| Onderwerp | Keuze en reden |
|---|---|
| Haalbaarheid | Eén tabel, drie schermen en een kleine PHP-structuur passen bij één sprint. SQLite kan lokaal draaien zonder aparte service. |
| Onderhoud | `EventRepository` verzorgt opslag, `EventForm` valideert en de views presenteren. Zo is een wijziging in één laag gericht te controleren. |
| Toegankelijkheid | Zichtbare labels, duidelijke focus, één hoofdinhoud per pagina en foutmeldingen met veldverwijzingen helpen ook bij toetsenbordgebruik. Mobiel toont kaarten onder elkaar. |
| Privacy en ethiek | Alleen evenementinformatie heeft een veld. Vrije tekst kan alsnog privégegevens bevatten. Daarom vraagt het formulier een openbare locatie te gebruiken en privégegevens weg te laten. Gebruik fictieve gegevens voor tests en demo. |
| Beveiliging | PDO bindt waarden aan SQL-parameters. HTML toont tekst met escaping. De server valideert opnieuw en controleert het sessietoken bij POST. Database en sessies staan buiten de documentroot. |
| Herladen | Na succesvolle opslag laat een 303-redirect de browser het overzicht ophalen met GET. Herladen van dat overzicht verwerkt de eerdere inzending niet opnieuw. |
