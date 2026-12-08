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

COMMIT;
