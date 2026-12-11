<?php if (in_array($section, ['biens', 'visites', 'contrats', 'loyers', 'incidents'], true)): ?>
    <form class="card list-filters admin-data-filters" action="<?= e(base_url($dashboardBase . '/' . $section)) ?>" method="get">
        <label for="admin-list-search">
            <?= e(traduire('list.search')) ?>
            <input id="admin-list-search" name="q" type="search" value="<?= e($filters['q']) ?>" placeholder="<?= e(traduire($section === 'incidents' ? 'issues.search_placeholder' : 'list.search_placeholder')) ?>">
        </label>
        <label for="admin-list-status">
            <?= e(traduire('common.status')) ?>
            <select id="admin-list-status" name="statut">
                <option value=""><?= e(traduire('list.all_statuses')) ?></option>
                <?php foreach ($statusOptions as $code => $label): ?>
                    <option value="<?= e($code) ?>" <?= $filters['statut'] === $code ? 'selected' : '' ?>>
                        <?= e(traduire($label)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($section === 'visites'): ?>
            <label for="admin-list-date">
                <?= e(traduire('common.date')) ?>
                <input id="admin-list-date" name="date" type="date" value="<?= e($filters['date']) ?>">
            </label>
        <?php endif; ?>
        <?php if ($section === 'incidents'): ?>
            <label for="admin-list-date-start">
                <?= e(traduire('issues.date_from')) ?>
                <input id="admin-list-date-start" name="date_debut" type="date" value="<?= e($filters['date_debut']) ?>">
            </label>
            <label for="admin-list-date-end">
                <?= e(traduire('issues.date_to')) ?>
                <input id="admin-list-date-end" name="date_fin" type="date" value="<?= e($filters['date_fin']) ?>">
            </label>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <label for="admin-list-agent">
                <?= e(traduire('list.responsible_agent')) ?>
                <select id="admin-list-agent" name="agent_id">
                    <option value=""><?= e(traduire('list.all_agents')) ?></option>
                    <?php foreach ($filterAgents as $filterAgent): ?>
                        <option value="<?= e($filterAgent->id) ?>" <?= $filters['agent_id'] === (string) $filterAgent->id ? 'selected' : '' ?>>
                            <?= e($filterAgent->prenom . ' ' . $filterAgent->nom . ($filterAgent->deleted_at !== null ? ' ' . traduire('list.inactive') : '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($section === 'biens'): ?>
            <label for="admin-list-type">
                <?= e(traduire('list.property_type')) ?>
                <select id="admin-list-type" name="type_bien">
                    <option value=""><?= e(traduire('list.all_types')) ?></option>
                    <?php foreach ($filterTypes as $type): ?>
                        <option value="<?= e($type->code) ?>" <?= $filters['type_bien'] === $type->code ? 'selected' : '' ?>>
                            <?= e(status_label($type->code)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($isAdmin && $section === 'biens'): ?>
            <label for="admin-list-state">
                <?= e(traduire('list.archiving')) ?>
                <select id="admin-list-state" name="etat">
                    <option value=""><?= e(traduire('list.active_and_archived')) ?></option>
                    <option value="actif" <?= $filters['etat'] === 'actif' ? 'selected' : '' ?>><?= e(traduire('list.active')) ?></option>
                    <option value="archive" <?= $filters['etat'] === 'archive' ? 'selected' : '' ?>><?= e(traduire('list.archived')) ?></option>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($section === 'loyers'): ?>
            <label for="admin-list-month">
                <?= e(traduire('list.month')) ?>
                <select id="admin-list-month" name="mois">
                    <option value=""><?= e(traduire('list.all_months')) ?></option>
                    <?php foreach ($filterMonthOptions as $month): ?>
                        <option value="<?= e($month['value']) ?>" <?= $filters['mois'] === $month['value'] ? 'selected' : '' ?>>
                            <?= e(traduire($month['label'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="admin-list-year">
                <?= e(traduire('dashboard.year')) ?>
                <select id="admin-list-year" name="annee">
                    <option value=""><?= e(traduire('list.all_years')) ?></option>
                    <?php foreach ($filterYearOptions as $year): ?>
                        <option value="<?= e($year) ?>" <?= $filters['annee'] === $year ? 'selected' : '' ?>>
                            <?= e($year) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <label for="admin-list-sort">
            <?= e(traduire('list.sort_by')) ?>
            <select id="admin-list-sort" name="tri">
                <?php foreach ($sortOptions as $code => $label): ?>
                    <option value="<?= e($code) ?>" <?= $filters['tri'] === $code ? 'selected' : '' ?>>
                        <?= e(traduire($label)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="filter-actions">
            <button class="button" type="submit"><?= e(traduire('list.filter')) ?></button>
            <a class="text-link" href="<?= e(base_url($dashboardBase . '/' . $section)) ?>"><?= e(traduire('list.clear')) ?></a>
        </div>
    </form>
    <p class="muted list-summary">
        <?= e(traduire('list.result_count', ['count' => $total])) ?>
        · <?= e(traduire('list.page_of', ['page' => $pageNumber, 'pages' => $pages])) ?>
    </p>
<?php endif; ?>
