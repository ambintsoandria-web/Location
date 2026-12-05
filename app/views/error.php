<section class="empty-state error-page">
    <span class="eyebrow">
        Location ·
        <?= e(Flight::response()->status()) ?>
    </span>
    <h1>
        <?= e($title) ?>
    </h1>
    <p>
        <?= e($message) ?>
    </p>
    <a class="button" href="<?= e(base_url(!empty($_SESSION['user_id']) ? dashboard_path() : '/biens')) ?>">
        Revenir à l’accueil
    </a>
</section>
