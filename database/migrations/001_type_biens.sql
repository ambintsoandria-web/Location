PRAGMA foreign_keys = OFF;
BEGIN IMMEDIATE;
CREATE TABLE type_biens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

INSERT INTO type_biens (code, libelle) VALUES
('APPARTEMENT', 'Appartement'),
('MAISON', 'Maison'),
('STUDIO', 'Studio'),
('VILLA', 'Villa'),
('BUREAU', 'Bureau');

CREATE TABLE biens_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    agent_id INTEGER NOT NULL,
    reference TEXT NOT NULL UNIQUE,
    titre TEXT NOT NULL,
    description TEXT,
    type_bien TEXT NOT NULL REFERENCES type_biens(code),
    quartier TEXT NOT NULL,
    adresse TEXT NOT NULL,
    surface_m2 REAL NOT NULL CHECK (surface_m2 > 0),
    nb_pieces INTEGER NOT NULL CHECK (nb_pieces >= 1),
    meuble INTEGER NOT NULL DEFAULT 0,
    loyer_mensuel REAL NOT NULL CHECK (loyer_mensuel > 0),
    caution REAL NOT NULL CHECK (caution >= 0),
    statut TEXT NOT NULL DEFAULT 'DISPONIBLE'
        CHECK (statut IN ('DISPONIBLE','LOUE','MAINTENANCE')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    deleted_at TEXT,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE RESTRICT
);
INSERT INTO biens_new SELECT * FROM biens;
DROP TABLE biens;
ALTER TABLE biens_new RENAME TO biens;
CREATE INDEX idx_biens_recherche ON biens(statut, quartier, type_bien);
COMMIT;
PRAGMA foreign_keys = ON;
