PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rakoto', 'Andry', 'admin@location.test', '$2y$12$YZWMf7FmjQf5/U754BtX3ez8Jq6UB.hAAMSTpBsMbyIEOMcUnmaLu', NULL, 'ADMIN', 0, 0, NULL, '2026-12-07 17:39:20', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rabe', 'Sarah', 'agent@location.test', '$2y$12$ySus/n1tB5p5rNvd79OfjuYAr/L98Wn2KzM97Nr09F/GcQDnBjIzm', NULL, 'AGENT', 0, 0, NULL, '2026-12-07 17:39:20', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'agent@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Andriana', 'Lucas', 'agent2@location.test', '$2y$12$heagrn3bKnU6jyJzDIMtJumyiBdztGCD8Sy6IrRB2uda.2eCm9/Lm', NULL, 'AGENT', 0, 0, NULL, '2026-12-07 17:39:20', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'agent2@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rasoa', 'Miora', 'agent3@location.test', '$2y$12$DGOAIHaacw4.cEUhMtn7pOjI8W1ODpcltMfg0ma5lVSDOEns8mg1.', NULL, 'AGENT', 0, 0, NULL, '2026-12-07 17:39:21', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'agent3@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rakoto', 'Emma', 'client@location.test', '$2y$12$FiCvo/EkqBICVP1u8EcfxuQb5n.vwD0JIlQl.XgiDUzKHViNkpCrq', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:21', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Ranaivo', 'Hery', 'client2@location.test', '$2y$12$vVUuxPOACm3aGyd6j8gwB.vOnVnO/AqIY5WchBpQ10bzQb6D5JK1a', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:21', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client2@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rabe', 'Lina', 'client3@location.test', '$2y$12$QwAfrKDNsLiht7xA4xWSzeMw4TDkQFSYFAV3rUtX.ecD4nX3Ssq3W', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:21', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client3@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Andria', 'Tojo', 'client4@location.test', '$2y$12$1Fixs0HKZMNEL.89gokDmevMcF2YKHtARzWf7ZkdoxAQC9N9rCqa.', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:21', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client4@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Rasolo', 'Aina', 'client5@location.test', '$2y$12$y84.mvldJJXZRXrYLsi0P.eLQRVLu3F53KjDW0FGXNGdlzK.xBGtq', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client5@location.test');

INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, role, email_verifie, tentatives_connexion, bloque_jusqua, created_at, deleted_at)
SELECT 'Raja', 'Nomena', 'client6@location.test', '$2y$12$jCiRitxvRODQSYRS88FaNew6fSSkwPW8w1No/QnNQJogYvRnNvify', NULL, 'CLIENT', 0, 0, NULL, '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'client6@location.test');

UPDATE users
SET email_verifie = 1,
    email_verified_at = COALESCE(email_verified_at, datetime('now'))
WHERE email IN (
    'admin@location.test',
    'agent@location.test',
    'agent2@location.test',
    'agent3@location.test',
    'client@location.test',
    'client2@location.test',
    'client3@location.test',
    'client4@location.test',
    'client5@location.test',
    'client6@location.test'
);

INSERT INTO user_preference (user_id)
SELECT u.id
FROM users u
WHERE u.email IN (
    'admin@location.test',
    'agent@location.test',
    'agent2@location.test',
    'agent3@location.test',
    'client@location.test',
    'client2@location.test',
    'client3@location.test',
    'client4@location.test',
    'client5@location.test',
    'client6@location.test'
)
AND NOT EXISTS (
    SELECT 1 FROM user_preference preference WHERE preference.user_id = u.id
);

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent@location.test'), 'DEMO-001', 'Appartement lumineux avec balcon', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Analakely. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'APPARTEMENT', 'Analakely', '12 rue des Jardins', 75.0, 3, 1, 650000.0, 1300000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-001');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent2@location.test'), 'DEMO-002', 'Villa familiale avec jardin', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ivandry. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'VILLA', 'Ivandry', '15 rue des Jardins', 220.0, 6, 0, 2200000.0, 4400000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-002');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent3@location.test'), 'DEMO-003', 'Studio meublé proche des commerces', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ankorondrano. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'STUDIO', 'Ankorondrano', '18 rue des Jardins', 28.0, 1, 1, 380000.0, 760000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-003');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent@location.test'), 'DEMO-004', 'Maison chaleureuse avec terrasse', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ambohijatovo. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'MAISON', 'Ambohijatovo', '21 rue des Jardins', 110.0, 4, 0, 950000.0, 1900000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-004');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent2@location.test'), 'DEMO-005', 'Bureau moderne et lumineux', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ankorondrano. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'BUREAU', 'Ankorondrano', '24 rue des Jardins', 90.0, 3, 0, 1200000.0, 2400000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-005');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent3@location.test'), 'DEMO-006', 'Appartement spacieux en résidence', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ambatobe. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'APPARTEMENT', 'Ambatobe', '27 rue des Jardins', 100.0, 4, 1, 1100000.0, 2200000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-006');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent@location.test'), 'DEMO-007', 'Petite maison avec cour privée', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Itaosy. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'MAISON', 'Itaosy', '30 rue des Jardins', 85.0, 3, 0, 550000.0, 1100000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-007');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent2@location.test'), 'DEMO-008', 'Studio pratique pour jeune actif', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Ankatso. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'STUDIO', 'Ankatso', '33 rue des Jardins', 24.0, 1, 0, 280000.0, 560000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-008');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'agent3@location.test'), 'DEMO-009', 'Villa avec grande terrasse', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Talatamaty. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'VILLA', 'Talatamaty', '36 rue des Jardins', 190.0, 5, 1, 1800000.0, 3600000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-009');

INSERT INTO biens (agent_id, reference, titre, description, type_bien, quartier, adresse, surface_m2, nb_pieces, meuble, loyer_mensuel, caution, statut, created_at, deleted_at)
SELECT (SELECT id FROM users WHERE email = 'admin@location.test'), 'DEMO-010', 'Appartement calme au dernier étage', 'Ce bien de démonstration offre un cadre agréable dans le quartier de Isoraka. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.', 'APPARTEMENT', 'Isoraka', '39 rue des Jardins', 65.0, 2, 1, 720000.0, 1440000.0, 'DISPONIBLE', '2026-12-07 17:39:22', NULL
WHERE NOT EXISTS (SELECT 1 FROM biens WHERE reference = 'DEMO-010');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-001'), 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-001') AND url_photo = 'uploads/demo/4689e994553cbb7522dd22826ea5270f.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-001'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-001') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-001'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-001') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-002'), 'uploads/demo/482624f752db9495a4f9c01f3aede25a.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-002') AND url_photo = 'uploads/demo/482624f752db9495a4f9c01f3aede25a.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-002'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-002') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-002'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-002') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-003'), 'uploads/demo/b97e9b41c014534399df3957a1e4f389.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-003') AND url_photo = 'uploads/demo/b97e9b41c014534399df3957a1e4f389.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-003'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-003') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-003'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-003') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-004'), 'uploads/demo/7261d6db0b40712fa1197a6f8d77eff6.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-004') AND url_photo = 'uploads/demo/7261d6db0b40712fa1197a6f8d77eff6.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-004'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-004') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-004'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-004') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-005'), 'uploads/demo/84a12b117fa5374c457e7463131ea6e8.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-005') AND url_photo = 'uploads/demo/84a12b117fa5374c457e7463131ea6e8.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-005'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-005') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-005'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-005') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-006'), 'uploads/demo/c3795825e441e1d593a814b4169835a6.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-006') AND url_photo = 'uploads/demo/c3795825e441e1d593a814b4169835a6.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-006'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-006') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-006'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-006') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-007'), 'uploads/demo/723cbfd0027bfedddeca1a019d5e9c0f.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-007') AND url_photo = 'uploads/demo/723cbfd0027bfedddeca1a019d5e9c0f.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-007'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-007') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-007'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-007') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-008'), 'uploads/demo/7b8c9a3d2ad5931c72c6af1958cff20b.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-008') AND url_photo = 'uploads/demo/7b8c9a3d2ad5931c72c6af1958cff20b.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-008'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-008') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-008'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-008') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-009'), 'uploads/demo/43b4d5c357c33828bb2f706fa195de30.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-009') AND url_photo = 'uploads/demo/43b4d5c357c33828bb2f706fa195de30.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-009'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-009') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-009'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-009') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-010'), 'uploads/demo/96dab8334d8a1862e7d8c892263b6e6f.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-010') AND url_photo = 'uploads/demo/96dab8334d8a1862e7d8c892263b6e6f.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-010'), 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-010') AND url_photo = 'uploads/demo/691b74a4da2e4cb9006e7ad3c17f1ffb.jpg');

INSERT INTO bien_photos (bien_id, url_photo, est_principale)
SELECT (SELECT id FROM biens WHERE reference = 'DEMO-010'), 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg', 0
WHERE NOT EXISTS (SELECT 1 FROM bien_photos WHERE bien_id = (SELECT id FROM biens WHERE reference = 'DEMO-010') AND url_photo = 'uploads/demo/bf3f7ab7c8bcf3376a6054255c93b731.jpg');

WITH visit_seed(reference, client_email, jours, statut, message_client) AS (
    VALUES
        ('DEMO-001', 'client@location.test', 4, 'EN_ATTENTE', 'DEMO-VISITE-001 — Demande de visite pour un appartement avec balcon.'),
        ('DEMO-002', 'client2@location.test', 7, 'CONFIRMEE', 'DEMO-VISITE-002 — Visite confirmée pour une villa familiale.'),
        ('DEMO-003', 'client3@location.test', -7, 'EFFECTUEE', 'DEMO-VISITE-003 — Visite effectuée, le logement nous intéresse.'),
        ('DEMO-004', 'client2@location.test', -12, 'ANNULEE', 'DEMO-VISITE-004 — Demande annulée avant le rendez-vous.'),
        ('DEMO-005', 'client3@location.test', 10, 'CONFIRMEE', 'DEMO-VISITE-005 — Visite confirmée pour le bureau moderne.'),
        ('DEMO-006', 'client@location.test', -30, 'EFFECTUEE', 'DEMO-VISITE-006 — Visite terminée, dossier en préparation.')
),
visit_rows AS (
    SELECT
        b.id AS bien_id,
        u.id AS client_id,
        datetime('now', printf('%+d days', visit_seed.jours), printf('+%d hours', 9 + (b.id % 8))) AS date_visite,
        visit_seed.statut,
        visit_seed.message_client,
        CASE
            WHEN visit_seed.jours >= 0 THEN datetime('now', '-2 days')
            ELSE datetime('now', printf('%+d days', visit_seed.jours - 14))
        END AS created_at
    FROM visit_seed
    JOIN biens b ON b.reference = visit_seed.reference
    JOIN users u ON u.email = visit_seed.client_email
)
INSERT INTO visites (bien_id, client_id, date_visite, message_client, statut, created_at)
SELECT bien_id, client_id, date_visite, message_client, statut, created_at
FROM visit_rows
WHERE NOT EXISTS (
    SELECT 1 FROM visites existing WHERE existing.message_client = visit_rows.message_client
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
WHERE v.message_client LIKE 'DEMO-VISITE-%'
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
    CASE
        WHEN v.date_visite < datetime('now') THEN datetime(v.date_visite, '-1 day')
        ELSE datetime(v.created_at, '+1 hour')
    END
FROM visites v
JOIN biens b ON b.id = v.bien_id
WHERE v.message_client LIKE 'DEMO-VISITE-%'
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
WHERE v.message_client LIKE 'DEMO-VISITE-%'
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
    CASE
        WHEN v.date_visite < datetime('now') THEN datetime(v.date_visite, '-1 day')
        ELSE datetime(v.created_at, '+1 hour')
    END
FROM visites v
JOIN biens b ON b.id = v.bien_id
WHERE v.message_client LIKE 'DEMO-VISITE-%'
    AND v.statut = 'ANNULEE'
    AND NOT EXISTS (
        SELECT 1 FROM historiques_statut_visite h
        WHERE h.visite_id = v.id
            AND h.ancien_statut = 'EN_ATTENTE'
            AND h.nouveau_statut = 'ANNULEE'
    );

COMMIT;
