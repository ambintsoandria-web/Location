<?php if ($section === 'biens'): ?>
    <section class="card table-section" id="biens">
        <div class="section-heading">
            <div>
                <h2><?= $isAdmin ? 'Tous les biens' : 'Mes biens' ?></h2>
                <p class="muted">
                    <?= $isAdmin ? 'Biens de tous les agents, y compris les biens archivés.' : 'Chaque bien, son statut, ses prochaines opportunités.' ?>
                </p>
            </div>
            <?php if (!$isAdmin): ?>
                <a class="text-link" href="<?= e(base_url('/agent/biens/nouveau')) ?>">Ajouter un bien +</a>
            <?php endif; ?>
        </div>
        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <h3><?= $isAdmin ? 'Aucun bien enregistré' : 'Votre portefeuille commence ici' ?></h3>
                <?php if (!$isAdmin): ?>
                    <p>Publiez votre premier bien pour recevoir des demandes de visite.</p>
                    <a class="button" href="<?= e(base_url('/agent/biens/nouveau')) ?>">Ajouter mon premier bien</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Bien</th>
                            <th>Type / surface</th>
                            <th>Loyer mensuel</th>
                            <th>Statut</th>
                            <?php if ($isAdmin): ?>
                                <th>Agent responsable</th><?php endif; ?>
                            <th><?= $isAdmin ? 'Détail' : 'Actions' ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($biens as $bien): ?>
                            <tr>
                                <td>
                                    <strong><?= e($bien->titre) ?></strong>
                                    <small><?= e($bien->quartier) ?> · <?= e($bien->reference) ?></small>
                                </td>
                                <td>
                                    <?= e(status_label($bien->type_bien)) ?>
                                    <small><?= e($bien->surface_m2) ?> m² · <?= e($bien->nb_pieces) ?> pièces</small>
                                </td>
                                <td class="nowrap"><?= e(money($bien->loyer_mensuel)) ?></td>
                                <td>
                                    <span
                                        class="badge <?= e(strtolower($bien->statut)) ?>"><?= e(status_label($bien->statut)) ?></span>
                                    <?php if ($isAdmin && $bien->deleted_at !== null): ?>
                                        <small class="muted">Archivé le <?= e(display_date($bien->deleted_at)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <?php if ($isAdmin): ?>
                                    <td><?= e($bien->agent_prenom . ' ' . $bien->agent_nom) ?></td>
                                    <td>
                                        <?php if ($bien->deleted_at === null): ?>
                                            <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>">Voir ↗</a>
                                        <?php else: ?>
                                            <span class="muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <div class="row-actions">
                                            <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>">Voir ↗</a>
                                            <a class="text-link"
                                                href="<?= e(base_url('/agent/biens/' . $bien->id . '/modifier')) ?>">Modifier</a>
                                            <?php if ($bien->statut !== 'LOUE'): ?>
                                                <a class="text-link archive-link"
                                                    href="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>">Archiver</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>