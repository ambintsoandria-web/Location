PRAGMA foreign_keys = ON;

-- Donnees de demonstration plus riches.
-- Mot de passe: aaaaaaaa
-- Admin: demo-admin@location.test
-- Agent: demo-agent@location.test
-- Client avec contrat: demo-client@location.test
-- Client sans contrat: demo-client16@location.test

BEGIN IMMEDIATE;

WITH demo_users(email, nom, prenom, telephone, role, langue, notification, age_jours, archive) AS (
    VALUES
        ('demo-admin@location.test', 'Randria', 'Soa', '+261 34 10 00 01', 'ADMIN', 'fr', 1, 900, 0),
        ('demo-agent@location.test', 'Raveloson', 'Hery', '+261 34 10 00 02', 'AGENT', 'mg', 1, 720, 0),
        ('demo-agent-02@location.test', 'Andrianjafy', 'Mialy', '+261 34 10 00 03', 'AGENT', 'fr', 1, 680, 0),
        ('demo-agent-03@location.test', 'Rasoloarison', 'Tojo', '+261 34 10 00 04', 'AGENT', 'en', 0, 620, 0),
        ('demo-agent-04@location.test', 'Randriamampianina', 'Fanja', '+261 34 10 00 05', 'AGENT', 'mg', 1, 580, 0),
        ('demo-client@location.test', 'Rakoto', 'Tahina', '+261 33 20 00 01', 'CLIENT', 'fr', 1, 420, 0),
        ('demo-client-02@location.test', 'Rasoamanana', 'Lova', '+261 33 20 00 02', 'CLIENT', 'mg', 1, 400, 0),
        ('demo-client-03@location.test', 'Randriamiarisoa', 'Hanitra', '+261 33 20 00 03', 'CLIENT', 'en', 0, 380, 0),
        ('demo-client-04@location.test', 'Andrianina', 'Tsanta', '+261 33 20 00 04', 'CLIENT', 'fr', 1, 360, 0),
        ('demo-client-05@location.test', 'Rakotondrazaka', 'Fetra', '+261 33 20 00 05', 'CLIENT', 'mg', 1, 340, 0),
        ('demo-client-06@location.test', 'Ravelomanantsoa', 'Noro', '+261 33 20 00 06', 'CLIENT', 'en', 0, 320, 0),
        ('demo-client-07@location.test', 'Andriatsarafara', 'Mamy', '+261 33 20 00 07', 'CLIENT', 'fr', 1, 300, 0),
        ('demo-client-08@location.test', 'Randrianasolo', 'Mialy', '+261 33 20 00 08', 'CLIENT', 'mg', 1, 280, 0),
        ('demo-client-09@location.test', 'Rasoazananera', 'Tantely', '+261 33 20 00 09', 'CLIENT', 'en', 0, 260, 0),
        ('demo-client-10@location.test', 'Rakotovao', 'Hanta', '+261 33 20 00 10', 'CLIENT', 'fr', 1, 240, 0),
        ('demo-client-11@location.test', 'Raharijaona', 'Feno', '+261 33 20 00 11', 'CLIENT', 'mg', 1, 220, 0),
        ('demo-client-12@location.test', 'Rasolonjatovo', 'Iary', '+261 33 20 00 12', 'CLIENT', 'en', 0, 200, 0),
        ('demo-client-13@location.test', 'Andrianjafy', 'Voahirana', '+261 33 20 00 13', 'CLIENT', 'fr', 1, 180, 0),
        ('demo-client-14@location.test', 'Razafindrakoto', 'Hery', '+261 33 20 00 14', 'CLIENT', 'mg', 1, 160, 0),
        ('demo-client-15@location.test', 'Raveloson', 'Toky', '+261 33 20 00 15', 'CLIENT', 'en', 0, 140, 0),
        ('demo-client-16@location.test', 'Randriamihaja', 'Fitia', '+261 33 20 00 16', 'CLIENT', 'fr', 1, 120, 0),
        ('demo-client-archive@location.test', 'Rakotomanga', 'Fenohasina', '+261 33 20 00 17', 'CLIENT', 'mg', 0, 500, 1)
)
INSERT INTO users (
    nom, prenom, email, mot_de_passe, telephone, role,
    email_verifie, email_verified_at, created_at, deleted_at
)
SELECT
    nom,
    prenom,
    email,
    '$2y$12$YZWMf7FmjQf5/U754BtX3ez8Jq6UB.hAAMSTpBsMbyIEOMcUnmaLu',
    telephone,
    role,
    1,
    datetime('now', printf('-%d days', age_jours - 1)),
    datetime('now', printf('-%d days', age_jours)),
    CASE WHEN archive = 1 THEN datetime('now', '-45 days') ELSE NULL END
FROM demo_users
WHERE NOT EXISTS (SELECT 1 FROM users u WHERE u.email = demo_users.email);

WITH preferences(email, langue, notification) AS (
    VALUES
        ('demo-admin@location.test', 'fr', 1),
        ('demo-agent@location.test', 'mg', 1),
        ('demo-agent-02@location.test', 'fr', 1),
        ('demo-agent-03@location.test', 'en', 0),
        ('demo-agent-04@location.test', 'mg', 1),
        ('demo-client@location.test', 'fr', 1),
        ('demo-client-02@location.test', 'mg', 1),
        ('demo-client-03@location.test', 'en', 0),
        ('demo-client-04@location.test', 'fr', 1),
        ('demo-client-05@location.test', 'mg', 1),
        ('demo-client-06@location.test', 'en', 0),
        ('demo-client-07@location.test', 'fr', 1),
        ('demo-client-08@location.test', 'mg', 1),
        ('demo-client-09@location.test', 'en', 0),
        ('demo-client-10@location.test', 'fr', 1),
        ('demo-client-11@location.test', 'mg', 1),
        ('demo-client-12@location.test', 'en', 0),
        ('demo-client-13@location.test', 'fr', 1),
        ('demo-client-14@location.test', 'mg', 1),
        ('demo-client-15@location.test', 'en', 0),
        ('demo-client-16@location.test', 'fr', 1),
        ('demo-client-archive@location.test', 'mg', 0)
)
INSERT INTO user_preference (user_id, langue, notification)
SELECT u.id, preferences.langue, preferences.notification
FROM preferences
JOIN users u ON u.email = preferences.email
WHERE NOT EXISTS (
    SELECT 1 FROM user_preference p WHERE p.user_id = u.id
);

WITH RECURSIVE sequence(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM sequence WHERE n < 36
),
property_data AS (
    SELECT
        n,
        'SEED3-' || printf('%03d', n) AS reference,
        CASE (n - 1) % 5
            WHEN 0 THEN 'APPARTEMENT'
            WHEN 1 THEN 'MAISON'
            WHEN 2 THEN 'STUDIO'
            WHEN 3 THEN 'VILLA'
            ELSE 'BUREAU'
        END AS type_bien,
        CASE (n - 1) % 9
            WHEN 0 THEN 'Analakely'
            WHEN 1 THEN 'Ivandry'
            WHEN 2 THEN 'Ankorondrano'
            WHEN 3 THEN 'Ambohijatovo'
            WHEN 4 THEN 'Ambatobe'
            WHEN 5 THEN 'Isoraka'
            WHEN 6 THEN 'Ankatso'
            WHEN 7 THEN 'Itaosy'
            ELSE 'Talatamaty'
        END AS quartier,
        CASE (n - 1) % 4
            WHEN 0 THEN 'demo-agent@location.test'
            WHEN 1 THEN 'demo-agent-02@location.test'
            WHEN 2 THEN 'demo-agent-03@location.test'
            ELSE 'demo-agent-04@location.test'
        END AS agent_email
    FROM sequence
)
INSERT INTO biens (
    agent_id, reference, titre, description, type_bien, quartier, adresse,
    surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at
)
SELECT
    u.id,
    d.reference,
    CASE d.type_bien
        WHEN 'APPARTEMENT' THEN
            CASE d.n % 3
                WHEN 0 THEN 'Appartement traversant avec balcon'
                WHEN 1 THEN 'Appartement familial proche des commerces'
                ELSE 'Appartement rénové dans une résidence calme'
            END
        WHEN 'MAISON' THEN
            CASE d.n % 3
                WHEN 0 THEN 'Maison chaleureuse avec cour arborée'
                WHEN 1 THEN 'Maison lumineuse avec terrasse'
                ELSE 'Maison familiale au calme'
            END
        WHEN 'STUDIO' THEN
            CASE d.n % 3
                WHEN 0 THEN 'Studio meublé prêt à vivre'
                WHEN 1 THEN 'Studio fonctionnel proche des transports'
                ELSE 'Studio lumineux avec kitchenette'
            END
        WHEN 'VILLA' THEN
            CASE d.n % 3
                WHEN 0 THEN 'Villa contemporaine avec jardin'
                WHEN 1 THEN 'Villa familiale avec grande terrasse'
                ELSE 'Villa spacieuse avec espace extérieur'
            END
        ELSE
            CASE d.n % 3
                WHEN 0 THEN 'Bureau professionnel bien agencé'
                WHEN 1 THEN 'Espace de travail lumineux'
                ELSE 'Bureau moderne proche des services'
            END
    END || ' - ' || d.quartier,
    CASE d.type_bien
        WHEN 'APPARTEMENT' THEN 'Appartement bien entretenu avec rangements, belle lumière naturelle et accès facile aux commerces du quartier.'
        WHEN 'MAISON' THEN 'Maison indépendante avec espaces de vie généreux, cuisine pratique et extérieur agréable pour la vie quotidienne.'
        WHEN 'STUDIO' THEN 'Petit logement optimisé, facile à entretenir, idéal pour une personne seule ou un jeune actif.'
        WHEN 'VILLA' THEN 'Logement de standing avec pièces confortables, espace extérieur et potentiel pour une vie familiale.'
        ELSE 'Espace professionnel modulable, bien éclairé et adapté à une petite équipe ou à une activité de conseil.'
    END || ' Situé à ' || d.quartier || ', Antananarivo. Visites sur rendez-vous.',
    d.type_bien,
    d.quartier,
    (5 + d.n * 3) || ' rue des Jacarandas',
    CASE d.type_bien
        WHEN 'STUDIO' THEN 22 + (d.n % 16)
        WHEN 'APPARTEMENT' THEN 48 + (d.n * 3 % 90)
        WHEN 'MAISON' THEN 75 + (d.n * 5 % 130)
        WHEN 'VILLA' THEN 130 + (d.n * 7 % 220)
        ELSE 45 + (d.n * 4 % 115)
    END,
    CASE d.type_bien
        WHEN 'STUDIO' THEN 1
        WHEN 'APPARTEMENT' THEN 2 + (d.n % 3)
        WHEN 'MAISON' THEN 3 + (d.n % 3)
        WHEN 'VILLA' THEN 4 + (d.n % 3)
        ELSE 2 + (d.n % 4)
    END,
    CASE WHEN d.type_bien = 'STUDIO' OR d.n % 3 = 0 THEN 1 ELSE 0 END,
    250000 + d.n * 32000 + CASE d.type_bien
        WHEN 'APPARTEMENT' THEN 180000
        WHEN 'MAISON' THEN 360000
        WHEN 'VILLA' THEN 850000
        WHEN 'BUREAU' THEN 250000
        ELSE 0
    END,
    (250000 + d.n * 32000 + CASE d.type_bien
        WHEN 'APPARTEMENT' THEN 180000
        WHEN 'MAISON' THEN 360000
        WHEN 'VILLA' THEN 850000
        WHEN 'BUREAU' THEN 250000
        ELSE 0
    END) * (1 + d.n % 2),
    CASE
        WHEN d.n BETWEEN 19 AND 30 THEN 'LOUE'
        WHEN d.n BETWEEN 31 AND 33 THEN 'MAINTENANCE'
        ELSE 'DISPONIBLE'
    END,
    datetime('now', printf('-%d days', d.n * 13)),
    CASE WHEN d.n = 34 THEN datetime('now', '-60 days') ELSE NULL END
FROM property_data d
JOIN users u ON u.email = d.agent_email
WHERE NOT EXISTS (SELECT 1 FROM biens b WHERE b.reference = d.reference);

WITH photo_catalog(photo_no, path) AS (
    VALUES
        (1, 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg'),
        (2, 'uploads/demo/482624f752db9495a4f9c01f3aede25a.jpg'),
        (3, 'uploads/demo/b97e9b41c014534399df3957a1e4f389.jpg'),
        (4, 'uploads/demo/7261d6db0b40712fa1197a6f8d77eff6.jpg'),
        (5, 'uploads/demo/84a12b117fa5374c457e7463131ea6e8.jpg'),
        (6, 'uploads/demo/c3795825e441e1d593a814b4169835a6.jpg'),
        (7, 'uploads/demo/723cbfd0027bfedddeca1a019d5e9c0f.jpg'),
        (8, 'uploads/demo/7b8c9a3d2ad5931c72c6af1958cff20b.jpg'),
        (9, 'uploads/demo/43b4d5c357c33828bb2f706fa195de30.jpg'),
        (10, 'uploads/demo/96dab8334d8a1862e7d8c892263b6e6f.jpg'),
        (11, 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg'),
        (12, 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg')
)
INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, p.path, 1
FROM biens b
JOIN photo_catalog p
    ON p.photo_no = ((CAST(substr(b.reference, 7) AS INTEGER) - 1) % 12) + 1
WHERE b.reference LIKE 'SEED3-%'
AND NOT EXISTS (
    SELECT 1 FROM bien_photos existing
    WHERE existing.bien_id = b.id AND existing.url_photo = p.path
);

WITH photo_catalog(photo_no, path) AS (
    VALUES
        (1, 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg'),
        (2, 'uploads/demo/482624f752db9495a4f9c01f3aede25a.jpg'),
        (3, 'uploads/demo/b97e9b41c014534399df3957a1e4f389.jpg'),
        (4, 'uploads/demo/7261d6db0b40712fa1197a6f8d77eff6.jpg'),
        (5, 'uploads/demo/84a12b117fa5374c457e7463131ea6e8.jpg'),
        (6, 'uploads/demo/c3795825e441e1d593a814b4169835a6.jpg'),
        (7, 'uploads/demo/723cbfd0027bfedddeca1a019d5e9c0f.jpg'),
        (8, 'uploads/demo/7b8c9a3d2ad5931c72c6af1958cff20b.jpg'),
        (9, 'uploads/demo/43b4d5c357c33828bb2f706fa195de30.jpg'),
        (10, 'uploads/demo/96dab8334d8a1862e7d8c892263b6e6f.jpg'),
        (11, 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg'),
        (12, 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg')
)
INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, p.path, 0
FROM biens b
JOIN photo_catalog p
    ON p.photo_no = (((CAST(substr(b.reference, 7) AS INTEGER) - 1) + 4) % 12) + 1
WHERE b.reference LIKE 'SEED3-%'
AND CAST(substr(b.reference, 7) AS INTEGER) <= 24
AND NOT EXISTS (
    SELECT 1 FROM bien_photos existing
    WHERE existing.bien_id = b.id AND existing.url_photo = p.path
);

WITH photo_catalog(photo_no, path) AS (
    VALUES
        (1, 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg'),
        (2, 'uploads/demo/482624f752db9495a4f9c01f3aede25a.jpg'),
        (3, 'uploads/demo/b97e9b41c014534399df3957a1e4f389.jpg'),
        (4, 'uploads/demo/7261d6db0b40712fa1197a6f8d77eff6.jpg'),
        (5, 'uploads/demo/84a12b117fa5374c457e7463131ea6e8.jpg'),
        (6, 'uploads/demo/c3795825e441e1d593a814b4169835a6.jpg'),
        (7, 'uploads/demo/723cbfd0027bfedddeca1a019d5e9c0f.jpg'),
        (8, 'uploads/demo/7b8c9a3d2ad5931c72c6af1958cff20b.jpg'),
        (9, 'uploads/demo/43b4d5c357c33828bb2f706fa195de30.jpg'),
        (10, 'uploads/demo/96dab8334d8a1862e7d8c892263b6e6f.jpg'),
        (11, 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg'),
        (12, 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg')
)
INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, p.path, 0
FROM biens b
JOIN photo_catalog p
    ON p.photo_no = (((CAST(substr(b.reference, 7) AS INTEGER) - 1) + 7) % 12) + 1
WHERE b.reference LIKE 'SEED3-%'
AND CAST(substr(b.reference, 7) AS INTEGER) <= 12
AND NOT EXISTS (
    SELECT 1 FROM bien_photos existing
    WHERE existing.bien_id = b.id AND existing.url_photo = p.path
);

WITH RECURSIVE sequence(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM sequence WHERE n < 12
),
contract_data(numero_bail, reference, client_email, date_debut, date_fin, jour_echeance, statut) AS (
    SELECT
        'S3-ACT-' || printf('%02d', n),
        'SEED3-' || printf('%03d', n + 18),
        CASE WHEN n = 1 THEN 'demo-client@location.test'
            ELSE 'demo-client-' || printf('%02d', n) || '@location.test'
        END,
        date('now', 'start of month', printf('-%d months', n + 3)),
        NULL,
        5 + ((n * 3) % 21),
        'ACTIF'
    FROM sequence
    UNION ALL
    SELECT 'S3-OLD-001', 'SEED3-001', 'demo-client-13@location.test', '2024-04-01', '2025-03-31', 5, 'TERMINE'
    UNION ALL
    SELECT 'S3-OLD-002', 'SEED3-002', 'demo-client-14@location.test', '2025-01-01', '2025-08-31', 12, 'RESILIE'
    UNION ALL
    SELECT 'S3-OLD-003', 'SEED3-003', 'demo-client-15@location.test', '2025-05-01', '2026-03-31', 20, 'TERMINE'
)
INSERT INTO contrats (
    numero_bail, bien_id, locataire_id, agent_id, date_debut, date_fin,
    jour_echeance, loyer_fixe, caution_versee, statut, created_at
)
SELECT
    d.numero_bail,
    b.id,
    c.id,
    b.agent_id,
    d.date_debut,
    d.date_fin,
    d.jour_echeance,
    b.loyer_mensuel,
    CASE WHEN d.statut = 'ACTIF' AND CAST(substr(d.numero_bail, 8) AS INTEGER) % 4 = 0
        THEN b.caution / 2 ELSE b.caution END,
    d.statut,
    d.date_debut || ' 09:00:00'
FROM contract_data d
JOIN biens b ON b.reference = d.reference
JOIN users c ON c.email = d.client_email
WHERE NOT EXISTS (
    SELECT 1 FROM contrats existing WHERE existing.numero_bail = d.numero_bail
);

WITH RECURSIVE monthly_rents(contrat_id, mois, dernier_mois, montant, jour_echeance) AS (
    SELECT
        c.id,
        date(c.date_debut, 'start of month'),
        date(COALESCE(c.date_fin, date('now')), 'start of month'),
        c.loyer_fixe,
        c.jour_echeance
    FROM contrats c
    WHERE c.numero_bail LIKE 'S3-%'

    UNION ALL

    SELECT
        contrat_id,
        date(mois, '+1 month'),
        dernier_mois,
        montant,
        jour_echeance
    FROM monthly_rents
    WHERE date(mois, '+1 month') <= dernier_mois
),
rent_rows AS (
    SELECT
        contrat_id,
        mois,
        strftime('%Y-%m', mois) AS mois_concerne,
        montant,
        date(mois, printf('+%d days', jour_echeance - 1)) AS date_echeance,
        CASE
            WHEN mois < date('now', 'start of month') THEN
                CASE (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 5
                    WHEN 0 THEN 'EN_RETARD'
                    WHEN 1 THEN 'EN_ATTENTE'
                    ELSE 'PAYE'
                END
            WHEN date(mois, printf('+%d days', jour_echeance - 1)) < date('now') THEN
                CASE (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 3
                    WHEN 0 THEN 'EN_RETARD'
                    ELSE 'PAYE'
                END
            ELSE 'EN_ATTENTE'
        END AS statut,
        (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 4 AS mode_index
    FROM monthly_rents
)
INSERT INTO paiements_loyers (
    contrat_id, mois_concerne, montant, date_echeance, date_paiement,
    mode_paiement, statut, created_at
)
SELECT
    contrat_id,
    mois_concerne,
    montant,
    date_echeance,
    CASE
        WHEN statut <> 'PAYE' THEN NULL
        WHEN mois = date('now', 'start of month') THEN datetime('now', '-1 day')
        ELSE datetime(date_echeance, printf('+%d days', 1 + mode_index))
    END,
    CASE
        WHEN statut <> 'PAYE' THEN NULL
        WHEN mode_index = 0 THEN 'ESPECES'
        WHEN mode_index = 1 THEN 'MOBILE_MONEY'
        WHEN mode_index = 2 THEN 'VIREMENT'
        ELSE 'CHEQUE'
    END,
    statut,
    datetime(date_echeance, '-10 days')
FROM rent_rows
WHERE NOT EXISTS (
    SELECT 1 FROM paiements_loyers existing
    WHERE existing.contrat_id = rent_rows.contrat_id
        AND existing.mois_concerne = rent_rows.mois_concerne
);

WITH visit_data(no, reference, client_email, jours, statut, message_client) AS (
    VALUES
        (1, 'SEED3-001', 'demo-client-13@location.test', 3, 'EN_ATTENTE', 'S3-VISITE-01 — Je souhaite visiter ce logement en fin de journée.'),
        (2, 'SEED3-002', 'demo-client-14@location.test', 7, 'EN_ATTENTE', 'S3-VISITE-02 — Disponible samedi matin pour une visite.'),
        (3, 'SEED3-003', 'demo-client-15@location.test', 14, 'EN_ATTENTE', 'S3-VISITE-03 — Merci de me préciser les charges comprises.'),
        (4, 'SEED3-004', 'demo-client-16@location.test', 5, 'CONFIRMEE', 'S3-VISITE-04 — Je peux venir après le travail.'),
        (5, 'SEED3-005', 'demo-client-13@location.test', 12, 'CONFIRMEE', 'S3-VISITE-05 — Nous serons deux personnes.'),
        (6, 'SEED3-006', 'demo-client-14@location.test', -7, 'EFFECTUEE', 'S3-VISITE-06 — Merci pour la visite, le logement nous intéresse.'),
        (7, 'SEED3-007', 'demo-client-15@location.test', -14, 'ANNULEE', 'S3-VISITE-07 — J’ai dû annuler mon rendez-vous.'),
        (8, 'SEED3-008', 'demo-client-16@location.test', 21, 'EN_ATTENTE', 'S3-VISITE-08 — Je suis flexible sur l’horaire.'),
        (9, 'SEED3-009', 'demo-client-13@location.test', -2, 'EFFECTUEE', 'S3-VISITE-09 — Visite terminée, merci pour votre accueil.'),
        (10, 'SEED3-010', 'demo-client-14@location.test', 10, 'CONFIRMEE', 'S3-VISITE-10 — Confirmation pour mardi après-midi.'),
        (11, 'SEED3-011', 'demo-client-15@location.test', 4, 'EN_ATTENTE', 'S3-VISITE-11 — Préférence pour une visite en matinée.'),
        (12, 'SEED3-012', 'demo-client-16@location.test', -32, 'EFFECTUEE', 'S3-VISITE-12 — Logement visité, dossier en préparation.'),
        (13, 'SEED3-013', 'demo-client-13@location.test', 6, 'ANNULEE', 'S3-VISITE-13 — Rendez-vous annulé par le demandeur.'),
        (14, 'SEED3-014', 'demo-client-14@location.test', -60, 'ANNULEE', 'S3-VISITE-14 — Ancienne demande annulée.'),
        (15, 'SEED3-015', 'demo-client-15@location.test', 18, 'CONFIRMEE', 'S3-VISITE-15 — Visite confirmée pour la semaine prochaine.'),
        (16, 'SEED3-016', 'demo-client-16@location.test', -3, 'EFFECTUEE', 'S3-VISITE-16 — Très bon état général, merci.'),
        (17, 'SEED3-017', 'demo-client-13@location.test', 8, 'EN_ATTENTE', 'S3-VISITE-17 — Pourriez-vous confirmer les équipements ?'),
        (18, 'SEED3-018', 'demo-client-14@location.test', 20, 'EN_ATTENTE', 'S3-VISITE-18 — Je peux m’adapter à vos disponibilités.'),
        (19, 'SEED3-019', 'demo-client@location.test', -45, 'EFFECTUEE', 'S3-VISITE-19 — Visite ayant précédé la signature du bail.'),
        (20, 'SEED3-020', 'demo-client-02@location.test', -75, 'EFFECTUEE', 'S3-VISITE-20 — Visite ayant précédé la signature du bail.'),
        (21, 'SEED3-021', 'demo-client-03@location.test', -95, 'EFFECTUEE', 'S3-VISITE-21 — Visite ayant précédé la signature du bail.'),
        (22, 'SEED3-022', 'demo-client-04@location.test', -110, 'EFFECTUEE', 'S3-VISITE-22 — Visite ayant précédé la signature du bail.'),
        (23, 'SEED3-023', 'demo-client-05@location.test', -55, 'EFFECTUEE', 'S3-VISITE-23 — Visite ayant précédé la signature du bail.'),
        (24, 'SEED3-024', 'demo-client-06@location.test', -85, 'EFFECTUEE', 'S3-VISITE-24 — Visite ayant précédé la signature du bail.'),
        (25, 'SEED3-025', 'demo-client-07@location.test', -65, 'EFFECTUEE', 'S3-VISITE-25 — Visite ayant précédé la signature du bail.'),
        (26, 'SEED3-026', 'demo-client-08@location.test', -100, 'EFFECTUEE', 'S3-VISITE-26 — Visite ayant précédé la signature du bail.'),
        (27, 'SEED3-027', 'demo-client-09@location.test', -40, 'EFFECTUEE', 'S3-VISITE-27 — Visite ayant précédé la signature du bail.'),
        (28, 'SEED3-028', 'demo-client-10@location.test', -90, 'EFFECTUEE', 'S3-VISITE-28 — Visite ayant précédé la signature du bail.'),
        (29, 'SEED3-029', 'demo-client-11@location.test', -50, 'EFFECTUEE', 'S3-VISITE-29 — Visite ayant précédé la signature du bail.'),
        (30, 'SEED3-030', 'demo-client-12@location.test', -120, 'EFFECTUEE', 'S3-VISITE-30 — Visite ayant précédé la signature du bail.'),
        (31, 'SEED3-035', 'demo-client-16@location.test', 10, 'EN_ATTENTE', 'S3-VISITE-31 — Demande de visite pour un logement récemment publié.'),
        (32, 'SEED3-036', 'demo-client-15@location.test', 15, 'EN_ATTENTE', 'S3-VISITE-32 — Souhaite comparer plusieurs logements.'),
        (33, 'SEED3-001', 'demo-client-16@location.test', 30, 'CONFIRMEE', 'S3-VISITE-33 — Seconde visite avec un membre de la famille.'),
        (34, 'SEED3-002', 'demo-client-13@location.test', -25, 'EFFECTUEE', 'S3-VISITE-34 — Visite passée, demande de renseignements envoyée.'),
        (35, 'SEED3-005', 'demo-client-16@location.test', -5, 'ANNULEE', 'S3-VISITE-35 — Indisponibilité de dernière minute.'),
        (36, 'SEED3-011', 'demo-client-14@location.test', 35, 'EN_ATTENTE', 'S3-VISITE-36 — Disponible en semaine après 16 heures.')
),
visits_to_insert AS (
    SELECT
        d.*,
        b.id AS bien_id,
        u.id AS client_id,
        datetime(date('now', printf('%+d days', d.jours)), printf('+%d hours', 9 + (d.no % 8))) AS date_visite
    FROM visit_data d
    JOIN biens b ON b.reference = d.reference
    JOIN users u ON u.email = d.client_email
)
INSERT INTO visites (bien_id, client_id, date_visite, message_client, statut, created_at)
SELECT
    bien_id,
    client_id,
    date_visite,
    message_client,
    statut,
    CASE WHEN jours >= 0
        THEN datetime('now', '-2 days')
        ELSE datetime(date_visite, '-14 days')
    END
FROM visits_to_insert
WHERE NOT EXISTS (
    SELECT 1 FROM visites existing WHERE existing.message_client = visits_to_insert.message_client
);

INSERT INTO historiques_statut_visite (
    visite_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement
)
SELECT
    v.id,
    NULL,
    'EN_ATTENTE',
    v.client_id,
    v.created_at
FROM visites v
WHERE v.message_client LIKE 'S3-VISITE-%'
    AND NOT EXISTS (
        SELECT 1 FROM historiques_statut_visite h
        WHERE h.visite_id = v.id
            AND h.ancien_statut IS NULL
            AND h.nouveau_statut = 'EN_ATTENTE'
    );

INSERT INTO historiques_statut_visite (
    visite_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement
)
SELECT
    v.id,
    'EN_ATTENTE',
    'CONFIRMEE',
    b.agent_id,
    datetime(v.date_visite, '-1 day')
FROM visites v
JOIN biens b ON b.id = v.bien_id
WHERE v.message_client LIKE 'S3-VISITE-%'
    AND v.statut IN ('CONFIRMEE', 'EFFECTUEE')
    AND NOT EXISTS (
        SELECT 1 FROM historiques_statut_visite h
        WHERE h.visite_id = v.id
            AND h.ancien_statut = 'EN_ATTENTE'
            AND h.nouveau_statut = 'CONFIRMEE'
    );

INSERT INTO historiques_statut_visite (
    visite_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement
)
SELECT
    v.id,
    'CONFIRMEE',
    'EFFECTUEE',
    b.agent_id,
    datetime(v.date_visite, '+1 hour')
FROM visites v
JOIN biens b ON b.id = v.bien_id
WHERE v.message_client LIKE 'S3-VISITE-%'
    AND v.statut = 'EFFECTUEE'
    AND NOT EXISTS (
        SELECT 1 FROM historiques_statut_visite h
        WHERE h.visite_id = v.id
            AND h.ancien_statut = 'CONFIRMEE'
            AND h.nouveau_statut = 'EFFECTUEE'
    );

INSERT INTO historiques_statut_visite (
    visite_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement
)
SELECT
    v.id,
    'EN_ATTENTE',
    'ANNULEE',
    b.agent_id,
    datetime(v.date_visite, '-1 day')
FROM visites v
JOIN biens b ON b.id = v.bien_id
WHERE v.message_client LIKE 'S3-VISITE-%'
    AND v.statut = 'ANNULEE'
    AND NOT EXISTS (
        SELECT 1 FROM historiques_statut_visite h
        WHERE h.visite_id = v.id
            AND h.ancien_statut = 'EN_ATTENTE'
            AND h.nouveau_statut = 'ANNULEE'
    );

WITH incident_data(numero_bail, titre, description, priorite, statut, age_jours, resolution) AS (
    VALUES
        ('S3-ACT-01', 'Robinet de cuisine qui goutte', 'Le robinet goutte en continu malgré la fermeture. Une vérification du joint serait utile.', 'BASSE', 'OUVERT', 2, NULL),
        ('S3-ACT-01', 'Éclairage du couloir', 'Une ampoule du couloir commun ne fonctionne plus.', 'NORMALE', 'EN_COURS', 6, NULL),
        ('S3-ACT-02', 'Fuite sous l’évier', 'Une petite fuite est visible sous l’évier après chaque utilisation.', 'URGENTE', 'OUVERT', 1, NULL),
        ('S3-ACT-02', 'Réglage de la porte d’entrée', 'La porte frotte au sol et ferme difficilement.', 'NORMALE', 'RESOLU', 45, 'Gonds réglés et fermeture testée avec le locataire.'),
        ('S3-ACT-03', 'Pression d’eau faible', 'La pression de la douche est faible depuis quelques jours.', 'NORMALE', 'EN_COURS', 8, NULL),
        ('S3-ACT-04', 'Prise électrique à contrôler', 'La prise près du plan de travail ne semble plus alimentée.', 'URGENTE', 'RESOLU', 35, 'Prise remplacée et installation contrôlée par un électricien.'),
        ('S3-ACT-05', 'Volet roulant bloqué', 'Le volet de la chambre reste bloqué à mi-hauteur.', 'NORMALE', 'OUVERT', 4, NULL),
        ('S3-ACT-06', 'Joint de fenêtre', 'De l’air passe autour de la fenêtre du séjour lorsqu’il y a du vent.', 'BASSE', 'RESOLU', 80, 'Joint remplacé lors de la visite technique.'),
        ('S3-ACT-07', 'Chauffe-eau à vérifier', 'L’eau chaude devient irrégulière depuis ce matin.', 'URGENTE', 'EN_COURS', 1, NULL),
        ('S3-ACT-08', 'Tringle de rideau', 'La fixation de la tringle du salon est desserrée.', 'BASSE', 'OUVERT', 12, NULL),
        ('S3-ACT-09', 'Évacuation de la douche', 'L’évacuation de la douche est lente malgré un nettoyage courant.', 'NORMALE', 'RESOLU', 22, 'Siphon nettoyé et écoulement vérifié.'),
        ('S3-ACT-10', 'Interphone', 'L’interphone ne sonne plus dans l’appartement.', 'NORMALE', 'OUVERT', 3, NULL),
        ('S3-ACT-11', 'Infiltration près du balcon', 'Une trace d’humidité apparaît près de la baie vitrée après la pluie.', 'URGENTE', 'EN_COURS', 5, NULL),
        ('S3-ACT-12', 'Poignée de placard', 'La poignée d’un placard de cuisine est desserrée.', 'BASSE', 'RESOLU', 18, 'Poignée resserrée pendant l’intervention.'),
        ('S3-OLD-001', 'Peinture de la chambre', 'Quelques retouches de peinture étaient nécessaires avant la sortie du locataire.', 'BASSE', 'RESOLU', 720, 'Retouches effectuées avant l’état des lieux de sortie.'),
        ('S3-OLD-002', 'Serrure de boîte aux lettres', 'La serrure de la boîte aux lettres était difficile à tourner.', 'NORMALE', 'RESOLU', 500, 'Cylindre remplacé et deux clés remises au locataire.')
)
INSERT INTO incidents (
    contrat_id, titre, description, priorite, statut,
    commentaire_resolution, created_at, resolved_at
)
SELECT
    c.id,
    d.titre,
    d.description,
    d.priorite,
    d.statut,
    d.resolution,
    datetime('now', printf('-%d days', d.age_jours)),
    CASE WHEN d.statut = 'RESOLU'
        THEN datetime('now', printf('-%d days', max(1, d.age_jours - 2)))
        ELSE NULL
    END
FROM incident_data d
JOIN contrats c ON c.numero_bail = d.numero_bail
WHERE NOT EXISTS (
    SELECT 1 FROM incidents existing
    WHERE existing.contrat_id = c.id AND existing.titre = d.titre
);

WITH notification_data(email, titre, message, type, lien_url, lu, age_jours) AS (
    VALUES
        ('demo-admin@location.test', 'Bienvenue dans Location', 'Le tableau de bord de démonstration est prêt : parc, équipe et activité locative.', 'INFO', '/admin', 0, 3),
        ('demo-admin@location.test', 'Nouvelles demandes à examiner', 'Plusieurs demandes de visite attendent une réponse des agents.', 'WARNING', '/admin/visites', 0, 1),
        ('demo-agent@location.test', 'Nouvelle demande de visite', 'Une demande est en attente pour un logement de votre portefeuille.', 'INFO', '/agent/visites', 0, 1),
        ('demo-agent@location.test', 'Incident urgent signalé', 'Un locataire a signalé un problème nécessitant une intervention rapide.', 'ERROR', '/agent/incidents', 0, 1),
        ('demo-agent-02@location.test', 'Visite confirmée', 'Une visite a été confirmée pour l’un de vos biens.', 'SUCCESS', '/agent/visites', 1, 4),
        ('demo-agent-03@location.test', 'Annonce à actualiser', 'Pensez à vérifier les informations de vos biens en maintenance.', 'WARNING', '/agent/biens', 0, 2),
        ('demo-client@location.test', 'Bienvenue dans votre espace locataire', 'Consultez votre bail, vos échéances et vos demandes depuis votre tableau de bord.', 'INFO', '/client', 1, 8),
        ('demo-client@location.test', 'Échéance de loyer', 'Une échéance de loyer est disponible dans votre espace.', 'WARNING', '/client/loyers', 0, 1),
        ('demo-client-02@location.test', 'Paiement enregistré', 'Votre dernier règlement de loyer a été enregistré.', 'SUCCESS', '/client/loyers', 1, 12),
        ('demo-client-03@location.test', 'Demande de visite reçue', 'Votre demande de visite a été ajoutée à la liste de suivi.', 'INFO', '/client/visites', 0, 2),
        ('demo-client-04@location.test', 'Incident pris en charge', 'Votre signalement a été transmis à l’agent responsable.', 'INFO', '/client/incidents', 0, 3),
        ('demo-client-05@location.test', 'Intervention terminée', 'Une intervention liée à votre logement a été marquée comme résolue.', 'SUCCESS', '/client/incidents', 1, 20),
        ('demo-client-13@location.test', 'Votre visite est confirmée', 'Votre rendez-vous de visite a été confirmé par l’agent.', 'SUCCESS', '/client/visites', 0, 1),
        ('demo-client-16@location.test', 'Documents à préparer', 'Pensez à préparer vos justificatifs pour votre prochaine visite.', 'INFO', '/client/visites', 0, 2)
)
INSERT INTO notifications (user_id, titre, message, type, lien_url, lu, created_at)
SELECT u.id, d.titre, d.message, d.type, d.lien_url, d.lu, datetime('now', printf('-%d days', d.age_jours))
FROM notification_data d
JOIN users u ON u.email = d.email
WHERE NOT EXISTS (
    SELECT 1 FROM notifications existing
    WHERE existing.user_id = u.id AND existing.titre = d.titre
);

WITH audit_data(action, email, table_cible, target_email, reference, created_at) AS (
    VALUES
        ('ARCHIVAGE_BIEN', 'demo-agent@location.test', 'biens', NULL, 'SEED3-034', '2026-10-12 08:15:00'),
        ('CHANGEMENT_ROLE', 'demo-admin@location.test', 'users', 'demo-client-16@location.test', NULL, '2026-11-23 09:30:00'),
        ('DESACTIVATION_UTILISATEUR', 'demo-admin@location.test', 'users', 'demo-client-archive@location.test', NULL, '2026-10-27 12:00:00'),
        ('CONNEXION_ECHOUEE', NULL, 'users', NULL, NULL, '2026-12-09 07:45:00')
)
INSERT INTO audit_logs (user_id, action, table_cible, enregistrement_id, created_at)
SELECT
    actor.id,
    d.action,
    d.table_cible,
    CASE
        WHEN d.table_cible = 'biens' THEN (SELECT id FROM biens WHERE reference = d.reference)
        WHEN d.target_email IS NOT NULL THEN (SELECT id FROM users WHERE email = d.target_email)
        ELSE 0
    END,
    d.created_at
FROM audit_data d
LEFT JOIN users actor ON actor.email = d.email
WHERE NOT EXISTS (
    SELECT 1 FROM audit_logs existing
    WHERE existing.action = d.action
        AND existing.table_cible = d.table_cible
        AND existing.created_at = d.created_at
);

COMMIT;
