<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.form-shell { max-width:900px; margin:0 auto 2.5rem; display:flex; flex-direction:column; gap:1.3rem; }
.form-hero { background:linear-gradient(135deg,#1a237e 0%,#3949ab 55%,#1565c0 100%); border-radius:16px; padding:1.65rem 2rem; color:#fff; position:relative; overflow:hidden; box-shadow:0 14px 36px rgba(26,35,126,.27); }
.form-hero::before { content:''; position:absolute; top:-60px; right:-50px; width:230px; height:230px; border-radius:50%; background:rgba(255,255,255,.06); }
.fh-eyebrow { font-size:.65rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.75; margin-bottom:.45rem; }
.fh-title   { font-size:1.5rem; font-weight:800; color:#fff; margin:0 0 .35rem; }
.fh-sub     { font-size:.82rem; color:rgba(255,255,255,.85); margin-bottom:1rem; line-height:1.6; }
.fh-back    { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; font-size:.78rem; font-weight:700; }
.fh-back:hover { background:rgba(255,255,255,.26); }
.fh-view    { background:#ffd166; border:none; color:#1a237e; border-radius:8px; font-size:.78rem; font-weight:700; }
.fh-view:hover { background:#ffbc2e; }
.val-errors { background:#fef5f5; border:1px solid #f5c6cb; border-radius:11px; padding:1rem 1.2rem; }
.val-errors ul { margin:0; padding:0 0 0 1rem; }
.val-errors li { font-size:.82rem; color:#c0392b; line-height:1.7; }
.form-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.form-card-hdr { padding:.85rem 1.3rem; border-bottom:1px solid #f0f0f0; background:linear-gradient(135deg,#f8f9ff,#f0f2ff); display:flex; align-items:center; gap:.55rem; }
.fch-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#1a237e,#3949ab); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.74rem; flex-shrink:0; }
.fch-title { font-weight:700; font-size:.88rem; color:#1a237e; }
.form-card-body { padding:1.4rem 1.5rem; }
.field-row { display:grid; grid-template-columns:repeat(2,1fr); gap:1.1rem; }
@media(max-width:650px){ .field-row{grid-template-columns:1fr;} }
.field-row-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:1.1rem; }
@media(max-width:800px){ .field-row-3{grid-template-columns:repeat(2,1fr);} }
@media(max-width:550px){ .field-row-3{grid-template-columns:1fr;} }
.field-label { display:block; font-size:.76rem; font-weight:700; color:#555; text-transform:uppercase; letter-spacing:.055em; margin-bottom:.38rem; }
.field-hint  { font-size:.71rem; color:#aaa; margin-top:.25rem; font-style:italic; }
.req { color:#e74c3c; margin-left:1px; }
.form-input { width:100%; border:1.5px solid #e0e0e0; border-radius:9px; padding:.6rem .85rem; font-size:.85rem; color:#333; background:#fff; outline:none; transition:border-color .18s; }
.form-input:focus { border-color:#3949ab; box-shadow:0 0 0 3px rgba(57,73,171,.12); }
.form-input.is-invalid { border-color:#e74c3c; }
.form-textarea { resize:vertical; min-height:90px; }
.coeff-preview { display:flex; align-items:center; gap:.8rem; margin-top:.6rem; }
.coeff-bar-outer { flex:1; height:6px; background:#f0f0f0; border-radius:3px; overflow:hidden; }
.coeff-bar-inner { height:6px; background:linear-gradient(90deg,#1a237e,#3949ab); border-radius:3px; transition:width .3s; }
.coeff-badge-preview { background:#eef0ff; color:#1a237e; border-radius:7px; padding:.2rem .65rem; font-size:.8rem; font-weight:800; min-width:50px; text-align:center; }
.status-toggle-wrap { display:flex; align-items:center; gap:1rem; padding:.8rem 1rem; background:#f8f9ff; border-radius:10px; border:1.5px solid #e8ebff; }
.toggle-switch { position:relative; display:inline-block; width:44px; height:24px; flex-shrink:0; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-slider { position:absolute; inset:0; background:#ddd; border-radius:12px; cursor:pointer; transition:.3s; }
.toggle-slider:before { content:''; position:absolute; height:18px; width:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.3s; box-shadow:0 1px 4px rgba(0,0,0,.2); }
input:checked + .toggle-slider { background:#27ae60; }
input:checked + .toggle-slider:before { transform:translateX(20px); }
.toggle-label { font-size:.83rem; font-weight:700; color:#333; }
.toggle-sub { font-size:.72rem; color:#999; }
/* Usage stats */
.usage-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.8rem; }
.usage-cell { background:#f8f9ff; border-radius:10px; padding:.9rem 1rem; text-align:center; border:1px solid #e8ebff; }
.usage-val { font-size:1.5rem; font-weight:800; color:#1a237e; }
.usage-lbl { font-size:.67rem; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:.05em; }
/* danger zone */
.danger-zone { background:#fff8f8; border:1.5px solid #f5c6cb; border-radius:12px; padding:1rem 1.2rem; }
.submit-bar { display:flex; align-items:center; gap:.8rem; flex-wrap:wrap; padding:1.1rem 1.5rem; border-top:1px solid #f0f0f0; background:#fafbff; }
.btn-save { background:linear-gradient(135deg,#1a237e,#3949ab); color:#fff; border:none; border-radius:10px; padding:.7rem 1.8rem; font-weight:700; font-size:.88rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; box-shadow:0 4px 14px rgba(57,73,171,.28); transition:opacity .18s; }
.btn-save:hover { opacity:.9; }
.btn-cancel { background:#f5f5f5; color:#666; border:1px solid #ddd; border-radius:10px; padding:.7rem 1.2rem; font-weight:700; font-size:.88rem; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; }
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
        <p class="fh-eyebrow"><i class="fas fa-pen mr-1"></i>Modifier une Matière · Module Études · LyCol</p>
        <h1 class="fh-title">Modifier : <?= esc($subject['name']) ?></h1>
        <p class="fh-sub">
            Code : <strong style="color:#ffd166;"><?= esc($subject['code']) ?></strong>
            &nbsp;·&nbsp; Coefficient : <strong style="color:#ffd166;"><?= number_format((float)$subject['coefficient'],2) ?></strong>
            &nbsp;·&nbsp; Créée le <?= date('d/m/Y', strtotime($subject['created_at'])) ?>
        </p>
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
            <a href="<?= base_url('admin/etudes/subjects/view/' . $subject['id'] . '?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button fh-view is-small">
                <span class="icon is-small"><i class="fas fa-eye"></i></span><span>Voir Détails</span>
            </a>
        </div>
    </div>

    <!-- Erreurs -->
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="val-errors">
        <p style="font-size:.82rem;font-weight:700;color:#c0392b;margin-bottom:.4rem;"><i class="fas fa-exclamation-triangle mr-1"></i>Erreurs de validation :</p>
        <ul><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <!-- Stats d'utilisation actuelles -->
    <div class="form-card">
        <div class="form-card-hdr">
            <div class="fch-badge"><i class="fas fa-chart-bar"></i></div>
            <span class="fch-title">Utilisation Actuelle de cette Matière</span>
        </div>
        <div class="form-card-body">
            <div class="usage-grid">
                <div class="usage-cell">
                    <div class="usage-val"><?= (int)($subject['nb_classes'] ?? 0) ?></div>
                    <div class="usage-lbl">Classes liées</div>
                </div>
                <div class="usage-cell">
                    <div class="usage-val"><?= (int)($subject['nb_assignments'] ?? 0) ?></div>
                    <div class="usage-lbl">Assignations</div>
                </div>
                <div class="usage-cell">
                    <div class="usage-val"><?= (int)($subject['nb_timetables'] ?? 0) ?></div>
                    <div class="usage-lbl">Séances EDT</div>
                </div>
            </div>
            <?php if (($subject['nb_assignments'] ?? 0) > 0 || ($subject['nb_classes'] ?? 0) > 0): ?>
            <div class="notification is-warning is-light mt-3" style="border-radius:8px;font-size:.79rem;padding:.6rem .9rem;">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Cette matière est utilisée dans <strong><?= (int)($subject['nb_assignments']??0) ?> assignation(s)</strong> et <strong><?= (int)($subject['nb_classes']??0) ?> classe(s)</strong>.
                La modification de son code ou coefficient peut impacter les bulletins scolaires.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <form method="post" action="<?= base_url('admin/etudes/subjects/update/' . $subject['id']) ?>" id="subject-form" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">

        <!-- Identification -->
        <div class="form-card">
            <div class="form-card-hdr">
                <div class="fch-badge"><i class="fas fa-id-card"></i></div>
                <span class="fch-title">Identification</span>
            </div>
            <div class="form-card-body">
                <div class="field-row mb-4">
                    <div>
                        <label class="field-label">Nom de la Matière <span class="req">*</span></label>
                        <input type="text" name="name" class="form-input <?= !empty($errors['name'])?'is-invalid':'' ?>"
                               value="<?= esc(old('name', $subject['name'])) ?>" required maxlength="100">
                    </div>
                    <div>
                        <label class="field-label">Code / Abréviation <span class="req">*</span></label>
                        <input type="text" name="code" id="code-input" class="form-input <?= !empty($errors['code'])?'is-invalid':'' ?>"
                               value="<?= esc(old('code', $subject['code'])) ?>" required maxlength="20" style="text-transform:uppercase;">
                        <div class="field-hint">Doit être unique dans toute la base</div>
                    </div>
                </div>
                <div>
                    <label class="field-label">Description / Observations</label>
                    <textarea name="description" class="form-input form-textarea"><?= esc(old('description', $subject['description'])) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Paramètres pédagogiques -->
        <div class="form-card">
            <div class="form-card-hdr">
                <div class="fch-badge"><i class="fas fa-balance-scale"></i></div>
                <span class="fch-title">Paramètres Pédagogiques</span>
            </div>
            <div class="form-card-body">
                <div class="field-row-3 mb-3">
                    <div>
                        <label class="field-label">Coefficient <span class="req">*</span></label>
                        <input type="number" name="coefficient" id="coeff-input" class="form-input <?= !empty($errors['coefficient'])?'is-invalid':'' ?>"
                               value="<?= esc(old('coefficient', $subject['coefficient'])) ?>"
                               min="0.5" max="10" step="0.5" required>
                        <div class="coeff-preview">
                            <div class="coeff-bar-outer"><div class="coeff-bar-inner" id="coeff-bar" style="width:40%"></div></div>
                            <span class="coeff-badge-preview" id="coeff-display">×<?= number_format((float)$subject['coefficient'],0) ?></span>
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Heures / Semaine</label>
                        <input type="number" name="hours_per_week" class="form-input"
                               value="<?= esc(old('hours_per_week', $subject['hours_per_week'])) ?>"
                               min="0.5" max="40" step="0.5">
                    </div>
                    <div>
                        <label class="field-label">Catégorie</label>
                        <select name="category" class="form-input">
                            <option value="">— Sélectionner —</option>
                            <option value="sciences_exactes">Sciences exactes</option>
                            <option value="sciences_humaines">Sciences humaines</option>
                            <option value="lettres">Lettres</option>
                            <option value="langues">Langues</option>
                            <option value="arts">Arts</option>
                            <option value="eps">EPS</option>
                            <option value="informatique">Informatique</option>
                            <option value="technique">Technique</option>
                            <option value="autre">Autre</option>
                        </select>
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
                               <?= old('is_active', $subject['is_active']) ? 'checked' : '' ?>>
                        <span class="toggle-slider"></span>
                    </label>
                    <div>
                        <div class="toggle-label" id="status-label"><?= $subject['is_active'] ? 'Matière active' : 'Matière inactive' ?></div>
                        <div class="toggle-sub">Une matière inactive n'apparaît pas dans les listes d'assignation</div>
                    </div>
                </div>
            </div>
            <div class="submit-bar">
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Enregistrer les Modifications</button>
                <a href="<?= base_url('admin/etudes/subjects?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="btn-cancel"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </div>

    </form>

    <!-- Zone danger -->
    <?php if (($subject['nb_assignments'] ?? 0) == 0 && ($subject['nb_classes'] ?? 0) == 0): ?>
    <div class="danger-zone">
        <p style="font-size:.8rem;font-weight:700;color:#c0392b;margin-bottom:.5rem;"><i class="fas fa-trash mr-1"></i>Zone de Suppression</p>
        <p style="font-size:.78rem;color:#888;margin-bottom:.7rem;">Cette matière n'a pas d'assignation active. Elle peut être supprimée définitivement.</p>
        <form method="post" action="<?= base_url('admin/etudes/subjects/delete/' . $subject['id']) ?>"
              onsubmit="return confirm('Supprimer définitivement « <?= esc($subject['name']) ?> » ?');">
            <?= csrf_field() ?>
                        <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">
            <button type="submit" class="button is-danger is-small" style="font-weight:700;border-radius:8px;">
                <span class="icon is-small"><i class="fas fa-trash"></i></span><span>Supprimer cette Matière</span>
            </button>
        </form>
    </div>
    <?php endif; ?>

</div>

<script>
document.getElementById('code-input').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
const coeffInput = document.getElementById('coeff-input');
const coeffBar   = document.getElementById('coeff-bar');
const coeffDisp  = document.getElementById('coeff-display');
function updateCoeff() {
    const v = parseFloat(coeffInput.value) || 0;
    coeffBar.style.width = Math.min(100,(v/10)*100) + '%';
    coeffDisp.textContent = '×' + (v % 1 === 0 ? v : v.toFixed(1));
}
coeffInput.addEventListener('input', updateCoeff);
updateCoeff();
const st = document.getElementById('is_active');
const sl = document.getElementById('status-label');
st.addEventListener('change', () => { sl.textContent = st.checked ? 'Matière active' : 'Matière inactive'; });
</script>
<?= $this->endSection() ?>
