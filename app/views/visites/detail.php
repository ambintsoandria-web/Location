<a class="back-link" href="<?= e(base_url($backUrl)) ?>">
    <?= e(traduire('visit_detail.back')) ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow"><?= e(traduire('visit_detail.eyebrow')) ?></span>
        <h1><?= e($visite->bien_titre) ?></h1>
        <p class="muted"><?= e($visite->bien_quartier) ?> · <?= e($visite->bien_reference) ?></p>
    </div>
    <span class="badge <?= e(strtolower($visite->statut)) ?>">
        <?= e(status_label($visite->statut)) ?>
    </span>
</div>

<section class="contract-context card">
    <div>
        <span class="eyebrow"><?= e(traduire('visit_detail.slot')) ?></span>
        <h3><?= e(display_date($visite->date_visite, true)) ?></h3>
    </div>
    <div>
        <span class="eyebrow"><?= e(traduire($isClient ? 'visit_detail.agent' : 'visit_detail.client')) ?></span>
        <h3>
            <?= e($isClient
                ? $visite->agent_prenom . ' ' . $visite->agent_nom
                : $visite->client_prenom . ' ' . $visite->client_nom) ?>
        </h3>
        <p class="muted">
            <?= e($isClient ? $visite->agent_email : $visite->client_email) ?>
        </p>
    </div>
    <div>
        <span class="eyebrow"><?= e(traduire('visit_detail.message')) ?></span>
        <p><?= e($visite->message_client ?: traduire('visit_detail.no_message')) ?></p>
    </div>
</section>

<section class="card table-section">
    <div class="section-heading">
        <div>
            <h2><?= e(traduire('visit_detail.history')) ?></h2>
            <p class="muted"><?= e(traduire('visit_detail.history_copy')) ?></p>
        </div>
    </div>
    <?php if (empty($historique)): ?>
        <div class="empty-state compact">
            <p><?= e(traduire('visit_detail.no_history')) ?></p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th><?= e(traduire('common.date')) ?></th>
                        <th><?= e(traduire('visit_detail.old_status')) ?></th>
                        <th><?= e(traduire('visit_detail.new_status')) ?></th>
                        <th><?= e(traduire('common.user')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historique as $changement): ?>
                        <tr>
                            <td class="nowrap"><?= e(display_date($changement->date_changement, true)) ?></td>
                            <td>
                                <span class="badge <?= $changement->ancien_statut === null ? 'none' : e(strtolower($changement->ancien_statut)) ?>">
                                    <?= e($changement->ancien_statut === null ? traduire('common.none') : status_label($changement->ancien_statut)) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($changement->nouveau_statut)) ?>">
                                    <?= e(status_label($changement->nouveau_statut)) ?>
                                </span>
                            </td>
                            <td>
                                <?= e($changement->utilisateur_id === null
                                    ? traduire('visit_detail.deleted_user')
                                    : trim($changement->utilisateur_prenom . ' ' . $changement->utilisateur_nom)) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
