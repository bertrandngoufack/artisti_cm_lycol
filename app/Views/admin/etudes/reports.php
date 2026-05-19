<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ================================================================
   ETUDES REPORTS — Charte LyCol Indigo/Violet + Accent #ffd166
================================================================ */
.rep-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2.5rem; }

/* Hero */
.rep-hero {
    background: linear-gradient(135deg, #2d1b69 0%, #667eea 55%, #764ba2 100%);
    border-radius: 18px;
    box-shadow: 0 18px 44px rgba(45,27,105,.30);
    color: #fff;
    padding: 1.9rem 2.2rem 1.65rem;
    position: relative;
    overflow: hidden;
}
.rep-hero::before { content:''; position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,.07); }
.rep-hero::after  { content:''; position:absolute; bottom:-90px; left:-40px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
.rep-hero .eyebrow  { font-size:.67rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; opacity:.76; margin-bottom:.55rem; }
.rep-hero .htitle   { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.2; margin:0 0 .45rem; }
.rep-hero .hsubtitle{ font-size:.86rem; color:rgba(255,255,255,.87); line-height:1.6; margin:0 0 1.2rem; max-width:50rem; }
.rep-hero .htags    { display:flex; flex-wrap:wrap; gap:.4rem; margin-bottom:1.1rem; }
.rep-hero .htags .tag { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.26); color:#fff; font-size:.72rem; font-weight:600; }
.rep-hero .btn-accent { background:#ffd166; border:none; color:#2d1b69; font-weight:700; border-radius:8px; }
.rep-hero .btn-accent:hover { background:#ffbc2e; }
.rep-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; }
.rep-hero .btn-ghost:hover  { background:rgba(255,255,255,.26); }
.hero-kpi-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
.hero-kpi-cell { background:rgba(255,255,255,.13); border-radius:10px; padding:.8rem .7rem; text-align:center; border:1px solid rgba(255,255,255,.1); }
.hero-kpi-cell .sv { font-size:1.75rem; font-weight:800; color:#fff; line-height:1; }
.hero-kpi-cell .sl { font-size:.65rem; opacity:.75; text-transform:uppercase; letter-spacing:.07em; margin-top:.18rem; }

/* KPI strip */
.kpi-strip { display:grid; grid-template-columns:repeat(6,1fr); gap:.8rem; }
@media(max-width:1200px){ .kpi-strip{grid-template-columns:repeat(3,1fr);} }
@media(max-width:700px) { .kpi-strip{grid-template-columns:repeat(2,1fr);} }
.kpi-tile { background:#fff; border-radius:13px; box-shadow:0 2px 12px rgba(0,0,0,.06); padding:1rem 1.1rem; display:flex; align-items:center; gap:.8rem; }
.kpi-tile-icon { width:40px; height:40px; border-radius:9px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1rem; color:#fff; }
.kt-cycles   { background:linear-gradient(135deg,#0f4a35,#27ae60); }
.kt-classes  { background:linear-gradient(135deg,#2d1b69,#667eea); }
.kt-subjects { background:linear-gradient(135deg,#1a4a80,#2980b9); }
.kt-teachers { background:linear-gradient(135deg,#6d2600,#e67e22); }
.kt-assign   { background:linear-gradient(135deg,#5a1a80,#8e44ad); }
.kt-timetable{ background:linear-gradient(135deg,#7b341e,#c0392b); }
.kpi-tile-body .tv { font-size:1.45rem; font-weight:800; color:#1a1a2e; line-height:1; }
.kpi-tile-body .tl { font-size:.67rem; font-weight:600; color:#999; text-transform:uppercase; letter-spacing:.05em; margin-top:.15rem; }

/* Cycle breakdown table */
.rep-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.rep-panel-hdr { padding:.8rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.rep-panel-badge { width:28px; height:28px; border-radius:7px; background:linear-gradient(135deg,#3a2a7a,#667eea); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.74rem; flex-shrink:0; }
.rep-panel-title { font-weight:700; font-size:.87rem; color:#363636; }
.rep-panel-body  { padding:0; }
.rep-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.rep-table thead th { background:#f8f8ff; color:#5b6fd8; font-weight:700; font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; padding:.65rem .9rem; border-bottom:1px solid #ededf8; text-align:left; }
.rep-table tbody td { padding:.65rem .9rem; border-bottom:1px solid #f8f8f8; color:#333; vertical-align:middle; }
.rep-table tbody tr:last-child td { border-bottom:none; }
.rep-table tbody tr:hover td { background:#fafaff; }
.badge-cycle { display:inline-flex; align-items:center; gap:.35rem; font-weight:700; font-size:.78rem; color:#2d1b69; background:#f0f0ff; border-radius:6px; padding:.2rem .55rem; }
.bar-mini-bg   { height:5px; background:#f0f0f5; border-radius:3px; overflow:hidden; width:80px; display:inline-block; vertical-align:middle; }
.bar-mini-fill { height:5px; background:linear-gradient(90deg,#667eea,#764ba2); border-radius:3px; }

/* Report type cards */
.rtype-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:1000px){ .rtype-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px) { .rtype-grid{grid-template-columns:1fr;} }
.rtype-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; cursor:pointer; border:2px solid transparent; transition:all .18s; }
.rtype-card:hover { border-color:#667eea; box-shadow:0 6px 24px rgba(102,126,234,.18); }
.rtype-card.active-type { border-color:#764ba2; box-shadow:0 6px 24px rgba(118,75,162,.22); }
.rtype-stripe { height:4px; }
.rs-summary  { background:linear-gradient(90deg,#2d1b69,#764ba2); }
.rs-cycles   { background:linear-gradient(90deg,#0f4a35,#27ae60); }
.rs-classes  { background:linear-gradient(90deg,#2d1b69,#667eea); }
.rs-subjects { background:linear-gradient(90deg,#1a4a80,#2980b9); }
.rs-assign   { background:linear-gradient(90deg,#5a1a80,#8e44ad); }
.rs-timetable{ background:linear-gradient(90deg,#7b341e,#c0392b); }
.rtype-body  { padding:1.1rem 1.2rem .8rem; }
.rtype-icon  { width:38px; height:38px; border-radius:9px; display:flex; align-items:center; justify-content:center; margin-bottom:.7rem; font-size:1rem; color:#fff; }
.ri-summary  { background:linear-gradient(135deg,#2d1b69,#764ba2); }
.ri-cycles   { background:linear-gradient(135deg,#0f4a35,#27ae60); }
.ri-classes  { background:linear-gradient(135deg,#2d1b69,#667eea); }
.ri-subjects { background:linear-gradient(135deg,#1a4a80,#2980b9); }
.ri-assign   { background:linear-gradient(135deg,#5a1a80,#8e44ad); }
.ri-timetable{ background:linear-gradient(135deg,#7b341e,#c0392b); }
.rtype-name  { font-size:.92rem; font-weight:700; color:#1a1a2e; margin-bottom:.25rem; }
.rtype-desc  { font-size:.77rem; color:#999; line-height:1.5; }
.rtype-foot  { padding:.65rem 1.2rem; border-top:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.6rem; }
.rtype-select-btn { font-size:.74rem; font-weight:700; color:#667eea; display:flex; align-items:center; gap:.35rem; cursor:pointer; background:none; border:none; padding:0; }
.rtype-select-btn:hover { color:#764ba2; }
.rtype-select-btn i { font-size:.65rem; }

/* Form panel */
.form-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.form-panel-hdr { padding:.9rem 1.3rem; border-bottom:1px solid #f0f0f0; background:linear-gradient(135deg,#f8f8ff,#f2f2ff); display:flex; align-items:center; justify-content:space-between; }
.form-panel-title { font-weight:700; font-size:.9rem; color:#2d1b69; display:flex; align-items:center; gap:.5rem; }
.form-panel-body  { padding:1.3rem 1.4rem; }
.form-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:900px){ .form-row{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .form-row{grid-template-columns:1fr;} }
.rep-select { border:1px solid #ddd; border-radius:8px; padding:.55rem .75rem; font-size:.83rem; width:100%; background:#fff; color:#333; transition:border-color .18s; }
.rep-select:focus { border-color:#667eea; outline:none; box-shadow:0 0 0 2px rgba(102,126,234,.18); }
.rep-label { font-size:.76rem; font-weight:600; color:#666; text-transform:uppercase; letter-spacing:.05em; display:block; margin-bottom:.35rem; }
.btn-generate { background:linear-gradient(135deg,#2d1b69,#667eea); color:#fff; border:none; border-radius:9px; padding:.7rem 1.5rem; font-weight:700; font-size:.85rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:opacity .18s; }
.btn-generate:hover { opacity:.9; }
.btn-csv { background:linear-gradient(135deg,#0f4a35,#27ae60); color:#fff; border:none; border-radius:9px; padding:.7rem 1.2rem; font-weight:700; font-size:.85rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:opacity .18s; }
.btn-csv:hover { opacity:.9; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="rep-shell">

    <?php if (!empty($etudes_year_fallback) && !empty($etudes_fallback_message)): ?>
    <article class="message is-warning is-light" style="border-radius:10px;">
        <div class="message-body">
            <strong>Contexte académique :</strong> <?= esc($etudes_fallback_message) ?>
        </div>
    </article>
    <?php endif; ?>

    <!-- HERO -->
    <section class="rep-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-chart-bar" style="margin-right:6px;"></i>Synthèses & Exports — Module Études · LyCol</p>
                <h1 class="htitle">Rapports Pédagogiques</h1>
                <p class="hsubtitle">
                    Générateurs de rapports consolidés par cycle, classe, matière ou enseignant.
                    Export CSV pour transmission aux autorités académiques (MINESEC · MINESUP).
                    Année de référence&nbsp;: <strong style="color:#ffd166;"><?= esc($currentYear ?? '—') ?></strong>
                </p>
                <div class="htags">
                    <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($currentYear ?? '—') ?></span>
                    <span class="tag"><i class="fas fa-layer-group mr-1"></i><?= (int)($kpis['total_cycles'] ?? 0) ?> cycles</span>
                    <span class="tag"><i class="fas fa-chalkboard mr-1"></i><?= (int)($kpis['total_classes'] ?? 0) ?> classes</span>
                    <span class="tag"><i class="fas fa-book mr-1"></i><?= (int)($kpis['total_subjects'] ?? 0) ?> matières</span>
                    <span class="tag"><i class="fas fa-user-tie mr-1"></i><?= (int)($kpis['total_assignments'] ?? 0) ?> assignations</span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes?academic_year=' . urlencode((string) ($currentYear ?? ''))) ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Module Études</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/classes?academic_year=' . urlencode((string) ($currentYear ?? ''))) ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span>Classes</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/assignments?academic_year=' . urlencode((string) ($currentYear ?? ''))) ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-user-tie"></i></span><span>Assignations</span>
                    </a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-kpi-grid">
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= number_format($kpis['total_classes'] ?? 0) ?></div>
                        <div class="sl">Classes</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= number_format($kpis['total_subjects'] ?? 0) ?></div>
                        <div class="sl">Matières</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= number_format($kpis['total_teachers'] ?? 0) ?></div>
                        <div class="sl">Enseignants</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= number_format($kpis['total_assignments'] ?? 0) ?></div>
                        <div class="sl">Assignations</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FLASH MESSAGES -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="notification is-success is-light" style="border-radius:10px;">
        <button class="delete" onclick="this.parentElement.remove()"></button>
        <i class="fas fa-check-circle mr-2"></i><?= esc(session()->getFlashdata('success')) ?>
    </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="notification is-danger is-light" style="border-radius:10px;">
        <button class="delete" onclick="this.parentElement.remove()"></button>
        <i class="fas fa-exclamation-circle mr-2"></i><?= esc(session()->getFlashdata('error')) ?>
    </div>
    <?php endif; ?>

    <!-- KPI STRIP -->
    <div class="kpi-strip">
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-cycles"><i class="fas fa-layer-group"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_cycles'] ?? 0) ?></div>
                <div class="tl">Cycles</div>
            </div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-classes"><i class="fas fa-chalkboard"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_classes'] ?? 0) ?></div>
                <div class="tl">Classes</div>
            </div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-subjects"><i class="fas fa-book-open"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_subjects'] ?? 0) ?></div>
                <div class="tl">Matières</div>
            </div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-teachers"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_teachers'] ?? 0) ?></div>
                <div class="tl">Enseignants</div>
            </div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-assign"><i class="fas fa-user-tie"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_assignments'] ?? 0) ?></div>
                <div class="tl">Assignations</div>
            </div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-tile-icon kt-timetable"><i class="fas fa-calendar-week"></i></div>
            <div class="kpi-tile-body">
                <div class="tv"><?= number_format($kpis['total_timetables'] ?? 0) ?></div>
                <div class="tl">Séances EDT</div>
            </div>
        </div>
    </div>

    <!-- TYPE SELECTION + FORM -->
    <div class="columns is-variable is-5">
        <div class="column is-7-desktop">

            <!-- Types de rapports -->
            <div class="rep-panel mb-4">
                <div class="rep-panel-hdr">
                    <div class="rep-panel-badge"><i class="fas fa-file-alt"></i></div>
                    <span class="rep-panel-title">Types de Rapports Disponibles</span>
                </div>
                <div class="rep-panel-body" style="padding:1rem 1.1rem;">
                    <div class="rtype-grid">

                        <div class="rtype-card" onclick="selectReportType('summary')">
                            <div class="rtype-stripe rs-summary"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-summary"><i class="fas fa-chart-pie"></i></div>
                                <div class="rtype-name">Synthèse Générale</div>
                                <div class="rtype-desc">Vue consolidée : cycles, classes, matières, assignations. Rapport global de l'établissement.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                        <div class="rtype-card" onclick="selectReportType('cycles')">
                            <div class="rtype-stripe rs-cycles"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-cycles"><i class="fas fa-layer-group"></i></div>
                                <div class="rtype-name">Par Cycles</div>
                                <div class="rtype-desc">Maternelle, Primaire, Secondaire, Supérieur — classes, élèves et enseignants par niveau.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                        <div class="rtype-card" onclick="selectReportType('classes')">
                            <div class="rtype-stripe rs-classes"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-classes"><i class="fas fa-school"></i></div>
                                <div class="rtype-name">Par Classes</div>
                                <div class="rtype-desc">CP, 6ème, Terminale… — effectifs, enseignants, matières et séances EDT par classe.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                        <div class="rtype-card" onclick="selectReportType('subjects')">
                            <div class="rtype-stripe rs-subjects"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-subjects"><i class="fas fa-book-open"></i></div>
                                <div class="rtype-name">Par Matières</div>
                                <div class="rtype-desc">Maths, Français, SVT… — coefficients, couverture classes et enseignants assignés.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                        <div class="rtype-card" onclick="selectReportType('assignments')">
                            <div class="rtype-stripe rs-assign"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-assign"><i class="fas fa-user-tie"></i></div>
                                <div class="rtype-name">Assignations Enseignants</div>
                                <div class="rtype-desc">Liste complète des assignations : enseignant, classe, matière, année académique.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                        <div class="rtype-card" onclick="selectReportType('timetable')">
                            <div class="rtype-stripe rs-timetable"></div>
                            <div class="rtype-body">
                                <div class="rtype-icon ri-timetable"><i class="fas fa-calendar-alt"></i></div>
                                <div class="rtype-name">Emplois du Temps</div>
                                <div class="rtype-desc">Planning détaillé des séances par classe et enseignant avec horaires et salles.</div>
                            </div>
                            <div class="rtype-foot">
                                <button class="rtype-select-btn"><i class="fas fa-arrow-right"></i> Sélectionner</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Formulaire de génération -->
            <div class="form-panel">
                <div class="form-panel-hdr">
                    <span class="form-panel-title"><i class="fas fa-sliders-h"></i> Paramètres du Rapport</span>
                    <span id="selected-type-badge" style="font-size:.75rem;font-weight:700;color:#764ba2;background:#f0e8ff;padding:.2rem .7rem;border-radius:20px;">Synthèse Générale</span>
                </div>
                <div class="form-panel-body">
                    <form method="post" action="<?= base_url('admin/etudes/reports/generate') ?>" id="report-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="report_type" id="report_type" value="summary">
                        <input type="hidden" name="format" value="html">

                        <div class="form-row mb-4">
                            <div>
                                <label class="rep-label">Année Académique</label>
                                <select name="academic_year" class="rep-select">
                                    <?php foreach ($availableYears ?? [$currentYear] as $yr): ?>
                                    <option value="<?= esc($yr) ?>" <?= ($yr === $currentYear) ? 'selected' : '' ?>><?= esc($yr) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="rep-label">Filtrer par Cycle</label>
                                <select name="cycle_id" class="rep-select">
                                    <option value="">— Tous les cycles —</option>
                                    <?php foreach ($cycles ?? [] as $cy): ?>
                                    <option value="<?= $cy['id'] ?>"><?= esc($cy['name']) ?> (<?= esc($cy['code']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="rep-label">Filtrer par Classe</label>
                                <select name="class_id" class="rep-select">
                                    <option value="">— Toutes les classes —</option>
                                    <?php foreach ($classes ?? [] as $cl): ?>
                                    <option value="<?= $cl['id'] ?>"><?= esc($cl['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row mb-4">
                            <div>
                                <label class="rep-label">Filtrer par Matière</label>
                                <select name="subject_id" class="rep-select">
                                    <option value="">— Toutes les matières —</option>
                                    <?php foreach ($subjects ?? [] as $sub): ?>
                                    <option value="<?= $sub['id'] ?>"><?= esc($sub['name']) ?> (coeff. <?= $sub['coefficient'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="rep-label">Filtrer par Enseignant</label>
                                <select name="teacher_id" class="rep-select">
                                    <option value="">— Tous les enseignants —</option>
                                    <?php foreach ($teachers ?? [] as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= esc($t['first_name'] . ' ' . $t['last_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="display:flex;align-items:flex-end;gap:.6rem;">
                                <button type="submit" class="btn-generate" style="flex:1;">
                                    <i class="fas fa-eye"></i> Générer
                                </button>
                            </div>
                        </div>

                        <!-- Export direct CSV -->
                        <div style="border-top:1px solid #f2f2f2;padding-top:1rem;display:flex;align-items:center;gap:.8rem;flex-wrap:wrap;">
                            <span style="font-size:.78rem;color:#888;font-weight:600;">Export direct&nbsp;:</span>
                            <button type="submit" name="format" value="html" form="report-form" class="button is-small" style="border-color:#667eea;color:#667eea;font-weight:700;border-radius:7px;">
                                <span class="icon is-small"><i class="fas fa-table"></i></span><span>Visualiser</span>
                            </button>
                            <button type="submit" form="export-form-csv" class="btn-csv" style="font-size:.78rem;padding:.45rem .9rem;">
                                <i class="fas fa-file-csv"></i> Export CSV
                            </button>
                        </div>
                    </form>

                    <!-- Formulaire export CSV séparé -->
                    <form method="post" action="<?= base_url('admin/etudes/reports/export/csv') ?>" id="export-form-csv" style="display:none;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="report_type" id="export_report_type" value="summary">
                        <input type="hidden" name="academic_year" id="export_academic_year" value="<?= esc($currentYear ?? '') ?>">
                        <input type="hidden" name="cycle_id"   id="export_cycle_id"   value="">
                        <input type="hidden" name="class_id"   id="export_class_id"   value="">
                        <input type="hidden" name="subject_id" id="export_subject_id" value="">
                        <input type="hidden" name="teacher_id" id="export_teacher_id" value="">
                    </form>
                </div>
            </div>

        </div>

        <!-- SIDEBAR: répartition par cycle -->
        <div class="column is-5-desktop">
            <div class="rep-panel">
                <div class="rep-panel-hdr">
                    <div class="rep-panel-badge" style="background:linear-gradient(135deg,#0f4a35,#27ae60);"><i class="fas fa-layer-group"></i></div>
                    <span class="rep-panel-title">Répartition Académique par Cycle</span>
                </div>
                <div class="rep-panel-body">
                    <?php
                    $maxNbClasses = 0;
                    foreach ($cycleStats ?? [] as $cs) {
                        if ((int)$cs['nb_classes'] > $maxNbClasses) $maxNbClasses = (int)$cs['nb_classes'];
                    }
                    ?>
                    <table class="rep-table">
                        <thead>
                            <tr>
                                <th>Cycle</th>
                                <th>Classes</th>
                                <th>Assign.</th>
                                <th>Enseignants</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $shown = 0;
                        foreach ($cycleStats ?? [] as $cs):
                            if ((int)$cs['nb_classes'] === 0 && $shown >= 4) continue;
                            $shown++;
                            if ($shown > 10) break;
                            $pct = $maxNbClasses > 0 ? round(($cs['nb_classes'] / $maxNbClasses) * 100) : 0;
                        ?>
                        <tr>
                            <td>
                                <span class="badge-cycle">
                                    <?= esc($cs['cycle_name']) ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <span style="font-weight:700;color:#2d1b69;min-width:20px;"><?= (int)$cs['nb_classes'] ?></span>
                                    <div class="bar-mini-bg"><div class="bar-mini-fill" style="width:<?= $pct ?>%"></div></div>
                                </div>
                            </td>
                            <td style="color:#8e44ad;font-weight:600;"><?= (int)($cs['nb_assignments'] ?? 0) ?></td>
                            <td style="color:#e67e22;font-weight:600;"><?= (int)($cs['nb_teachers'] ?? 0) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($cycleStats)): ?>
                        <tr><td colspan="4" style="text-align:center;color:#aaa;padding:1rem;">Aucune donnée</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info pédagogique -->
            <div class="rep-panel mt-4" style="background:linear-gradient(135deg,#f8f8ff,#f2f2ff);">
                <div class="rep-panel-body" style="padding:1.1rem 1.2rem;">
                    <p style="font-size:.8rem;color:#5b6fd8;font-weight:700;margin-bottom:.6rem;">
                        <i class="fas fa-info-circle mr-1"></i>Conseil Système Camerounais
                    </p>
                    <ul style="font-size:.77rem;color:#555;line-height:1.7;list-style:disc;padding-left:1.2rem;">
                        <li>Générez le rapport <strong>Synthèse</strong> en début de trimestre pour la cellule pédagogique.</li>
                        <li>Le rapport <strong>Assignations</strong> est requis par l'inspection d'académie.</li>
                        <li>Exportez en CSV pour alimenter le système SYGIPES du MINESEC.</li>
                        <li>Contrôlez la cohérence cycle/série avant toute transmission officielle.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const typeLabels = {
    summary:     'Synthèse Générale',
    cycles:      'Par Cycles',
    classes:     'Par Classes',
    subjects:    'Par Matières',
    assignments: 'Assignations Enseignants',
    timetable:   'Emplois du Temps'
};

function selectReportType(type) {
    document.getElementById('report_type').value = type;
    document.getElementById('export_report_type').value = type;

    const badge = document.getElementById('selected-type-badge');
    badge.textContent = typeLabels[type] || type;

    // Sync export form fields from main form
    const form = document.getElementById('report-form');
    document.getElementById('export_academic_year').value = form.querySelector('[name="academic_year"]').value;
    document.getElementById('export_cycle_id').value   = form.querySelector('[name="cycle_id"]').value;
    document.getElementById('export_class_id').value   = form.querySelector('[name="class_id"]').value;
    document.getElementById('export_subject_id').value = form.querySelector('[name="subject_id"]').value;
    document.getElementById('export_teacher_id').value = form.querySelector('[name="teacher_id"]').value;

    // Highlight active card
    document.querySelectorAll('.rtype-card').forEach(c => c.classList.remove('active-type'));
    event.currentTarget.classList.add('active-type');
}

// Keep export form in sync with main form selects
document.querySelectorAll('#report-form select').forEach(sel => {
    sel.addEventListener('change', () => {
        const name = sel.name;
        const exportEl = document.getElementById('export_' + name);
        if (exportEl) exportEl.value = sel.value;
    });
});

// Default select first card
document.querySelector('.rtype-card')?.classList.add('active-type');
</script>
<?= $this->endSection() ?>
