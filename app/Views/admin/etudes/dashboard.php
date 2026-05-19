<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ================================================================
   ETUDES DASHBOARD — Charte LyCol Indigo/Violet
   Primaire : #2d1b69 → #667eea → #764ba2   Accent : #ffd166
================================================================ */
.etd-shell { display:flex; flex-direction:column; gap:1.6rem; margin-bottom:2.5rem; }

/* ---- Hero ---- */
.etd-hero {
    background: linear-gradient(135deg, #2d1b69 0%, #667eea 55%, #764ba2 100%);
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(45,27,105,.32);
    color: #fff;
    padding: 2.1rem 2.3rem 1.9rem;
    position: relative;
    overflow: hidden;
}
.etd-hero::before { content:''; position:absolute; top:-90px; right:-65px; width:320px; height:320px; border-radius:50%; background:rgba(255,255,255,.07); }
.etd-hero::after  { content:''; position:absolute; bottom:-100px; left:-45px; width:260px; height:260px; border-radius:50%; background:rgba(255,255,255,.04); }
.etd-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; opacity:.77; margin-bottom:.6rem; }
.etd-hero .htitle  { font-size:1.9rem; font-weight:800; color:#fff; line-height:1.2; margin:0 0 .55rem; }
.etd-hero .hsubtitle { font-size:.88rem; color:rgba(255,255,255,.88); line-height:1.65; margin:0 0 1.3rem; max-width:52rem; }
.etd-hero .htags { display:flex; flex-wrap:wrap; gap:.4rem; margin-bottom:1.3rem; }
.etd-hero .htags .tag { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); color:#fff; font-size:.72rem; font-weight:600; }
.etd-hero .btn-accent { background:#ffd166; border:none; color:#2d1b69; font-weight:700; border-radius:9px; }
.etd-hero .btn-accent:hover { background:#ffbc2e; color:#2d1b69; }
.etd-hero .btn-ghost  { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
.etd-hero .btn-ghost:hover  { background:rgba(255,255,255,.28); color:#fff; }
.hero-stat-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:.7rem; }
.hero-stat-cell { background:rgba(255,255,255,.13); border-radius:11px; padding:.9rem .8rem; text-align:center; border:1px solid rgba(255,255,255,.1); }
.hero-stat-cell .sv { font-size:1.85rem; font-weight:800; line-height:1; color:#fff; }
.hero-stat-cell .sl { font-size:.67rem; opacity:.76; text-transform:uppercase; letter-spacing:.07em; margin-top:.22rem; }

/* ---- KPI row ---- */
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:1.1rem; }
@media(max-width:1100px){ .kpi-row{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px) { .kpi-row{grid-template-columns:1fr;} }
.kpi-card { border-radius:16px; padding:1.4rem 1.25rem; display:flex; align-items:center; gap:1.1rem; box-shadow:0 5px 20px rgba(0,0,0,.09); text-decoration:none; transition:transform .2s,box-shadow .2s; }
.kpi-card:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(0,0,0,.15); }
.kpi-card.k-classes  { background:linear-gradient(135deg,#2d1b69,#667eea); }
.kpi-card.k-subjects { background:linear-gradient(135deg,#1a4a80,#2980b9); }
.kpi-card.k-cycles   { background:linear-gradient(135deg,#0f4a35,#27ae60); }
.kpi-card.k-teachers { background:linear-gradient(135deg,#6d2600,#e67e22); }
.kpi-icon { width:54px; height:54px; border-radius:13px; background:rgba(255,255,255,.22); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.45rem; color:#fff; }
.kpi-val  { font-size:2rem; font-weight:800; color:#fff; line-height:1; }
.kpi-lbl  { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.82); margin-top:.25rem; }
.kpi-sub  { font-size:.68rem; color:rgba(255,255,255,.62); margin-top:.18rem; }

/* ---- Metric strip ---- */
.metric-strip { display:grid; grid-template-columns:repeat(4,1fr); gap:.9rem; }
@media(max-width:900px){ .metric-strip{grid-template-columns:repeat(2,1fr);} }
.metric-tile { background:#fff; border-radius:13px; box-shadow:0 2px 12px rgba(0,0,0,.06); padding:1.1rem 1.2rem; display:flex; align-items:center; gap:.9rem; }
.metric-tile-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.05rem; color:#fff; }
.ic-students  { background:linear-gradient(135deg,#4e2d8e,#9b59b6); }
.ic-assign    { background:linear-gradient(135deg,#0e5e6f,#3498db); }
.ic-timetable { background:linear-gradient(135deg,#7b341e,#c0392b); }
.ic-occupancy { background:linear-gradient(135deg,#1e5631,#27ae60); }
.metric-tile-body .mv { font-size:1.5rem; font-weight:800; color:#1a1a2e; line-height:1; }
.metric-tile-body .ml { font-size:.7rem; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:.05em; margin-top:.18rem; }
.metric-tile-body .ms { font-size:.68rem; color:#aaa; margin-top:.1rem; }
.occ-bar-wrap { margin-top:.4rem; }
.occ-bar-bg   { height:5px; background:#eee; border-radius:3px; overflow:hidden; }
.occ-bar-fill { height:5px; border-radius:3px; transition:width .5s; }
.occ-low  { background:linear-gradient(90deg,#27ae60,#2ecc71); }
.occ-mid  { background:linear-gradient(90deg,#e67e22,#f39c12); }
.occ-high { background:linear-gradient(90deg,#c0392b,#e74c3c); }

/* ---- Module cards ---- */
.mod-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:1050px){ .mod-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:640px) { .mod-grid{grid-template-columns:1fr;} }
.mod-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; display:flex; flex-direction:column; transition:transform .18s,box-shadow .18s; border:1px solid rgba(0,0,0,.04); }
.mod-card:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,.11); }
.mod-card-stripe { height:4px; }
.mc-s-cycles    { background:linear-gradient(90deg,#0f4a35,#27ae60); }
.mc-s-classes   { background:linear-gradient(90deg,#2d1b69,#667eea); }
.mc-s-subjects  { background:linear-gradient(90deg,#1a4a80,#2980b9); }
.mc-s-timetable { background:linear-gradient(90deg,#7b341e,#c0392b); }
.mc-s-assign    { background:linear-gradient(90deg,#5a1a80,#8e44ad); }
.mc-s-reports   { background:linear-gradient(90deg,#1b2631,#2c3e50); }
.mod-card-top  { padding:1.25rem 1.3rem .9rem; flex:1; }
.mod-card-icon { width:44px; height:44px; border-radius:11px; display:flex; align-items:center; justify-content:center; margin-bottom:.85rem; font-size:1.15rem; color:#fff; }
.ic-mod-cycles    { background:linear-gradient(135deg,#0f4a35,#27ae60); }
.ic-mod-classes   { background:linear-gradient(135deg,#2d1b69,#667eea); }
.ic-mod-subjects  { background:linear-gradient(135deg,#1a4a80,#2980b9); }
.ic-mod-timetable { background:linear-gradient(135deg,#7b341e,#c0392b); }
.ic-mod-assign    { background:linear-gradient(135deg,#5a1a80,#8e44ad); }
.ic-mod-reports   { background:linear-gradient(135deg,#1b2631,#2c3e50); }
.mod-card-name { font-size:.97rem; font-weight:700; color:#1a1a2e; margin-bottom:.3rem; }
.mod-card-desc { font-size:.79rem; color:#888; line-height:1.55; margin-bottom:.75rem; }
.mod-card-badges { display:flex; flex-wrap:wrap; gap:.35rem; margin-bottom:.85rem; }
.mod-badge        { background:#f0f0ff; color:#5b6fd8; border-radius:20px; padding:.16rem .55rem; font-size:.68rem; font-weight:600; }
.mod-badge.green  { background:#e9f7ef; color:#27ae60; }
.mod-badge.blue   { background:#eaf4fb; color:#2980b9; }
.mod-badge.red    { background:#fdf2f0; color:#c0392b; }
.mod-badge.orange { background:#fef5e9; color:#e67e22; }
.mod-badge.dark   { background:#ecf0f1; color:#2c3e50; }
.mod-card-foot { padding:.7rem 1.3rem; border-top:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:1.2rem; }
.mod-btn { display:inline-flex; align-items:center; gap:.38rem; font-size:.76rem; font-weight:700; color:#667eea; text-decoration:none; }
.mod-btn:hover { color:#764ba2; }
.mod-btn i { font-size:.68rem; }

/* ---- Side panels ---- */
.etd-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.etd-panel-hdr { padding:.85rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.etd-panel-hdr-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#3a2a7a,#667eea); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.76rem; flex-shrink:0; }
.etd-panel-hdr-title { font-weight:700; font-size:.88rem; color:#363636; }
.etd-panel-body { padding:1rem 1.2rem; }
.cycle-row { margin-bottom:.95rem; padding-bottom:.95rem; border-bottom:1px solid #f5f5f5; }
.cycle-row:last-child { margin-bottom:0; padding-bottom:0; border-bottom:none; }
.cr-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:.45rem; }
.cr-name  { font-size:.85rem; font-weight:700; color:#1a1a2e; }
.cr-count { font-size:.7rem; font-weight:600; background:#f0f0ff; color:#5b6fd8; padding:.14rem .5rem; border-radius:20px; }
.cr-bar-bg   { height:7px; background:#f0f0f5; border-radius:4px; overflow:hidden; }
.cr-bar-fill { height:7px; background:linear-gradient(90deg,#667eea,#764ba2); border-radius:4px; transition:width .5s; }
.cr-cap { font-size:.68rem; color:#aaa; margin-top:.28rem; }
.assign-item { margin-bottom:.8rem; padding-bottom:.8rem; border-bottom:1px solid #f5f5f5; }
.assign-item:last-child { margin-bottom:0; padding-bottom:0; border-bottom:none; }
.assign-year { display:inline-block; background:#e8e8ff; color:#5b6fd8; font-size:.68rem; font-weight:700; padding:.12rem .5rem; border-radius:20px; margin-bottom:.35rem; }

/* Alerts */
.etd-alert { border-radius:11px; padding:.8rem 1.1rem; display:flex; align-items:flex-start; gap:.75rem; font-size:.82rem; line-height:1.5; }
.etd-alert.warn { background:#fffbee; border:1px solid #f9e07c; color:#7a5b00; }
.etd-alert.info { background:#eaf4fb; border:1px solid #aad4ee; color:#1a4a80; }
.etd-alert-icon { font-size:1.05rem; margin-top:.05rem; flex-shrink:0; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="etd-shell">

    <!-- HERO -->
    <section class="etd-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-graduation-cap" style="margin-right:7px;"></i>Pilotage Académique — LyCol · Système Éducatif Camerounais</p>
                <h1 class="htitle">Module Études</h1>
                <p class="hsubtitle">
                    Supervision complète des cycles d'études, classes, matières, emplois du temps et assignations enseignants.
                    Année académique&nbsp;: <strong style="color:#ffd166;"><?= esc($stats['currentYear'] ?? $current_academic_year ?? '—') ?></strong>
                </p>
                <div class="htags">
                    <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($stats['currentYear'] ?? $current_academic_year ?? '—') ?></span>
                    <span class="tag"><i class="fas fa-layer-group mr-1"></i><?= (int)($stats['totalCycles'] ?? 0) ?> cycles</span>
                    <span class="tag"><i class="fas fa-chalkboard mr-1"></i><?= (int)($stats['totalClasses'] ?? 0) ?> classes</span>
                    <span class="tag"><i class="fas fa-book mr-1"></i><?= (int)($stats['totalSubjects'] ?? 0) ?> matières</span>
                    <span class="tag"><i class="fas fa-chalkboard-teacher mr-1"></i><?= (int)($stats['totalTeachers'] ?? 0) ?> enseignants</span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/classes') ?>" class="button btn-accent is-small">
                        <span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span>Classes</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/timetable') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-clock"></i></span><span>Emplois du Temps</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-user-tie"></i></span><span>Assignations</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/reports') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-chart-bar"></i></span><span>Rapports</span>
                    </a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-stat-grid">
                    <div class="hero-stat-cell">
                        <div class="sv"><?= number_format($stats['totalClasses'] ?? 0) ?></div>
                        <div class="sl">Classes</div>
                    </div>
                    <div class="hero-stat-cell">
                        <div class="sv"><?= number_format($stats['totalSubjects'] ?? 0) ?></div>
                        <div class="sl">Matières</div>
                    </div>
                    <div class="hero-stat-cell">
                        <div class="sv"><?= number_format($stats['totalStudents'] ?? 0) ?></div>
                        <div class="sl">Élèves</div>
                    </div>
                    <div class="hero-stat-cell">
                        <div class="sv"><?= number_format($stats['totalAssignments'] ?? 0) ?></div>
                        <div class="sl">Assignations</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KPI CARDS -->
    <div class="kpi-row">
        <a href="<?= base_url('admin/etudes/classes') ?>" class="kpi-card k-classes">
            <div class="kpi-icon"><i class="fas fa-chalkboard"></i></div>
            <div>
                <div class="kpi-val"><?= number_format($stats['totalClasses'] ?? 0) ?></div>
                <div class="kpi-lbl">Classes Actives</div>
                <div class="kpi-sub">Cap. <?= number_format($stats['totalCapacity'] ?? 0) ?> places</div>
            </div>
        </a>
        <a href="<?= base_url('admin/etudes/subjects') ?>" class="kpi-card k-subjects">
            <div class="kpi-icon"><i class="fas fa-book-open"></i></div>
            <div>
                <div class="kpi-val"><?= number_format($stats['totalSubjects'] ?? 0) ?></div>
                <div class="kpi-lbl">Matières</div>
                <div class="kpi-sub"><?= (int)($stats['totalSubjectsAssigned'] ?? 0) ?> assignées cette année</div>
            </div>
        </a>
        <a href="<?= base_url('admin/etudes/cycles') ?>" class="kpi-card k-cycles">
            <div class="kpi-icon"><i class="fas fa-layer-group"></i></div>
            <div>
                <div class="kpi-val"><?= number_format($stats['totalCycles'] ?? 0) ?></div>
                <div class="kpi-lbl">Cycles</div>
                <div class="kpi-sub">Maternelle → Supérieur</div>
            </div>
        </a>
        <a href="<?= base_url('admin/etudes/assignments') ?>" class="kpi-card k-teachers">
            <div class="kpi-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div>
                <div class="kpi-val"><?= number_format($stats['totalTeachers'] ?? 0) ?></div>
                <div class="kpi-lbl">Enseignants</div>
                <div class="kpi-sub"><?= (int)($stats['totalAssignments'] ?? 0) ?> assignations actives</div>
            </div>
        </a>
    </div>

    <!-- METRIC STRIP -->
    <div class="metric-strip">
        <div class="metric-tile">
            <div class="metric-tile-icon ic-students"><i class="fas fa-user-graduate"></i></div>
            <div class="metric-tile-body">
                <div class="mv"><?= number_format($stats['totalStudents'] ?? 0) ?></div>
                <div class="ml">Élèves inscrits</div>
                <div class="ms">Effectifs consolidés</div>
            </div>
        </div>
        <div class="metric-tile">
            <div class="metric-tile-icon ic-assign"><i class="fas fa-user-tie"></i></div>
            <div class="metric-tile-body">
                <div class="mv"><?= number_format($stats['totalAssignments'] ?? 0) ?></div>
                <div class="ml">Assignations actives</div>
                <div class="ms">Tous profils confondus</div>
            </div>
        </div>
        <div class="metric-tile">
            <div class="metric-tile-icon ic-timetable"><i class="fas fa-calendar-week"></i></div>
            <div class="metric-tile-body">
                <div class="mv"><?= number_format($stats['totalTimetables'] ?? 0) ?></div>
                <div class="ml">Séances programmées</div>
                <div class="ms">Emploi du temps actif</div>
            </div>
        </div>
        <div class="metric-tile">
            <div class="metric-tile-icon ic-occupancy"><i class="fas fa-percent"></i></div>
            <div class="metric-tile-body">
                <div class="mv"><?= number_format($stats['occupancyRate'] ?? 0, 1) ?>%</div>
                <div class="ml">Taux d'occupation</div>
                <?php
                    $occ = (float)($stats['occupancyRate'] ?? 0);
                    $occClass = $occ >= 85 ? 'occ-high' : ($occ >= 60 ? 'occ-mid' : 'occ-low');
                    $occLabel = $occ >= 85 ? 'Élevé' : ($occ >= 60 ? 'Modéré' : 'Disponible');
                ?>
                <div class="occ-bar-wrap">
                    <div class="occ-bar-bg">
                        <div class="occ-bar-fill <?= $occClass ?>" style="width:<?= min(100, max(0, $occ)) ?>%"></div>
                    </div>
                </div>
                <div class="ms"><?= $occLabel ?> · <?= number_format($stats['totalCapacity'] ?? 0) ?> places total</div>
            </div>
        </div>
    </div>

    <!-- ALERTS INTELLIGENTES -->
    <?php if (($stats['totalAssignments'] ?? 0) === 0): ?>
    <div class="etd-alert warn">
        <div class="etd-alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <strong>Aucune assignation enseignant active</strong> pour <?= esc($stats['currentYear'] ?? '') ?>.
            Vérifiez les assignations avant la rentrée.
            <a href="<?= base_url('admin/etudes/assignments/create') ?>" style="font-weight:700;color:#7a5b00;text-decoration:underline;margin-left:6px;">Créer une assignation →</a>
        </div>
    </div>
    <?php endif; ?>
    <?php if (($stats['totalTimetables'] ?? 0) === 0): ?>
    <div class="etd-alert info">
        <div class="etd-alert-icon"><i class="fas fa-info-circle"></i></div>
        <div>
            <strong>Aucun emploi du temps configuré.</strong>
            Planifiez les cours avant le démarrage des enseignements.
            <a href="<?= base_url('admin/etudes/timetable/create') ?>" style="font-weight:700;color:#1a4a80;text-decoration:underline;margin-left:6px;">Planifier des cours →</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- MODULES + SIDEBAR -->
    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="mod-grid">

                <!-- Cycles -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-cycles"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-cycles"><i class="fas fa-layer-group"></i></div>
                        <div class="mod-card-name">Cycles d'Études</div>
                        <div class="mod-card-desc">Maternelle, Primaire, Secondaire Général et Technique, Supérieur — structure conforme au MINESEC/MINESUP camerounais.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge green"><?= (int)($stats['totalCycles'] ?? 0) ?> cycles actifs</span>
                            <span class="mod-badge">Organisation modulaire</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/cycles') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Gérer</a>
                        <a href="<?= base_url('admin/etudes/cycles/create') ?>" class="mod-btn" style="color:#27ae60;"><i class="fas fa-plus"></i> Nouveau</a>
                    </div>
                </div>

                <!-- Classes -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-classes"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-classes"><i class="fas fa-school"></i></div>
                        <div class="mod-card-name">Classes</div>
                        <div class="mod-card-desc">CP, CE1, CM1, 6ème, 3ème, Tle — effectifs, capacités et niveaux. Vue consolidée sur l'organisation scolaire par cycle et série.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge blue"><?= (int)($stats['totalClasses'] ?? 0) ?> classes</span>
                            <span class="mod-badge"><?= number_format($stats['totalCapacity'] ?? 0) ?> places cap.</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Gérer</a>
                        <a href="<?= base_url('admin/etudes/classes/create') ?>" class="mod-btn" style="color:#667eea;"><i class="fas fa-plus"></i> Nouvelle</a>
                    </div>
                </div>

                <!-- Matières -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-subjects"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-subjects"><i class="fas fa-book-open"></i></div>
                        <div class="mod-card-name">Matières</div>
                        <div class="mod-card-desc">Maths, Français, SVT, Physique-Chimie, Histoire-Géo, EPS… Coefficients et volumes horaires pour les moyennes pondérées.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge blue"><?= (int)($stats['totalSubjects'] ?? 0) ?> matières</span>
                            <span class="mod-badge"><?= (int)($stats['totalSubjectsAssigned'] ?? 0) ?> assignées</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/subjects') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Gérer</a>
                        <a href="<?= base_url('admin/etudes/subjects/create') ?>" class="mod-btn" style="color:#2980b9;"><i class="fas fa-plus"></i> Nouvelle</a>
                    </div>
                </div>

                <!-- Emplois du Temps -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-timetable"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-timetable"><i class="fas fa-calendar-alt"></i></div>
                        <div class="mod-card-name">Emplois du Temps</div>
                        <div class="mod-card-desc">Coordonnez interventions enseignants, salles et horaires. Contrôle de conflits automatique, visualisation par classe, impression PDF.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge red"><?= (int)($stats['totalTimetables'] ?? 0) ?> séances</span>
                            <span class="mod-badge">Contrôle conflits</span>
                            <span class="mod-badge">Impression PDF</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/timetable') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Emplois du temps</a>
                        <a href="<?= base_url('admin/etudes/timetable/create') ?>" class="mod-btn" style="color:#c0392b;"><i class="fas fa-plus"></i> Nouveau cours</a>
                    </div>
                </div>

                <!-- Assignations -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-assign"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-assign"><i class="fas fa-user-tie"></i></div>
                        <div class="mod-card-name">Assignations Enseignants</div>
                        <div class="mod-card-desc">Associez chaque enseignant à une classe et une matière pour l'année académique. Titulaire / Suppléant, doublons vérifiés.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge orange"><?= (int)($stats['totalAssignments'] ?? 0) ?> assignations</span>
                            <span class="mod-badge">Par année académique</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/assignments') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Assignations</a>
                        <a href="<?= base_url('admin/etudes/assignments/create') ?>" class="mod-btn" style="color:#8e44ad;"><i class="fas fa-plus"></i> Nouvelle</a>
                    </div>
                </div>

                <!-- Rapports -->
                <div class="mod-card">
                    <div class="mod-card-stripe mc-s-reports"></div>
                    <div class="mod-card-top">
                        <div class="mod-card-icon ic-mod-reports"><i class="fas fa-chart-bar"></i></div>
                        <div class="mod-card-name">Rapports Pédagogiques</div>
                        <div class="mod-card-desc">Synthèses consolidées par cycle, classe, matière ou enseignant. Export CSV pour transmission aux autorités académiques.</div>
                        <div class="mod-card-badges">
                            <span class="mod-badge dark">Export CSV</span>
                            <span class="mod-badge dark">Vue synthétique</span>
                        </div>
                    </div>
                    <div class="mod-card-foot">
                        <a href="<?= base_url('admin/etudes/reports') ?>" class="mod-btn"><i class="fas fa-arrow-right"></i> Rapports</a>
                    </div>
                </div>

            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="column is-4-desktop">

            <!-- Répartition par cycle -->
            <div class="etd-panel mb-4">
                <div class="etd-panel-hdr">
                    <div class="etd-panel-hdr-badge"><i class="fas fa-layer-group"></i></div>
                    <span class="etd-panel-hdr-title">Répartition par Cycle</span>
                </div>
                <div class="etd-panel-body">
                    <?php
                    $maxClasses = 0;
                    foreach ($stats['cyclesStats'] ?? [] as $cs) {
                        if ((int)$cs['nb_classes'] > $maxClasses) $maxClasses = (int)$cs['nb_classes'];
                    }
                    $shownCycles = 0;
                    foreach ($stats['cyclesStats'] ?? [] as $cs):
                        if ((int)$cs['nb_classes'] === 0 && $shownCycles >= 4) continue;
                        $shownCycles++;
                        if ($shownCycles > 8) break;
                        $pct = $maxClasses > 0 ? round(($cs['nb_classes'] / $maxClasses) * 100) : 0;
                    ?>
                    <div class="cycle-row">
                        <div class="cr-top">
                            <span class="cr-name"><?= esc($cs['name']) ?> <small style="color:#bbb;font-weight:400;">(<?= esc($cs['code']) ?>)</small></span>
                            <span class="cr-count"><?= (int)$cs['nb_classes'] ?> classe<?= (int)$cs['nb_classes'] > 1 ? 's' : '' ?></span>
                        </div>
                        <div class="cr-bar-bg"><div class="cr-bar-fill" style="width:<?= $pct ?>%"></div></div>
                        <div class="cr-cap">
                            <?= number_format($cs['nb_students'] ?? 0) ?> élève<?= (int)($cs['nb_students'] ?? 0) > 1 ? 's' : '' ?>
                            · Cap. <?= number_format($cs['total_capacity'] ?? 0) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($stats['cyclesStats'])): ?>
                    <p style="font-size:.8rem;color:#aaa;text-align:center;padding:.5rem 0;">Aucun cycle actif</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Assignations par année -->
            <div class="etd-panel">
                <div class="etd-panel-hdr">
                    <div class="etd-panel-hdr-badge" style="background:linear-gradient(135deg,#5a1a80,#8e44ad);"><i class="fas fa-user-tie"></i></div>
                    <span class="etd-panel-hdr-title">Assignations par Année</span>
                </div>
                <div class="etd-panel-body">
                    <?php if (!empty($stats['assignByYear'])): ?>
                    <?php foreach ($stats['assignByYear'] as $ay): ?>
                    <div class="assign-item">
                        <div><span class="assign-year"><?= esc($ay['academic_year']) ?></span></div>
                        <div style="margin-top:.3rem;display:flex;flex-wrap:wrap;gap:.35rem;">
                            <span class="tag is-light is-small"><?= (int)$ay['nb'] ?> assignation<?= (int)$ay['nb'] > 1 ? 's' : '' ?></span>
                            <span class="tag is-light is-small"><?= (int)$ay['nb_teachers'] ?> ens.</span>
                            <span class="tag is-light is-small"><?= (int)$ay['nb_classes'] ?> classe<?= (int)$ay['nb_classes'] > 1 ? 's' : '' ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div style="font-size:.8rem;color:#aaa;text-align:center;padding:.5rem 0;">
                        <i class="fas fa-info-circle" style="margin-right:4px;"></i>Aucune assignation trouvée
                    </div>
                    <div style="text-align:center;margin-top:.7rem;">
                        <a href="<?= base_url('admin/etudes/assignments/create') ?>" class="button is-small" style="background:#8e44ad;color:#fff;border:none;font-weight:600;">
                            <span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer une assignation</span>
                        </a>
                    </div>
                    <?php endif; ?>
                    <div style="margin-top:.85rem;text-align:right;">
                        <a href="<?= base_url('admin/etudes/assignments') ?>" style="font-size:.76rem;font-weight:700;color:#667eea;text-decoration:none;">
                            Toutes les assignations <i class="fas fa-arrow-right" style="font-size:.6rem;"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<?= $this->endSection() ?>
