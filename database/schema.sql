CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY,
    title TEXT NOT NULL CHECK (length(trim(title)) BETWEEN 1 AND 100),
    event_date TEXT NOT NULL CHECK (event_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'),
    location TEXT NOT NULL CHECK (length(trim(location)) BETWEEN 1 AND 150),
    description TEXT NOT NULL CHECK (length(trim(description)) BETWEEN 1 AND 2000)
) STRICT;

CREATE INDEX IF NOT EXISTS events_date_idx ON events (event_date, id);
