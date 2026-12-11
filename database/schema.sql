PRAGMA foreign_keys = ON;

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    telephone TEXT,
    role TEXT NOT NULL DEFAULT 'CLIENT'
        CHECK (role IN ('CLIENT','AGENT','ADMIN')),
    email_verifie INTEGER NOT NULL DEFAULT 0,
    pending_email TEXT,
    email_verified_at TEXT,
    tentatives_connexion INTEGER NOT NULL DEFAULT 0,
    bloque_jusqua TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    deleted_at TEXT
);

CREATE TABLE auth_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    token_hash TEXT NOT NULL UNIQUE,
    email_cible TEXT,
    type TEXT NOT NULL
        CHECK (type IN ('EMAIL_VERIFICATION','RESET_PASSWORD')),
    created_at TEXT NOT NULL DEFAULT(datetime('now')),
    expires_at TEXT NOT NULL,
    utilise INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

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

CREATE TABLE biens (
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

CREATE TABLE bien_photos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    bien_id INTEGER NOT NULL,
    url_photo TEXT NOT NULL,
    est_principale INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (bien_id) REFERENCES biens(id) ON DELETE CASCADE
);

CREATE TABLE visites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    bien_id INTEGER NOT NULL,
    client_id INTEGER NOT NULL,
    date_visite TEXT NOT NULL,
    message_client TEXT,
    statut TEXT NOT NULL DEFAULT 'EN_ATTENTE'
        CHECK (statut IN ('EN_ATTENTE','CONFIRMEE','EFFECTUEE','ANNULEE')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (bien_id)   REFERENCES biens(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE historiques_statut_visite (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    visite_id INTEGER NOT NULL,
    ancien_statut TEXT
        CHECK (ancien_statut IS NULL OR ancien_statut IN ('EN_ATTENTE','CONFIRMEE','EFFECTUEE','ANNULEE')),
    nouveau_statut TEXT NOT NULL
        CHECK (nouveau_statut IN ('EN_ATTENTE','CONFIRMEE','EFFECTUEE','ANNULEE')),
    utilisateur_id INTEGER,
    date_changement TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (visite_id) REFERENCES visites(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE contrats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_bail TEXT NOT NULL UNIQUE,
    bien_id INTEGER NOT NULL,
    locataire_id INTEGER NOT NULL,
    agent_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    jour_echeance INTEGER NOT NULL DEFAULT 5
        CHECK (jour_echeance BETWEEN 1 AND 28),
    loyer_fixe REAL NOT NULL CHECK (loyer_fixe > 0),
    caution_versee REAL NOT NULL DEFAULT 0,
    statut TEXT NOT NULL DEFAULT 'ACTIF'
        CHECK (statut IN ('ACTIF','TERMINE','RESILIE')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (bien_id)      REFERENCES biens(id) ON DELETE RESTRICT,
    FOREIGN KEY (locataire_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (agent_id)     REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE paiements_loyers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    contrat_id INTEGER NOT NULL,
    mois_concerne TEXT NOT NULL,
    montant REAL NOT NULL CHECK (montant > 0),
    date_echeance TEXT NOT NULL,
    date_paiement TEXT,
    mode_paiement TEXT
        CHECK (mode_paiement IN ('ESPECES','MOBILE_MONEY','VIREMENT','CHEQUE')),
    statut TEXT NOT NULL DEFAULT 'EN_ATTENTE'
        CHECK (statut IN ('EN_ATTENTE','PAYE','EN_RETARD')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (contrat_id) REFERENCES contrats(id) ON DELETE CASCADE,
    UNIQUE(contrat_id, mois_concerne)
);

CREATE TABLE incidents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    contrat_id INTEGER NOT NULL,
    titre TEXT NOT NULL,
    description TEXT NOT NULL,
    priorite TEXT NOT NULL DEFAULT 'NORMALE'
        CHECK (priorite IN ('BASSE','NORMALE','URGENTE')),
    statut TEXT NOT NULL DEFAULT 'OUVERT'
        CHECK (statut IN ('OUVERT','EN_COURS','RESOLU')),
    commentaire_resolution TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    resolved_at TEXT,
    FOREIGN KEY (contrat_id) REFERENCES contrats(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    titre TEXT NOT NULL,
    message TEXT NOT NULL,
    type TEXT NOT NULL DEFAULT 'INFO'
        CHECK (type IN ('INFO','SUCCESS','WARNING','ERROR')),
    lien_url TEXT,
    lu INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    action TEXT NOT NULL,
    table_cible TEXT NOT NULL,
    enregistrement_id INTEGER NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE user_preference (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER UNIQUE,
    langue TEXT NOT NULL DEFAULT 'fr'
        CHECK (langue IN ('fr','mg','en')),
    notification INTEGER NOT NULL DEFAULT 1
        CHECK (notification IN (0,1)),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_biens_recherche     ON biens(statut, quartier, type_bien);
CREATE INDEX idx_visites_bien        ON visites(bien_id, statut);
CREATE INDEX idx_contrats_locataire  ON contrats(locataire_id, statut);
CREATE INDEX idx_loyers_statut       ON paiements_loyers(mois_concerne, statut);
CREATE INDEX idx_notifs_user         ON notifications(user_id, lu);
