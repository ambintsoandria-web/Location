<?php if ($section === 'biens'): ?>
    <section class="card table-section" id="biens">
        <div class="section-heading">
            <div>
                <h2><?= e(traduire($isAdmin ? 'properties.all' : 'properties.mine')) ?></h2>
                <p class="muted">
                    <?= e(traduire($isAdmin ? 'properties.admin_copy' : 'properties.agent_copy')) ?>
                </p>
            </div>
            <?php if (!$isAdmin): ?>
                <a class="text-link" href="<?= e(base_url('/agent/biens/nouveau')) ?>"><?= e(traduire('properties.add')) ?></a>
            <?php endif; ?>
        </div>
        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <h3><?= e(traduire($isAdmin ? 'properties.none_admin' : 'properties.none_agent')) ?></h3>
                <?php if (!$isAdmin): ?>
                    <p><?= e(traduire('properties.first_copy')) ?></p>
                    <a class="button" href="<?= e(base_url('/agent/biens/nouveau')) ?>"><?= e(traduire('properties.add_first')) ?></a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><?= e(traduire('properties.property')) ?></th>
                            <th><?= e(traduire('properties.type_area')) ?></th>
                            <th><?= e(traduire('properties.monthly_rent')) ?></th>
                            <th><?= e(traduire('properties.status')) ?></th>
                            <?php if ($isAdmin): ?><th><?= e(traduire('properties.responsible_agent')) ?></th><?php endif; ?>
                            <th><?= e(traduire($isAdmin ? 'properties.detail' : 'properties.actions')) ?></th>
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
                                    <small><?= e($bien->surface_m2) ?> m² · <?= e($bien->nb_pieces) ?> <?= e(traduire('common.rooms')) ?></small>
                                </td>
                                <td class="nowrap"><?= e(money($bien->loyer_mensuel)) ?></td>
                                <td>
                                    <span class="badge <?= e(strtolower($bien->statut)) ?>"><?= e(status_label($bien->statut)) ?></span>
                                    <?php if ($isAdmin && $bien->deleted_at !== null): ?>
                                        <small class="muted"><?= e(traduire('properties.archived_on', ['date' => display_date($bien->deleted_at)])) ?></small>
                                    <?php endif; ?>
                                </td>
                                <?php if ($isAdmin): ?>
                                    <td><?= e($bien->agent_prenom . ' ' . $bien->agent_nom) ?></td>
                                    <td>
                                        <?php if ($bien->deleted_at === null): ?>
                                            <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>"><?= e(traduire('properties.view')) ?></a>
                                        <?php else: ?>
                                            <span class="muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <div class="row-actions">
                                            <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>"><?= e(traduire('properties.view')) ?></a>
                                            <a class="text-link" href="<?= e(base_url('/agent/biens/' . $bien->id . '/modifier')) ?>"><?= e(traduire('properties.edit')) ?></a>
                                            <?php if ($bien->statut !== 'LOUE'): ?>
                                                <a class="text-link archive-link" href="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>"><?= e(traduire('properties.archive')) ?></a>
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
