# Vérification email · 11 décembre 2026

Les six fonctionnalités sont implémentées. La colonne ETU reste à renseigner par le binôme.

| Fonction | Fait | Date | Réalisé par |
| --- | --- | --- | --- |
| Suivi `email_verifie` et `email_verified_at` | [x] | 11/12/2026 | À renseigner |
| Lien créé à l’inscription dans le stockage local | [x] | 11/12/2026 | À renseigner |
| Renvoi possible du lien | [x] | 11/12/2026 | À renseigner |
| Accès métier limité avant vérification | [x] | 11/12/2026 | À renseigner |
| Nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | À renseigner |
| Ancienne adresse conservée jusqu’à confirmation | [x] | 11/12/2026 | À renseigner |

## Utilisation

1. S’inscrire puis se connecter. Les rubriques protégées redirigent vers `/verification-email` tant que l’adresse n’est pas vérifiée.
2. Cette boîte locale affiche le message du compte connecté. Cliquer sur **Vérifier mon adresse email** pour valider l’adresse et débloquer l’accès.
3. Pour un compte déjà présent, ouvrir la boîte locale et cliquer sur **Générer un nouveau lien** si aucun message n’existe encore.
4. Modifier l’adresse dans le profil : elle reste dans `pending_email`. L’ancienne adresse reste utilisable pour se connecter jusqu’au clic sur le nouveau lien.

Les messages simulés sont dans `storage/mails/{id}.json`, en dehors de `public`, et exclus de Git. Il n’y a pas d’envoi réel : c’est une simulation locale pour la démonstration. Chaque compte ne peut consulter que son propre message dans l’application.

Le jeton aléatoire est stocké sous forme de hash dans `auth_tokens`. Les liens expirent après 24 heures et ne sont utilisables qu’une fois. Un renvoi invalide le lien précédent. Le changement effectif d’adresse et la consommation du jeton utilisent une transaction.

## Installation et vérification

La migration a déjà été appliquée à la base du projet avec une sauvegarde. Pour une autre base existante : `php tools/migrate-email.php`. Le schéma `database/schema.sql` comprend les nouveaux champs pour une installation vierge.

Tests dédiés : `php tests/email.php`. Ils vérifient inscription, stockage, accès limité, renvoi, CSRF, usage unique, expiration, changement d’adresse et conservation de l’ancienne avant confirmation.
