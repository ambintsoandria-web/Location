PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO users (nom, prenom, email, mot_de_passe, role, email_verifie, created_at)
SELECT
    'Rakoto',
    'Andry',
    'admin@location.test',
    '$2y$12$YZWMf7FmjQf5/U754BtX3ez8Jq6UB.hAAMSTpBsMbyIEOMcUnmaLu',
    'ADMIN',
    1,
    '2018-01-01 09:00:00'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'admin@location.test'
);

WITH agents(value, nom, prenom) AS (
    VALUES
        (1, 'Raveloson', 'Hery'),
        (2, 'Rakoto', 'Mialy'),
        (3, 'Andrianjafy', 'Tojo'),
        (4, 'Rasoloarison', 'Fanja'),
        (5, 'Randriamampianina', 'Haja'),
        (6, 'Rasoanaivo', 'Toky'),
        (7, 'Andriamihaja', 'Voahirana'),
        (8, 'Rakotomalala', 'Njaka'),
        (9, 'Ramanantsoa', 'Fenosoa')
)
INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, created_at)
SELECT
    agents.nom,
    agents.prenom,
    'historique-agent-' || printf('%02d', agents.value) || '@location.test',
    '$2y$12$YZWMf7FmjQf5/U754BtX3ez8Jq6UB.hAAMSTpBsMbyIEOMcUnmaLu',
    '+261 34 00 00 ' || printf('%02d', agents.value),
    'AGENT',
    1,
    '2018-01-01 09:00:00'
FROM agents
WHERE NOT EXISTS (
    SELECT 1 FROM users
    WHERE email = 'historique-agent-' || printf('%02d', agents.value) || '@location.test'
);

WITH clients(value, nom, prenom) AS (
    VALUES
        (1, 'Rakoto', 'Tahina'),
        (2, 'Rasoamanana', 'Lova'),
        (3, 'Randriamiarisoa', 'Hanitra'),
        (4, 'Andrianina', 'Tsanta'),
        (5, 'Rakotondrazaka', 'Fetra'),
        (6, 'Ravelomanantsoa', 'Noro'),
        (7, 'Andriatsarafara', 'Mamy'),
        (8, 'Randrianasolo', 'Mialy'),
        (9, 'Rasoazananera', 'Tantely'),
        (10, 'Rakotovao', 'Hanta'),
        (11, 'Raharijaona', 'Feno'),
        (12, 'Rasolonjatovo', 'Iary'),
        (13, 'Andrianjafy', 'Voahirana'),
        (14, 'Razafindrakoto', 'Hery'),
        (15, 'Raveloson', 'Toky'),
        (16, 'Randriamihaja', 'Fitia'),
        (17, 'Rakotomanga', 'Fenohasina'),
        (18, 'Rasoanaivo', 'Ando'),
        (19, 'Andriamparany', 'Tiana'),
        (20, 'Rakotobe', 'Miora'),
        (21, 'Randrianarivony', 'Zo'),
        (22, 'Ramanantsoa', 'Fara'),
        (23, 'Andriantsitohaina', 'Hoby'),
        (24, 'Rafaralahy', 'Aina')
)
INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, created_at)
SELECT
    clients.nom,
    clients.prenom,
    'historique-client-' || printf('%02d', clients.value) || '@location.test',
    '$2y$12$YZWMf7FmjQf5/U754BtX3ez8Jq6UB.hAAMSTpBsMbyIEOMcUnmaLu',
    '+261 33 00 00 ' || printf('%02d', clients.value),
    'CLIENT',
    1,
    '2018-01-01 09:00:00'
FROM clients
WHERE NOT EXISTS (
    SELECT 1 FROM users
    WHERE email = 'historique-client-' || printf('%02d', clients.value) || '@location.test'
);

WITH RECURSIVE sequence(value) AS (
    SELECT 1
    UNION ALL
    SELECT value + 1 FROM sequence WHERE value < 24
),
properties AS (
    SELECT
        value,
        'historique-agent-' || printf('%02d', ((value - 1) % 9) + 1) || '@location.test' AS agent_email,
        CASE ((value - 1) % 5)
            WHEN 0 THEN 'APPARTEMENT'
            WHEN 1 THEN 'MAISON'
            WHEN 2 THEN 'STUDIO'
            WHEN 3 THEN 'VILLA'
            ELSE 'BUREAU'
        END AS type_bien,
        CASE ((value - 1) % 8)
            WHEN 0 THEN 'Analakely'
            WHEN 1 THEN 'Ivandry'
            WHEN 2 THEN 'Ankorondrano'
            WHEN 3 THEN 'Ambohijatovo'
            WHEN 4 THEN 'Ambatobe'
            WHEN 5 THEN 'Isoraka'
            WHEN 6 THEN 'Ankatso'
            ELSE 'Itaosy'
        END AS quartier
    FROM sequence
)
INSERT INTO biens (
    agent_id, reference, titre, description, type_bien, quartier, adresse,
    surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at
)
SELECT
    (SELECT id FROM users WHERE email = properties.agent_email),
    'HIST-' || printf('%03d', value),
    'Logement historique ' || printf('%02d', value) || ' - ' || quartier,
    'Bien de démonstration situé à ' || quartier || ', avec des caractéristiques variées pour explorer les annonces et les locations.',
    type_bien,
    quartier,
    (10 + value * 3) || ' rue de la Démonstration',
    24 + value * 7,
    1 + (value % 6),
    value % 2,
    350000 + value * 95000,
    (350000 + value * 95000) * 2,
    CASE WHEN value BETWEEN 5 AND 20 THEN 'LOUE' ELSE 'DISPONIBLE' END,
    printf('%04d-%02d-01 09:00:00', 2018 + ((value - 1) % 8), 1 + ((value * 2) % 12))
FROM properties
WHERE NOT EXISTS (
    SELECT 1 FROM biens WHERE reference = 'HIST-' || printf('%03d', properties.value)
);

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg', 1
FROM biens b
WHERE b.reference LIKE 'HIST-%'
AND NOT EXISTS (
    SELECT 1 FROM bien_photos p
    WHERE p.bien_id = b.id AND p.url_photo = 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg'
);

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
FROM biens b
WHERE b.reference LIKE 'HIST-%'
AND NOT EXISTS (
    SELECT 1 FROM bien_photos p
    WHERE p.bien_id = b.id AND p.url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg'
);

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT b.id, 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
FROM biens b
WHERE b.reference LIKE 'HIST-%'
AND NOT EXISTS (
    SELECT 1 FROM bien_photos p
    WHERE p.bien_id = b.id AND p.url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg'
);

WITH RECURSIVE sequence(value) AS (
    SELECT 1
    UNION ALL
    SELECT value + 1 FROM sequence WHERE value < 20
),
leases AS (
    SELECT
        value,
        'HIST-BAIL-' || printf('%04d', value) AS numero_bail,
        'HIST-' || printf('%03d', value) AS reference,
        'historique-client-' || printf('%02d', value) || '@location.test' AS client_email,
        printf('%04d-%02d-01', 2019 + ((value - 1) % 8), 1 + ((value * 2) % 12)) AS date_debut
    FROM sequence
)
INSERT INTO contrats (
    numero_bail, bien_id, locataire_id, agent_id, date_debut, date_fin,
    jour_echeance, loyer_fixe, caution_versee, statut, created_at
)
SELECT
    leases.numero_bail,
    b.id,
    (SELECT id FROM users WHERE email = leases.client_email),
    b.agent_id,
    leases.date_debut,
    CASE WHEN leases.value <= 4 THEN date(leases.date_debut, '+23 months') ELSE NULL END,
    5 + (leases.value % 10),
    b.loyer_mensuel,
    b.caution,
    CASE WHEN leases.value <= 4 THEN 'TERMINE' ELSE 'ACTIF' END,
    leases.date_debut || ' 09:00:00'
FROM leases
JOIN biens b ON b.reference = leases.reference
WHERE NOT EXISTS (
    SELECT 1 FROM contrats c WHERE c.numero_bail = leases.numero_bail
);

WITH RECURSIVE sequence(value) AS (
    SELECT 1
    UNION ALL
    SELECT value + 1 FROM sequence WHERE value < 24
),
visits AS (
    SELECT
        value,
        'HIST-' || printf('%03d', value) AS reference,
        'historique-client-' || printf('%02d', value) || '@location.test' AS client_email,
        CASE
            WHEN value <= 20 THEN date(
                printf('%04d-%02d-01', 2019 + ((value - 1) % 8), 1 + ((value * 2) % 12)),
                '-30 days'
            )
            ELSE date('2026-01-01', '+' || ((value - 20) * 14) || ' days')
        END AS date_visite
    FROM sequence
)
INSERT INTO visites (bien_id, client_id, date_visite, message_client, statut, created_at)
SELECT
    b.id,
    (SELECT id FROM users WHERE email = visits.client_email),
    visits.date_visite,
    'Demande de visite de démonstration pour découvrir le logement.',
    CASE visits.value % 4
        WHEN 0 THEN 'CONFIRMEE'
        WHEN 1 THEN 'EFFECTUEE'
        WHEN 2 THEN 'ANNULEE'
        ELSE 'EN_ATTENTE'
    END,
    datetime(visits.date_visite, '-14 days')
FROM visits
JOIN biens b ON b.reference = visits.reference
WHERE NOT EXISTS (
    SELECT 1 FROM visites v
    WHERE v.bien_id = b.id
        AND v.client_id = (SELECT id FROM users WHERE email = visits.client_email)
        AND v.date_visite = visits.date_visite
);

WITH RECURSIVE sequence(value) AS (
    SELECT 1
    UNION ALL
    SELECT value + 1 FROM sequence WHERE value < 16
),
sample_incidents AS (
    SELECT
        value,
        'HIST-BAIL-' || printf('%04d', value) AS numero_bail,
        date(c.date_debut, '+30 days') AS created_at
    FROM sequence
    JOIN contrats c ON c.numero_bail = 'BAIL-' || printf('%04d', sequence.value)
)
INSERT INTO incidents (
    contrat_id, titre, description, priorite, statut,
    commentaire_resolution, created_at, resolved_at
)
SELECT
    c.id,
    'Incident de démonstration ' || printf('%02d', sample_incidents.value),
    'Signalement de démonstration concernant l’entretien ou un équipement du logement.',
    CASE sample_incidents.value % 3
        WHEN 0 THEN 'URGENTE'
        WHEN 1 THEN 'NORMALE'
        ELSE 'BASSE'
    END,
    CASE sample_incidents.value % 3
        WHEN 0 THEN 'RESOLU'
        WHEN 1 THEN 'OUVERT'
        ELSE 'EN_COURS'
    END,
    CASE WHEN sample_incidents.value % 3 = 0 THEN 'Intervention terminée.' ELSE NULL END,
    sample_incidents.created_at || ' 10:00:00',
    CASE
        WHEN sample_incidents.value % 3 = 0
        THEN datetime(sample_incidents.created_at, '+7 days')
        ELSE NULL
    END
FROM sample_incidents
JOIN contrats c ON c.numero_bail = sample_incidents.numero_bail
WHERE NOT EXISTS (
    SELECT 1 FROM incidents i
    WHERE i.contrat_id = c.id
        AND i.titre = 'Incident de démonstration ' || printf('%02d', sample_incidents.value)
);

WITH RECURSIVE months(contrat_id, mois, dernier_mois, montant, jour_echeance) AS (
    SELECT
        c.id,
        date(c.date_debut, 'start of month'),
        CASE
            WHEN c.date_fin IS NULL THEN '2026-12-01'
            ELSE date(c.date_fin, 'start of month')
        END,
        c.loyer_fixe,
        c.jour_echeance
    FROM contrats c
    WHERE c.numero_bail LIKE 'HIST-BAIL-%'

    UNION ALL

    SELECT
        contrat_id,
        date(mois, '+1 month'),
        dernier_mois,
        montant,
        jour_echeance
    FROM months
    WHERE date(mois, '+1 month') <= dernier_mois
        AND date(mois, '+1 month') <= '2026-12-01'
),
payment_rows AS (
    SELECT
        contrat_id,
        strftime('%Y-%m', mois) AS mois_concerne,
        montant,
        date(mois, '+' || (jour_echeance - 1) || ' days') AS date_echeance,
        CASE
            WHEN mois = '2026-12-01'
                AND jour_echeance <= 8
                AND (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 3 = 0
            THEN 'PAYE'
            WHEN mois = '2026-12-01' THEN 'EN_ATTENTE'
            WHEN (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 13 = 0 THEN 'EN_RETARD'
            WHEN (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 7 = 0 THEN 'EN_ATTENTE'
            ELSE 'PAYE'
        END AS statut,
        CASE (CAST(strftime('%m', mois) AS INTEGER) + contrat_id) % 4
            WHEN 0 THEN 'ESPECES'
            WHEN 1 THEN 'MOBILE_MONEY'
            WHEN 2 THEN 'VIREMENT'
            ELSE 'CHEQUE'
        END AS mode_paiement
    FROM months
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
        WHEN statut != 'PAYE' THEN NULL
        WHEN mois_concerne = '2026-12' THEN '2026-12-08'
        ELSE date(date_echeance, '+' || (1 + (CAST(substr(mois_concerne, 6, 2) AS INTEGER) % 3)) || ' days')
    END,
    CASE WHEN statut = 'PAYE' THEN mode_paiement ELSE NULL END,
    statut,
    date_echeance || ' 09:00:00'
FROM payment_rows
WHERE NOT EXISTS (
    SELECT 1 FROM paiements_loyers p
    WHERE p.contrat_id = payment_rows.contrat_id
        AND p.mois_concerne = payment_rows.mois_concerne
);

WITH RECURSIVE sequence(value) AS (
    SELECT 1
    UNION ALL
    SELECT value + 1 FROM sequence WHERE value < 24
)
INSERT INTO notifications (user_id, titre, message, type, lien_url, lu, created_at)
SELECT
    u.id,
    'Bienvenue dans la démonstration',
    'Votre compte locataire de démonstration est prêt à être utilisé.',
    'INFO',
    '/client',
    sequence.value % 2,
    '2026-12-01 09:00:00'
FROM sequence
JOIN users u ON u.email = 'historique-client-' || printf('%02d', sequence.value) || '@location.test'
WHERE NOT EXISTS (
    SELECT 1 FROM notifications n
    WHERE n.user_id = u.id AND n.titre = 'Bienvenue dans la démonstration'
);

COMMIT;
