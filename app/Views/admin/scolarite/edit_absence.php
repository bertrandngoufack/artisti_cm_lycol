<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.abs-shell { display:flex; flex-direction:column; gap:1.3rem; margin-bottom:2rem; }

.abs-hero {
    background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 55%, #2a9d8f 100%);
    color:#fff; border-radius:18px; padding:1.9rem 2rem; position:relative; overflow:hidden;
    box-shadow:0 16px 40px rgba(15,76,92,.30);
}
.abs-hero::before { content:''; position:absolute; top:-70px; right:-60px; width:240px; height:240px;
    border-radius:50%; background:rgba(255,255,255,.07); }
.abs-hero .ey  { font-size:.67rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.8; margin-bottom:.5rem; }
.abs-hero .tt  { font-size:1.58rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
.abs-hero .sb  { font-size:.84rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 .85rem; }
.abs-hero .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); }
.abs-hero .btn-ghost { background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:8px; }
.abs-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
.abs-hero .justified-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem;
    border-radius:18px; font-size:.7rem; font-weight:700; border:1px solid rgba(255,255,255,.35);
    background:rgba(255,255,255,.18); color:#fff; margin-left:.5rem; }

.student-strip {
    background:linear-gradient(135deg,#f0f9fc,#e8f7f5); border:1px solid #b2d8de; border-radius:12px;
    padding:.9rem 1.15rem; display:flex; align-items:center; gap:1rem;
}
.student-strip .av  { width:44px; height:44px; border-radius:50%; background:linear-gradient(135deg,#0f4c5c,#2a9d8f);
    color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:800; flex-shrink:0; }
.student-strip .info { flex:1; }
.student-strip .name { font-size:.97rem; font-weight:800; color:#0f4c5c; margin-bottom:.18rem; }
.student-strip .meta { font-size:.75rem; color:#4a6b7a; display:flex; gap:.8rem; flex-wrap:wrap; }
.student-strip .meta span { display:flex; align-items:center; gap:.25rem; }

.abs-card  { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
.abs-card-h{ padding:.9rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.abs-ic    { width:32px; height:32px; border-radius:9px; background:linear-gradient(135deg,#0f4c5c,#2a9d8f); color:#fff;
             display:flex; align-items:center; justify-content:center; font-size:.8rem; flex-shrink:0; }
.abs-tl    { font-size:.92rem; font-weight:700; color:#1a2b3c; }
.abs-c     { padding:1.2rem 1.3rem; }

.grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
.grid-3 { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
@media(max-width:900px){ .grid-3 { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:680px){ .grid-3,.grid-2 { grid-template-columns:1fr; } }

.lb  { display:block; font-size:.74rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; }
.req { color:#e11d48; }
.inp { width:100%; border:1.5px solid #e2e8f0; border-radius:9px; padding:.6rem .8rem; font-size:.85rem; outline:none; transition:border-color .18s,box-shadow .18s; }
.inp:focus { border-color:#1f7a8c; box-shadow:0 0 0 3px rgba(31,122,140,.12); }
.txta { min-height:110px; resize:vertical; }
.help { font-size:.72rem; color:#94a3b8; margin-top:.22rem; }

/* Search */
.student-search-wrap { position:relative; margin-bottom:.6rem; }
.student-search-wrap .icon-left { position:absolute; left:.7rem; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:.8rem; pointer-events:none; }
.search-inp { padding-left:2rem !important; }

/* Period & Toggle chips */
.period-row   { display:flex; gap:.65rem; flex-wrap:wrap; margin-top:.4rem; }
.period-chip  { display:inline-flex; align-items:center; gap:.4rem; border:1.5px solid #d1e8ec; background:#f0f9fc;
                color:#0f4c5c; border-radius:10px; padding:.46rem .8rem; font-size:.79rem; font-weight:700; cursor:pointer;
                transition:all .17s; }
.period-chip:hover, .period-chip:has(input:checked) { background:#0f4c5c; color:#fff; border-color:#0f4c5c; }
.period-chip input { display:none; }

.toggle-row   { display:flex; gap:.65rem; flex-wrap:wrap; }
.toggle-chip  { display:inline-flex; align-items:center; gap:.4rem; border:1.5px solid #e2e8f0; background:#f8fafc;
                color:#475569; border-radius:10px; padding:.46rem .85rem; font-size:.79rem; font-weight:700; cursor:pointer; transition:all .17s; }
.toggle-chip:has(input:checked).chip-yes { background:#dcfce7; border-color:#4ade80; color:#166534; }
.toggle-chip:has(input:checked).chip-no  { background:#fee2e2; border-color:#f87171; color:#991b1b; }
.toggle-chip input { display:none; }

.alert     { border-radius:10px; padding:.88rem 1rem; font-size:.83rem; line-height:1.55; margin-bottom:.5rem; }
.al-danger { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }

.submit    { display:flex; gap:.75rem; flex-wrap:wrap; align-items:center; padding-top:.5rem; }
.btn-save  { background:linear-gradient(135deg,#0f4c5c,#2a9d8f); color:#fff; border:none; border-radius:9px;
             padding:.7rem 1.4rem; font-weight:700; font-size:.87rem; transition:opacity .18s; }
.btn-save:hover { opacity:.88; color:#fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$periodMap  = ['MORNING' => 'Matin', 'AFTERNOON' => 'Après-midi', 'FULL_DAY' => 'Journée complète'];
$initiale   = strtoupper(substr($absence->first_name ?? 'E', 0, 1));
$studentName = esc(($absence->last_name ?? '') . ' ' . ($absence->first_name ?? ''));
$currentPeriod = old('period', $absence->period ?? 'FULL_DAY');
$currentJustified = old('justified', (string)($absence->justified ?? 0));
?>
<div class="abs-shell">

    <!-- ─── HERO ──────────────────────────────────────────────── -->
    <section class="abs-hero">
        <p class="ey"><i class="fas fa-pen-to-square" style="margin-right:6px;"></i>Scolarité · Modifier absence</p>
        <h1 class="tt">
            Absence #<?= (int)$absence->id ?>
            <span class="justified-badge">
                <?php if ($absence->justified): ?>
                    <i class="fas fa-check-circle"></i> Justifiée
                <?php else: ?>
                    <i class="fas fa-times-circle"></i> Non justifiée
                <?php endif; ?>
            </span>
        </h1>
        <p class="sb">
            Élève: <strong style="color:#a8e6df;"><?= $studentName ?></strong>
            &nbsp;·&nbsp; Matricule: <strong style="color:#a8e6df;"><?= esc($absence->matricule ?? '—') ?></strong>
            &nbsp;·&nbsp; Date initiale: <strong style="color:#ffe4a0;"><?= date('d/m/Y', strtotime($absence->date)) ?></strong>
        </p>
        <div class="tags">
            <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($current_academic_year ?? '—') ?></span>
            <span class="tag"><i class="fas fa-clock mr-1"></i><?= esc($periodMap[$absence->period ?? 'FULL_DAY'] ?? '—') ?></span>
            <?php if (!empty($absence->class_name)): ?>
            <span class="tag"><i class="fas fa-chalkboard mr-1"></i><?= esc($absence->class_name) ?></span>
            <?php endif; ?>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/absences/' . $absence->id . '/view') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-eye"></i></span><span>Détails</span>
            </a>
            <a href="<?= base_url('admin/scolarite/absences') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour Liste</span>
            </a>
        </div>
    </section>

    <!-- ─── STUDENT STRIP ─────────────────────────────────────── -->
    <div class="student-strip">
        <div class="av"><?= $initiale ?></div>
        <div class="info">
            <div class="name"><?= $studentName ?></div>
            <div class="meta">
                <span><i class="fas fa-id-badge"></i><?= esc($absence->matricule ?? '—') ?></span>
                <?php if (!empty($absence->class_name)): ?>
                <span><i class="fas fa-chalkboard"></i><?= esc($absence->class_name) ?></span>
                <?php endif; ?>
                <span><i class="fas fa-calendar"></i>Absence du <?= date('d/m/Y', strtotime($absence->date)) ?></span>
            </div>
        </div>
        <div style="font-size:.74rem; color:#4a6b7a;">ID #<?= (int)$absence->id ?></div>
    </div>

    <!-- ─── FLASH ERRORS ─────────────────────────────────────── -->
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="alert al-danger">
        <strong><i class="fas fa-exclamation-triangle mr-1"></i>Validation</strong>
        <ul style="margin:.4rem 0 0 1rem;">
            <?php foreach ($errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/absences/' . $absence->id . '/update') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <!-- ─── SECTION 1: Élève & Période ───────────────────── -->
        <div class="abs-card">
            <div class="abs-card-h">
                <div class="abs-ic"><i class="fas fa-user-graduate"></i></div>
                <div class="abs-tl">Modification élève &amp; Période</div>
            </div>
            <div class="abs-c">
                <!-- Search -->
                <div style="margin-bottom:.8rem;">
                    <label class="lb"><i class="fas fa-search" style="margin-right:4px;"></i>Recherche rapide</label>
                    <div class="student-search-wrap">
                        <span class="icon-left"><i class="fas fa-search"></i></span>
                        <input type="text" id="studentSearch" class="inp search-inp"
                               placeholder="Tapez nom, prénom ou matricule...">
                    </div>
                </div>

                <div class="grid-3">
                    <div style="grid-column:span 2;">
                        <label class="lb">Élève <span class="req">*</span></label>
                        <select name="student_id" id="studentSelect" class="inp" required>
                            <option value="">— Sélectionner un élève —</option>
                            <?php $selId = old('student_id', $absence->student_id); ?>
                            <?php foreach (($students ?? []) as $s): ?>
                            <option value="<?= (int)$s->id ?>"
                                    data-search="<?= strtolower(esc($s->matricule . ' ' . $s->first_name . ' ' . $s->last_name)) ?>"
                                    <?= (string)$selId === (string)$s->id ? 'selected' : '' ?>>
                                <?= esc($s->matricule) ?> · <?= esc($s->last_name . ' ' . $s->first_name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="lb">Date <span class="req">*</span></label>
                        <input class="inp" type="date" name="date"
                               value="<?= esc(old('date', $absence->date)) ?>" required>
                    </div>
                </div>

                <div style="margin-top:1.1rem;">
                    <label class="lb">Période <span class="req">*</span></label>
                    <div class="period-row">
                        <label class="period-chip">
                            <input type="radio" name="period" value="MORNING" <?= $currentPeriod === 'MORNING' ? 'checked' : '' ?>>
                            <i class="fas fa-sun"></i> Matin
                        </label>
                        <label class="period-chip">
                            <input type="radio" name="period" value="AFTERNOON" <?= $currentPeriod === 'AFTERNOON' ? 'checked' : '' ?>>
                            <i class="fas fa-cloud-sun"></i> Après-midi
                        </label>
                        <label class="period-chip">
                            <input type="radio" name="period" value="FULL_DAY" <?= $currentPeriod === 'FULL_DAY' ? 'checked' : '' ?>>
                            <i class="fas fa-calendar-day"></i> Journée complète
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── SECTION 2: Justification & Motif ─────────────── -->
        <div class="abs-card">
            <div class="abs-card-h">
                <div class="abs-ic"><i class="fas fa-comment-dots"></i></div>
                <div class="abs-tl">Justification &amp; Motif</div>
            </div>
            <div class="abs-c">
                <div style="margin-bottom:1rem;">
                    <label class="lb">Statut de justification</label>
                    <div class="toggle-row">
                        <label class="toggle-chip chip-no">
                            <input type="radio" name="justified" value="0" <?= $currentJustified === '0' ? 'checked' : '' ?>>
                            <i class="fas fa-times-circle"></i> Non justifiée
                        </label>
                        <label class="toggle-chip chip-yes">
                            <input type="radio" name="justified" value="1" <?= $currentJustified === '1' ? 'checked' : '' ?>>
                            <i class="fas fa-check-circle"></i> Justifiée
                        </label>
                    </div>
                </div>

                <div>
                    <label class="lb">Motif détaillé <span class="req">*</span></label>
                    <textarea class="inp txta" name="reason" required><?= esc(old('reason', $absence->reason)) ?></textarea>
                    <div class="help">Ce motif figure dans le dossier élève et les rapports MINESEC.</div>
                </div>

                <div class="submit">
                    <button type="submit" class="button btn-save">
                        <span class="icon"><i class="fas fa-save"></i></span>
                        <span>Mettre à jour</span>
                    </button>
                    <a href="<?= base_url('admin/scolarite/absences/' . $absence->id . '/view') ?>" class="button is-light">
                        <span class="icon"><i class="fas fa-eye"></i></span><span>Annuler</span>
                    </a>
                    <a href="<?= base_url('admin/scolarite/absences') ?>" class="button is-light">
                        <span class="icon"><i class="fas fa-list"></i></span><span>Retour liste</span>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function() {
    const searchInput = document.getElementById('studentSearch');
    const select      = document.getElementById('studentSelect');
    if (!searchInput || !select) return;
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        Array.from(select.options).forEach(opt => {
            if (!opt.value) return;
            const match = !q || (opt.dataset.search || opt.text.toLowerCase()).includes(q);
            opt.style.display = match ? '' : 'none';
        });
    });
})();
</script>
<?= $this->endSection() ?>
