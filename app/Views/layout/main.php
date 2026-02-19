<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Gestion des Stagiaires') ?></title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a5f 0%, #2563eb 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.15);
        }
        .sidebar .nav-link i { margin-right: 0.5rem; }
        .sidebar-brand {
            color: #fff;
            font-size: 1.3rem;
            font-weight: 700;
            padding: 1.5rem 1rem 1rem;
            display: block;
            text-decoration: none;
        }
        .sidebar-brand i { font-size: 1.6rem; }
        .main-content { padding: 2rem; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); border-radius: 0.75rem; }
        .card-header { background: #fff; border-bottom: 1px solid #e9ecef; border-radius: 0.75rem 0.75rem 0 0 !important; font-weight: 600; }
        .stat-card { border-radius: 0.75rem; color: #fff; padding: 1.5rem; }
        .badge-niveau-avance    { background-color: #dc3545; }
        .badge-niveau-intermediaire { background-color: #fd7e14; }
        .badge-niveau-debutant  { background-color: #198754; }
        .table th { font-weight: 600; background-color: #f8f9fa; }
        .btn-action { padding: 0.25rem 0.5rem; font-size: 0.8rem; }
        @media (max-width: 767.98px) {
            .sidebar { min-height: auto; }
        }
    </style>
    <?= $extraHead ?? '' ?>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column py-3 px-2">
            <a class="sidebar-brand mb-3" href="<?= site_url('/') ?>">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Stagiaires</span>
            </a>
            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link <?= current_url() === site_url('/') ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(current_url(), '/stagiaires') !== false ? 'active' : '' ?>" href="<?= site_url('/stagiaires') ?>">
                        <i class="bi bi-people-fill"></i> Stagiaires
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/stagiaires/create') ?>">
                        <i class="bi bi-person-plus-fill"></i> Ajouter
                    </a>
                </li>
                <li class="nav-item mt-auto">
                    <a class="nav-link" href="<?= site_url('/stagiaires/export') ?>">
                        <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/stagiaires/export?format=csv') ?>">
                        <i class="bi bi-filetype-csv"></i> Export CSV
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 col-lg-10 main-content">
            <!-- Flash messages -->
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Breadcrumb -->
            <?php if (isset($breadcrumbs)): ?>
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <?php foreach ($breadcrumbs as $label => $url): ?>
                            <?php if ($url): ?>
                                <li class="breadcrumb-item"><a href="<?= esc($url) ?>"><?= esc($label) ?></a></li>
                            <?php else: ?>
                                <li class="breadcrumb-item active"><?= esc($label) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>
</div>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<?= $extraScript ?? '' ?>
</body>
</html>
