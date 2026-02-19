<?php
$title       = 'Détails : ' . esc($stagiaire['nom']);
$breadcrumbs = [
    'Dashboard'  => site_url('/'),
    'Stagiaires' => site_url('/stagiaires'),
    esc($stagiaire['nom']) => null,
];
$niv   = $stagiaire['niveau'];
$color = $niv === 'Avancé' ? 'danger' : ($niv === 'Intermédiaire' ? 'warning' : 'success');
?>
<?php ob_start() ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-person-badge-fill me-2 text-primary"></i><?= esc($stagiaire['nom']) ?></h4>
    <div class="d-flex gap-2">
        <a href="<?= site_url('/stagiaires/' . $stagiaire['id'] . '/edit') ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <button type="button" class="btn btn-danger btn-sm"
            onclick="confirmDelete(<?= $stagiaire['id'] ?>, '<?= esc($stagiaire['nom'], 'js') ?>')">
            <i class="bi bi-trash me-1"></i>Supprimer
        </button>
        <a href="<?= site_url('/stagiaires') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
</div>

<div class="row g-3">
    <!-- Main info -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Informations générales</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="text-muted small">Nom complet</label>
                        <div class="fw-semibold"><?= esc($stagiaire['nom']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">Profil</label>
                        <div><?= esc($stagiaire['profil']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">Assigné à</label>
                        <div><i class="bi bi-person-circle me-1 text-muted"></i><?= esc($stagiaire['assigne_a']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">Niveau</label>
                        <div><span class="badge bg-<?= $color ?>"><?= esc($stagiaire['niveau']) ?></span></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">Email</label>
                        <div><a href="mailto:<?= esc($stagiaire['email']) ?>"><?= esc($stagiaire['email']) ?></a></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">Téléphone</label>
                        <div><?= $stagiaire['telephone'] ? esc($stagiaire['telephone']) : '<span class="text-muted">—</span>' ?></div>
                    </div>
                    <?php if ($stagiaire['technologies_principales']): ?>
                    <div class="col-12">
                        <label class="text-muted small">Technologies principales</label>
                        <div>
                            <?php foreach (explode(',', $stagiaire['technologies_principales']) as $tech): ?>
                                <span class="badge bg-light text-dark border me-1 mb-1"><?= esc(trim($tech)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($stagiaire['formation']): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-book-fill me-2 text-success"></i>Formation</div>
            <div class="card-body"><?= nl2br(esc($stagiaire['formation'])) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($stagiaire['experience_pro']): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-briefcase-fill me-2 text-warning"></i>Expérience professionnelle</div>
            <div class="card-body"><?= nl2br(esc($stagiaire['experience_pro'])) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($stagiaire['projets_notables']): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-lightning-fill me-2 text-info"></i>Projets notables</div>
            <div class="card-body"><?= nl2br(esc($stagiaire['projets_notables'])) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($stagiaire['autre']): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-chat-dots-fill me-2 text-secondary"></i>Informations complémentaires</div>
            <div class="card-body"><?= nl2br(esc($stagiaire['autre'])) ?></div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right column: CV & Dates -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-file-pdf-fill me-2 text-danger"></i>Curriculum Vitae</div>
            <div class="card-body text-center">
                <?php if ($stagiaire['cv_filename']): ?>
                    <i class="bi bi-file-pdf-fill text-danger" style="font-size:3rem"></i>
                    <div class="mt-2 mb-3 text-muted small"><?= esc($stagiaire['cv_filename']) ?></div>
                    <div class="d-grid gap-2">
                        <a href="<?= site_url('/stagiaires/' . $stagiaire['id'] . '/cv/view') ?>" class="btn btn-outline-danger" target="_blank">
                            <i class="bi bi-eye me-1"></i>Visualiser
                        </a>
                        <a href="<?= site_url('/stagiaires/' . $stagiaire['id'] . '/cv/download') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-download me-1"></i>Télécharger
                        </a>
                    </div>
                <?php else: ?>
                    <i class="bi bi-file-earmark-x text-muted" style="font-size:3rem"></i>
                    <p class="text-muted mt-2">Aucun CV uploadé</p>
                    <a href="<?= site_url('/stagiaires/' . $stagiaire['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-upload me-1"></i>Ajouter un CV
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-clock-fill me-2 text-secondary"></i>Dates</div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="text-muted small">Créé le</label>
                    <div><?= $stagiaire['created_at'] ? date('d/m/Y H:i', strtotime($stagiaire['created_at'])) : '—' ?></div>
                </div>
                <div>
                    <label class="text-muted small">Modifié le</label>
                    <div><?= $stagiaire['updated_at'] ? date('d/m/Y H:i', strtotime($stagiaire['updated_at'])) : '—' ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete modal -->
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
