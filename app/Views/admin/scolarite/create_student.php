<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* SCOLARITE STUDENT FORM — charte teal */
.stu-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
.stu-hero {
    background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 65%, #2a9d8f 100%);
    color:#fff; border-radius:18px; padding:1.85rem 2rem; position:relative; overflow:hidden;
    box-shadow:0 16px 40px rgba(15,76,92,.28);
}
.stu-hero::before { content:''; position:absolute; top:-60px; right:-55px; width:220px; height:220px; border-radius:50%; background:rgba(255,255,255,.08); }
.stu-hero .ey { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
.stu-hero .tt { font-size:1.65rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
.stu-hero .sb { font-size:.86rem; color:rgba(255,255,255,.9); line-height:1.6; margin:0 0 1rem; max-width:46rem; }
.stu-hero .btn-ghost { background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:8px; }
.stu-hero .hero-tags { display:flex; gap:.45rem; flex-wrap:wrap; }
.stu-hero .hero-tags .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.2); font-size:.72rem; }

.stu-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
.stu-card-hdr { padding:.9rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.5rem; }
.stu-card-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#0f4c5c,#1f7a8c); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.78rem; }
.stu-card-title { font-size:.9rem; font-weight:700; color:#2f2f4f; }
.stu-card-body { padding:1.15rem 1.2rem; }

.field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
@media(max-width:760px){ .field-grid { grid-template-columns:1fr; } }
.field-grid-3 { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
@media(max-width:980px){ .field-grid-3 { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){ .field-grid-3 { grid-template-columns:1fr; } }

.stu-label { display:block; font-size:.75rem; font-weight:700; color:#666; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; }
.stu-help { font-size:.72rem; color:#9aa0a6; margin-top:.2rem; }
.req { color:#d7264b; }
.stu-input { width:100%; border:1.5px solid #e2e8f0; border-radius:9px; padding:.58rem .78rem; font-size:.84rem; outline:none; transition:border-color .18s, box-shadow .18s; }
.stu-input:focus { border-color:#1f7a8c; box-shadow:0 0 0 3px rgba(31,122,140,.12); }
.stu-textarea { min-height:86px; resize:vertical; }

.alert-box { border-radius:10px; padding:.9rem 1rem; font-size:.82rem; line-height:1.55; }
.alert-danger { background:#fff2f4; border:1px solid #ffd3da; color:#a32036; }
.alert-info { background:#eef7ff; border:1px solid #c8e5ff; color:#245d8a; }

.coeff-chip { display:inline-flex; align-items:center; gap:.35rem; border:1px solid #d6eef2; background:#f3fcfd; color:#0f4c5c; border-radius:18px; padding:.2rem .65rem; font-size:.72rem; font-weight:700; margin:.22rem .2rem 0 0; }

.submit-bar { display:flex; gap:.7rem; flex-wrap:wrap; align-items:center; }
.btn-save { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); color:#fff; border:none; border-radius:9px; padding:.68rem 1.35rem; font-weight:700; }
.btn-save:hover { opacity:.92; color:#fff; }
.btn-cancel { border-radius:9px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="stu-shell">

    <section class="stu-hero">
        <p class="ey"><i class="fas fa-user-plus" style="margin-right:6px;"></i>Scolarité · Inscriptions Élèves</p>
        <h1 class="tt">Nouvel Élève</h1>
        <p class="sb">
            Enregistrement rigoureux d'un élève selon les exigences administratives camerounaises.
            Les données parentales et la classe d'affectation sont obligatoires pour assurer le suivi pédagogique.
        </p>
        <div class="hero-tags">
            <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($current_academic_year ?? '—') ?></span>
            <span class="tag"><i class="fas fa-school mr-1"></i><?= count($classes ?? []) ?> classe(s) active(s)</span>
            <span class="tag"><i class="fas fa-user-shield mr-1"></i>Dossier administratif</span>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/students') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour Liste Élèves</span>
            </a>
        </div>
    </section>

    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="alert-box alert-danger">
        <strong><i class="fas fa-exclamation-triangle mr-1"></i>Validation</strong>
        <ul style="margin:.4rem 0 0 1rem;">
            <?php foreach ($errors as $error): ?>
            <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if (!empty($selected_academic_year) && !empty($current_academic_year) && $selected_academic_year !== $current_academic_year): ?>
    <div class="alert-box alert-info">
        <strong><i class="fas fa-info-circle mr-1"></i>Contexte académique</strong>
        Les classes disponibles sont actuellement rattachées à l'année <strong><?= esc($selected_academic_year) ?></strong>.
        L'année du formulaire a été pré-alignée pour maintenir la cohérence d'affectation.
    </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/students/store') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="stu-card">
            <div class="stu-card-hdr">
                <div class="stu-card-badge"><i class="fas fa-id-card"></i></div>
                <div class="stu-card-title">Informations Personnelles</div>
            </div>
            <div class="stu-card-body">
                <div class="field-grid">
                    <div>
                        <label class="stu-label">Matricule <span class="req">*</span></label>
                        <input class="stu-input" type="text" name="matricule" value="<?= esc(old('matricule')) ?>" placeholder="Ex: 2026-001">
                        <div class="stu-help">Si vide, le système générera automatiquement un matricule.</div>
                    </div>
                    <div>
                        <label class="stu-label">Nationalité <span class="req">*</span></label>
                        <input class="stu-input" type="text" name="nationality" value="<?= esc(old('nationality', 'Camerounaise')) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Nom <span class="req">*</span></label>
                        <input class="stu-input" type="text" name="last_name" value="<?= esc(old('last_name')) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Prénom <span class="req">*</span></label>
                        <input class="stu-input" type="text" name="first_name" value="<?= esc(old('first_name')) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Date de naissance <span class="req">*</span></label>
                        <input class="stu-input" type="date" name="birth_date" value="<?= esc(old('birth_date')) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Genre <span class="req">*</span></label>
                        <select class="stu-input" name="gender" required>
                            <option value="">Sélectionner...</option>
                            <option value="M" <?= old('gender') === 'M' ? 'selected' : '' ?>>Masculin</option>
                            <option value="F" <?= old('gender') === 'F' ? 'selected' : '' ?>>Féminin</option>
                        </select>
                    </div>
                    <div>
                        <label class="stu-label">Email élève</label>
                        <input class="stu-input" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="eleve@lycol.cm">
                    </div>
                    <div>
                        <label class="stu-label">Téléphone élève</label>
                        <input class="stu-input" type="tel" name="phone" value="<?= esc(old('phone')) ?>" placeholder="6XXXXXXXX">
                    </div>
                </div>
                <div style="margin-top:1rem;">
                    <label class="stu-label">Adresse</label>
                    <textarea class="stu-input stu-textarea" name="address" placeholder="Quartier, ville, repères..."><?= esc(old('address')) ?></textarea>
                </div>
                <div style="margin-top:1rem;" class="alert-box alert-info">
                    <i class="fas fa-info-circle mr-1"></i>Conformité dossier: conserver les pièces d'identité et l'acte de naissance selon la procédure interne de l'établissement.
                </div>
            </div>
        </div>

        <div class="stu-card">
            <div class="stu-card-hdr">
                <div class="stu-card-badge"><i class="fas fa-school"></i></div>
                <div class="stu-card-title">Informations Scolaires</div>
            </div>
            <div class="stu-card-body">
                <div class="field-grid-3">
                    <div>
                        <label class="stu-label">Classe d'affectation <span class="req">*</span></label>
                        <select class="stu-input" name="current_class_id" required>
                            <option value="">Sélectionner une classe...</option>
                            <?php foreach (($classes ?? []) as $class): ?>
                            <?php
                                $classId = $class->id ?? $class['id'];
                                $className = $class->name ?? $class['name'] ?? 'Classe';
                                $classCode = $class->code ?? $class['code'] ?? '';
                                $classYear = $class->academic_year ?? $class['academic_year'] ?? '';
                                $label = $className;
                                if ($classCode !== '') {
                                    $label .= ' (' . $classCode . ')';
                                }
                                if ($classYear !== '') {
                                    $label .= ' - ' . $classYear;
                                }
                            ?>
                            <option value="<?= $classId ?>" data-year="<?= esc($classYear) ?>" <?= old('current_class_id') == $classId ? 'selected' : '' ?>>
                                <?= esc($label) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($classes ?? [])): ?>
                            <div class="stu-help" style="color:#a32036;">Aucune classe active disponible pour l'année sélectionnée.</div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="stu-label">Date d'admission <span class="req">*</span></label>
                        <input class="stu-input" type="date" name="enrollment_date" value="<?= esc(old('enrollment_date', date('Y-m-d'))) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Année académique <span class="req">*</span></label>
                        <select class="stu-input" name="academic_year" required>
                            <?php foreach (($available_academic_years ?? []) as $year): ?>
                            <option value="<?= esc($year) ?>" <?= old('academic_year', $selected_academic_year ?? $current_academic_year ?? '') === $year ? 'selected' : '' ?>><?= esc($year) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="stu-card">
            <div class="stu-card-hdr">
                <div class="stu-card-badge"><i class="fas fa-user-friends"></i></div>
                <div class="stu-card-title">Responsable Légal / Parent</div>
            </div>
            <div class="stu-card-body">
                <div class="field-grid">
                    <div>
                        <label class="stu-label">Nom du parent <span class="req">*</span></label>
                        <input class="stu-input" type="text" name="parent_name" value="<?= esc(old('parent_name')) ?>" required>
                    </div>
                    <div>
                        <label class="stu-label">Téléphone parent <span class="req">*</span></label>
                        <input class="stu-input" type="tel" name="parent_phone" value="<?= esc(old('parent_phone')) ?>" required placeholder="6XXXXXXXX">
                    </div>
                    <div>
                        <label class="stu-label">Email parent</label>
                        <input class="stu-input" type="email" name="parent_email" value="<?= esc(old('parent_email')) ?>" placeholder="parent@email.cm">
                    </div>
                    <div>
                        <label class="stu-label">Contact d'urgence</label>
                        <input class="stu-input" type="text" name="emergency_contact" value="<?= esc(old('emergency_contact')) ?>" placeholder="Nom + numéro">
                    </div>
                </div>
                <div style="margin-top:1rem;">
                    <label class="stu-label">Informations médicales</label>
                    <textarea class="stu-input stu-textarea" name="medical_info" placeholder="Allergies, traitement, remarques médicales..."><?= esc(old('medical_info')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="stu-card">
            <div class="stu-card-body">
                <div class="submit-bar">
                    <button type="submit" class="button btn-save">
                        <span class="icon"><i class="fas fa-save"></i></span>
                        <span>Enregistrer l'élève</span>
                    </button>
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-light btn-cancel">
                        <span class="icon"><i class="fas fa-times"></i></span>
                        <span>Annuler</span>
                    </a>
                    <span style="font-size:.75rem; color:#98a2b3; margin-left:auto;">Les champs marqués <span class="req">*</span> sont obligatoires.</span>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const matriculeInput = document.querySelector('input[name="matricule"]');
    const classSelect = document.querySelector('select[name="current_class_id"]');
    const yearSelect = document.querySelector('select[name="academic_year"]');

    if (matriculeInput) {
        matriculeInput.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    }

    if (classSelect && yearSelect) {
        classSelect.addEventListener('change', function () {
            const selected = classSelect.options[classSelect.selectedIndex];
            const classYear = selected ? (selected.getAttribute('data-year') || '') : '';

            if (classYear) {
                const option = Array.from(yearSelect.options).find(function (opt) {
                    return opt.value === classYear;
                });
                if (option) {
                    yearSelect.value = classYear;
                }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
