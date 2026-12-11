<div class="section-heading">
    <div>    <span class="eyebrow"><?= e(traduire('admin.workspace')) ?></span>
    <h1><?= e(traduire('admin.journal_title')) ?></h1>
    <p><?= e(traduire('admin.journal_copy')) ?></p>
    </div>
    <span class="result-count"><?= e(traduire('admin.action_count', ['count' => $total])) ?></span>
</div>
<form class="card list-filters" method="get" action="<?= e(base_url('/admin/journal')) ?>">
    <label for="action"><?= e(traduire('admin.action')) ?>
        <select id="action" name="action">
            <option value=""><?= e(traduire('admin.all_actions')) ?></option>
            <?php foreach ($actions as $action): ?>
                <option value="<?= e($action) ?>" <?= $actionFilter === $action ? 'selected' : '' ?>>
                    <?= e(status_label($action)) ?>
                </option><?php endforeach; ?>
        </select>
    </label>
    <label for="user_id"><?= e(traduire('admin.related_user')) ?>
        <select id="user_id" name="user_id">
            <option value=""><?= e(traduire('admin.all_users')) ?></option>
            <?php foreach ($users as $user): ?>
                <option value="<?= e($user->id) ?>" <?= $userFilter === (string) $user->id ? 'selected' : '' ?>>
                    <?= e($user->prenom . ' ' . $user->nom) ?>
                </option><?php endforeach; ?>
        </select>
    </label>
    <label for="date"><?= e(traduire('admin.date')) ?><input id="date" name="date" type="date" value="<?= e($dateFilter) ?>"></label>
    <button class="button" type="submit"><?= e(traduire('list.filter')) ?></button>
    <a class="button button-light" href="<?= e(base_url('/admin/journal')) ?>"><?= e(traduire('admin.reset')) ?></a>
</form>
<section class="card table-section">
    <?php if (!$logs): ?>
        <div class="empty-state">
            <h2><?= e(traduire('admin.no_actions')) ?></h2>
            <p><?= e(traduire('admin.events_appear')) ?></p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th><?= e(traduire('admin.date_time')) ?></th>
                        <th><?= e(traduire('admin.action')) ?></th>
                        <th><?= e(traduire('admin.related_user')) ?></th>
                        <th><?= e(traduire('admin.affected_item')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="nowrap"><?= e(display_date($log->created_at, true)) ?></td>
                            <td><span class="badge"><?= e(status_label($log->action)) ?></span></td>
                            <td><?= $log->user_id ? e($log->prenom . ' ' . $log->nom) : e(traduire('admin.unknown_user')) ?></td>
                            <td><?= e($log->table_cible) ?> #<?= e($log->enregistrement_id) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="<?= e(traduire('admin.journal_pages')) ?>">
        <?php if ($pageNumber > 1): ?><a
                href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $pageNumber - 1]))) ?>"
                aria-label="<?= e(traduire('list.previous_page')) ?>"><?= e(traduire('list.previous')) ?></a><?php endif; ?>
        <?php for ($number = max(1, $pageNumber - 2); $number <= min($pages, $pageNumber + 2); $number++): ?>
            <a href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $number]))) ?>"
                <?= $number === $pageNumber ? 'aria-current="page"' : '' ?>><?= e($number) ?></a>
        <?php endfor; ?>
        <?php if ($pageNumber < $pages): ?><a
                href="<?= e(base_url('/admin/journal?' . http_build_query(['action' => $actionFilter, 'user_id' => $userFilter, 'date' => $dateFilter, 'page' => $pageNumber + 1]))) ?>"
                aria-label="<?= e(traduire('list.next_page')) ?>"><?= e(traduire('list.next')) ?></a><?php endif; ?>
    </nav>
<?php endif; ?>