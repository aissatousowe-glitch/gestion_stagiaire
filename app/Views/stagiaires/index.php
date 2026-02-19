<?php
$title       = 'Liste des Stagiaires';
$breadcrumbs = ['Dashboard' => site_url('/'), 'Stagiaires' => null];

$baseUrl = site_url('/stagiaires');
$queryParams = array_filter([
    'q'         => $keyword,
    'niveau'    => $niveau,
    'profil'    => $profil,
    'assigne_a' => $assigne_a,
]);

function sortUrl(string $col, string $currentSort, string $currentOrder): string {
    $newOrder = ($col === $currentSort && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    return current_url() . '?' . http_build_query(array_merge($_GET, ['sort' => $col, 'order' => $newOrder, 'page' => 1]));
}

function sortIcon(string $col, string $currentSort, string $currentOrder): string {
    if ($col !== $currentSort) return '<i class="bi bi-arrow-down-up text-muted"></i>';
    return $currentOrder === 'ASC'
        ? '<i class="bi bi-sort-alpha-down text-primary"></i>'
        : '<i class="bi bi-sort-alpha-up text-primary"></i>';
}
?>
<?php ob_start() ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill me-2 text-primary"></i>Stagiaires
        <span class="badge bg-secondary fs-6"><?= $total ?></span>
    </h4>
    <div class="d-flex gap-2">
        <a href="<?= site_url('/stagiaires/export?' . http_build_query($queryParams)) ?>" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i>Excel
        </a>
        <a href="<?= site_url('/stagiaires/export?' . http_build_query(array_merge($queryParams, ['format' => 'csv']))) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-filetype-csv me-1"></i>CSV
        </a>
        <a href="<?= site_url('/stagiaires/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus-fill me-1"></i>Ajouter
        </a>
    </div>
</div>

<!-- Search & Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" action="<?= $baseUrl ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label form-label-sm">Recherche</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Nom, profil, technologie…" value="<?= esc($keyword) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label form-label-sm">Niveau</label>
                <select name="niveau" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach (['Avancé', 'Intermédiaire', 'Débutant'] as $niv): ?>
                        <option value="<?= esc($niv) ?>" <?= $niveau === $niv ? 'selected' : '' ?>><?= esc($niv) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label form-label-sm">Profil</label>
                <select name="profil" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($profils as $p): ?>
                        <option value="<?= esc($p['profil']) ?>" <?= $profil === $p['profil'] ? 'selected' : '' ?>><?= esc($p['profil']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label form-label-sm">Superviseur</label>
                <select name="assigne_a" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($supervisors as $sv): ?>
                        <option value="<?= esc($sv['assigne_a']) ?>" <?= $assigne_a === $sv['assigne_a'] ? 'selected' : '' ?>><?= esc($sv['assigne_a']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel-fill"></i></button>
                <a href="<?= $baseUrl ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th><a href="<?= sortUrl('nom', $sort, $order) ?>" class="text-decoration-none text-dark">Nom <?= sortIcon('nom', $sort, $order) ?></a></th>
                        <th><a href="<?= sortUrl('profil', $sort, $order) ?>" class="text-decoration-none text-dark">Profil <?= sortIcon('profil', $sort, $order) ?></a></th>
                        <th><a href="<?= sortUrl('assigne_a', $sort, $order) ?>" class="text-decoration-none text-dark">Superviseur <?= sortIcon('assigne_a', $sort, $order) ?></a></th>
                        <th><a href="<?= sortUrl('niveau', $sort, $order) ?>" class="text-decoration-none text-dark">Niveau <?= sortIcon('niveau', $sort, $order) ?></a></th>
                        <th>Technologies</th>
                        <th>CV</th>
                        <th><a href="<?= sortUrl('created_at', $sort, $order) ?>" class="text-decoration-none text-dark">Ajouté <?= sortIcon('created_at', $sort, $order) ?></a></th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stagiaires)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun stagiaire trouvé
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stagiaires as $s): ?>
                            <tr>
                                <td>
                                    <a href="<?= site_url('/stagiaires/' . $s['id']) ?>" class="fw-semibold text-decoration-none text-dark">
                                        <?= esc($s['nom']) ?>
                                    </a>
                                    <div class="text-muted small"><?= esc($s['email']) ?></div>
                                </td>
                                <td><?= esc($s['profil']) ?></td>
                                <td><?= esc($s['assigne_a']) ?></td>
                                <td>
                                    <?php
                                    $niv = $s['niveau'];
                                    $color = $niv === 'Avancé' ? 'danger' : ($niv === 'Intermédiaire' ? 'warning' : 'success');
                                    ?>
                                    <span class="badge bg-<?= $color ?>"><?= esc($niv) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= esc(mb_strimwidth($s['technologies_principales'] ?? '', 0, 40, '…')) ?></small>
                                </td>
                                <td>
                                    <?php if ($s['cv_filename']): ?>
                                        <a href="<?= site_url('/stagiaires/' . $s['id'] . '/cv/view') ?>" class="btn btn-outline-danger btn-sm btn-action" target="_blank" title="Voir CV">
                                            <i class="bi bi-file-pdf-fill"></i>
                                        </a>
                                        <a href="<?= site_url('/stagiaires/' . $s['id'] . '/cv/download') ?>" class="btn btn-outline-secondary btn-sm btn-action" title="Télécharger CV">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= $s['created_at'] ? date('d/m/Y', strtotime($s['created_at'])) : '—' ?></small></td>
                                <td class="text-end">
                                    <a href="<?= site_url('/stagiaires/' . $s['id']) ?>" class="btn btn-sm btn-outline-info btn-action" title="Détails"><i class="bi bi-eye"></i></a>
                                    <a href="<?= site_url('/stagiaires/' . $s['id'] . '/edit') ?>" class="btn btn-sm btn-outline-warning btn-action" title="Modifier"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-action" title="Supprimer"
                                        onclick="confirmDelete(<?= $s['id'] ?>, '<?= esc($s['nom'], 'js') ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pages > 1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            Page <?= $page ?> / <?= $pages ?> — <?= $total ?> résultat(s)
        </small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?php for ($p = 1; $p <= $pages; $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= $baseUrl . '?' . http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer le stagiaire <strong id="deleteName"></strong> ?
                Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $baseDeleteUrl = site_url('/stagiaires/') ?>
<?php $extraScript = <<<JS
<script>
function confirmDelete(id, name) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action = '{$baseDeleteUrl}' + id + '/delete';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
JS; ?>

<?php $content = ob_get_clean() ?>
<?= view('layout/main', compact('title', 'breadcrumbs', 'content', 'extraScript')) ?>
