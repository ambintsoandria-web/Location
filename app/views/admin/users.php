<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('admin.workspace')) ?>
        </span>
        <h1>
            <?= e(traduire('admin.users_title')) ?>
        </h1>
        <p class="muted">
            <?= e(traduire('admin.users_copy')) ?>
        </p>
    </div>
    <a class="button" href="<?= e(base_url('/admin/users/nouveau')) ?>">
        <?= e(traduire('admin.add_user')) ?>
        <span aria-hidden="true">
            ↗
        </span>
    </a>
</div>
<form class="card list-filters" action="<?= e(base_url('/admin/users')) ?>" method="get">
    <label for="user-search">
        <?= e(traduire('list.search')) ?>
        <input id="user-search" name="q" type="search" value="<?= e($recherche) ?>" placeholder="<?= e(traduire('admin.user_search_placeholder')) ?>">
    </label>
    <label for="role-filter">
        <?= e(traduire('admin.role')) ?>
        <select id="role-filter" name="role">
            <option value="">
                <?= e(traduire('admin.all_roles')) ?>
            </option>
            <?php foreach (['CLIENT' => 'admin.clients', 'AGENT' => 'admin.agents', 'ADMIN' => 'admin.administrators'] as $code => $label): ?>
                <option value="<?= e($code) ?>" <?= $roleFilter === $code ? 'selected' : '' ?>>
                    <?= e(traduire($label)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="etat-filter">
        <?= e(traduire('common.status')) ?>
        <select id="etat-filter" name="etat">
            <option value="">
                <?= e(traduire('admin.all_statuses')) ?>
            </option>
            <option value="actif" <?= $etat === 'actif' ? 'selected' : '' ?>>
                <?= e(traduire('admin.active')) ?>
            </option>
            <option value="inactif" <?= $etat === 'inactif' ? 'selected' : '' ?>>
                <?= e(traduire('admin.inactive')) ?>
            </option>
        </select>
    </label>
    <label for="user-tri">
        <?= e(traduire('list.sort_by')) ?>
        <select id="user-tri" name="tri">
            <option value="recent">
                <?= e(traduire('admin.newest')) ?>
            </option>
            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                <?= e(traduire('admin.name_az')) ?>
            </option>
        </select>
    </label>
    <button class="button" type="submit">
        <?= e(traduire('list.filter')) ?>
    </button>
</form>
<p class="muted">
    <?= e(traduire('admin.accounts_found', ['count' => $total])) ?>
</p>
<section class="card table-section">
    <?php if (!$users): ?>
        <div class="empty-state">
            <h2>
                <?= e(traduire('admin.no_accounts')) ?>
            </h2>
            <p>
                <?= e(traduire('admin.try_another')) ?>
            </p>
            <a class="button button-light" href="<?= e(base_url('/admin/users')) ?>">
                <?= e(traduire('admin.view_all_users')) ?>
            </a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            <?= e(traduire('admin.name')) ?>
                        </th>
                        <th>
                            <?= e(traduire('common.email')) ?>
                        </th>
                        <th>
                            <?= e(traduire('common.phone')) ?>
                        </th>
                        <th>
                            <?= e(traduire('admin.role')) ?>
                        </th>
                        <th>
                            <?= e(traduire('admin.created_at')) ?>
                        </th>
                        <th>
                            <?= e(traduire('common.status')) ?>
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
                                    <form class="payment-form" method="post" action="<?= e(base_url('/admin/users/' . $user->id . '/role')) ?>" data-confirm="<?= e(traduire('admin.role_change_confirm')) ?>">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <label class="sr-only" for="role-<?= e($user->id) ?>"><?= e(traduire('admin.role_of', ['name' => $user->prenom])) ?></label>
                                        <select name="role" id="role-<?= e($user->id) ?>">
                                            <?php foreach (['CLIENT', 'AGENT', 'ADMIN'] as $code): ?><option value="<?= e($code) ?>" <?= $user->role === $code ? 'selected' : '' ?>><?= e(status_label($code)) ?></option><?php endforeach; ?>
                                        </select>
                                        <button class="button button-small button-light" type="submit"><?= e(traduire('admin.apply')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= e(display_date($user->created_at)) ?>
                            </td>
                            <td>
                                <span class="badge <?= $user->deleted_at === null ? 'actif' : '' ?>">
                                    <?= e(traduire($user->deleted_at === null ? 'admin.active' : 'admin.inactive')) ?>
                                </span>
                            </td>
                            <td>
                                <form method="post" data-confirm="<?= e(traduire('admin.status_change_confirm')) ?>" action="<?= e(base_url('/admin/users/' . $user->id . '/' . ($user->deleted_at === null ? 'desactiver' : 'activer'))) ?>">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <button class="button button-small" type="submit">
                                        <?= e(traduire($user->deleted_at === null ? 'admin.deactivate' : 'admin.reactivate')) ?>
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
    <nav class="pagination" aria-label="<?= e(traduire('admin.user_pages')) ?>">
        <?php if ($pageNumber > 1): ?>
            <a class="pagination-step" href="<?= e(base_url('/admin/users?' . http_build_query(['q' => $recherche, 'role' => $roleFilter, 'etat' => $etat, 'tri' => $tri, 'page' => $pageNumber - 1]))) ?>"             aria-label="<?= e(traduire('list.previous_page')) ?>"><?= e(traduire('list.previous')) ?></a>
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
            <a class="pagination-step" href="<?= e(base_url('/admin/users?' . http_build_query(['q' => $recherche, 'role' => $roleFilter, 'etat' => $etat, 'tri' => $tri, 'page' => $pageNumber + 1]))) ?>"             aria-label="<?= e(traduire('list.next_page')) ?>"><?= e(traduire('list.next')) ?></a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
