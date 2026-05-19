<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.absv-shell { display:flex; flex-direction:column; gap:1.25rem; margin-bottom:2rem; }

/* ── Hero ──────────────────────────────────────────────── */
.absv-hero {
    background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 55%, #2a9d8f 100%);
    color:#fff; border-radius:18px; padding:1.9rem 2rem; position:relative; overflow:hidden;
    box-shadow:0 16px 40px rgba(15,76,92,.30);
}
.absv-hero::before { content:''; position:absolute; top:-70px; right:-60px; width:240px; height:240px;
    border-radius:50%; background:rgba(255,255,255,.07); }
.absv-hero .ey  { font-size:.67rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.8; margin-bottom:.5rem; }
.absv-hero .tt  { font-size:1.58rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
.absv-hero .sb  { font-size:.84rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 .85rem; }
.absv-hero .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); }
.absv-hero .btn-ghost { background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:8px; }
.absv-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
.absv-hero .btn-danger { background:rgba(220,38,38,.65); border:1px solid rgba(220,38,38,.5); color:#fff; border-radius:8px; }
.absv-hero .btn-danger:hover { background:rgba(220,38,38,.85); color:#fff; }

/* ── KPI strip ─────────────────────────────────────────── */
.kpi-strip { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.85rem; }
@media(max-width:860px){ .kpi-strip { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:560px){ .kpi-strip { grid-template-columns:repeat(2,minmax(0,1fr)); } }
.kpi-box  { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.06); padding:1rem 1.1rem; text-align:center; position:relative; overflow:hidden; }
.kpi-box::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
.kpi-total::before   { background:linear-gradient(90deg,#0f4c5c,#2a9d8f); }
.kpi-just::before    { background:linear-gradient(90deg,#16a34a,#4ade80); }
.kpi-unjust::before  { background:linear-gradient(90deg,#dc2626,#f87171); }
.kpi-halfday::before { background:linear-gradient(90deg,#d97706,#fbbf24); }
.kpi-box .v  { font-size:1.7rem; font-weight:800; line-height:1; margin-bottom:.2rem; }
.kpi-total .v   { color:#0f4c5c; }
.kpi-just .v    { color:#16a34a; }
.kpi-unjust .v  { color:#dc2626; }
.kpi-halfday .v { color:#d97706; }
.kpi-box .l  { font-size:.65rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.06em; }

/* ── Panels ────────────────────────────────────────────── */
.panel    { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
.panel-h  { padding:.9rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.panel-ic { width:32px; height:32px; border-radius:9px; background:linear-gradient(135deg,#0f4c5c,#2a9d8f); color:#fff;
            display:flex; align-items:center; justify-content:center; font-size:.8rem; flex-shrink:0; }
.panel-tl { font-size:.92rem; font-weight:700; color:#1a2b3c; }
.panel-b  { padding:1.1rem 1.25rem; }

.info-row { display:flex; justify-content:space-between; align-items:center; gap:1rem;
            padding:.52rem 0; border-bottom:1px dashed #f1f1f1; }
.info-row:last-child { border-bottom:none; }
.il { font-size:.73rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.05em; }
.iv { font-size:.85rem; color:#1e293b; font-weight:600; text-align:right; }

/* ── Badges ────────────────────────────────────────────── */
.badge     { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .62rem; border-radius:18px; font-size:.72rem; font-weight:700; }
.b-yes     { background:#dcfce7; color:#166534; border:1px solid #86efac; }
.b-no      { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
.b-period  { background:#e0f2fe; color:#0369a1; border:1px solid #7dd3fc; }

/* ── Motif block ───────────────────────────────────────── */
.motif-box { background:linear-gradient(135deg,#f0f9fc,#e8f7f5); border:1px solid #b2d8de;
             border-radius:12px; padding:1rem 1.2rem; font-size:.85rem; color:#1e293b; line-height:1.65; }
.motif-box strong { color:#0f4c5c; display:block; margin-bottom:.4rem; font-size:.77rem; text-transform:uppercase; letter-spacing:.05em; }

/* ── Danger zone ───────────────────────────────────────── */
.danger-zone { background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:1rem 1.2rem; }
.danger-zone .dz-title { font-size:.78rem; font-weight:800; color:#991b1b; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.65rem; }
.btn-del { background:#dc2626; color:#fff; border:none; border-radius:9px; padding:.65rem 1.25rem;
           font-weight:700; font-size:.84rem; cursor:pointer; transition:opacity .18s; }
.btn-del:hover { opacity:.85; color:#fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$frDays     = ['Sunday'=>'Dimanche','Monday'=>'Lundi','Tuesday'=>'Mardi','Wednesday'=>'Mercredi',
                'Thursday'=>'Jeudi','Friday'=>'Vendredi','Saturday'=>'Samedi'];
$dayName    = $frDays[date('l', strtotime($absence->date))] ?? date('l', strtotime($absence->date));
$periodMap  = ['MORNING' => 'Matin', 'AFTERNOON' => 'Après-midi', 'FULL_DAY' => 'Journée complète'];
$periodLabel = $periodMap[$absence->period ?? 'FULL_DAY'] ?? ($absence->period ?? '—');

$stats = $studentAbsenceStats ?? null;
$totalAbs    = (int)($stats->total_absences  ?? 0);
$justCount   = (int)($stats->justified_count ?? 0);
$unjustCount = (int)($stats->unjustified_count ?? 0);
$halfDays    = (int)($stats->total_half_days  ?? 0);
?>
<div class="absv-shell">

    <!-- ─── HERO ──────────────────────────────────────────────── -->
    <section class="absv-hero">
        <p class="ey"><i class="fas fa-calendar-check" style="margin-right:6px;"></i>Scolarité · Détail absence</p>
        <h1 class="tt">Absence #<?= (int)$absence->id ?></h1>
        <p class="sb">
            Élève: <strong style="color:#a8e6df;"><?= esc(($absence->last_name ?? '') . ' ' . ($absence->first_name ?? '')) ?></strong>
            &nbsp;·&nbsp; <strong style="color:#a8e6df;"><?= esc($absence->matricule ?? '—') ?></strong>
            <?php if (!empty($absence->class_name)): ?>
            &nbsp;·&nbsp; Classe: <strong style="color:#ffe4a0;"><?= esc($absence->class_name) ?></strong>
            <?php endif; ?>
        </p>
        <div class="tags">
            <span class="tag"><i class="fas fa-calendar-day mr-1"></i><?= date('d/m/Y', strtotime($absence->date)) ?> (<?= esc($dayName) ?>)</span>
            <span class="tag"><i class="fas fa-clock mr-1"></i><?= esc($periodLabel) ?></span>
            <span class="tag <?= $absence->justified ? 'is-success' : 'is-danger' ?>" style="background:<?= $absence->justified ? 'rgba(22,163,74,.3)' : 'rgba(220,38,38,.3)' ?>; border-color:<?= $absence->justified ? 'rgba(22,163,74,.4)' : 'rgba(220,38,38,.4)' ?>;">
                <i class="fas <?= $absence->justified ? 'fa-check-circle' : 'fa-times-circle' ?> mr-1"></i>
                <?= $absence->justified ? 'Justifiée' : 'Non justifiée' ?>
            </span>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/absences/' . $absence->id . '/edit') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-pen"></i></span><span>Modifier</span>
            </a>
            <a href="<?= base_url('admin/scolarite/students/' . $absence->student_id . '/view') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-user-graduate"></i></span><span>Profil élève</span>
            </a>
            <a href="<?= base_url('admin/scolarite/absences') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour liste</span>
            </a>
        </div>
    </section>

    <!-- ─── KPI STRIP ─────────────────────────────────────────── -->
    <div class="kpi-strip">
        <div class="kpi-box kpi-total">
            <div class="v"><?= $totalAbs ?></div>
            <div class="l">Total absences élève</div>
        </div>
        <div class="kpi-box kpi-just">
            <div class="v"><?= $justCount ?></div>
            <div class="l">Justifiées</div>
        </div>
        <div class="kpi-box kpi-unjust">
            <div class="v"><?= $unjustCount ?></div>
            <div class="l">Non justifiées</div>
        </div>
        <div class="kpi-box kpi-halfday">
            <div class="v"><?= $halfDays ?></div>
            <div class="l">Demi-journées cumulées</div>
        </div>
    </div>

    <!-- ─── DETAIL COLUMNS ────────────────────────────────────── -->
    <div class="columns is-variable is-5">
        <div class="column is-5-desktop">

            <!-- Élève concerné -->
            <div class="panel" style="margin-bottom:1rem;">
                <div class="panel-h">
                    <div class="panel-ic"><i class="fas fa-user-graduate"></i></div>
                    <div class="panel-tl">Élève concerné</div>
                </div>
                <div class="panel-b">
                    <div class="info-row">
                        <span class="il">Matricule</span>
                        <span class="iv"><?= esc($absence->matricule ?? '—') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="il">Nom</span>
                        <span class="iv"><?= esc($absence->last_name ?? '—') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="il">Prénom</span>
                        <span class="iv"><?= esc($absence->first_name ?? '—') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="il">Classe</span>
                        <span class="iv"><?= esc($absence->class_name ?? 'N/A') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="il">Taux absence</span>
                        <span class="iv">
                            <?php if ($totalAbs > 0): ?>
                            <span class="badge <?= $unjustCount > 10 ? 'b-no' : 'b-yes' ?>">
                                <?= $unjustCount ?> NJ / <?= $totalAbs ?> total
                            </span>
                            <?php else: ?>
                            <span class="badge b-yes">Aucune absence</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Zone de suppression -->
            <div class="danger-zone">
                <div class="dz-title"><i class="fas fa-trash-alt mr-1"></i>Supprimer cette absence</div>
                <p style="font-size:.78rem; color:#7f1d1d; margin-bottom:.75rem; line-height:1.5;">
                    Cette action est irréversible. L'absence sera définitivement retirée du dossier élève et des rapports.
                </p>
                <form action="<?= base_url('admin/scolarite/absences/' . $absence->id . '/delete') ?>" method="post"
                      onsubmit="return confirm('Supprimer définitivement l\'absence #<?= (int)$absence->id ?> ?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="button btn-del">
                        <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                        <span>Supprimer l'absence</span>
                    </button>
                </form>
            </div>

        </div>

        <div class="column is-7-desktop">

            <!-- Informations absence -->
            <div class="panel" style="margin-bottom:1rem;">
                <div class="panel-h">
                    <div class="panel-ic"><i class="fas fa-info-circle"></i></div>
                    <div class="panel-tl">Informations de l'absence</div>
                </div>
                <div class="panel-b">
                    <div class="info-row">
                        <span class="il">Date</span>
                        <span class="iv"><?= date('d/m/Y', strtotime($absence->date)) ?> — <?= esc($dayName) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="il">Période</span>
                        <span class="iv">
                            <span class="badge b-period">
                                <i class="fas fa-clock"></i> <?= esc($periodLabel) ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="il">Justification</span>
                        <span class="iv">
                            <span class="badge <?= $absence->justified ? 'b-yes' : 'b-no' ?>">
                                <i class="fas <?= $absence->justified ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                <?= $absence->justified ? 'Justifiée' : 'Non justifiée' ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="il">Saisie le</span>
                        <span class="iv"><?= !empty($absence->created_at) ? date('d/m/Y H:i', strtotime($absence->created_at)) : '—' ?></span>
                    </div>
                    <?php if (!empty($absence->updated_at) && $absence->updated_at !== $absence->created_at): ?>
                    <div class="info-row">
                        <span class="il">Modifié le</span>
                        <span class="iv"><?= date('d/m/Y H:i', strtotime($absence->updated_at)) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Motif -->
            <div class="motif-box">
                <strong><i class="fas fa-comment-alt mr-1"></i>Motif de l'absence</strong>
                <?= nl2br(esc($absence->reason ?? 'Aucun motif précisé.')) ?>
            </div>

        </div>
    </div>

</div>
<?= $this->endSection() ?>
