<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.stu-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
.stu-hero { background:linear-gradient(135deg,#0f4c5c 0%,#1f7a8c 65%,#2a9d8f 100%); color:#fff; border-radius:18px; padding:1.8rem 2rem; box-shadow:0 16px 40px rgba(15,76,92,.28); }
.stu-hero .ey { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
.stu-hero .tt { font-size:1.6rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
.stu-hero .sb { font-size:.85rem; color:rgba(255,255,255,.9); margin:0 0 .9rem; line-height:1.6; }
.stu-hero .tag { background:rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.22); }
.stu-hero .btn-ghost { background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:8px; }
.stu-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
.stu-card-hdr { padding:.9rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.5rem; }
.stu-card-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#0f4c5c,#1f7a8c); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.78rem; }
.stu-card-title { font-size:.9rem; font-weight:700; color:#2f2f4f; }
.stu-card-body { padding:1.15rem 1.2rem; }
.field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
@media(max-width:760px){ .field-grid{grid-template-columns:1fr;} }
.field-grid-3 { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
@media(max-width:980px){ .field-grid-3{grid-template-columns:repeat(2,minmax(0,1fr));} }
@media(max-width:700px){ .field-grid-3{grid-template-columns:1fr;} }
.stu-label { display:block; font-size:.75rem; font-weight:700; color:#666; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; }
.req { color:#d7264b; }
.stu-input { width:100%; border:1.5px solid #e2e8f0; border-radius:9px; padding:.58rem .78rem; font-size:.84rem; outline:none; }
.stu-input:focus { border-color:#1f7a8c; box-shadow:0 0 0 3px rgba(31,122,140,.12); }
.alert-box { border-radius:10px; padding:.85rem 1rem; font-size:.82rem; }
.alert-danger { background:#fff2f4; border:1px solid #ffd3da; color:#a32036; }
.status-chip { display:inline-flex; align-items:center; gap:.35rem; border-radius:18px; padding:.2rem .65rem; font-size:.72rem; font-weight:700; }
.sc-active{background:#e6f9f0;color:#1a7a4a;border:1px solid #b2e8cc;}
.sc-inactive{background:#fdecea;color:#a32010;border:1px solid #f5b8b0;}
.sc-other{background:#eef2ff;color:#475467;border:1px solid #dfe4ff;}
.submit-bar { display:flex; gap:.7rem; flex-wrap:wrap; align-items:center; }
.btn-save { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); color:#fff; border:none; border-radius:9px; padding:.68rem 1.35rem; font-weight:700; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$status = old('status', $student['status'] ?? 'ACTIVE');
$statusClass = $status === 'ACTIVE' ? 'sc-active' : ($status === 'INACTIVE' ? 'sc-inactive' : 'sc-other');
?>
<div class="stu-shell">
    <section class="stu-hero">
        <p class="ey"><i class="fas fa-user-edit" style="margin-right:6px;"></i>Modification dossier élève</p>
        <h1 class="tt"><?= esc(($student['last_name'] ?? '') . ' ' . ($student['first_name'] ?? '')) ?></h1>
        <p class="sb">Matricule: <strong style="color:#ffe8a0;"><?= esc($student['matricule'] ?? '—') ?></strong> · Classe actuelle: <strong style="color:#ffe8a0;"><?= esc($student['class_name'] ?? '—') ?></strong></p>
        <div class="tags has-addons mb-0">
            <span class="tag">Statut</span>
            <span class="tag <?= $statusClass ?>" style="border:none;"><?= esc($status) ?></span>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/students/' . $student['id'] . '/view') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-eye"></i></span><span>Voir Profil</span></a>
            <a href="<?= base_url('admin/scolarite/students') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour Liste</span></a>
        </div>
    </section>

    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="alert-box alert-danger">
        <strong><i class="fas fa-exclamation-triangle mr-1"></i>Validation</strong>
        <ul style="margin:.4rem 0 0 1rem;">
            <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

        <?php if (!empty($selected_academic_year) && !empty($current_academic_year) && $selected_academic_year !== $current_academic_year): ?>
        <div class="alert-box alert-info">
            <strong><i class="fas fa-info-circle mr-1"></i>Contexte académique</strong>
            Les classes de référence pour ce dossier élève correspondent à l'année <strong><?= esc($selected_academic_year) ?></strong>.
            Le formulaire est aligné pour préserver la cohérence classe/année académique.
        </div>
        <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/students/' . $student['id'] . '/update') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="stu-card">
            <div class="stu-card-hdr"><div class="stu-card-badge"><i class="fas fa-id-card"></i></div><div class="stu-card-title">Identité</div></div>
            <div class="stu-card-body">
                <div class="field-grid">
                    <div><label class="stu-label">Matricule <span class="req">*</span></label><input class="stu-input" type="text" name="matricule" value="<?= esc(old('matricule', $student['matricule'])) ?>" required></div>
                    <div><label class="stu-label">Nationalité <span class="req">*</span></label><input class="stu-input" type="text" name="nationality" value="<?= esc(old('nationality', $student['nationality'])) ?>" required></div>
                    <div><label class="stu-label">Nom <span class="req">*</span></label><input class="stu-input" type="text" name="last_name" value="<?= esc(old('last_name', $student['last_name'])) ?>" required></div>
                    <div><label class="stu-label">Prénom <span class="req">*</span></label><input class="stu-input" type="text" name="first_name" value="<?= esc(old('first_name', $student['first_name'])) ?>" required></div>
                    <div><label class="stu-label">Date de naissance <span class="req">*</span></label><input class="stu-input" type="date" name="birth_date" value="<?= esc(old('birth_date', $student['date_of_birth'] ?? '')) ?>" required></div>
                    <div><label class="stu-label">Genre <span class="req">*</span></label>
                        <?php $g = old('gender', $student['gender']); ?>
                        <select class="stu-input" name="gender" required>
                            <option value="M" <?= $g === 'M' ? 'selected' : '' ?>>Masculin</option>
                            <option value="F" <?= $g === 'F' ? 'selected' : '' ?>>Féminin</option>
                        </select>
                    </div>
                    <div><label class="stu-label">Email élève</label><input class="stu-input" type="email" name="email" value="<?= esc(old('email', $student['email'])) ?>"></div>
                    <div><label class="stu-label">Téléphone élève</label><input class="stu-input" type="tel" name="phone" value="<?= esc(old('phone', $student['phone'] ?? '')) ?>"></div>
                </div>
                <div style="margin-top:1rem;"><label class="stu-label">Adresse</label><textarea class="stu-input" style="min-height:80px;" name="address"><?= esc(old('address', $student['address'])) ?></textarea></div>
            </div>
        </div>

        <div class="stu-card">
            <div class="stu-card-hdr"><div class="stu-card-badge"><i class="fas fa-school"></i></div><div class="stu-card-title">Scolarité et statut</div></div>
            <div class="stu-card-body">
                <div class="field-grid-3">
                    <div>
                        <label class="stu-label">Classe <span class="req">*</span></label>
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
                            <option value="<?= $classId ?>" data-year="<?= esc($classYear) ?>" <?= (string) old('current_class_id', $student['current_class_id']) === (string) $classId ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($classes ?? [])): ?>
                            <div style="font-size:.75rem;color:#a32036;margin-top:.35rem;">Aucune classe active disponible pour l'année sélectionnée.</div>
                        <?php endif; ?>
                    </div>
                    <div><label class="stu-label">Date d'admission <span class="req">*</span></label><input class="stu-input" type="date" name="admission_date" value="<?= esc(old('admission_date', $student['admission_date'])) ?>" required></div>
                    <div><label class="stu-label">Année académique <span class="req">*</span></label>
                        <select class="stu-input" name="academic_year" required>
                            <?php foreach (($available_academic_years ?? []) as $year): ?>
                            <option value="<?= esc($year) ?>" <?= old('academic_year', $selected_academic_year ?? $student['academic_year']) === $year ? 'selected' : '' ?>><?= esc($year) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="stu-label">Statut <span class="req">*</span></label>
                        <select class="stu-input" name="status" required>
                            <?php foreach (['ACTIVE','INACTIVE','GRADUATED','TRANSFERRED','SUSPENDED'] as $st): ?>
                            <option value="<?= $st ?>" <?= old('status', $student['status']) === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="stu-card">
            <div class="stu-card-hdr"><div class="stu-card-badge"><i class="fas fa-user-friends"></i></div><div class="stu-card-title">Parent / tuteur</div></div>
            <div class="stu-card-body">
                <div class="field-grid">
                    <div><label class="stu-label">Nom parent <span class="req">*</span></label><input class="stu-input" type="text" name="parent_name" value="<?= esc(old('parent_name', $student['parent_name'])) ?>" required></div>
                    <div><label class="stu-label">Téléphone parent <span class="req">*</span></label><input class="stu-input" type="tel" name="parent_phone" value="<?= esc(old('parent_phone', $student['parent_phone'])) ?>" required></div>
                    <div><label class="stu-label">Email parent</label><input class="stu-input" type="email" name="parent_email" value="<?= esc(old('parent_email', $student['parent_email'])) ?>"></div>
                </div>
                <div style="margin-top:1rem;"><label class="stu-label">Informations médicales</label><textarea class="stu-input" style="min-height:80px;" name="medical_info"><?= esc(old('medical_info', $student['medical_info'])) ?></textarea></div>
                <div class="submit-bar mt-4">
                    <button type="submit" class="button btn-save"><span class="icon"><i class="fas fa-save"></i></span><span>Enregistrer les modifications</span></button>
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-light"><span class="icon"><i class="fas fa-times"></i></span><span>Annuler</span></a>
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
