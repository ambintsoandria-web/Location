<?php if ($section === 'visites'): ?>
    <?php $visiteBasePath = $isAdmin ? '/admin' : '/agent'; ?>
    <section class="card table-section" id="visites">
        <div class="section-heading">
            <div>
                <h2><?= $isAdmin ? 'Toutes les visites' : 'Demandes de visite' ?></h2>
                <p class="muted">
                    <?= $isAdmin ? 'Demandes enregistrées pour les biens de tous les agents.' : 'Confirmez un créneau, puis préparez le bail.' ?>
                </p>
            </div>
            <?php if (!$isAdmin): ?>
                <span class="result-count"><?= e(count($visites)) ?> visite<?= count($visites) > 1 ? 's' : '' ?></span>
            <?php endif; ?>
        </div>
        <?php if (empty($visites)): ?>
            <div class="empty-state compact">
                <p><?= $isAdmin ? 'Aucune visite enregistrée.' : 'Aucune demande de visite pour le moment.' ?></p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Bien / client</th>
                            <th>Créneau souhaité</th>
                            <th>Message</th>
                            <th>Statut</th>
                            <th><?= $isAdmin ? 'Agent responsable' : 'Action' ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visites as $visite): ?>
                            <tr>
                                <td>
                                    <a href="<?= e(base_url($visiteBasePath . '/visites/' . $visite->id)) ?>">
                                        <strong><?= e($visite->bien_titre) ?></strong>
                                    </a>
                                    <small><?= e($visite->client_prenom . ' ' . $visite->client_nom) ?></small>
                                    <small><?= e($visite->client_email) ?></small>
                                </td>
                                <td class="nowrap"><?= e(display_date($visite->date_visite, true)) ?></td>
                                <td class="message-cell"><?= e($visite->message_client ?: '—') ?></td>
                                <td>
                                    <span
                                        class="badge <?= e(strtolower($visite->statut)) ?>"><?= e(status_label($visite->statut)) ?></span>
                                </td>
                                <td>
                                    <?php if ($isAdmin): ?>
                                        <?= e($visite->agent_prenom . ' ' . $visite->agent_nom) ?>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'EN_ATTENTE'): ?>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/confirmer')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit">Confirmer</button>
                                        </form>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/refuser')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit">Supprimer</button>
                                        </form>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'CONFIRMEE'): ?>
                                        <a class="button button-small button-light"
                                            href="<?= e(base_url('/agent/visites/' . $visite->id . '/contrat')) ?>">Créer le bail →</a>
                                    <?php else: ?>
                                        <span class="muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>