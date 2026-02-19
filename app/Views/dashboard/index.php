<?php
$title       = 'Dashboard';
$breadcrumbs = ['Dashboard' => null];

// Helper to get count for a given niveau
$nivCount = function(string $niv) use ($stats): int {
    foreach ($stats['by_niveau'] as $row) {
        if ($row['niveau'] === $niv) return (int) $row['count'];
    }
    return 0;
};
?>
<?php ob_start() ?>

<h4 class="mb-4 fw-bold"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h4>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#2563eb,#1e40af);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-1 fw-bold"><?= $stats['total'] ?></div>
                    <div class="opacity-75">Total Stagiaires</div>
                </div>
                <i class="bi bi-people-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#dc3545,#991b1b);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-1 fw-bold"><?= $nivCount('Avancé') ?></div>
                    <div class="opacity-75">Niveau Avancé</div>
                </div>
                <i class="bi bi-star-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#fd7e14,#c2410c);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-1 fw-bold"><?= $nivCount('Intermédiaire') ?></div>
                    <div class="opacity-75">Intermédiaires</div>
                </div>
                <i class="bi bi-bar-chart-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#198754,#14532d);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-1 fw-bold"><?= $nivCount('Débutant') ?></div>
                    <div class="opacity-75">Débutants</div>
                </div>
                <i class="bi bi-mortarboard-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- By Profil -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Répartition par Profil</div>
            <div class="card-body">
                <?php foreach ($stats['by_profil'] as $p): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-truncate me-2"><?= esc($p['profil']) ?></span>
                        <span class="badge bg-primary rounded-pill"><?= $p['count'] ?></span>
                    </div>
                    <?php $pct = $stats['total'] > 0 ? round($p['count'] / $stats['total'] * 100) : 0; ?>
                    <div class="progress mb-3" style="height:6px">
                        <div class="progress-bar" style="width:<?= $pct ?>%"></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($stats['by_profil'])): ?>
                    <p class="text-muted text-center">Aucune donnée</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- By Supervisor -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-person-badge-fill me-2 text-success"></i>Stagiaires par Superviseur</div>
            <div class="card-body">
                <?php foreach ($stats['by_supervisor'] as $s): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-truncate me-2"><i class="bi bi-person-circle me-1"></i><?= esc($s['assigne_a']) ?></span>
                        <span class="badge bg-success rounded-pill"><?= $s['count'] ?></span>
                    </div>
                    <?php $pct = $stats['total'] > 0 ? round($s['count'] / $stats['total'] * 100) : 0; ?>
                    <div class="progress mb-3" style="height:6px">
                        <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($stats['by_supervisor'])): ?>
                    <p class="text-muted text-center">Aucune donnée</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent interns -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-secondary"></i>Derniers stagiaires ajoutés</span>
        <a href="<?= site_url('/stagiaires') ?>" class="btn btn-sm btn-outline-primary">Voir tous</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Profil</th>
                        <th>Superviseur</th>
                        <th>Niveau</th>
                        <th>Date d'ajout</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucun stagiaire enregistré</td></tr>
                    <?php else: ?>
                        <?php foreach ($recent as $s): ?>
                            <tr>
                                <td><strong><?= esc($s['nom']) ?></strong></td>
                                <td><?= esc($s['profil']) ?></td>
                                <td><?= esc($s['assigne_a']) ?></td>
                                <td>
                                    <?php
                                    $niv = $s['niveau'];
                                    $color = $niv === 'Avancé' ? 'danger' : ($niv === 'Intermédiaire' ? 'warning' : 'success');
                                    ?>
                                    <span class="badge bg-<?= $color ?>"><?= esc($niv) ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
                                <td><a href="<?= site_url('/stagiaires/' . $s['id']) ?>" class="btn btn-sm btn-outline-secondary">Voir</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $content = ob_get_clean() ?>
<?= view('layout/main', compact('title', 'breadcrumbs', 'content')) ?>
