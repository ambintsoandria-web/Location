# Corbeille et restauration

La page `/admin/corbeille` affiche les biens et utilisateurs dont `deleted_at` est rempli. Les actions sont réservées à un administrateur connecté et protègent les formulaires par CSRF.

Les deux types utilisent les mêmes méthodes : `restore($type, $id)` et `forceDelete($type, $id)`. Les types autorisés sont `biens` et `users`, seules tables concernées par la suppression logique. Cette liste évite de transformer un paramètre d’URL en nom de table arbitraire.

## Données liées

La restauration remet seulement `deleted_at` à `NULL` sur l’élément choisi. Elle ne restaure ni ne modifie automatiquement ses biens, visites, contrats, incidents ou paiements. Cela préserve les décisions d’archivage prises séparément sur les autres éléments. Les relations restent présentes, car la suppression logique n’avait pas effacé leurs identifiants.

Une suppression définitive est refusée si un bien possède des contrats, ou si un utilisateur possède des biens ou intervient dans des contrats. Les autres relations suivent les contraintes du schéma : les photos et visites d’un bien supprimé sont supprimées en cascade ; les anciennes traces du journal sont conservées. Les fichiers photo sur disque ne sont pas purgés automatiquement.

La restauration et la suppression définitive sont journalisées dans la même transaction que l’opération. Les éléments déjà actifs ne peuvent pas être restaurés ni supprimés par les routes de la corbeille.

## Vidage automatique

Choix proposé au binôme : **aucun vidage automatique**. Une purge irréversible pourrait faire perdre une information avant qu’un administrateur ait examiné ses liens. La suppression reste donc une action manuelle avec confirmation. Le binôme peut valider ou adapter cette décision ; aucune durée de conservation n’est inventée.

## Suivi

| Fonction | Fait | Date | Réalisé par |
| --- | --- | --- | --- |
| Écran des éléments archivés | [x] | 11/12/2026 | À renseigner |
| Restauration d’un élément | [x] | 11/12/2026 | À renseigner |
| Suppression définitive réservée à l’administrateur | [x] | 11/12/2026 | À renseigner |
| Restauration et suppression journalisées | [x] | 11/12/2026 | À renseigner |
| Règle des données liées définie | [x] | 11/12/2026 | À renseigner |
