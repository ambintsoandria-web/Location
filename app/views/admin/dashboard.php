<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            ESPACE
            <?= ($_SESSION['role'] ?? '') === 'ADMIN' ? 'ADMINISTRATEUR' : 'AGENT' ?>
        </span>
        <?php if ($section === 'overview'): ?>
            <h1>Bonjour, <?= e($_SESSION['prenom'] ?? '') ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            Une vue claire sur vos biens et vos locations.
        </p>
    </div>
    <span class="workspace-date"><?= e(display_date(date('Y-m-d'))) ?></span>
</div>
<?php if ($section === 'overview'): ?>
    <div class="stats-grid">
        <div class="card stat-card">
            <span class="stat-label">
                Biens en
                gestion
            </span>
            <strong>
                <?= e(count($biens)) ?>
            </strong>
            <small>
                Votre portefeuille immobilier
            </small>
            <span class="stat-icon" aria-hidden="true">
                ⌂
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                Visites à
                confirmer
            </span>
            <strong>
                <?= e(count($visites)) ?>
            </strong>
            <small>
                De nouvelles rencontres
            </small>
            <span class="stat-icon amber" aria-hidden="true">
                ◷
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                Incidents
                ouverts
            </span>
            <strong>
                <?= e(count($incidents)) ?>
            </strong>
            <small>
                Votre attention est attendue
            </small>
            <span class="stat-icon purple" aria-hidden="true">
                !
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                Loyers en retard
            </span>
            <strong class="stat-money">
                <?= e(money($totalRetard)) ?>
            </strong>
            <small>
                Montant restant à régulariser
            </small>
            <span class="stat-icon red" aria-hidden="true">
                ↗
            </span>
        </div>
    </div>

<?php endif; ?>
<?php if ($section === 'overview'): ?>
    <?php require __DIR__ . '/overview.php'; ?>
<?php endif; ?>
<?php if (in_array($section, ['biens'], true)): ?>
    <section class="card table-section" id="biens">
        <div class="section-heading">
            <div>
                <h2>
                    Mes biens
                </h2>
                <p class="muted">
                    Chaque bien, son statut, ses prochaines opportunités.
                </p>
            </div>
            <a class="text-link" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                Ajouter un bien +
            </a>
        </div>
        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <h3>
                    Votre portefeuille commence ici
                </h3>
                <p>
                    Publiez votre premier bien pour recevoir des demandes de visite.
                </p>
                <a class="button" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                    Ajouter mon premier bien
                </a>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Bien
                            </th>
                            <th>
                                Type / surface
                            </th>
                            <th>
                                Loyer mensuel
                            </th>
                            <th>
                                Statut
                            </th>
                            <th>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($biens as $bien): ?>
                            <tr>
                                <td>
                                    <strong>
                                        <?= e($bien->titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($bien->quartier) ?>
                                        ·
                                        <?= e($bien->reference) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e(status_label($bien->type_bien)) ?>
                                    <small>
                                        <?= e($bien->surface_m2) ?>
                                        m² ·
                                        <?= e($bien->nb_pieces) ?>
                                        pièces
                                    </small>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($bien->loyer_mensuel)) ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($bien->statut)) ?>">
                                        <?= e(status_label($bien->statut)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>">Voir ↗</a>
                                        <a class="text-link"
                                            href="<?= e(base_url('/agent/biens/' . $bien->id . '/modifier')) ?>">Modifier</a>
                                        <?php if ($bien->statut != 'LOUE'): ?>
                                            <a class="text-link archive-link"
                                                href="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>">Archiver</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php if (in_array($section, ['visites'], true)): ?>
    <section class="card table-section" id="visites">
        <div class="section-heading">
            <div>
                <h2>
                    Demandes de visite
                </h2>
                <p class="muted">
                    Confirmez un créneau, puis préparez le bail.
                </p>
            </div>
            <span class="result-count">
                <?= e(count($visites)) ?> visite<?= count($visites) > 1 ? 's' : '' ?>
            </span>
        </div>
        <?php if (empty($visites)): ?>
            <div class="empty-state compact">
                <p>
                    Aucune demande de visite pour le moment.
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Bien / client
                            </th>
                            <th>
                                Créneau souhaité
                            </th>
                            <th>
                                Message
                            </th>
                            <th>
                                Statut
                            </th>
                            <th>
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visites as $visite): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($visite->bien_titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($visite->client_prenom . ' ' . $visite->client_nom) ?>
                                    </small>
                                    <small>
                                        <?= e($visite->client_email) ?>
                                    </small>
                                </td>
                                <td class="nowrap">
                                    <?= e(display_date($visite->date_visite, true)) ?>
                                </td>
                                <td class="message-cell">
                                    <?= e($visite->message_client ?: '—') ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($visite->statut)) ?>">
                                        <?= e(status_label($visite->statut)) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'EN_ATTENTE'): ?>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/confirmer')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit">
                                                Confirmer
                                            </button>
                                        </form>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'CONFIRMEE'): ?>
                                        <a class="button button-small button-light"
                                            href="<?= e(base_url('/agent/visites/' . $visite->id . '/contrat')) ?>">
                                            Créer le bail →
                                        </a>
                                    <?php else: ?>
                                        <span class="muted">
                                            —
                                        </span>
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
<?php if (in_array($section, ['contrats'], true)): ?>
    <section class="card table-section" id="contrats">
        <div class="section-heading">
            <div>
                <h2>
                    Contrats de location
                </h2>
                <p class="muted">
                    Les engagements qui font vivre votre portefeuille.
                </p>
            </div>
        </div>
        <?php if (empty($contrats)): ?>
            <div class="empty-state compact">
                <p>
                    Créez votre premier bail depuis une visite confirmée.
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Bail / bien
                            </th>
                            <th>
                                Locataire
                            </th>
                            <th>
                                Début
                            </th>
                            <th>
                                Loyer / échéance
                            </th>
                            <th>
                                Caution versée
                            </th>
                            <th>
                                Statut
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contrats as $contrat): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($contrat->numero_bail) ?>
                                    </strong>
                                    <small>
                                        <?= e($contrat->bien_titre) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e($contrat->client_prenom . ' ' . $contrat->client_nom) ?>
                                </td>
                                <td>
                                    <?= e(display_date($contrat->date_debut)) ?>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($contrat->loyer_fixe)) ?>
                                    <small>
                                        Le
                                        <?= e($contrat->jour_echeance) ?>
                                        de chaque mois
                                    </small>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($contrat->caution_versee)) ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($contrat->statut)) ?>">
                                        <?= e(status_label($contrat->statut)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php if (in_array($section, ['loyers'], true)): ?>
    <section class="card table-section" id="loyers">
        <div class="section-heading">
            <div>
                <h2>
                    Suivi des loyers
                </h2>
                <p class="muted">
                    Les échéances et les règlements de vos locataires.
                </p>
            </div>
            <span class="badge en_retard">
                <?= e(money($totalRetard)) ?>
                en retard
            </span>
        </div>
        <?php if (empty($loyers)): ?>
            <div class="empty-state compact">
                <p>
                    Aucune échéance à afficher.
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Bien / locataire
                            </th>
                            <th>
                                Mois
                            </th>
                            <th>
                                Montant
                            </th>
                            <th>
                                Échéance
                            </th>
                            <th>
                                Règlement
                            </th>
                            <th>
                                Statut
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loyers as $loyer): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($loyer->bien_titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($loyer->client_prenom . ' ' . $loyer->client_nom) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e($loyer->mois_concerne) ?>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($loyer->montant)) ?>
                                </td>
                                <td>
                                    <?= e(display_date($loyer->date_echeance)) ?>
                                </td>
                                <td>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <?php if ($loyer->mode_paiement): ?>
                                        <small>
                                            <?= e(status_label($loyer->mode_paiement)) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($loyer->statut)) ?>">
                                        <?= e(status_label($loyer->statut)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php if (in_array($section, ['incidents'], true)): ?>
    <section class="card table-section" id="incidents">
        <div class="section-heading">
            <div>
                <h2>
                    Incidents et interventions
                </h2>
                <p class="muted">
                    Gardez le lien et apportez une réponse à chaque signalement.
                </p>
            </div>
            <span class="result-count">
                <?= e($open) ?> ouvert<?= $open > 1 ? 's' : '' ?>
            </span>
        </div>
        <?php if (empty($incidents)): ?>
            <div class="empty-state compact">
                <p>
                    Aucun incident signalé. Tout va bien.
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Signalement
                            </th>
                            <th>
                                Bien / locataire
                            </th>
                            <th>
                                Priorité
                            </th>
                            <th>
                                Statut
                            </th>
                            <th>
                                Résolution
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incidents as $incident): ?>

                            <tr>
                                <td class="message-cell">
                                    <strong>
                                        <?= e($incident->titre) ?>
                                    </strong>
                                    <p class="preserve-lines">
                                        <?= e($incident->description) ?>
                                    </p>
                                    <small>
                                        <?= e(display_date($incident->created_at)) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e($incident->bien_titre) ?>
                                    <small>
                                        <?= e($incident->client_prenom . ' ' . $incident->client_nom) ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($incident->priorite)) ?>">
                                        <?= e(status_label($incident->priorite)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($incident->statut)) ?>">
                                        <?= e(status_label($incident->statut)) ?>
                                    </span>
                                </td>
                                <td class="resolution-cell">
                                    <?php if ($incident->statut !== 'RESOLU'): ?>
                                        <form method="post"
                                            action="<?= e(base_url('/agent/incidents/' . $incident->id . '/resoudre')) ?>"
                                            class="form-stack tight">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <label class="sr-only" for="resolution-<?= e($incident->id) ?>">
                                                Commentaire de
                                                résolution
                                            </label>
                                            <textarea id="resolution-<?= e($incident->id) ?>" name="commentaire_resolution"
                                                placeholder="Décrivez l’intervention…" rows="2" required></textarea>
                                            <button class="button button-small button-light" type="submit">
                                                Marquer comme résolu
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <p class="preserve-lines">
                                            <?= e($incident->commentaire_resolution) ?>
                                        </p>
                                        <small>
                                            <?= e(display_date($incident->resolved_at)) ?>
                                        </small>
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