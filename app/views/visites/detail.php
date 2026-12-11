<a class="back-link" href="<?= e(base_url($backUrl)) ?>">
    ← Retour aux visites
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">SUIVI DE LA DEMANDE</span>
        <h1><?= e($visite->bien_titre) ?></h1>
        <p class="muted"><?= e($visite->bien_quartier) ?> · <?= e($visite->bien_reference) ?></p>
    </div>
    <span class="badge <?= e(strtolower($visite->statut)) ?>">
        <?= e(status_label($visite->statut)) ?>
    </span>
</div>

<section class="contract-context card">
    <div>
        <span class="eyebrow">CRÉNEAU</span>
        <h3><?= e(display_date($visite->date_visite, true)) ?></h3>
    </div>
    <div>
        <span class="eyebrow"><?= $isClient ? 'VOTRE AGENT' : 'CLIENT' ?></span>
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
        <span class="eyebrow">MESSAGE</span>
        <p><?= e($visite->message_client ?: 'Aucun message.') ?></p>
    </div>
</section>

<section class="card table-section">
    <div class="section-heading">
        <div>
            <h2>Historique des statuts</h2>
            <p class="muted">Les changements de statut enregistrés pour cette visite.</p>
        </div>
    </div>
    <?php if (empty($historique)): ?>
        <div class="empty-state compact">
            <p>Aucun changement de statut enregistré.</p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ancien statut</th>
                        <th>Nouveau statut</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historique as $changement): ?>
                        <tr>
                            <td class="nowrap"><?= e(display_date($changement->date_changement, true)) ?></td>
                            <td>
                                <span class="badge <?= e(strtolower($changement->ancien_statut)) ?>">
                                    <?= e(status_label($changement->ancien_statut)) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($changement->nouveau_statut)) ?>">
                                    <?= e(status_label($changement->nouveau_statut)) ?>
                                </span>
                            </td>
                            <td>
                                <?= e($changement->utilisateur_id === null
                                    ? 'Utilisateur supprimé'
                                    : trim($changement->utilisateur_prenom . ' ' . $changement->utilisateur_nom)) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
