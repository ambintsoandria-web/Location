<?php if (in_array($section, ['biens', 'visites', 'contrats', 'loyers'], true)): ?>
    <form class="card list-filters admin-data-filters" action="<?= e(base_url($dashboardBase . '/' . $section)) ?>" method="get">
        <label for="admin-list-search">
            Rechercher
            <input id="admin-list-search" name="q" type="search" value="<?= e($filters['q']) ?>" placeholder="Bien, référence, client...">
        </label>
        <label for="admin-list-status">
            Statut
            <select id="admin-list-status" name="statut">
                <option value="">Tous les statuts</option>
                <?php foreach ($statusOptions as $code => $label): ?>
                    <option value="<?= e($code) ?>" <?= $filters['statut'] === $code ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($isAdmin): ?>
            <label for="admin-list-agent">
                Agent responsable
                <select id="admin-list-agent" name="agent_id">
                    <option value="">Tous les agents</option>
                    <?php foreach ($filterAgents as $filterAgent): ?>
                        <option value="<?= e($filterAgent->id) ?>" <?= $filters['agent_id'] === (string) $filterAgent->id ? 'selected' : '' ?>>
                            <?= e($filterAgent->prenom . ' ' . $filterAgent->nom . ($filterAgent->deleted_at !== null ? ' (inactif)' : '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($section === 'biens'): ?>
            <label for="admin-list-type">
                Type de bien
                <select id="admin-list-type" name="type_bien">
                    <option value="">Tous les types</option>
                    <?php foreach ($filterTypes as $type): ?>
                        <option value="<?= e($type->code) ?>" <?= $filters['type_bien'] === $type->code ? 'selected' : '' ?>>
                            <?= e($type->libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($isAdmin && $section === 'biens'): ?>
            <label for="admin-list-state">
                Archivage
                <select id="admin-list-state" name="etat">
                    <option value="">Actifs et archivés</option>
                    <option value="actif" <?= $filters['etat'] === 'actif' ? 'selected' : '' ?>>Actifs</option>
                    <option value="archive" <?= $filters['etat'] === 'archive' ? 'selected' : '' ?>>Archivés</option>
                </select>
            </label>
        <?php endif; ?>
        <?php if ($section === 'loyers'): ?>
            <label for="admin-list-month">
                Mois
                <select id="admin-list-month" name="mois">
                    <option value="">Tous les mois</option>
                    <?php foreach ($filterMonthOptions as $month): ?>
                        <option value="<?= e($month['value']) ?>" <?= $filters['mois'] === $month['value'] ? 'selected' : '' ?>>
                            <?= e($month['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="admin-list-year">
                Année
                <select id="admin-list-year" name="annee">
                    <option value="">Toutes les années</option>
                    <?php foreach ($filterYearOptions as $year): ?>
                        <option value="<?= e($year) ?>" <?= $filters['annee'] === $year ? 'selected' : '' ?>>
                            <?= e($year) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <label for="admin-list-sort">
            Trier par
            <select id="admin-list-sort" name="tri">
                <?php foreach ($sortOptions as $code => $label): ?>
                    <option value="<?= e($code) ?>" <?= $filters['tri'] === $code ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="filter-actions">
            <button class="button" type="submit">Filtrer</button>
            <a class="text-link" href="<?= e(base_url($dashboardBase . '/' . $section)) ?>">Effacer</a>
        </div>
    </form>
    <p class="muted list-summary">
        <?= e($total) ?> résultat<?= $total > 1 ? 's' : '' ?>
        · Page <?= e($pageNumber) ?> sur <?= e($pages) ?>
    </p>
<?php endif; ?>
