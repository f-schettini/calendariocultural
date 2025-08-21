<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="<?= $baseUrl ?>?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php 
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);
        
        if ($start > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= $baseUrl ?>?page=1<?= $search ? '&search=' . urlencode($search) : '' ?>">1</a></li>
            <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">...</span></li><?php endif; ?>
        <?php endif; ?>
        
        <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= $baseUrl ?>?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($end < $totalPages): ?>
            <?php if ($end < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">...</span></li><?php endif; ?>
            <li class="page-item"><a class="page-link" href="<?= $baseUrl ?>?page=<?= $totalPages ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $totalPages ?></a></li>
        <?php endif; ?>
        
        <?php if ($page < $totalPages): ?>
            <li class="page-item">
                <a class="page-link" href="<?= $baseUrl ?>?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Siguiente</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>