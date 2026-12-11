<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            ESPACE LOCATAIRE
        </span>
        <?php if ($section === 'overview'): ?>
            <h1>Bienvenue, <?= e($_SESSION['prenom'] ?? '') ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            Votre logement et vos démarches, en toute simplicité.
        </p>
    </div>
    <a class="button button-light" href="<?= e(base_url('/biens')) ?>">
        Explorer les biens ↗
    </a>
</div>
<?php if ($section === 'overview'): ?>
<div class="stats-grid client-stats">
    <div class="card stat-card">
        <span class="stat-label">
            Mes visites
        </span>
        <strong>
            <?= e(count($visites)) ?>
        </strong>
        <small>
            Vos rencontres avec les biens
        </small>
        <span class="stat-icon" aria-hidden="true">
            ◷
        </span>
    </div>
    <div class="card stat-card">
        <span class="stat-label">
            Mon contrat
        </span>
        <strong>
            <?= $active->id ? 'Actif' : 'À venir' ?>
        </strong>
        <small>
            <?= $active->id ? e($active->numero_bail) : 'Votre prochain chapitre' ?>
        </small>
        <span class="stat-icon purple" aria-hidden="true">
            ⌂
        </span>
    </div>
    <div class="card stat-card">
        <span class="stat-label">
            Loyers à régler
        </span>
        <strong class="stat-money">
            <?= e(money($totalDu)) ?>
        </strong>
        <small>
            Le total de vos échéances impayées
        </small>
        <span class="stat-icon amber" aria-hidden="true">
            ↗
        </span>
    </div>
</div>

<?php endif; ?>
<?php if (in_array($section, ['overview', 'logement'], true)): ?>
<section class="card home-contract" id="logement">
    <?php if ($active->id): ?>
        <div class="home-contract-intro">
            <span class="eyebrow">
                VOTRE CHEZ-VOUS
            </span>
            <h2>
                <?= e($activeBien->titre) ?>
            </h2>
            <p>
                <?= e($activeBien->adresse) ?>
                ·
                <?= e($activeBien->quartier) ?>
            </p>
            <span class="badge actif">
                Bail actif
            </span>
        </div>
        <div class="contract-details">
            <div>
                <span>
                    Numéro de bail
                </span>
                <strong>
                    <?= e($active->numero_bail) ?>
                </strong>
            </div>
            <div>
                <span>
                    Depuis le
                </span>
                <strong>
                    <?= e(display_date($active->date_debut)) ?>
                </strong>
            </div>
            <div>
                <span>
                    Loyer mensuel
                </span>
                <strong>
                    <?= e(money($active->loyer_fixe)) ?>
                </strong>
            </div>
            <div>
                <span>
                    Échéance mensuelle
                </span>
                <strong>
                    Le
                    <?= e($active->jour_echeance) ?>
                    du mois
                </strong>
            </div>
            <div>
                <span>
                    Caution versée
                </span>
                <strong>
                    <?= e(money($active->caution_versee)) ?>
                </strong>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <span class="eyebrow">
                UN NOUVEAU DÉPART
            </span>
            <h2>
                Votre futur chez-vous vous attend
            </h2>
            <p>
                Choisissez un bien et demandez une visite. Votre contrat apparaîtra ici une fois établi avec votre agent.
            </p>
            <a class="button" href="<?= e(base_url('/biens')) ?>">
                Découvrir les biens →
            </a>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php if (in_array($section, ['visites'], true)): ?>
<section class="card table-section" id="visites">
    <div class="section-heading">
        <div>
            <h2>
                Mes visites
            </h2>
            <p class="muted">
                Un premier regard sur votre futur logement.
            </p>
        </div>
    </div>
    <?php if (empty($visites)): ?>
        <div class="empty-state compact">
            <p>
                Aucune visite demandée. Commencez par explorer les biens disponibles.
            </p>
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
                            Date souhaitée
                        </th>
                        <th>
                            Mon message
                        </th>
                        <th>
                            Statut
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($visites as $visite): ?>
                        
                        <tr>
                            <td>
                                <a href="<?= e(base_url('/client/visites/' . $visite->id)) ?>">
                                    <strong><?= e($visite->bien_titre) ?></strong>
                                </a>
                                <small>
                                    <?= e($visite->bien_quartier) ?>
                                </small>
                            </td>
                            <td>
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
                Mes loyers
            </h2>
            <p class="muted">
                Retrouvez vos échéances et enregistrez vos règlements.
            </p>
        </div>
        <span class="result-count">
            <?= e(money($totalDu)) ?>
            à régler
        </span>
    </div>
    <?php if (empty($loyers)): ?>
        <div class="empty-state compact">
            <p>
                Vos échéances apparaîtront ici après la création de votre bail.
            </p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            Mois / logement
                        </th>
                        <th>
                            Montant
                        </th>
                        <th>
                            Échéance
                        </th>
                        <th>
                            Statut
                        </th>
                        <th>
                            Règlement
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loyers as $loyer): ?>
                        
                        <tr>
                            <td>
                                <strong>
                                    <?= e($loyer->mois_concerne) ?>
                                </strong>
                                <small>
                                    <?= e($loyer->bien_titre) ?>
                                </small>
                            </td>
                            <td class="nowrap">
                                <?= e(money($loyer->montant)) ?>
                            </td>
                            <td>
                                <?= e(display_date($loyer->date_echeance)) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($loyer->statut)) ?>">
                                    <?= e(status_label($loyer->statut)) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($loyer->statut !== 'PAYE'): ?>
                                    <form class="payment-form" method="post" action="<?= e(base_url('/client/loyers/' . $loyer->id . '/payer')) ?>">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <label class="sr-only" for="mode-<?= e($loyer->id) ?>">
                                            Mode de paiement
                                        </label>
                                        <select id="mode-<?= e($loyer->id) ?>" name="mode_paiement" required>
                                            <option value="">
                                                Mode de paiement
                                            </option>
                                            <option value="MOBILE_MONEY">
                                                Mobile money
                                            </option>
                                            <option value="VIREMENT">
                                                Virement
                                            </option>
                                            <option value="ESPECES">
                                                Espèces
                                            </option>
                                            <option value="CHEQUE">
                                                Chèque
                                            </option>
                                        </select>
                                        <button class="button button-small" type="submit">
                                            Payer
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <small>
                                        <?= e(status_label($loyer->mode_paiement)) ?>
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
<?php if (in_array($section, ['incidents'], true)): ?>
<section class="card table-section" id="incidents">
    <div class="section-heading">
        <div>
            <h2>
                Mes incidents
            </h2>
            <p class="muted">
                Un problème dans votre logement ? Gardons le contact.
            </p>
        </div>
        <?php if ($active->id): ?>
            <a class="text-link" href="#signaler">
                + Signaler un incident
            </a>
        <?php endif; ?>
    </div>
    <?php if (empty($incidents)): ?>
        <div class="empty-state compact">
            <p>
                Aucun incident signalé.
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
                            Priorité
                        </th>
                        <th>
                            Statut
                        </th>
                        <th>
                            Réponse de l’agent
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
                                    <?= e($incident->bien_titre) ?>
                                    ·
                                    <?= e(display_date($incident->created_at)) ?>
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
                            <td class="message-cell">
                                <p class="preserve-lines">
                                    <?= e($incident->commentaire_resolution ?: 'Votre signalement a été transmis à votre agent.') ?>
                                </p>
                                <?php if ($incident->resolved_at): ?>
                                    <small>
                                        Résolu le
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
<?php if ($active->id): ?>
    <?php if (in_array($section, ['incidents'], true)): ?>
<section class="card form-section" id="signaler">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    NOUS SOMMES À VOTRE ÉCOUTE
                </span>
                <h2>
                    Signaler un incident
                </h2>
                <p class="muted">
                    Votre agent recevra les détails de votre signalement.
                </p>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('/client/incidents')) ?>" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="contrat_id" value="<?= e($active->id) ?>">
            <div class="form-grid">
                <label for="incident_titre">
                    Titre
                    <input id="incident_titre" name="titre" required placeholder="Ex. : fuite sous l’évier">
                </label>
                <label for="priorite">
                    Priorité
                    <select id="priorite" name="priorite">
                        <option value="BASSE">
                            Basse
                        </option>
                        <option value="NORMALE" selected>
                            Normale
                        </option>
                        <option value="URGENTE">
                            Urgente
                        </option>
                    </select>
                </label>
                <label class="full-width" for="incident_description">
                    Description
                    <textarea id="incident_description" name="description" rows="4" required placeholder="Décrivez ce qui se passe et où se situe le problème."></textarea>
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">
                    Envoyer le signalement →
                </button>
            </div>
        </form>
    </section>
<?php endif; ?>
<?php endif; ?>
