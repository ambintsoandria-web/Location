<?php if ($section === 'contrats'): ?>
    <section class="card table-section" id="contrats">
        <div class="section-heading">
            <div>
                <h2><?= $isAdmin ? 'Tous les contrats' : 'Contrats de location' ?></h2>
                <p class="muted">
                    <?= $isAdmin ? 'Baux enregistrés sur l’ensemble des portefeuilles.' : 'Les engagements qui font vivre votre portefeuille.' ?>
                </p>
            </div>
        </div>
        <?php if (empty($contrats)): ?>
            <div class="empty-state compact">
                <p><?= $isAdmin ? 'Aucun contrat enregistré.' : 'Créez votre premier bail depuis une visite confirmée.' ?></p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Bail / bien</th>
                            <th>Locataire</th>
                            <th>Début</th>
                            <th>Loyer / échéance</th>
                            <th>Caution versée</th>
                            <th>Statut</th>
                            <?php if ($isAdmin): ?><th>Agent responsable</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contrats as $contrat): ?>
                            <tr>
                                <td>
                                    <strong><?= e($contrat->numero_bail) ?></strong>
                                    <small><?= e($contrat->bien_titre) ?></small>
                                </td>
                                <td><?= e($contrat->client_prenom . ' ' . $contrat->client_nom) ?></td>
                                <td><?= e(display_date($contrat->date_debut)) ?></td>
                                <td class="nowrap">
                                    <?= e(money($contrat->loyer_fixe)) ?>
                                    <small>Le <?= e($contrat->jour_echeance) ?> de chaque mois</small>
                                </td>
                                <td class="nowrap"><?= e(money($contrat->caution_versee)) ?></td>
                                <td><span class="badge <?= e(strtolower($contrat->statut)) ?>"><?= e(status_label($contrat->statut)) ?></span></td>
                                <?php if ($isAdmin): ?><td><?= e($contrat->agent_prenom . ' ' . $contrat->agent_nom) ?></td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
