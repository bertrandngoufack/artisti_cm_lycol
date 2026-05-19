<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* SUBJECTS CREATE/EDIT — Charte Bleu Royal */
.form-shell { max-width:900px; margin:0 auto 2.5rem; display:flex; flex-direction:column; gap:1.3rem; }
.form-hero { background:linear-gradient(135deg,#1a237e 0%,#3949ab 55%,#1565c0 100%); border-radius:16px; padding:1.65rem 2rem; color:#fff; position:relative; overflow:hidden; box-shadow:0 14px 36px rgba(26,35,126,.27); }
.form-hero::before { content:''; position:absolute; top:-60px; right:-50px; width:230px; height:230px; border-radius:50%; background:rgba(255,255,255,.06); }
.fh-eyebrow { font-size:.65rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.75; margin-bottom:.45rem; }
.fh-title   { font-size:1.5rem; font-weight:800; color:#fff; margin:0 0 .35rem; }
.fh-sub     { font-size:.82rem; color:rgba(255,255,255,.85); margin-bottom:1rem; line-height:1.6; }
.fh-back    { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; font-size:.78rem; font-weight:700; }
.fh-back:hover { background:rgba(255,255,255,.26); }

/* Validation errors */
.val-errors { background:#fef5f5; border:1px solid #f5c6cb; border-radius:11px; padding:1rem 1.2rem; }
.val-errors ul { margin:0; padding:0 0 0 1rem; }
.val-errors li { font-size:.82rem; color:#c0392b; line-height:1.7; }

/* Form card */
.form-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.form-card-hdr { padding:.85rem 1.3rem; border-bottom:1px solid #f0f0f0; background:linear-gradient(135deg,#f8f9ff,#f0f2ff); display:flex; align-items:center; gap:.55rem; }
.fch-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#1a237e,#3949ab); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.74rem; flex-shrink:0; }
.fch-title { font-weight:700; font-size:.88rem; color:#1a237e; }
.form-card-body { padding:1.4rem 1.5rem; }

/* Field groups */
.field-row { display:grid; grid-template-columns:repeat(2,1fr); gap:1.1rem; }
@media(max-width:650px){ .field-row{grid-template-columns:1fr;} }
.field-row-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:1.1rem; }
@media(max-width:800px){ .field-row-3{grid-template-columns:repeat(2,1fr);} }
@media(max-width:550px){ .field-row-3{grid-template-columns:1fr;} }

.field-label { display:block; font-size:.76rem; font-weight:700; color:#555; text-transform:uppercase; letter-spacing:.055em; margin-bottom:.38rem; }
.field-hint  { font-size:.71rem; color:#aaa; margin-top:.25rem; font-style:italic; }
.req { color:#e74c3c; margin-left:1px; }

.form-input { width:100%; border:1.5px solid #e0e0e0; border-radius:9px; padding:.6rem .85rem; font-size:.85rem; color:#333; background:#fff; outline:none; transition:border-color .18s, box-shadow .18s; }
.form-input:focus { border-color:#3949ab; box-shadow:0 0 0 3px rgba(57,73,171,.12); }
.form-input.is-invalid { border-color:#e74c3c; box-shadow:0 0 0 3px rgba(231,76,60,.1); }
.form-textarea { resize:vertical; min-height:90px; }

/* Coefficient visual */
.coeff-preview { display:flex; align-items:center; gap:.8rem; margin-top:.6rem; }
.coeff-bar-outer { flex:1; height:6px; background:#f0f0f0; border-radius:3px; overflow:hidden; }
.coeff-bar-inner { height:6px; background:linear-gradient(90deg,#1a237e,#3949ab); border-radius:3px; transition:width .3s; }
.coeff-badge-preview { background:#eef0ff; color:#1a237e; border-radius:7px; padding:.2rem .65rem; font-size:.8rem; font-weight:800; min-width:50px; text-align:center; }

/* Status toggle */
.status-toggle-wrap { display:flex; align-items:center; gap:1rem; padding:.8rem 1rem; background:#f8f9ff; border-radius:10px; border:1.5px solid #e8ebff; }
.toggle-switch { position:relative; display:inline-block; width:44px; height:24px; flex-shrink:0; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-slider { position:absolute; inset:0; background:#ddd; border-radius:12px; cursor:pointer; transition:.3s; }
.toggle-slider:before { content:''; position:absolute; height:18px; width:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.3s; box-shadow:0 1px 4px rgba(0,0,0,.2); }
input:checked + .toggle-slider { background:#27ae60; }
input:checked + .toggle-slider:before { transform:translateX(20px); }
.toggle-label { font-size:.83rem; font-weight:700; color:#333; }
.toggle-sub { font-size:.72rem; color:#999; }

/* Cameroon subject categories */
.cat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.6rem; }
@media(max-width:700px){ .cat-grid{grid-template-columns:repeat(2,1fr);} }
.cat-chip { border:1.5px solid #e0e3f0; border-radius:8px; padding:.4rem .65rem; font-size:.73rem; font-weight:600; color:#5b6fd8; cursor:pointer; display:flex; align-items:center; gap:.35rem; transition:all .15s; }
.cat-chip:hover { border-color:#3949ab; background:#f0f2ff; }
.cat-chip.selected { border-color:#3949ab; background:#eef0ff; color:#1a237e; }

/* Submit area */
.submit-bar { display:flex; align-items:center; gap:.8rem; flex-wrap:wrap; padding:1.1rem 1.5rem; border-top:1px solid #f0f0f0; background:#fafbff; }
.btn-save { background:linear-gradient(135deg,#1a237e,#3949ab); color:#fff; border:none; border-radius:10px; padding:.7rem 1.8rem; font-weight:700; font-size:.88rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; box-shadow:0 4px 14px rgba(57,73,171,.28); transition:opacity .18s; }
.btn-save:hover { opacity:.9; }
.btn-cancel { background:#f5f5f5; color:#666; border:1px solid #ddd; border-radius:10px; padding:.7rem 1.2rem; font-weight:700; font-size:.88rem; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; }
.btn-cancel:hover { background:#eee; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="form-shell">

    <?php if (!empty($etudes_year_fallback) && !empty($etudes_fallback_message)): ?>
    <article class="message is-warning is-light" style="border-radius:10px;">
        <div class="message-body">
            <strong>Contexte académique :</strong> <?= esc($etudes_fallback_message) ?>
        </div>
    </article>
    <?php endif; ?>

    <!-- Hero -->
    <div class="form-hero">
        <p class="fh-eyebrow"><i class="fas fa-book-open mr-1"></i>Module Études · Matières — LyCol</p>
        <h1 class="fh-title">Nouvelle Matière</h1>
        <p class="fh-sub">Ajoutez une matière au catalogue pédagogique. Définissez le coefficient, les heures hebdomadaires et la catégorie selon le programme MINESEC / MINESUP.</p>
        <div class="tags mb-3">
            <span class="tag is-light">Année: <?= esc($selected_academic_year ?? '') ?></span>
            <?php if (!empty($selected_academic_year_dates['start']) && !empty($selected_academic_year_dates['end'])): ?>
            <span class="tag is-light">Période: <?= date('d/m/Y', strtotime($selected_academic_year_dates['start'])) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end'])) ?></span>
            <?php endif; ?>
        </div>
        <div class="buttons mb-0">
            <a href="<?= base_url('admin/etudes/subjects?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button fh-back is-small">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Liste des Matières</span>
            </a>
        </div>
    </div>

    <!-- Erreurs de validation -->
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="val-errors">
        <p style="font-size:.82rem;font-weight:700;color:#c0392b;margin-bottom:.4rem;"><i class="fas fa-exclamation-triangle mr-1"></i>Erreurs de validation :</p>
        <ul><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('admin/etudes/subjects/store') ?>" id="subject-form" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">

        <!-- Identification -->
        <div class="form-card">
            <div class="form-card-hdr">
                <div class="fch-badge"><i class="fas fa-id-card"></i></div>
                <span class="fch-title">Identification de la Matière</span>
            </div>
            <div class="form-card-body">
                <div class="field-row mb-4">
                    <div>
                        <label class="field-label">Nom de la Matière <span class="req">*</span></label>
                        <input type="text" name="name" class="form-input <?= !empty($errors['name'])?'is-invalid':'' ?>"
                               placeholder="Ex : Mathématiques, Français, SVT…"
                               value="<?= esc(old('name')) ?>" required maxlength="100">
                        <div class="field-hint">Nom complet tel qu'il apparaît dans les bulletins scolaires</div>
                    </div>
                    <div>
                        <label class="field-label">Code / Abréviation <span class="req">*</span></label>
                        <input type="text" name="code" id="code-input" class="form-input <?= !empty($errors['code'])?'is-invalid':'' ?>"
                               placeholder="Ex : MATH, FR, SVT, PC…"
                               value="<?= esc(old('code')) ?>" required maxlength="20"
                               style="text-transform:uppercase;">
                        <div class="field-hint">Code unique — sera utilisé dans les rapports et exports CSV</div>
                    </div>
                </div>
                <div>
                    <label class="field-label">Description / Observations</label>
                    <textarea name="description" class="form-input form-textarea"
                              placeholder="Programme, objectifs pédagogiques, références officielles MINESEC…"><?= esc(old('description')) ?></textarea>
                    <div class="field-hint">Optionnel — visible uniquement dans le module d'administration</div>
                </div>
            </div>
        </div>

        <!-- Paramètres pédagogiques -->
        <div class="form-card">
            <div class="form-card-hdr">
                <div class="fch-badge"><i class="fas fa-balance-scale"></i></div>
                <span class="fch-title">Paramètres Pédagogiques (MINESEC / MINESUP)</span>
            </div>
            <div class="form-card-body">
                <div class="field-row-3 mb-4">
                    <div>
                        <label class="field-label">Coefficient <span class="req">*</span></label>
                        <input type="number" name="coefficient" id="coeff-input" class="form-input <?= !empty($errors['coefficient'])?'is-invalid':'' ?>"
                               placeholder="Ex : 4" value="<?= esc(old('coefficient','1')) ?>"
                               min="0.5" max="10" step="0.5" required>
                        <div class="field-hint">Coefficient OBC (0.5 – 10) selon la filière</div>
                        <div class="coeff-preview">
                            <div class="coeff-bar-outer"><div class="coeff-bar-inner" id="coeff-bar" style="width:10%"></div></div>
                            <span class="coeff-badge-preview" id="coeff-display">×1</span>
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Heures / Semaine</label>
                        <input type="number" name="hours_per_week" class="form-input"
                               placeholder="Ex : 4" value="<?= esc(old('hours_per_week')) ?>"
                               min="0.5" max="40" step="0.5">
                        <div class="field-hint">Volume horaire hebdomadaire officiel</div>
                    </div>
                    <div>
                        <label class="field-label">Catégorie</label>
                        <select name="category" class="form-input">
                            <option value="">— Sélectionner —</option>
                            <optgroup label="Sciences">
                                <option value="sciences_exactes" <?= old('category')==='sciences_exactes'?'selected':'' ?>>Sciences exactes (Maths, PC, SVT)</option>
                                <option value="sciences_humaines" <?= old('category')==='sciences_humaines'?'selected':'' ?>>Sciences humaines (Histoire, Géo)</option>
                            </optgroup>
                            <optgroup label="Lettres & Langues">
                                <option value="lettres" <?= old('category')==='lettres'?'selected':'' ?>>Lettres & Littérature</option>
                                <option value="langues" <?= old('category')==='langues'?'selected':'' ?>>Langues (Anglais, Espagnol, Allemand)</option>
                            </optgroup>
                            <optgroup label="Arts & Sport">
                                <option value="arts" <?= old('category')==='arts'?'selected':'' ?>>Arts (Musique, Arts Plastiques)</option>
                                <option value="eps" <?= old('category')==='eps'?'selected':'' ?>>Éducation Physique et Sportive</option>
                            </optgroup>
                            <optgroup label="Technologie">
                                <option value="informatique" <?= old('category')==='informatique'?'selected':'' ?>>Informatique / Technologie</option>
                                <option value="technique" <?= old('category')==='technique'?'selected':'' ?>>Enseignement Technique</option>
                            </optgroup>
                            <option value="autre">Autre</option>
                        </select>
                        <div class="field-hint">Classement selon le programme officiel</div>
                    </div>
                </div>

                <!-- Références rapides coefficients camerounais -->
                <div style="background:#f8f9ff;border:1px solid #e8ebff;border-radius:10px;padding:.85rem 1rem;">
                    <p style="font-size:.72rem;font-weight:700;color:#3949ab;margin-bottom:.55rem;"><i class="fas fa-graduation-cap mr-1"></i>Référence OBC Cameroun — Coefficients courants</p>
                    <div class="cat-grid">
                        <?php
                        $refCoeffs = [
                            ['label'=>'Mathématiques','coeff'=>4],
                            ['label'=>'Français','coeff'=>4],
                            ['label'=>'Physique-Chimie','coeff'=>3],
                            ['label'=>'SVT','coeff'=>2],
                            ['label'=>'Histoire-Géo','coeff'=>2],
                            ['label'=>'Anglais','coeff'=>2],
                            ['label'=>'Philosophie','coeff'=>2],
                            ['label'=>'EPS','coeff'=>1],
                            ['label'=>'Arts / Musique','coeff'=>1],
                        ];
                        foreach ($refCoeffs as $r):
                        ?>
                        <button type="button" class="cat-chip" onclick="fillCoeff('<?= esc($r['label']) ?>', <?= $r['coeff'] ?>)">
                            <i class="fas fa-tag" style="font-size:.6rem;"></i>
                            <?= esc($r['label']) ?> ×<?= $r['coeff'] ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statut -->
        <div class="form-card">
            <div class="form-card-hdr">
                <div class="fch-badge"><i class="fas fa-toggle-on"></i></div>
                <span class="fch-title">Statut d'Activation</span>
            </div>
            <div class="form-card-body">
                <div class="status-toggle-wrap">
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               <?= old('is_active','1') ? 'checked' : '' ?>>
                        <span class="toggle-slider"></span>
                    </label>
                    <div>
                        <div class="toggle-label" id="status-label">Matière active</div>
                        <div class="toggle-sub">Une matière inactive n'apparaît pas dans les listes d'assignation ni dans l'emploi du temps</div>
                    </div>
                </div>
            </div>
            <!-- Submit -->
            <div class="submit-bar">
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Enregistrer la Matière
                </button>
                <a href="<?= base_url('admin/etudes/subjects?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="btn-cancel">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <span style="margin-left:auto;font-size:.74rem;color:#aaa;">
                    <i class="fas fa-info-circle mr-1"></i>Les champs marqués <span style="color:#e74c3c;">*</span> sont obligatoires
                </span>
            </div>
        </div>

    </form>
</div>

<script>
// Code uppercase
document.getElementById('code-input').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

// Coefficient live preview
const coeffInput = document.getElementById('coeff-input');
const coeffBar   = document.getElementById('coeff-bar');
const coeffDisp  = document.getElementById('coeff-display');
function updateCoeff() {
    const v = parseFloat(coeffInput.value) || 0;
    const pct = Math.min(100, (v / 10) * 100);
    coeffBar.style.width = pct + '%';
    coeffDisp.textContent = '×' + v.toFixed(v % 1 === 0 ? 0 : 1);
}
coeffInput.addEventListener('input', updateCoeff);
updateCoeff();

// Quick fill from reference chips
function fillCoeff(name, coeff) {
    document.querySelectorAll('.cat-chip').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    coeffInput.value = coeff;
    updateCoeff();
}

// Status toggle label
const statusToggle = document.getElementById('is_active');
const statusLabel  = document.getElementById('status-label');
statusToggle.addEventListener('change', () => {
    statusLabel.textContent = statusToggle.checked ? 'Matière active' : 'Matière inactive';
});
</script>
<?= $this->endSection() ?>
