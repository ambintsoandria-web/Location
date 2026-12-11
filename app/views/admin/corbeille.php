<div class="section-heading">
    <div><span class="eyebrow">ADMINISTRATION</span>
        <h1>Corbeille</h1>
        <p>Restaurez un élément archivé ou confirmez sa suppression définitive.</p>
    </div>
    <span class="result-count"><?= e(count($biens) + count($users)) ?> élément(s)</span>
</div>
<div class="info-box">La restauration remet uniquement <strong>deleted_at à NULL</strong>. Les données liées restent
    dans leur état actuel. Aucun vidage automatique n’est effectué.</div>
<section class="card table-section">
    <?php if (!$biens && !$users): ?>
        <div class="empty-state">
            <h2>La corbeille est vide</h2>
            <p>Aucun bien ni utilisateur archivé.</p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Référence / ID</th>
                        <th>Type</th>
                        <th>Élément</th>
                        <th>Date d’archivage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (['biens' => $biens, 'users' => $users] as $type => $items): ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= e($type === 'biens' ? $item->reference : '#' . $item->id) ?></td>
                                <td><span class="badge"><?= $type === 'biens' ? 'Bien immobilier' : 'Utilisateur' ?></span></td>
                                <td><?= e($type === 'biens' ? $item->titre : $item->prenom . ' ' . $item->nom) ?></td>
                                <td><?= e(display_date($item->deleted_at, true)) ?></td>
                                <td>
                                    <div class="row-actions">
                                        <form method="post"
                                            action="<?= e(base_url('/admin/corbeille/' . $type . '/' . $item->id . '/restore')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit">Restaurer</button>
                                        </form>
                                        <form method="post"
                                            action="<?= e(base_url('/admin/corbeille/' . $type . '/' . $item->id . '/force-delete')) ?>"
                                            data-confirm="Suppression définitive et irréversible. Confirmer ?">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small button-danger" type="submit">Supprimer
                                                définitivement</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>