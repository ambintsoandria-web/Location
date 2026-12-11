<div class="section-heading">
    <div><span class="eyebrow">ADMINISTRATION</span>
        <h1>Journal des actions sensibles</h1>
        <p>Connexions échouées, suppressions et changements de rôle.</p>
    </div>
    <span class="result-count"><?= e($total) ?> action(s)</span>
</div>
<form class="card list-filters" method="get" action="<?= e(base_url('/admin/journal')) ?>">
    <label for="action">Action
        <select id="action" name="action">
            <option value="">Toutes les actions</option>
            <?php foreach ($actions as $action): ?>
                <option value="<?= e($action) ?>" <?= $actionFilter === $action ? 'selected' : '' ?>>
                    <?= e(status_label($action)) ?>
                </option><?php endforeach; ?>
        </select>
    </label>
    <label for="user_id">Utilisateur associé
        <select id="user_id" name="user_id">
            <option value="">Tous les utilisateurs</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= e($user->id) ?>" <?= $userFilter === (string) $user->id ? 'selected' : '' ?>>
                    <?= e($user->prenom . ' ' . $user->nom) ?>
                </option><?php endforeach; ?>
        </select>
    </label>
    <label for="date">Date<input id="date" name="date" type="date" value="<?= e($dateFilter) ?>"></label>
    <button class="button" type="submit">Filtrer</button>
    <a class="button button-light" href="<?= e(base_url('/admin/journal')) ?>">Réinitialiser</a>
</form>
<section class="card table-section">
    <?php if (!$logs): ?>
        <div class="empty-state">
            <h2>Aucune action pour ces filtres</h2>
            <p>Les événements apparaîtront ici au fil de l’utilisation.</p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Date et heure</th>
                        <th>Action</th>
                        <th>Utilisateur associé</th>
                        <th>Élément concerné</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="nowrap"><?= e(display_date($log->created_at, true)) ?></td>
                            <td><span class="badge"><?= e(status_label($log->action)) ?></span></td>
                            <td><?= $log->user_id ? e($log->prenom . ' ' . $log->nom) : 'Compte inconnu ou supprimé' ?></td>
                            <td><?= e($log->table_cible) ?> #<?= e($log->enregistrement_id) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Pages du journal">
        <?php if ($pageNumber > 1): ?><a
                href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $pageNumber - 1]))) ?>"
                aria-label="Page précédente">‹</a><?php endif; ?>
        <?php for ($number = max(1, $pageNumber - 2); $number <= min($pages, $pageNumber + 2); $number++): ?>
            <a href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $number]))) ?>"
                <?= $number === $pageNumber ? 'aria-current="page"' : '' ?>><?= e($number) ?></a>
        <?php endfor; ?>
        <?php if ($pageNumber < $pages): ?><a
                href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $pageNumber + 1]))) ?>"
                aria-label="Page suivante">›</a><?php endif; ?>
    </nav>
<?php endif; ?>