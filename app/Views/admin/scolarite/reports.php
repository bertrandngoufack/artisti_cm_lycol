<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* === SCOLARITE REPORTS — Charte LyCol Teal + Accents === */
.rpt-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }

/* Hero */
.rpt-hero { background:linear-gradient(135deg,#0f4c5c 0%,#1f7a8c 55%,#2a9d8f 100%); border-radius:18px; box-shadow:0 16px 40px rgba(15,76,92,.3); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
.rpt-hero::before { content:''; position:absolute; top:-70px; right:-70px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.05); }
.rpt-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
.rpt-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.5rem; }
.rpt-hero .hero-title { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .45rem; }
.rpt-hero .hero-sub { font-size:.875rem; color:rgba(255,255,255,.88); margin:0 0 1.1rem; max-width:46rem; }
.rpt-hero .hero-tags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.15rem; }
.rpt-hero .hero-tags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
.hero-mini-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.65rem; }
@media(max-width:900px){ .hero-mini-grid{ grid-template-columns:repeat(2,1fr); } }
.hero-mini-stat { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
.hero-mini-stat .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
.hero-mini-stat .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
.hero-mini-stat .mssub { font-size:.7rem; color:rgba(255,255,255,.6); margin-top:.1rem; }

/* Filter bar */
.filter-bar { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.06); padding:1rem 1.25rem; display:flex; align-items:center; gap:1rem; flex-wrap:wrap; }
.filter-bar .fb-label { font-size:.78rem; font-weight:700; color:#555; white-space:nowrap; }
.filter-bar .select select { border:2px solid #e0e0e0; border-radius:8px; font-size:.85rem; padding:.4rem .75rem; }
.filter-bar .select select:focus { border-color:#1f7a8c; outline:none; }
.filter-btn { background:linear-gradient(135deg,#1f7a8c,#2a9d8f); border:none; color:#fff; font-weight:700; border-radius:8px; padding:.45rem 1.1rem; font-size:.85rem; cursor:pointer; }
.filter-btn:hover { opacity:.9; }

/* KPI strip */
.kpi-strip { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
@media(max-width:1023px){ .kpi-strip{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px)  { .kpi-strip{ grid-template-columns:1fr; } }
.kpi-card { border-radius:14px; padding:1.35rem 1.2rem; display:flex; align-items:center; gap:1rem; box-shadow:0 4px 18px rgba(0,0,0,.07); text-decoration:none; transition:transform .2s,box-shadow .2s; }
.kpi-card:hover { transform:translateY(-3px); box-shadow:0 8px 26px rgba(0,0,0,.12); }
.kpi-card.kc-students  { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); }
.kpi-card.kc-active    { background:linear-gradient(135deg,#1a5c2a,#2a9d4a); }
.kpi-card.kc-absences  { background:linear-gradient(135deg,#8b5e00,#c07d00); }
.kpi-card.kc-incidents { background:linear-gradient(135deg,#8b1a1a,#c0392b); }
.kpi-icon { width:52px; height:52px; border-radius:12px; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; font-size:1.4rem; color:#fff; flex-shrink:0; }
.kpi-val  { font-size:2rem; font-weight:800; color:#fff; line-height:1; }
.kpi-lbl  { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.82); margin-top:.2rem; }
.kpi-sub  { font-size:.68rem; color:rgba(255,255,255,.6); margin-top:.15rem; }

/* Section cards */
.rpt-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.07); overflow:hidden; }
.rpt-card-hdr { padding:.9rem 1.4rem; border-bottom:2px solid #f2f2f2; display:flex; align-items:center; gap:.65rem; }
.rpt-card-hdr .hdr-icon { width:34px; height:34px; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; flex-shrink:0; }
.rpt-card-hdr .hdr-icon.ic-teal  { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); }
.rpt-card-hdr .hdr-icon.ic-green { background:linear-gradient(135deg,#1a5c2a,#2d8a40); }
.rpt-card-hdr .hdr-icon.ic-amber { background:linear-gradient(135deg,#8b5e00,#c07d00); }
.rpt-card-hdr .hdr-icon.ic-red   { background:linear-gradient(135deg,#8b1a1a,#c0392b); }
.rpt-card-hdr .hdr-icon.ic-blue  { background:linear-gradient(135deg,#1a3d8b,#2a5ec0); }
.rpt-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; }
.rpt-card-body { padding:1.25rem 1.4rem; }

/* Stat cells inside cards */
.stat-grid { display:grid; grid-template-columns:1fr 1fr; gap:.75rem; }
.stat-cell { border-radius:10px; padding:.85rem .9rem; text-align:center; }
.sc-total   { background:#f0f8ff; border:1px solid #dbeafe; }
.sc-good    { background:#e6f9f0; border:1px solid #a7e5c5; }
.sc-warn    { background:#fff8e6; border:1px solid #ffd980; }
.sc-danger  { background:#fdecea; border:1px solid #f5b8b0; }
.sc-dark    { background:#f5f5f5; border:1px solid #e0e0e0; }
.stat-val { font-size:1.65rem; font-weight:800; line-height:1.1; }
.sc-total  .stat-val { color:#1f7a8c; }
.sc-good   .stat-val { color:#1a7a4a; }
.sc-warn   .stat-val { color:#9a6300; }
.sc-danger .stat-val { color:#c0392b; }
.sc-dark   .stat-val { color:#555; }
.stat-lbl { font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; color:#888; margin-top:.25rem; font-weight:600; }

/* Progress bar */
.prog-bar { height:8px; border-radius:4px; background:#f0f0f0; overflow:hidden; margin-top:.35rem; }
.prog-fill { height:100%; border-radius:4px; transition:width .6s ease; }
.pf-teal   { background:linear-gradient(90deg,#1f7a8c,#2a9d8f); }
.pf-green  { background:linear-gradient(90deg,#2d8a40,#4eca70); }
.pf-amber  { background:linear-gradient(90deg,#c07d00,#f4a261); }
.pf-red    { background:linear-gradient(90deg,#c0392b,#e74c3c); }
.pf-dark   { background:#555; }

/* Table */
.rpt-table { width:100%; border-collapse:collapse; font-size:.83rem; }
.rpt-table thead th { padding:.6rem .85rem; font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
.rpt-table tbody td { padding:.72rem .85rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
.rpt-table tbody tr:last-child td { border-bottom:none; }
.rpt-table tbody tr:hover td { background:#f9fffe; }
.rank-badge { display:inline-flex; align-items:center; justify-content:center; width:24px; height:24px; border-radius:50%; font-size:.72rem; font-weight:800; }
.rank-1 { background:#ffd700; color:#6b4800; }
.rank-2 { background:#c0c0c0; color:#444; }
.rank-3 { background:#cd7f32; color:#fff; }
.rank-n { background:#f0f0f0; color:#888; }

/* Gender gauge */
.gender-gauge { display:flex; flex-direction:column; gap:.65rem; }
.gender-row { display:flex; align-items:center; gap:.75rem; }
.gender-icon { width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.85rem; flex-shrink:0; }
.gi-m { background:#dbeafe; color:#1f7a8c; }
.gi-f { background:#fdecea; color:#c0392b; }
.gender-label { font-size:.8rem; font-weight:700; color:#555; width:70px; }
.gender-num { font-size:.9rem; font-weight:800; color:#363636; width:30px; text-align:right; }
.gender-pct { font-size:.72rem; color:#888; width:40px; text-align:right; }

/* Export buttons */
.export-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:700px){ .export-grid{ grid-template-columns:1fr; } }
.export-btn { display:flex; align-items:center; gap:.85rem; padding:1rem 1.2rem; border-radius:12px; border:2px solid; text-decoration:none; transition:all .2s; }
.export-btn:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,.1); }
.export-btn.eb-green { border-color:#2d8a40; background:#e6f9f0; color:#1a5c2a; }
.export-btn.eb-amber { border-color:#c07d00; background:#fff8e6; color:#6b4800; }
.export-btn.eb-red   { border-color:#c0392b; background:#fdecea; color:#8b1a1a; }
.export-btn .eb-icon { width:42px; height:42px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; color:#fff; flex-shrink:0; }
.export-btn.eb-green .eb-icon { background:linear-gradient(135deg,#1a5c2a,#2d8a40); }
.export-btn.eb-amber .eb-icon { background:linear-gradient(135deg,#8b5e00,#c07d00); }
.export-btn.eb-red   .eb-icon { background:linear-gradient(135deg,#8b1a1a,#c0392b); }
.export-btn .eb-title { font-weight:700; font-size:.88rem; line-height:1.2; }
.export-btn .eb-sub   { font-size:.72rem; margin-top:.15rem; opacity:.75; }

/* Trend bars */
.trend-bar-wrap { display:flex; flex-direction:column; gap:.5rem; }
.trend-row { display:flex; align-items:center; gap:.65rem; }
.trend-month { font-size:.72rem; color:#888; width:50px; flex-shrink:0; font-weight:600; }
.trend-bar-bg { flex:1; height:18px; background:#f0f0f0; border-radius:4px; overflow:hidden; }
.trend-bar-fill { height:100%; background:linear-gradient(90deg,#1f7a8c,#2a9d8f); border-radius:4px; transition:width .5s ease; }
.trend-count { font-size:.75rem; font-weight:700; color:#1f7a8c; width:28px; text-align:right; }

/* Quick links */
.qlink-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.75rem; }
@media(max-width:700px){ .qlink-grid{ grid-template-columns:1fr; } }
.qlink { display:flex; align-items:center; gap:.65rem; padding:.8rem 1rem; border-radius:10px; border:1px solid #e8e8e8; text-decoration:none; transition:all .15s; font-size:.84rem; font-weight:600; color:#363636; background:#fafafa; }
.qlink:hover { background:#f0f8ff; border-color:#1f7a8c; color:#1f7a8c; }
.qlink .ql-icon { width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:.82rem; color:#fff; flex-shrink:0; }
.ql-teal  { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); }
.ql-green { background:linear-gradient(135deg,#1a5c2a,#2d8a40); }
.ql-amber { background:linear-gradient(135deg,#8b5e00,#c07d00); }
.ql-red   { background:linear-gradient(135deg,#8b1a1a,#c0392b); }
.ql-blue  { background:linear-gradient(135deg,#1a3d8b,#2a5ec0); }
.ql-purple{ background:linear-gradient(135deg,#4a1a8b,#7a2ac0); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$ss = $studentStats   ?? [];
$as = $absenceStats   ?? [];
$ds = $disciplineStats ?? [];
$gs = $genderStats    ?? ['masculin'=>0,'feminin'=>0];
$pn = $parentNotifStats ?? ['notifies'=>0,'notifications_envoyees'=>0];

$totalStudents  = (int)($ss['total']   ?? 0);
$activeStudents = (int)($ss['active']  ?? 0);
$totalAbsences  = (int)($as['total_absences'] ?? 0);
$totalIncidents = (int)($ds['total_incidents'] ?? 0);
$justifiedAbs   = (int)($as['justified_absences'] ?? 0);
$unjustifiedAbs = (int)($as['unjustified_absences'] ?? 0);
$minorInc       = (int)($ds['minor_incidents'] ?? 0);
$majorInc       = (int)($ds['major_incidents'] ?? 0);
$criticalInc    = (int)($ds['critical_incidents'] ?? 0);
$masculin       = (int)($gs['masculin'] ?? 0);
$feminin        = (int)($gs['feminin']  ?? 0);
$totalGender    = $masculin + $feminin ?: 1;

$trendMax = 1;
if (!empty($absenceTrend)) {
    foreach ($absenceTrend as $t) { if ((int)$t->nb > $trendMax) $trendMax = (int)$t->nb; }
}
?>

<div class="rpt-shell">

    <!-- HERO -->
    <div class="rpt-hero">
        <div style="position:relative;z-index:1;">
            <div class="eyebrow"><i class="fas fa-chart-bar"></i> &nbsp;Module Rapports — LyCol Scolarité</div>
            <h1 class="hero-title">Tableau de Bord Analytique Scolarité</h1>
            <p class="hero-sub">Synthèse complète des indicateurs élèves, absences et incidents disciplinaires — Année <?= esc($current_academic_year) ?>.</p>
            <div class="hero-tags">
                <span class="tag"><i class="fas fa-calendar-alt" style="margin-right:.3rem"></i><?= esc($current_academic_year) ?></span>
                <span class="tag"><i class="fas fa-users" style="margin-right:.3rem"></i><?= $totalStudents ?> élèves</span>
                <span class="tag"><i class="fas fa-file-csv" style="margin-right:.3rem"></i>Exports CSV disponibles</span>
                <span class="tag"><i class="fas fa-school" style="margin-right:.3rem"></i>MINESEC Cameroun</span>
            </div>
            <div class="hero-mini-grid">
                <div class="hero-mini-stat">
                    <div class="msv"><?= $totalStudents ?></div>
                    <div class="msl">Élèves inscrits</div>
                    <div class="mssub"><?= $activeStudents ?> actifs</div>
                </div>
                <div class="hero-mini-stat">
                    <div class="msv"><?= $totalAbsences ?></div>
                    <div class="msl">Absences totales</div>
                    <div class="mssub"><?= $todayAbsences ?> aujourd'hui</div>
                </div>
                <div class="hero-mini-stat">
                    <div class="msv"><?= $totalIncidents ?></div>
                    <div class="msl">Incidents discipline</div>
                    <div class="mssub"><?= $criticalInc ?> critique(s)</div>
                </div>
                <div class="hero-mini-stat">
                    <div class="msv"><?= $totalAbsences > 0 ? round($justifiedAbs/$totalAbsences*100) : 0 ?>%</div>
                    <div class="msl">Absences justifiées</div>
                    <div class="mssub"><?= $justifiedAbs ?> / <?= $totalAbsences ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <form method="get" action="" class="filter-bar">
        <span class="fb-label"><i class="fas fa-filter"></i> Filtrer :</span>
        <div class="select">
            <select name="academic_year" onchange="this.form.submit()">
                <?php foreach ($available_academic_years as $ay): ?>
                    <option value="<?= esc($ay) ?>" <?= $ay===$current_academic_year ? 'selected' : '' ?>><?= esc($ay) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="filter-btn"><i class="fas fa-sync-alt"></i> Actualiser</button>
        <div style="margin-left:auto; display:flex; gap:.5rem; flex-wrap:wrap;">
            <a href="<?= base_url('admin/scolarite') ?>" class="button is-small" style="border-color:#1f7a8c;color:#1f7a8c;font-weight:600;">
                <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Scolarité</span>
            </a>
        </div>
    </form>

    <!-- KPI STRIP -->
    <div class="kpi-strip">
        <a href="<?= base_url('admin/scolarite/students?academic_year='.$current_academic_year) ?>" class="kpi-card kc-students">
            <div class="kpi-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="kpi-val"><?= $totalStudents ?></div>
                <div class="kpi-lbl">Total Élèves</div>
                <div class="kpi-sub"><?= $activeStudents ?> actifs / <?= (int)($ss['inactive']??0) ?> inactifs</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/students?status=ACTIVE&academic_year='.$current_academic_year) ?>" class="kpi-card kc-active">
            <div class="kpi-icon"><i class="fas fa-user-check"></i></div>
            <div>
                <div class="kpi-val"><?= $activeStudents ?></div>
                <div class="kpi-lbl">Élèves Actifs</div>
                <div class="kpi-sub"><?= $totalStudents > 0 ? round($activeStudents/$totalStudents*100) : 0 ?>% de l'effectif</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/absences?academic_year='.$current_academic_year) ?>" class="kpi-card kc-absences">
            <div class="kpi-icon"><i class="fas fa-calendar-times"></i></div>
            <div>
                <div class="kpi-val"><?= $totalAbsences ?></div>
                <div class="kpi-lbl">Total Absences</div>
                <div class="kpi-sub"><?= $todayAbsences ?> enregistrée(s) aujourd'hui</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/discipline?academic_year='.$current_academic_year) ?>" class="kpi-card kc-incidents">
            <div class="kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="kpi-val"><?= $totalIncidents ?></div>
                <div class="kpi-lbl">Incidents Discipline</div>
                <div class="kpi-sub"><?= $criticalInc ?> critique(s) · <?= $pn['notifications_envoyees']??0 ?> notif. envoyée(s)</div>
            </div>
        </a>
    </div>

    <!-- SECTION 1 : Élèves + Genre + Tendance absences -->
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem;">

        <!-- Carte Élèves -->
        <div class="rpt-card">
            <div class="rpt-card-hdr">
                <div class="hdr-icon ic-teal"><i class="fas fa-users"></i></div>
                <span class="rpt-card-hdr-title">Statistiques Élèves</span>
            </div>
            <div class="rpt-card-body">
                <div class="stat-grid">
                    <div class="stat-cell sc-total">
                        <div class="stat-val"><?= $totalStudents ?></div>
                        <div class="stat-lbl">Total inscrits</div>
                    </div>
                    <div class="stat-cell sc-good">
                        <div class="stat-val"><?= $activeStudents ?></div>
                        <div class="stat-lbl">Actifs</div>
                    </div>
                    <div class="stat-cell sc-dark">
                        <div class="stat-val"><?= (int)($ss['inactive']??0) ?></div>
                        <div class="stat-lbl">Inactifs</div>
                    </div>
                    <div class="stat-cell sc-warn">
                        <div class="stat-val"><?= (int)($ss['new_this_month']??0) ?></div>
                        <div class="stat-lbl">Nouveaux / mois</div>
                    </div>
                </div>
                <div style="margin-top:1rem;">
                    <div style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.5rem;">Taux d'activité</div>
                    <div class="prog-bar">
                        <div class="prog-fill pf-green" style="width:<?= $totalStudents > 0 ? round($activeStudents/$totalStudents*100) : 0 ?>%"></div>
                    </div>
                    <div style="font-size:.72rem;color:#555;margin-top:.3rem;text-align:right;"><?= $totalStudents > 0 ? round($activeStudents/$totalStudents*100) : 0 ?>% actifs</div>
                </div>
            </div>
        </div>

        <!-- Répartition Genre -->
        <div class="rpt-card">
            <div class="rpt-card-hdr">
                <div class="hdr-icon ic-blue"><i class="fas fa-venus-mars"></i></div>
                <span class="rpt-card-hdr-title">Répartition par Genre</span>
            </div>
            <div class="rpt-card-body">
                <div class="stat-grid" style="margin-bottom:1rem;">
                    <div class="stat-cell sc-total">
                        <div class="stat-val" style="color:#1f7a8c;"><?= $masculin ?></div>
                        <div class="stat-lbl">Garçons</div>
                    </div>
                    <div class="stat-cell sc-danger" style="background:#fff5f5;">
                        <div class="stat-val" style="color:#c0392b;"><?= $feminin ?></div>
                        <div class="stat-lbl">Filles</div>
                    </div>
                </div>
                <div class="gender-gauge">
                    <div class="gender-row">
                        <div class="gender-icon gi-m"><i class="fas fa-mars"></i></div>
                        <span class="gender-label" style="color:#1f7a8c;">Garçons</span>
                        <div class="prog-bar" style="flex:1;">
                            <div class="prog-fill pf-teal" style="width:<?= round($masculin/$totalGender*100) ?>%"></div>
                        </div>
                        <span class="gender-num"><?= $masculin ?></span>
                        <span class="gender-pct"><?= round($masculin/$totalGender*100) ?>%</span>
                    </div>
                    <div class="gender-row">
                        <div class="gender-icon gi-f"><i class="fas fa-venus"></i></div>
                        <span class="gender-label" style="color:#c0392b;">Filles</span>
                        <div class="prog-bar" style="flex:1;">
                            <div class="prog-fill pf-red" style="width:<?= round($feminin/$totalGender*100) ?>%"></div>
                        </div>
                        <span class="gender-num"><?= $feminin ?></span>
                        <span class="gender-pct"><?= round($feminin/$totalGender*100) ?>%</span>
                    </div>
                </div>
                <div style="margin-top:.9rem; padding:.6rem .75rem; background:#f9fffe; border-radius:8px; border:1px solid #d0eeea; font-size:.76rem; color:#1f7a8c;">
                    <i class="fas fa-info-circle"></i>
                    Parité : <?= round($masculin/$totalGender*100) ?>% garçons · <?= round($feminin/$totalGender*100) ?>% filles
                </div>
            </div>
        </div>

        <!-- Tendance absences 6 mois -->
        <div class="rpt-card">
            <div class="rpt-card-hdr">
                <div class="hdr-icon ic-amber"><i class="fas fa-chart-line"></i></div>
                <span class="rpt-card-hdr-title">Tendance Absences (6 mois)</span>
            </div>
            <div class="rpt-card-body">
                <?php if (empty($absenceTrend)): ?>
                    <div style="text-align:center; color:#999; font-size:.84rem; padding:1rem 0;">
                        <i class="fas fa-chart-line" style="font-size:1.5rem;color:#ddd;display:block;margin-bottom:.5rem;"></i>
                        Aucune donnée sur les 6 derniers mois
                    </div>
                <?php else: ?>
                    <div class="trend-bar-wrap">
                        <?php foreach ($absenceTrend as $t): ?>
                            <?php
                            $moisFr = ['01'=>'Jan','02'=>'Fév','03'=>'Mar','04'=>'Avr','05'=>'Mai','06'=>'Jun',
                                       '07'=>'Jul','08'=>'Aoû','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Déc'];
                            $parts  = explode('-', $t->mois);
                            $label  = ($moisFr[$parts[1]] ?? $parts[1]).' '.substr($parts[0],2);
                            $pct    = round((int)$t->nb / $trendMax * 100);
                            ?>
                            <div class="trend-row">
                                <span class="trend-month"><?= $label ?></span>
                                <div class="trend-bar-bg">
                                    <div class="trend-bar-fill" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span class="trend-count"><?= $t->nb ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- SECTION 2 : Absences + Discipline -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

        <!-- Absences détail -->
        <div class="rpt-card">
            <div class="rpt-card-hdr">
                <div class="hdr-icon ic-amber"><i class="fas fa-calendar-times"></i></div>
                <span class="rpt-card-hdr-title">Analyse des Absences</span>
                <a href="<?= base_url('admin/scolarite/absences?academic_year='.$current_academic_year) ?>"
                   style="margin-left:auto; font-size:.75rem; color:#1f7a8c; font-weight:600; text-decoration:none;">
                    Voir tout →
                </a>
            </div>
            <div class="rpt-card-body">
                <div class="stat-grid" style="margin-bottom:1rem;">
                    <div class="stat-cell sc-total">
                        <div class="stat-val"><?= $totalAbsences ?></div>
                        <div class="stat-lbl">Total absences</div>
                    </div>
                    <div class="stat-cell sc-warn" style="font-size:.7rem;">
                        <div class="stat-val" style="color:#c07d00;"><?= $todayAbsences ?></div>
                        <div class="stat-lbl">Aujourd'hui</div>
                    </div>
                    <div class="stat-cell sc-good">
                        <div class="stat-val"><?= $justifiedAbs ?></div>
                        <div class="stat-lbl">Justifiées</div>
                    </div>
                    <div class="stat-cell sc-danger">
                        <div class="stat-val"><?= $unjustifiedAbs ?></div>
                        <div class="stat-lbl">Non justifiées</div>
                    </div>
                </div>

                <!-- Barres justifiées/non justifiées -->
                <div style="margin-bottom:.6rem;">
                    <div style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.4rem;">Répartition justification</div>
                    <div class="gender-row" style="gap:.6rem;">
                        <span style="font-size:.73rem;color:#1a7a4a;font-weight:700;width:78px;">Justifiées</span>
                        <div class="prog-bar" style="flex:1;">
                            <div class="prog-fill pf-green" style="width:<?= $totalAbsences>0 ? round($justifiedAbs/$totalAbsences*100) : 0 ?>%"></div>
                        </div>
                        <span style="font-size:.72rem;color:#1a7a4a;width:30px;text-align:right;"><?= $totalAbsences>0 ? round($justifiedAbs/$totalAbsences*100) : 0 ?>%</span>
                    </div>
                    <div class="gender-row" style="gap:.6rem; margin-top:.35rem;">
                        <span style="font-size:.73rem;color:#c0392b;font-weight:700;width:78px;">Injustifiées</span>
                        <div class="prog-bar" style="flex:1;">
                            <div class="prog-fill pf-red" style="width:<?= $totalAbsences>0 ? round($unjustifiedAbs/$totalAbsences*100) : 0 ?>%"></div>
                        </div>
                        <span style="font-size:.72rem;color:#c0392b;width:30px;text-align:right;"><?= $totalAbsences>0 ? round($unjustifiedAbs/$totalAbsences*100) : 0 ?>%</span>
                    </div>
                </div>

                <!-- Top classes absences -->
                <?php if (!empty($topClassesByAbsences)): ?>
                <div style="margin-top:.9rem;">
                    <div style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.6rem;">Top classes par absences</div>
                    <table class="rpt-table">
                        <thead><tr><th>#</th><th>Classe</th><th>Nb absences</th><th>%</th></tr></thead>
                        <tbody>
                        <?php foreach ($topClassesByAbsences as $i => $tc): ?>
                            <tr>
                                <td>
                                    <span class="rank-badge <?= ['rank-1','rank-2','rank-3'][$i] ?? 'rank-n' ?>"><?= $i+1 ?></span>
                                </td>
                                <td style="font-weight:600;"><?= esc($tc->classe ?? 'N/A') ?></td>
                                <td>
                                    <strong style="color:#c07d00;"><?= $tc->nb_absences ?></strong>
                                </td>
                                <td style="color:#888; font-size:.75rem;">
                                    <?= $totalAbsences>0 ? round($tc->nb_absences/$totalAbsences*100) : 0 ?>%
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Discipline détail -->
        <div class="rpt-card">
            <div class="rpt-card-hdr">
                <div class="hdr-icon ic-red"><i class="fas fa-exclamation-triangle"></i></div>
                <span class="rpt-card-hdr-title">Analyse Disciplinaire</span>
                <a href="<?= base_url('admin/scolarite/discipline?academic_year='.$current_academic_year) ?>"
                   style="margin-left:auto; font-size:.75rem; color:#c0392b; font-weight:600; text-decoration:none;">
                    Voir tout →
                </a>
            </div>
            <div class="rpt-card-body">
                <div class="stat-grid" style="margin-bottom:1rem;">
                    <div class="stat-cell sc-danger">
                        <div class="stat-val"><?= $totalIncidents ?></div>
                        <div class="stat-lbl">Total incidents</div>
                    </div>
                    <div class="stat-cell sc-good">
                        <div class="stat-val" style="color:#1a7a4a;"><?= (int)($pn['notifies']??0) ?></div>
                        <div class="stat-lbl">Parents notifiés</div>
                    </div>
                    <div class="stat-cell sc-warn">
                        <div class="stat-val"><?= $minorInc ?></div>
                        <div class="stat-lbl">Mineurs</div>
                    </div>
                    <div class="stat-cell sc-dark">
                        <div class="stat-val" style="color:#c0392b;"><?= $criticalInc ?></div>
                        <div class="stat-lbl">Critiques</div>
                    </div>
                </div>

                <!-- Barres par type -->
                <div style="margin-bottom:.75rem;">
                    <div style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.4rem;">Répartition par gravité</div>
                    <?php
                    $incTotal = $totalIncidents ?: 1;
                    $rows = [
                        ['label'=>'Mineurs','val'=>$minorInc,'color'=>'#9a6300','bg'=>'pf-amber'],
                        ['label'=>'Majeurs','val'=>$majorInc,'color'=>'#c0392b','bg'=>'pf-red'],
                        ['label'=>'Critiques','val'=>$criticalInc,'color'=>'#3d0000','bg'=>'pf-dark'],
                    ];
                    foreach ($rows as $r): ?>
                        <div class="gender-row" style="gap:.6rem; margin-bottom:.3rem;">
                            <span style="font-size:.73rem;font-weight:700;color:<?= $r['color'] ?>;width:60px;"><?= $r['label'] ?></span>
                            <div class="prog-bar" style="flex:1;">
                                <div class="prog-fill <?= $r['bg'] ?>" style="width:<?= round($r['val']/$incTotal*100) ?>%"></div>
                            </div>
                            <span style="font-size:.72rem;font-weight:700;color:<?= $r['color'] ?>;width:24px;text-align:right;"><?= $r['val'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Top élèves incidents -->
                <?php if (!empty($topStudentsByIncidents)): ?>
                <div style="margin-top:.9rem;">
                    <div style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.6rem;">Élèves avec le plus d'incidents</div>
                    <table class="rpt-table">
                        <thead><tr><th>#</th><th>Élève</th><th>Classe</th><th>Incidents</th></tr></thead>
                        <tbody>
                        <?php foreach ($topStudentsByIncidents as $i => $st): ?>
                            <tr>
                                <td><span class="rank-badge <?= ['rank-1','rank-2','rank-3'][$i] ?? 'rank-n' ?>"><?= $i+1 ?></span></td>
                                <td style="font-weight:600; font-size:.8rem;"><?= esc($st->eleve) ?></td>
                                <td style="font-size:.76rem; color:#888;"><?= esc($st->classe ?? '—') ?></td>
                                <td>
                                    <span style="background:#fdecea; color:#c0392b; border-radius:20px; padding:.18rem .55rem; font-size:.73rem; font-weight:700;"><?= $st->nb_incidents ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- EXPORTS CSV -->
    <div class="rpt-card">
        <div class="rpt-card-hdr">
            <div class="hdr-icon ic-teal"><i class="fas fa-file-csv"></i></div>
            <span class="rpt-card-hdr-title">Exports de Données</span>
            <span style="margin-left:.5rem; font-size:.73rem; color:#888;">Année <?= esc($current_academic_year) ?></span>
        </div>
        <div class="rpt-card-body">
            <div class="export-grid">
                <a href="<?= base_url('admin/scolarite/reports/export/csv?report_type=students&academic_year='.$current_academic_year) ?>"
                   class="export-btn eb-green">
                    <div class="eb-icon"><i class="fas fa-users"></i></div>
                    <div>
                        <div class="eb-title">Liste des Élèves</div>
                        <div class="eb-sub"><?= $totalStudents ?> élèves · CSV complet</div>
                    </div>
                    <i class="fas fa-download" style="margin-left:auto; color:#2d8a40; font-size:.9rem;"></i>
                </a>
                <a href="<?= base_url('admin/scolarite/reports/export/csv?report_type=absences&academic_year='.$current_academic_year) ?>"
                   class="export-btn eb-amber">
                    <div class="eb-icon"><i class="fas fa-calendar-times"></i></div>
                    <div>
                        <div class="eb-title">Historique des Absences</div>
                        <div class="eb-sub"><?= $totalAbsences ?> absences · CSV détaillé</div>
                    </div>
                    <i class="fas fa-download" style="margin-left:auto; color:#c07d00; font-size:.9rem;"></i>
                </a>
                <a href="<?= base_url('admin/scolarite/reports/export/csv?report_type=discipline&academic_year='.$current_academic_year) ?>"
                   class="export-btn eb-red">
                    <div class="eb-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <div class="eb-title">Incidents de Discipline</div>
                        <div class="eb-sub"><?= $totalIncidents ?> incidents · CSV complet</div>
                    </div>
                    <i class="fas fa-download" style="margin-left:auto; color:#c0392b; font-size:.9rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- LIENS RAPIDES -->
    <div class="rpt-card">
        <div class="rpt-card-hdr">
            <div class="hdr-icon ic-teal"><i class="fas fa-bolt"></i></div>
            <span class="rpt-card-hdr-title">Navigation Rapide</span>
        </div>
        <div class="rpt-card-body">
            <div class="qlink-grid">
                <a href="<?= base_url('admin/scolarite/students') ?>" class="qlink">
                    <div class="ql-icon ql-teal"><i class="fas fa-users"></i></div>
                    <span>Gestion des Élèves</span>
                </a>
                <a href="<?= base_url('admin/scolarite/students/create') ?>" class="qlink">
                    <div class="ql-icon ql-green"><i class="fas fa-user-plus"></i></div>
                    <span>Nouvel Élève</span>
                </a>
                <a href="<?= base_url('admin/scolarite/absences') ?>" class="qlink">
                    <div class="ql-icon ql-amber"><i class="fas fa-calendar-times"></i></div>
                    <span>Gestion Absences</span>
                </a>
                <a href="<?= base_url('admin/scolarite/absences/create') ?>" class="qlink">
                    <div class="ql-icon ql-amber"><i class="fas fa-plus-circle"></i></div>
                    <span>Saisir une Absence</span>
                </a>
                <a href="<?= base_url('admin/scolarite/discipline') ?>" class="qlink">
                    <div class="ql-icon ql-red"><i class="fas fa-gavel"></i></div>
                    <span>Module Discipline</span>
                </a>
                <a href="<?= base_url('admin/scolarite/discipline/create') ?>" class="qlink">
                    <div class="ql-icon ql-red"><i class="fas fa-exclamation-triangle"></i></div>
                    <span>Saisir un Incident</span>
                </a>
                <a href="<?= base_url('admin/scolarite/discipline/notifications') ?>" class="qlink">
                    <div class="ql-icon ql-blue"><i class="fas fa-bell"></i></div>
                    <span>Notifications Discipline</span>
                </a>
                <a href="<?= base_url('admin/scolarite') ?>" class="qlink">
                    <div class="ql-icon ql-teal"><i class="fas fa-tachometer-alt"></i></div>
                    <span>Tableau de Bord Scolarité</span>
                </a>
                <a href="<?= base_url('admin/dashboard') ?>" class="qlink">
                    <div class="ql-icon ql-purple"><i class="fas fa-home"></i></div>
                    <span>Tableau de Bord Principal</span>
                </a>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
