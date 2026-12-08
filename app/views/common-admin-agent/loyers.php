<?php
$months = array_column($filterMonthOptions ?? [], 'label', 'value');
?>
<?php if ($section === 'loyers'): ?>
    <section class="card table-section" id="loyers">
        <div class="section-heading">
            <div>
                <h2><?= $isAdmin ? 'Tous les loyers' : 'Suivi des loyers' ?></h2>
                <p class="muted">
                    <?= $isAdmin ? 'Échéances et règlements de tous les portefeuilles.' : 'Les échéances et les règlements de vos locataires.' ?>
                </p>
            </div>
            <span class="badge en_retard"><?= e(money($totalRetard)) ?> en retard</span>
        </div>
        <?php if (empty($loyers)): ?>
            <div class="empty-state compact"><p>Aucune échéance à afficher.</p></div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Bien / locataire</th>
                            <th>Mois</th>
                            <th>Montant</th>
                            <th>Échéance</th>
                            <th>Règlement</th>
                            <th>Statut</th>
                            <?php if ($isAdmin): ?><th>Agent responsable</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loyers as $loyer): ?>
                            <?php $monthNumber = substr($loyer->mois_concerne, 5, 2); ?>
                            <tr>
                                <td>
                                    <strong><?= e($loyer->bien_titre) ?></strong>
                                    <small><?= e($loyer->client_prenom . ' ' . $loyer->client_nom) ?></small>
                                </td>
                                <td><?= e(($months[$monthNumber] ?? $monthNumber) . ' ' . substr($loyer->mois_concerne, 0, 4)) ?></td>
                                <td class="nowrap"><?= e(money($loyer->montant)) ?></td>
                                <td><?= e(display_date($loyer->date_echeance)) ?></td>
                                <td>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <?php if ($loyer->mode_paiement): ?>
                                        <small><?= e(status_label($loyer->mode_paiement)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge <?= e(strtolower($loyer->statut)) ?>"><?= e(status_label($loyer->statut)) ?></span></td>
                                <?php if ($isAdmin): ?><td><?= e($loyer->agent_prenom . ' ' . $loyer->agent_nom) ?></td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
