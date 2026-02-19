<?php
$title       = 'Ajouter un stagiaire';
$breadcrumbs = ['Dashboard' => site_url('/'), 'Stagiaires' => site_url('/stagiaires'), 'Ajouter' => null];
$old         = $old ?? [];
?>
<?php ob_start() ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Ajouter un stagiaire</h4>
    <a href="<?= site_url('/stagiaires') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>

<?php if (isset($cv_error)): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc($cv_error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('/stagiaires') ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <!-- Nom -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control <?= isset($validation) && $validation->hasError('nom') ? 'is-invalid' : '' ?>"
                        value="<?= esc($old['nom'] ?? '') ?>" required>
                    <?php if (isset($validation) && $validation->hasError('nom')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('nom') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>"
                        value="<?= esc($old['email'] ?? '') ?>" required>
                    <?php if (isset($validation) && $validation->hasError('email')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('email') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Profil -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Profil <span class="text-danger">*</span></label>
                    <input type="text" name="profil" list="profil-list" class="form-control <?= isset($validation) && $validation->hasError('profil') ? 'is-invalid' : '' ?>"
                        value="<?= esc($old['profil'] ?? '') ?>" required>
                    <datalist id="profil-list">
                        <option value="Full-Stack Avancé">
                        <option value="Full-Stack / Data Science">
                        <option value="Développeur Mobile">
                        <option value="Développeur Web Back-End">
                        <option value="Développeur Web Front-End">
                        <option value="Data Scientist">
                        <option value="DevOps">
                    </datalist>
                    <?php if (isset($validation) && $validation->hasError('profil')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('profil') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Assigné à -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Assigné à (superviseur) <span class="text-danger">*</span></label>
                    <input type="text" name="assigne_a" class="form-control <?= isset($validation) && $validation->hasError('assigne_a') ? 'is-invalid' : '' ?>"
                        value="<?= esc($old['assigne_a'] ?? '') ?>" required>
                    <?php if (isset($validation) && $validation->hasError('assigne_a')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('assigne_a') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Niveau -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Niveau <span class="text-danger">*</span></label>
                    <select name="niveau" class="form-select <?= isset($validation) && $validation->hasError('niveau') ? 'is-invalid' : '' ?>" required>
                        <option value="">— Choisir —</option>
                        <?php foreach (['Avancé', 'Intermédiaire', 'Débutant'] as $niv): ?>
                            <option value="<?= esc($niv) ?>" <?= ($old['niveau'] ?? '') === $niv ? 'selected' : '' ?>><?= esc($niv) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($validation) && $validation->hasError('niveau')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('niveau') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Téléphone -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="tel" name="telephone" class="form-control <?= isset($validation) && $validation->hasError('telephone') ? 'is-invalid' : '' ?>"
                        value="<?= esc($old['telephone'] ?? '') ?>">
                    <?php if (isset($validation) && $validation->hasError('telephone')): ?>
                        <div class="invalid-feedback"><?= $validation->getError('telephone') ?></div>
                    <?php endif; ?>
                </div>

                <!-- CV Upload -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CV (PDF, max 5 MB)</label>
                    <input type="file" name="cv" class="form-control" accept=".pdf,application/pdf">
                    <div class="form-text">Uniquement les fichiers PDF sont acceptés.</div>
                </div>

                <!-- Technologies -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Technologies principales</label>
                    <input type="text" name="technologies_principales" class="form-control"
                        placeholder="Node.js, React, Python, Docker…"
                        value="<?= esc($old['technologies_principales'] ?? '') ?>">
                </div>

                <!-- Formation -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Formation</label>
                    <textarea name="formation" class="form-control" rows="3"
                        placeholder="Diplôme et établissement"><?= esc($old['formation'] ?? '') ?></textarea>
                </div>

                <!-- Expérience pro -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Expérience professionnelle</label>
                    <textarea name="experience_pro" class="form-control" rows="3"
                        placeholder="Stages et expériences précédentes"><?= esc($old['experience_pro'] ?? '') ?></textarea>
                </div>

                <!-- Projets notables -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Projets notables</label>
                    <textarea name="projets_notables" class="form-control" rows="3"
                        placeholder="Projets réalisés"><?= esc($old['projets_notables'] ?? '') ?></textarea>
                </div>

                <!-- Autre -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Informations complémentaires</label>
                    <textarea name="autre" class="form-control" rows="3"><?= esc($old['autre'] ?? '') ?></textarea>
                </div>

                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                    <a href="<?= site_url('/stagiaires') ?>" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $content = ob_get_clean() ?>
<?= view('layout/main', compact('title', 'breadcrumbs', 'content')) ?>
