<?php if ($pages > 1 && in_array($section, ['biens', 'visites', 'contrats', 'loyers'], true)): ?>
    <?php $visiblePages = pagination_pages($pageNumber, $pages); ?>
    <nav class="pagination" aria-label="Pagination des <?= e($sectionTitle) ?>">
        <?php if ($pageNumber > 1): ?>
            <a class="pagination-step" href="<?= e(base_url($dashboardBase . '/' . $section . '?' . http_build_query(array_merge($filters, ['page' => $pageNumber - 1])))) ?>" aria-label="Page précédente">‹ Précédent</a>
        <?php endif; ?>
        <?php if ($visiblePages[0] > 1): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php foreach ($visiblePages as $number): ?>
            <a href="<?= e(base_url($dashboardBase . '/' . $section . '?' . http_build_query(array_merge($filters, ['page' => $number])))) ?>" <?= $number === $pageNumber ? 'aria-current="page"' : '' ?>>
                <?= e($number) ?>
            </a>
        <?php endforeach; ?>
        <?php if ($visiblePages[count($visiblePages) - 1] < $pages): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php if ($pageNumber < $pages): ?>
            <a class="pagination-step" href="<?= e(base_url($dashboardBase . '/' . $section . '?' . http_build_query(array_merge($filters, ['page' => $pageNumber + 1])))) ?>" aria-label="Page suivante">Suivant ›</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
