CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY,
    title TEXT NOT NULL CHECK (length(trim(title)) BETWEEN 1 AND 100),
    event_date TEXT NOT NULL CHECK (event_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'),
    location TEXT NOT NULL CHECK (length(trim(location)) BETWEEN 1 AND 150),
    description TEXT NOT NULL CHECK (length(trim(description)) BETWEEN 1 AND 2000)
) STRICT;

CREATE INDEX IF NOT EXISTS events_date_idx ON events (event_date, id);

CREATE TABLE IF NOT EXISTS accounts (
    id INTEGER PRIMARY KEY,
    username TEXT NOT NULL COLLATE NOCASE UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('member', 'admin'))
) STRICT;

-- Logisch ERD-type DATE. SQLite STRICT bewaart de ISO-datum als TEXT.
-- De triggers gelden ook voor databases met een bestaande events-tabel.
CREATE TRIGGER IF NOT EXISTS events_valid_date_insert
BEFORE INSERT ON events
WHEN substr(NEW.event_date, 1, 4) = '0000'
     OR date(NEW.event_date, '+0 days') IS NOT NEW.event_date
BEGIN
    SELECT RAISE(ABORT, 'Ongeldige evenementdatum');
END;

CREATE TRIGGER IF NOT EXISTS events_valid_date_update
BEFORE UPDATE OF event_date ON events
WHEN substr(NEW.event_date, 1, 4) = '0000'
     OR date(NEW.event_date, '+0 days') IS NOT NEW.event_date
BEGIN
    SELECT RAISE(ABORT, 'Ongeldige evenementdatum');
END;
