<?php if ($section === 'incidents'): ?>
    <section class="card table-section" id="incidents">
        <div class="section-heading">
            <div>
                <h2>Incidents et interventions</h2>
                <p class="muted">Gardez le lien et apportez une réponse à chaque signalement.</p>
            </div>
            <span class="result-count"><?= e($open) ?> ouvert<?= $open > 1 ? 's' : '' ?></span>
        </div>
        <?php if (empty($incidents)): ?>
            <div class="empty-state compact"><p>Aucun incident signalé. Tout va bien.</p></div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Signalement</th>
                            <th>Bien / locataire</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Résolution</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incidents as $incident): ?>
                            <tr>
                                <td class="message-cell">
                                    <strong><?= e($incident->titre) ?></strong>
                                    <p class="preserve-lines"><?= e($incident->description) ?></p>
                                    <small><?= e(display_date($incident->created_at)) ?></small>
                                </td>
                                <td>
                                    <?= e($incident->bien_titre) ?>
                                    <small><?= e($incident->client_prenom . ' ' . $incident->client_nom) ?></small>
                                </td>
                                <td><span class="badge <?= e(strtolower($incident->priorite)) ?>"><?= e(status_label($incident->priorite)) ?></span></td>
                                <td><span class="badge <?= e(strtolower($incident->statut)) ?>"><?= e(status_label($incident->statut)) ?></span></td>
                                <td class="resolution-cell">
                                    <?php if ($incident->statut !== 'RESOLU'): ?>
                                        <form method="post" action="<?= e(base_url('/agent/incidents/' . $incident->id . '/resoudre')) ?>" class="form-stack tight">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <label class="sr-only" for="resolution-<?= e($incident->id) ?>">Commentaire de résolution</label>
                                            <textarea id="resolution-<?= e($incident->id) ?>" name="commentaire_resolution" placeholder="Décrivez l’intervention…" rows="2" required></textarea>
                                            <button class="button button-small button-light" type="submit">Marquer comme résolu</button>
                                        </form>
                                    <?php else: ?>
                                        <p class="preserve-lines"><?= e($incident->commentaire_resolution) ?></p>
                                        <small><?= e(display_date($incident->resolved_at)) ?></small>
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
