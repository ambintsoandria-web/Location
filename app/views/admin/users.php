<div class="section-heading">
    <div>
        <span class="eyebrow">
            ADMINISTRATION
        </span>
        <h1>
            Les utilisateurs
        </h1>
        <p class="muted">
            Consultez et gérez les comptes de la plateforme.
        </p>
    </div>
    <a class="button" href="<?= e(base_url('/admin/users/nouveau')) ?>">
        Ajouter un utilisateur
        <span aria-hidden="true">↗</span>
    </a>
</div>
<section class="card">
    <?php if (!$users): ?>
        <p class="muted">Aucun utilisateur.</p>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Créé le</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <?php if ($user->deleted_at === null): ?>
                                    <a href="<?= e(base_url('/users/' . $user->id)) ?>">
                                        <?= e($user->prenom . ' ' . $user->nom) ?>
                                    </a>
                                <?php else: ?>
                                    <?= e($user->prenom . ' ' . $user->nom) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= e($user->email) ?></td>
                            <td><?= e($user->telephone ?: '—') ?></td>
                            <td><?= e(status_label($user->role)) ?></td>
                            <td><?= e(display_date($user->created_at)) ?></td>
                            <td>
                                <span class="badge <?= $user->deleted_at === null ? 'actif' : '' ?>">
                                    <?= $user->deleted_at === null ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <form method="post" action="<?= e(base_url('/admin/users/' . $user->id . '/' . ($user->deleted_at === null ? 'desactiver' : 'activer'))) ?>">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <button class="button button-small" type="submit">
                                        <?= $user->deleted_at === null ? 'Désactiver' : 'Réactiver' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
