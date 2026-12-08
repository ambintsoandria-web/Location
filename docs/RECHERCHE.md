# Note de recherche · Location

Synthèse préparée pour le contexte immobilier, le 7 décembre 2026. Les choix décrits correspondent au code ou aux limites explicites du projet. Les paragraphes constituent une base à relire et à présenter par les deux membres du binôme.

## Choix techniques

Flight apporte le routage et les middlewares sans imposer un moteur de vues.
SQLite garde les données dans un fichier et convient à la démonstration locale ; PHP natif rend les vues faciles à parcourir.
Les contrôleurs organisent les requêtes HTTP, les modèles exécutent les accès aux données et les vues affichent des valeurs échappées.
Sources : [MDN, frameworks serveur](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Server-side/First_steps/Web_frameworks), [SQLite, SELECT](https://www.sqlite.org/lang_select.html).

## Stocker un mot de passe

Un mot de passe est stocké sous forme de hash, pas en clair ni sous une forme que l’application doit déchiffrer.
Le modèle User appelle `password_hash` pour le créer et `password_verify` pour comparer une saisie.
Le mot de passe commun aux comptes de démonstration est uniquement un choix de jeu de données.
Source : [OWASP, Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html).

## Session ou jeton

Une session conserve l’état de connexion côté serveur, avec un identifiant transmis par cookie.
Un jeton peut transporter ou représenter une autorisation et doit aussi être protégé.
Le projet utilise une session PHP, renouvelle son identifiant à la connexion et la détruit à la déconnexion.
Source : [OWASP, Session Management](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html).

## Authentification et autorisation

L’authentification établit quel compte est connecté ; l’autorisation décide ce qu’il peut faire.
Un agent connecté n’a pas le droit de modifier le bien d’un autre agent.
Le projet distingue donc vérification de session, vérification du rôle et vérification de propriété.
Source : [OWASP, Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html).

## Où vérifier les droits

Les droits sont vérifiés côté serveur sur chaque action protégée.
Le menu affiche les rubriques utiles, mais son contenu ne constitue pas une protection.
Les identifiants soumis sont reliés au compte de session avant les écritures.
Source : [OWASP, Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html).

## Route et adresse inconnue

Une route associe une méthode HTTP et une adresse à une action.
Chaque rubrique du menu possède sa propre adresse ; les écritures passent par POST.
Une adresse inconnue retourne une page compréhensible avec un statut HTTP 404.
Sources : [MDN, routage serveur](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Server-side/First_steps/Web_frameworks), [MDN, 404](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status/404).

## Pagination côté client ou serveur

Une pagination côté client suppose de charger les données avant de les répartir à l’écran.
Ici, les modèles limitent les lignes renvoyées par SQLite avec LIMIT et OFFSET.
Les compteurs et les liens de page conservent les filtres ; la taille de page est une décision du projet.
Source : [SQLite, SELECT et LIMIT](https://www.sqlite.org/lang_select.html).

## Trier et filtrer sans tout charger

Les recherches et filtres sont appliqués dans WHERE avant la limite de page.
Les valeurs sont des paramètres ; les expressions de tri viennent d’une liste autorisée dans le modèle.
L’application ne reconstruit donc pas tout le catalogue en PHP pour afficher une page.
Source : [SQLite, WHERE et ORDER BY](https://www.sqlite.org/lang_select.html).

## Données liées et problème N+1

Une requête par élément lié peut multiplier les échanges avec la base lors de l’affichage d’une liste.
Les modèles des visites, contrats, loyers et incidents récupèrent ici les informations utiles avec des jointures.
Les vues reçoivent directement des lignes plates, sans boucles de requêtes dans les contrôleurs.
Source technique : [SQLite, jointures](https://www.sqlite.org/lang_select.html).

## Identifiant inexistant

Un identifiant dans l’URL ne garantit pas l’existence d’une ressource.
Le contrôleur vérifie le résultat du modèle avant d’accéder aux propriétés.
Une fiche inexistante ou indisponible utilise un statut 404 et propose un retour vers l’application.
Source : [MDN, 404 Not Found](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status/404).

## Où valider les données

La validation du navigateur aide à corriger immédiatement une saisie.
Elle doit être complétée côté serveur, car une requête peut être envoyée sans ce navigateur.
Le serveur contrôle champs requis, types de biens, montants, dates et formats réels des images.
Source : [MDN, validation des formulaires](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation).

## Éviter le double envoi

Après une écriture réussie, une redirection 303 conduit vers une page consultée en GET.
L’actualisation de cette page n’a donc pas à rejouer le formulaire précédent.
Le bouton affiche aussi un état d’enregistrement ; les contrôles métier et transactions restent nécessaires.
Source : [MDN, 303 See Other](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status/303).

## Suppression logique ou définitive

L’archivage renseigne deleted_at et retire le bien des listes publiques.
Il conserve les références utiles aux visites et contrats ; un bail actif bloque l’archivage.
Les contraintes de clés étrangères complètent ces règles et évitent des références incohérentes.
Source : [SQLite, Foreign Keys](https://www.sqlite.org/foreignkeys.html).

## Indicateurs et graphique

Les indicateurs retenus sont le nombre de biens, les visites à confirmer, les incidents ouverts et les loyers en retard.
Un anneau montre la répartition actuelle des biens par statut ; un graphique en colonnes suit les montants encaissés par mois pour l’année choisie sur le tableau de bord.
La série mensuelle additionne uniquement les paiements marqués payés, selon leur date d’enregistrement, et affiche aussi les mois sans encaissement.
Source d’accessibilité : [W3C WAI, structure et identification des régions](https://www.w3.org/WAI/tutorials/page-structure/).

## Profil et vérification supplémentaire

Le changement de mot de passe demande le mot de passe actuel.
Les changements sensibles de compte demandent généralement une nouvelle vérification d’identité.
Le projet ne raccorde pas encore la vérification d’une nouvelle adresse email ni la récupération de compte par email.
Source : [OWASP, Authentication et réauthentification](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html).

## Messages et états

L’interface prévoit succès, erreur de saisie, liste vide et attente d’enregistrement.
Une erreur de formulaire indique comment corriger la saisie, sans afficher une requête SQL ou une trace technique.
Le texte saisi est conservé lorsque c’est possible ; un fichier doit être sélectionné à nouveau si la page est rechargée.
Sources : [MDN, formulaires](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation), [GOV.UK Design System](https://design-system.service.gov.uk/).

## Persona

Un persona synthétise les besoins et comportements d’un groupe d’utilisateurs, idéalement à partir d’observations.
Pour orienter cette interface, le persona de travail est un agent qui alterne publication de biens et suivi des visites.
Il s’agit ici d’une hypothèse de conception à valider, pas d’une enquête utilisateur déjà menée.
Source : [Nielsen Norman Group, Personas](https://www.nngroup.com/articles/persona/).

## Parcours utilisateur

Un parcours relie les étapes suivies pour atteindre un objectif et les difficultés rencontrées.
Le parcours locataire retenu va du catalogue à la visite, puis au bail et au suivi du logement.
Les messages et liens de retour accompagnent ces transitions sans obliger à retrouver une section dans une longue page.
Source : [Nielsen Norman Group, Journey Mapping](https://www.nngroup.com/articles/journey-mapping-101/).

## Organiser le menu

Le menu regroupe des objets métier stables : biens, visites, contrats, loyers et incidents.
Il reste en haut avec une rubrique courante identifiable et un menu mobile explicite.
Des régions header, nav et main ainsi qu’un lien d’évitement donnent une structure cohérente.
Source : [W3C WAI, Page Structure](https://www.w3.org/WAI/tutorials/page-structure/).

## Tri par cartes

Le tri par cartes aide à observer comment des utilisateurs regroupent et nomment les informations.
Il pourrait vérifier si les personnes attendent les loyers dans le logement ou dans une rubrique séparée.
Aucun atelier n’est revendiqué ici ; le menu actuel reste une proposition issue du flow métier.
Source : [Nielsen Norman Group, Card Sorting](https://www.nngroup.com/articles/card-sorting-definition/).

## Charte graphique

La charte rassemble couleurs, typographies, usages des photographies et règles de composition.
Le projet choisit un bleu nuit, un accent bleu et des surfaces claires, avec une typographie système et des titres éditoriaux.
Les variables CSS rendent ces choix communs aux pages, sans ajout de bibliothèque de styles.
Source d’approche : [GOV.UK, styles et composants](https://design-system.service.gov.uk/).

## Grille, espacement et hiérarchie

Les grilles organisent les cartes et champs tout en laissant les contenus se réordonner sur un écran étroit.
Les titres et espacements distinguent navigation, action principale, formulaire et données secondaires.
Les valeurs CSS sont des choix du projet à vérifier avec les contenus réels ; elles ne sont pas des seuils universels.
Source d’approche : [GOV.UK Design System](https://design-system.service.gov.uk/).

## Couleurs et contraste

Pour le texte courant, WCAG AA donne un repère de contraste de 4,5:1, avec des exceptions précisées par le standard.
Les principaux couples de couleurs ont été calculés et sont consignés dans le bilan du projet.
Les badges conservent un libellé : le sens ne dépend pas uniquement de la couleur.
Source : [W3C, contraste minimum](https://www.w3.org/WAI/WCAG20/Understanding/contrast-minimum.html).

## Zone tactile

WCAG 2.5.8 décrit une cible minimale de 24 pixels CSS, avec notamment une exception fondée sur l’espacement.
Les contrôles principaux du projet dépassent ce repère, et les liens du menu disposent de zones de padding.
Cela reste à compléter par une évaluation globale, notamment avec zoom et navigation assistée.
Source : [W3C, Target Size Minimum](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html).

## Design system

Un design system réunit des styles, composants et usages cohérents.
Ici, boutons, champs, tableaux, cartes, messages et badges utilisent des classes partagées dans un seul CSS.
Cette petite base n’est pas présentée comme une bibliothèque de composants complète.
Source : [GOV.UK Design System](https://design-system.service.gov.uk/).

## États des composants

Les composants doivent permettre de distinguer action possible, focus, erreur et enregistrement.
Le formulaire de photos ajoute un aperçu et explique les limites avant envoi.
Les transitions respectent la préférence de réduction du mouvement dans le CSS.
Source d’approche : [GOV.UK Design System](https://design-system.service.gov.uk/).

## Maquetter et tester

Les captures desktop et mobile décrivent l’interface réellement implémentée.
Une validation utile consiste à demander à une personne de trouver un bien, proposer une visite puis retrouver son statut.
Il faut observer les hésitations et noter les résultats ; les captures seules ne prouvent pas l’utilisabilité.
Source : [Nielsen Norman Group, tests utilisateurs](https://www.nngroup.com/articles/why-you-only-need-to-test-with-5-users/).

## Tester avec peu de participants

Des tests qualitatifs ciblés permettent d’identifier des difficultés de parcours sans prétendre à une mesure statistique.
Le binôme peut mener plusieurs petites itérations, corriger les blocages observés et tester à nouveau.
La taille du groupe et les résultats doivent être indiqués dans le compte rendu ; aucun test humain n’est inventé dans ce dépôt.
Source : [Nielsen Norman Group, itérations de tests](https://www.nngroup.com/articles/why-you-only-need-to-test-with-5-users/).

## Téléverser plusieurs images

Le navigateur envoie les fichiers en multipart/form-data ; le serveur les déplace dans un dossier local.
Le contrôle utilise MIME réel, dimensions et taille ; le nom fourni par l’utilisateur n’est pas utilisé comme nom de stockage.
Les extensions acceptées et les limites sont des choix de produit, expliqués dans le formulaire.
Sources : [PHP, envoi de fichiers](https://www.php.net/manual/en/features.file-upload.php), [OWASP, File Upload](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html).

## Photos de démonstration

Les photos téléchargées sont des illustrations de biens fictifs, stockées dans le dépôt et utilisées hors ligne.
Le manifeste conserve les URL de source et la licence Unsplash ; aucune attribution de photographe n’est inventée.
La licence doit être relue avant toute réutilisation différente, notamment une redistribution constituant un service concurrent.
Source : [Unsplash, licence](https://unsplash.com/license).
