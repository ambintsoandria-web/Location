<div class="section-heading">
    <div>
        <span class="eyebrow">
            ESPACE ADMINISTRATEUR
        </span>
        <h1>
            Les utilisateurs
        </h1>
        <p class="muted">
            Consultez et gérez les comptes de la plateforme.
        </p>
    </div>
    <a class="button" href="<?= e(base_url('/admin/users/nouveau')) ?>">
        Ajouter un utilisateur
        <span aria-hidden="true">
            ↗
        </span>
    </a>
</div>
<form class="card list-filters" action="<?= e(base_url('/admin/users')) ?>" method="get">
    <label for="user-search">
        Rechercher
        <input id="user-search" name="q" type="search" value="<?= e($recherche) ?>" placeholder="Nom ou adresse email">
    </label>
    <label for="role-filter">
        Rôle
        <select id="role-filter" name="role">
            <option value="">
                Tous les rôles
            </option>
            <?php foreach (['CLIENT' => 'Clients', 'AGENT' => 'Agents', 'ADMIN' => 'Administrateurs'] as $code => $label): ?>
                <option value="<?= e($code) ?>" <?= $roleFilter === $code ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="etat-filter">
        Statut
        <select id="etat-filter" name="etat">
            <option value="">
                Tous les statuts
            </option>
            <option value="actif" <?= $etat === 'actif' ? 'selected' : '' ?>>
                Actifs
            </option>
            <option value="inactif" <?= $etat === 'inactif' ? 'selected' : '' ?>>
                Inactifs
            </option>
        </select>
    </label>
    <label for="user-tri">
        Trier par
        <select id="user-tri" name="tri">
            <option value="recent">
                Plus récents
            </option>
            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                Nom, de A à Z
            </option>
        </select>
    </label>
    <button class="button" type="submit">
        Filtrer
    </button>
</form>
<p class="muted">
    <?= e($total) ?> <?= $total <= 1 ? 'compte trouvé' : 'comptes trouvés' ?>
</p>
<section class="card table-section">
    <?php if (!$users): ?>
        <div class="empty-state">
            <h2>
                Aucun compte pour cette recherche
            </h2>
            <p>
                Essayez un autre nom ou retirez un filtre.
            </p>
            <a class="button button-light" href="<?= e(base_url('/admin/users')) ?>">
                Voir tous les utilisateurs
            </a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            Nom
                        </th>
                        <th>
                            Email
                        </th>
                        <th>
                            Téléphone
                        </th>
                        <th>
                            Rôle
                        </th>
                        <th>
                            Créé le
                        </th>
                        <th>
                            Statut
                        </th>
                        <th>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <?php if ($user->deleted_at === null): ?>
                                    <a href="<?= e(base_url('/users/' . $user->id)) ?>">
                                        <?= e($user->prenom . ' ' . $user->nom) ?>
                                    </a>
                                <?php else: ?>
                                    <?= e($user->prenom . ' ' . $user->nom) ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= e($user->email) ?>
                            </td>
                            <td>
                                <?= e($user->telephone ?: '—') ?>
                            </td>
                            <td>
                                <?php if ((int) $user->id === (int) $_SESSION['user_id']): ?>
                                    <?= e(status_label($user->role)) ?>
                                <?php else: ?>
                                    <form class="payment-form" method="post" action="<?= e(base_url('/admin/users/' . $user->id . '/role')) ?>" data-confirm="Confirmer le changement de rôle ?">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <label class="sr-only" for="role-<?= e($user->id) ?>">Rôle de <?= e($user->prenom) ?></label>
                                        <select name="role" id="role-<?= e($user->id) ?>">
                                            <?php foreach (['CLIENT' => 'Client', 'AGENT' => 'Agent', 'ADMIN' => 'Admin'] as $code => $label): ?><option value="<?= e($code) ?>" <?= $user->role === $code ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                                        </select>
                                        <button class="button button-small button-light" type="submit">Appliquer</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= e(display_date($user->created_at)) ?>
                            </td>
                            <td>
                                <span class="badge <?= $user->deleted_at === null ? 'actif' : '' ?>">
                                    <?= $user->deleted_at === null ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <form method="post" data-confirm="Confirmer le changement de statut de ce compte ?" action="<?= e(base_url('/admin/users/' . $user->id . '/' . ($user->deleted_at === null ? 'desactiver' : 'activer'))) ?>">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <button class="button button-small" type="submit">
                                        <?= $user->deleted_at === null ? 'Désactiver' : 'Réactiver' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php if ($pages > 1): ?>
    <?php $visiblePages = pagination_pages($pageNumber, $pages); ?>
    <nav class="pagination" aria-label="Pages des utilisateurs">
        <?php if ($pageNumber > 1): ?>
            <a class="pagination-step" href="<?= e(base_url('/admin/users?' . http_build_query(['q' => $recherche, 'role' => $roleFilter, 'etat' => $etat, 'tri' => $tri, 'page' => $pageNumber - 1]))) ?>" aria-label="Page précédente">‹ Précédent</a>
        <?php endif; ?>
        <?php if ($visiblePages[0] > 1): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php foreach ($visiblePages as $number): ?>
            <a href="<?= e(base_url('/admin/users?' . http_build_query(['q' => $recherche, 'role' => $roleFilter, 'etat' => $etat, 'tri' => $tri, 'page' => $number]))) ?>" <?= $number === $pageNumber ? 'aria-current="page"' : '' ?>>
                <?= e($number) ?>
            </a>
        <?php endforeach; ?>
        <?php if ($visiblePages[count($visiblePages) - 1] < $pages): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php if ($pageNumber < $pages): ?>
            <a class="pagination-step" href="<?= e(base_url('/admin/users?' . http_build_query(['q' => $recherche, 'role' => $roleFilter, 'etat' => $etat, 'tri' => $tri, 'page' => $pageNumber + 1]))) ?>" aria-label="Page suivante">Suivant ›</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
