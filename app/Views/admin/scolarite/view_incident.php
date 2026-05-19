<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* === DISCIPLINE VIEW — Charte LyCol Rouge-Sombre === */
.disc-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
.disc-hero { background:linear-gradient(135deg,#3d0000 0%,#8b1a1a 55%,#c0392b 100%); border-radius:18px; box-shadow:0 16px 40px rgba(61,0,0,.32); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
.disc-hero::before { content:''; position:absolute; top:-70px; right:-70px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.05); }
.disc-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
.disc-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.5rem; }
.disc-hero .hero-title { font-size:1.7rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .45rem; }
.disc-hero .hero-sub { font-size:.875rem; color:rgba(255,255,255,.88); margin:0 0 1rem; }
.disc-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; font-weight:600; }
.disc-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
.disc-hero .btn-accent { background:#ffd166; border:none; color:#3d0000; font-weight:700; border-radius:9px; }
.disc-hero .btn-accent:hover { background:#ffdc88; color:#3d0000; }

/* Student strip */
.student-strip { display:flex; align-items:center; gap:1rem; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); border-radius:12px; padding:.85rem 1.1rem; margin-top:1rem; }
.stu-avatar { width:52px; height:52px; border-radius:50%; background:rgba(255,255,255,.25); border:2px solid rgba(255,255,255,.4); display:flex; align-items:center; justify-content:center; font-size:1.25rem; font-weight:800; color:#fff; flex-shrink:0; }
.stu-name { font-weight:800; font-size:1.05rem; color:#fff; }
.stu-meta { font-size:.78rem; color:rgba(255,255,255,.75); display:flex; gap:.65rem; flex-wrap:wrap; margin-top:.15rem; }
.stu-meta span { display:flex; align-items:center; gap:.3rem; }

/* KPI strip */
.kpi-strip { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
@media(max-width:1023px){ .kpi-strip{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px)  { .kpi-strip{ grid-template-columns:1fr; } }
.kpi-cell { border-radius:14px; padding:1.2rem 1.1rem; display:flex; align-items:center; gap:.85rem; box-shadow:0 3px 16px rgba(0,0,0,.08); }
.kpi-cell.kc-type     { background:linear-gradient(135deg,#3d0000,#8b1a1a); }
.kpi-cell.kc-date     { background:linear-gradient(135deg,#1a3d1a,#2d6a2d); }
.kpi-cell.kc-notif    { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); }
.kpi-cell.kc-sanction { background:linear-gradient(135deg,#4a3000,#8b5e00); }
.kpi-cell.kc-minor    { background:linear-gradient(135deg,#6b4800,#c07d00); }
.kpi-cell.kc-critical { background:linear-gradient(135deg,#1a1a1a,#4a0000); }
.kpi-icon { width:46px; height:46px; border-radius:11px; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:#fff; flex-shrink:0; }
.kpi-val { font-size:1.4rem; font-weight:800; color:#fff; line-height:1.2; }
.kpi-lbl { font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.75); }

/* Cards */
.disc-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.07); overflow:hidden; }
.disc-card-hdr { padding:.9rem 1.4rem; border-bottom:2px solid #f2f2f2; background:linear-gradient(90deg,#fff5f5,#fff); display:flex; align-items:center; gap:.65rem; }
.disc-card-hdr .hdr-icon { width:32px; height:32px; border-radius:8px; background:linear-gradient(135deg,#3d0000,#8b1a1a); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.82rem; flex-shrink:0; }
.disc-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; }
.disc-card-body { padding:1.25rem 1.4rem; }

/* Detail row */
.detail-grid { display:grid; gap:.65rem; }
.detail-row { display:flex; align-items:flex-start; gap:.75rem; padding:.65rem .75rem; border-radius:9px; background:#fafafa; border:1px solid #f2f2f2; }
.detail-row .dr-label { width:140px; font-size:.76rem; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:.05em; flex-shrink:0; padding-top:.1rem; }
.detail-row .dr-val { flex:1; font-size:.88rem; color:#363636; font-weight:500; }

/* Incident type badges */
.it-badge { display:inline-flex; align-items:center; gap:.4rem; padding:.32rem .85rem; border-radius:20px; font-size:.78rem; font-weight:700; }
.it-minor    { background:#fff8e6; color:#9a6300; border:1px solid #e59b00; }
.it-major    { background:#fdecea; color:#8b1a1a; border:1px solid #c0392b; }
.it-critical { background:#2a0000; color:#ff9999; border:1px solid #660000; }

/* Notif badge */
.notif-yes { background:#e6f9f0; color:#1a7a4a; border:1px solid #a7e5c5; border-radius:20px; padding:.25rem .7rem; font-size:.75rem; font-weight:700; }
.notif-no  { background:#f5f5f5; color:#888; border:1px solid #ddd; border-radius:20px; padding:.25rem .7rem; font-size:.75rem; font-weight:700; }

/* History table */
.hist-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.hist-table thead th { padding:.6rem .75rem; font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; }
.hist-table tbody td { padding:.7rem .75rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
.hist-table tbody tr:last-child td { border-bottom:none; }
.hist-table tbody tr:hover td { background:#fff5f5; }

/* Danger zone */
.danger-zone { background:linear-gradient(135deg,#fff5f5,#fdecea); border:2px solid #f5c6c2; border-radius:14px; padding:1.25rem 1.4rem; }
.danger-title { font-weight:800; color:#c0392b; font-size:.9rem; display:flex; align-items:center; gap:.5rem; margin-bottom:.75rem; }
.btn-delete { background:linear-gradient(135deg,#8b1a1a,#c0392b); border:none; color:#fff; font-weight:700; border-radius:9px; padding:.6rem 1.4rem; font-size:.85rem; }
.btn-delete:hover { opacity:.9; color:#fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$itLabel   = ['MINOR'=>'Mineur','MAJOR'=>'Majeur','CRITICAL'=>'Critique'];
$itIcon    = ['MINOR'=>'fa-exclamation-circle','MAJOR'=>'fa-exclamation-triangle','CRITICAL'=>'fa-skull-crossbones'];
$itBadge   = ['MINOR'=>'it-minor','MAJOR'=>'it-major','CRITICAL'=>'it-critical'];
$kpiCls    = ['MINOR'=>'kc-minor','MAJOR'=>'kc-type','CRITICAL'=>'kc-critical'];
$type      = $incident->incident_type;
$initials  = mb_strtoupper(mb_substr($incident->first_name,0,1).''.mb_substr($incident->last_name,0,1));
?>

<div class="disc-shell">

    <!-- HERO -->
    <div class="disc-hero">
        <div style="position:relative;z-index:1;">
            <div class="eyebrow"><i class="fas fa-exclamation-triangle"></i> &nbsp;Incident #<?= $incident->id ?> — LyCol Discipline</div>
            <h1 class="hero-title">
                Incident <?= $itLabel[$type] ?? $type ?>
                <span style="opacity:.7; font-size:1.1rem;">— <?= date('d/m/Y', strtotime($incident->incident_date)) ?></span>
            </h1>
            <p class="hero-sub">Fiche détaillée de l'incident disciplinaire enregistrée conformément au règlement intérieur MINESEC.</p>
            <div style="display:flex; gap:.65rem; flex-wrap:wrap;">
                <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-ghost is-small">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Liste</span>
                </a>
                <a href="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/edit') ?>" class="button btn-accent is-small">
                    <span class="icon"><i class="fas fa-edit"></i></span>
                    <span>Modifier</span>
                </a>
                <?php if (!$incident->notification_sent): ?>
                    <a href="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/notify') ?>" class="button btn-ghost is-small">
                        <span class="icon"><i class="fas fa-bell"></i></span>
                        <span>Notifier les parents</span>
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('admin/scolarite/students/'.$incident->student_id.'/view') ?>" class="button btn-ghost is-small">
                    <span class="icon"><i class="fas fa-user-graduate"></i></span>
                    <span>Profil élève</span>
                </a>
            </div>

            <!-- Student strip -->
            <div class="student-strip">
                <div class="stu-avatar"><?= esc($initials) ?></div>
                <div style="flex:1;">
                    <div class="stu-name"><?= esc($incident->last_name.' '.$incident->first_name) ?></div>
                    <div class="stu-meta">
                        <span><i class="fas fa-id-card"></i><?= esc($incident->matricule) ?></span>
                        <?php if (!empty($incident->class_name)): ?>
                            <span><i class="fas fa-chalkboard-teacher"></i><?= esc($incident->class_name) ?></span>
                        <?php endif; ?>
                        <span><i class="fas fa-exclamation-triangle"></i><?= $totalIncidents ?> incident(s) total</span>
                        <span><i class="fas fa-user-clock"></i><?= $totalAbsences ?> absence(s) enregistrée(s)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-success is-light"><button class="delete" onclick="this.parentElement.remove()"></button><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger is-light"><button class="delete" onclick="this.parentElement.remove()"></button><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- KPI STRIP -->
    <div class="kpi-strip">
        <div class="kpi-cell <?= $kpiCls[$type] ?? 'kc-type' ?>">
            <div class="kpi-icon"><i class="fas <?= $itIcon[$type] ?>"></i></div>
            <div>
                <div class="kpi-val"><?= $itLabel[$type] ?? $type ?></div>
                <div class="kpi-lbl">Gravité incident</div>
            </div>
        </div>
        <div class="kpi-cell kc-date">
            <div class="kpi-icon"><i class="fas fa-calendar-alt"></i></div>
            <div>
                <div class="kpi-val"><?= date('d/m/Y', strtotime($incident->incident_date)) ?></div>
                <div class="kpi-lbl"><?= $incident->incident_time ? date('H:i', strtotime($incident->incident_time)) : 'Heure N/A' ?></div>
            </div>
        </div>
        <div class="kpi-cell kc-notif">
            <div class="kpi-icon"><i class="fas fa-bell"></i></div>
            <div>
                <div class="kpi-val"><?= $incident->notification_sent ? 'Envoyée' : 'Non envoyée' ?></div>
                <div class="kpi-lbl">Notif. parents</div>
            </div>
        </div>
        <div class="kpi-cell kc-sanction">
            <div class="kpi-icon"><i class="fas fa-gavel"></i></div>
            <div>
                <div class="kpi-val"><?= $incident->sanction_duration ?: '—' ?></div>
                <div class="kpi-lbl">Durée sanction</div>
            </div>
        </div>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div style="display:grid; grid-template-columns:1fr 380px; gap:1.25rem;">

        <!-- COL PRINCIPALE -->
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <!-- Détails de l'incident -->
            <div class="disc-card">
                <div class="disc-card-hdr">
                    <div class="hdr-icon"><i class="fas fa-file-alt"></i></div>
                    <span class="disc-card-hdr-title">Détails de l'Incident</span>
                </div>
                <div class="disc-card-body">
                    <div class="detail-grid">
                        <div class="detail-row">
                            <span class="dr-label">Type</span>
                            <span class="dr-val">
                                <span class="it-badge <?= $itBadge[$type] ?? '' ?>">
                                    <i class="fas <?= $itIcon[$type] ?>"></i>
                                    <?= $itLabel[$type] ?? $type ?>
                                </span>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="dr-label">Date & Heure</span>
                            <span class="dr-val">
                                <strong><?= date('d/m/Y', strtotime($incident->incident_date)) ?></strong>
                                <?php if ($incident->incident_time): ?>
                                    &nbsp;à&nbsp;<strong><?= date('H:i', strtotime($incident->incident_time)) ?></strong>
                                <?php endif; ?>
                            </span>
                        </div>
                        <?php if ($incident->location): ?>
                        <div class="detail-row">
                            <span class="dr-label">Lieu</span>
                            <span class="dr-val"><i class="fas fa-map-marker-alt" style="color:#c0392b;margin-right:.35rem;"></i><?= esc($incident->location) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="detail-row" style="align-items:flex-start;">
                            <span class="dr-label">Description</span>
                            <span class="dr-val" style="white-space:pre-wrap; line-height:1.6;"><?= esc($incident->description) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sanction -->
            <div class="disc-card">
                <div class="disc-card-hdr">
                    <div class="hdr-icon"><i class="fas fa-gavel"></i></div>
                    <span class="disc-card-hdr-title">Sanction Appliquée</span>
                </div>
                <div class="disc-card-body">
                    <div class="detail-grid">
                        <div class="detail-row" style="align-items:flex-start;">
                            <span class="dr-label">Nature</span>
                            <span class="dr-val" style="white-space:pre-wrap; line-height:1.6;"><?= esc($incident->sanction) ?></span>
                        </div>
                        <?php if ($incident->sanction_duration): ?>
                        <div class="detail-row">
                            <span class="dr-label">Durée</span>
                            <span class="dr-val"><i class="fas fa-hourglass-half" style="color:#8b5e00;margin-right:.35rem;"></i><?= esc($incident->sanction_duration) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Témoins & Notification -->
            <div class="disc-card">
                <div class="disc-card-hdr">
                    <div class="hdr-icon"><i class="fas fa-users"></i></div>
                    <span class="disc-card-hdr-title">Témoins & Communication Parents</span>
                </div>
                <div class="disc-card-body">
                    <div class="detail-grid">
                        <?php if ($incident->witnesses): ?>
                        <div class="detail-row" style="align-items:flex-start;">
                            <span class="dr-label">Témoins</span>
                            <span class="dr-val"><?= esc($incident->witnesses) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="detail-row">
                            <span class="dr-label">Parents informés</span>
                            <span class="dr-val">
                                <?php if ($incident->parent_notified): ?>
                                    <span class="notif-yes"><i class="fas fa-check-circle"></i> Oui</span>
                                <?php else: ?>
                                    <span class="notif-no"><i class="fas fa-times-circle"></i> Non</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="dr-label">Notification app</span>
                            <span class="dr-val">
                                <?php if ($incident->notification_sent): ?>
                                    <span class="notif-yes"><i class="fas fa-bell"></i> Envoyée</span>
                                <?php else: ?>
                                    <span class="notif-no"><i class="fas fa-bell-slash"></i> Non envoyée</span>
                                    &nbsp;
                                    <a href="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/notify') ?>"
                                       class="button is-small" style="border-color:#c0392b;color:#c0392b;font-weight:700;">
                                        <span class="icon"><i class="fas fa-paper-plane"></i></span>
                                        <span>Envoyer maintenant</span>
                                    </a>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="dr-label">Année acad.</span>
                            <span class="dr-val"><strong><?= esc($incident->academic_year ?? $current_academic_year) ?></strong></span>
                        </div>
                        <div class="detail-row">
                            <span class="dr-label">Enregistré le</span>
                            <span class="dr-val"><?= $incident->created_at ? date('d/m/Y \à H:i', strtotime($incident->created_at)) : '—' ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zone dangereuse -->
            <div class="danger-zone">
                <div class="danger-title">
                    <i class="fas fa-trash-alt"></i> Zone de Suppression
                </div>
                <p style="font-size:.83rem; color:#666; margin-bottom:.85rem;">
                    La suppression de cet incident est définitive et irréversible. Cette action doit être réservée aux erreurs de saisie.
                </p>
                <form action="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/delete') ?>" method="post"
                      onsubmit="return confirm('Supprimer définitivement cet incident ? Cette action est irréversible.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="button btn-delete">
                        <span class="icon"><i class="fas fa-trash-alt"></i></span>
                        <span>Supprimer cet incident</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- SIDEBAR : profil élève + historique -->
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <!-- Profil rapide élève -->
            <div class="disc-card">
                <div class="disc-card-hdr">
                    <div class="hdr-icon"><i class="fas fa-user-graduate"></i></div>
                    <span class="disc-card-hdr-title">Profil de l'Élève</span>
                </div>
                <div class="disc-card-body">
                    <div style="text-align:center; margin-bottom:1rem;">
                        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#3d0000,#8b1a1a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.35rem;font-weight:800;margin:0 auto .6rem;"><?= esc($initials) ?></div>
                        <div style="font-weight:800;font-size:.98rem;color:#363636;"><?= esc($incident->last_name.' '.$incident->first_name) ?></div>
                        <div style="font-size:.76rem;color:#888;"><?= esc($incident->matricule) ?></div>
                        <?php if (!empty($incident->class_name)): ?>
                            <span class="tag is-info is-light" style="margin-top:.4rem;"><?= esc($incident->class_name) ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.6rem; margin-bottom:.9rem;">
                        <div style="text-align:center; background:#fff5f5; border-radius:10px; padding:.6rem; border:1px solid #fde;">
                            <div style="font-size:1.4rem;font-weight:800;color:#c0392b;"><?= $totalIncidents ?></div>
                            <div style="font-size:.68rem;color:#888;text-transform:uppercase;letter-spacing:.06em;">Incidents</div>
                        </div>
                        <div style="text-align:center; background:#f0f8ff; border-radius:10px; padding:.6rem; border:1px solid #dbeafe;">
                            <div style="font-size:1.4rem;font-weight:800;color:#1f7a8c;"><?= $totalAbsences ?></div>
                            <div style="font-size:.68rem;color:#888;text-transform:uppercase;letter-spacing:.06em;">Absences</div>
                        </div>
                    </div>
                    <a href="<?= base_url('admin/scolarite/students/'.$incident->student_id.'/view') ?>"
                       class="button is-fullwidth is-small" style="border-color:#8b1a1a;color:#8b1a1a;font-weight:700;">
                        <span class="icon"><i class="fas fa-external-link-alt"></i></span>
                        <span>Voir fiche élève complète</span>
                    </a>
                </div>
            </div>

            <!-- Historique des incidents -->
            <div class="disc-card">
                <div class="disc-card-hdr">
                    <div class="hdr-icon"><i class="fas fa-history"></i></div>
                    <span class="disc-card-hdr-title">Historique Incidents</span>
                </div>
                <div class="disc-card-body" style="padding:0;">
                    <?php if (empty($incidentHistory)): ?>
                        <div style="padding:1.25rem 1.4rem; text-align:center; color:#999; font-size:.84rem;">
                            <i class="fas fa-check-circle" style="font-size:1.5rem;color:#2d6a2d;margin-bottom:.5rem;display:block;"></i>
                            Aucun autre incident enregistré
                        </div>
                    <?php else: ?>
                        <table class="hist-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Lieu</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($incidentHistory as $h): ?>
                                    <?php $hType = $h->incident_type; ?>
                                    <tr>
                                        <td style="white-space:nowrap;"><?= date('d/m/Y', strtotime($h->incident_date)) ?></td>
                                        <td>
                                            <span class="it-badge <?= $itBadge[$hType] ?? '' ?>" style="font-size:.65rem;padding:.18rem .55rem;">
                                                <?= $itLabel[$hType] ?? $hType ?>
                                            </span>
                                        </td>
                                        <td style="font-size:.78rem;color:#888;"><?= $h->location ? esc(mb_substr($h->location,0,18)).'…' : '—' ?></td>
                                        <td>
                                            <a href="<?= base_url('admin/scolarite/discipline/'.$h->id.'/view') ?>"
                                               class="button is-small" style="padding:.2rem .5rem;font-size:.72rem;" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if ($totalIncidents > count($incidentHistory) + 1): ?>
                            <div style="padding:.75rem 1rem; text-align:center; border-top:1px solid #f5f5f5;">
                                <a href="<?= base_url('admin/scolarite/discipline?student_id='.$incident->student_id) ?>"
                                   style="font-size:.78rem;color:#c0392b;font-weight:600;">
                                    Voir tous les incidents →
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
