<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.view-shell { max-width:1000px; margin:0 auto 2.5rem; display:flex; flex-direction:column; gap:1.3rem; }
.view-hero { background:linear-gradient(135deg,#1a237e 0%,#3949ab 55%,#1565c0 100%); border-radius:16px; padding:1.7rem 2rem; color:#fff; position:relative; overflow:hidden; box-shadow:0 14px 36px rgba(26,35,126,.27); }
.view-hero::before { content:''; position:absolute; top:-70px; right:-50px; width:260px; height:260px; border-radius:50%; background:rgba(255,255,255,.06); }
.vh-eyebrow { font-size:.65rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.75; margin-bottom:.45rem; }
.vh-title   { font-size:1.6rem; font-weight:800; color:#fff; margin:0 0 .3rem; }
.vh-sub     { font-size:.82rem; color:rgba(255,255,255,.85); margin-bottom:1rem; }
.vh-badge-code { background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.3); border-radius:8px; padding:.25rem .75rem; font-size:.85rem; font-weight:800; color:#ffd166; display:inline-block; margin-bottom:.65rem; }
.vh-back { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; font-size:.78rem; font-weight:700; }
.vh-edit { background:#ffd166; border:none; color:#1a237e; border-radius:8px; font-size:.78rem; font-weight:700; }
.vh-edit:hover { background:#ffbc2e; }
/* KPI row */
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.9rem; }
@media(max-width:800px){ .kpi-row{grid-template-columns:repeat(2,1fr);} }
.kpi-cell { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.06); padding:1rem; text-align:center; }
.kpi-cell .kv { font-size:1.6rem; font-weight:800; color:#1a237e; line-height:1; }
.kpi-cell .kl { font-size:.67rem; font-weight:600; color:#999; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }
/* Info panel */
.info-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.info-panel-hdr { padding:.85rem 1.3rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.ip-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#1a237e,#3949ab); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.74rem; flex-shrink:0; }
.ip-title { font-weight:700; font-size:.88rem; color:#363636; }
.info-row { display:flex; justify-content:space-between; align-items:center; padding:.65rem 1.3rem; border-bottom:1px solid #f8f8f8; }
.info-row:last-child { border-bottom:none; }
.ir-label { font-size:.76rem; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:.05em; }
.ir-value { font-size:.84rem; color:#1a1a2e; font-weight:600; }
.coeff-display { display:flex; align-items:center; gap:.65rem; }
.coeff-bar-bg { height:6px; background:#f0f0f0; border-radius:3px; width:100px; }
.coeff-bar-fill { height:6px; background:linear-gradient(90deg,#1a237e,#3949ab); border-radius:3px; }
.coeff-num { font-size:1rem; font-weight:800; color:#1a237e; }
.status-badge-active { background:#e9f7ef; color:#27ae60; border-radius:20px; font-size:.73rem; font-weight:700; padding:.2rem .65rem; display:inline-flex; align-items:center; gap:.3rem; }
.status-badge-inactive { background:#fef5f5; color:#e74c3c; border-radius:20px; font-size:.73rem; font-weight:700; padding:.2rem .65rem; display:inline-flex; align-items:center; gap:.3rem; }
/* Assignation table */
.at-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.at-table thead th { background:#f8f9ff; color:#3949ab; font-weight:700; font-size:.68rem; text-transform:uppercase; padding:.6rem .9rem; border-bottom:1px solid #ededf8; text-align:left; }
.at-table tbody td { padding:.65rem .9rem; border-bottom:1px solid #f8f8f8; color:#333; vertical-align:middle; }
.at-table tbody tr:last-child td { border-bottom:none; }
.at-table tbody tr:hover td { background:#fafaff; }
.badge-principal { background:#fffbee; color:#9a6300; border:1px solid #ffd980; border-radius:20px; font-size:.67rem; font-weight:700; padding:.1rem .45rem; }
.badge-suppl { background:#f5f5f5; color:#888; border-radius:20px; font-size:.67rem; font-weight:600; padding:.1rem .45rem; }
.empty-msg { text-align:center; padding:1.5rem; color:#bbb; font-size:.82rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$nb_classes     = (int)($subject['nb_classes']    ?? 0);
$nb_assignments = (int)($subject['nb_assignments'] ?? 0);
$nb_timetables  = (int)($subject['nb_timetables']  ?? 0);
$nb_grades      = (int)($subject['nb_grades']      ?? 0);
?>
<div class="view-shell">

    <?php if (!empty($etudes_year_fallback) && !empty($etudes_fallback_message)): ?>
    <article class="message is-warning is-light" style="border-radius:10px;">
        <div class="message-body">
            <strong>Contexte académique :</strong> <?= esc($etudes_fallback_message) ?>
        </div>
    </article>
    <?php endif; ?>

    <!-- Hero -->
    <div class="view-hero">
        <div class="columns is-vcentered">
            <div class="column">
                <p class="vh-eyebrow"><i class="fas fa-book-open mr-1"></i>Matière · Module Études · LyCol</p>
                <div><span class="vh-badge-code"><?= esc($subject['code']) ?></span></div>
                <h1 class="vh-title"><?= esc($subject['name']) ?></h1>
                <div class="tags mb-3">
                    <span class="tag is-light">Année: <?= esc($selected_academic_year ?? '') ?></span>
                    <?php if (!empty($selected_academic_year_dates['start']) && !empty($selected_academic_year_dates['end'])): ?>
                    <span class="tag is-light">Période: <?= date('d/m/Y', strtotime($selected_academic_year_dates['start'])) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end'])) ?></span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($subject['description'])): ?>
                <p class="vh-sub"><?= esc($subject['description']) ?></p>
                <?php endif; ?>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/subjects?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button vh-back is-small">
                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Liste</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/subjects/edit/' . $subject['id'] . '?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button vh-edit is-small">
                        <span class="icon is-small"><i class="fas fa-pen"></i></span><span>Modifier</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button vh-back is-small">
                        <span class="icon is-small"><i class="fas fa-user-tie"></i></span><span>Assignations</span>
                    </a>
                </div>
            </div>
            <div class="column is-narrow" style="text-align:right;">
                <div style="font-size:4rem;opacity:.15;"><i class="fas fa-book-open"></i></div>
            </div>
        </div>
    </div>

    <!-- Flash -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="notification is-success is-light" style="border-radius:10px;">
        <button class="delete" onclick="this.parentElement.remove()"></button>
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
    <?php endif; ?>

    <!-- KPI Row -->
    <div class="kpi-row">
        <div class="kpi-cell">
            <div class="kv"><?= number_format((float)$subject['coefficient'],2) ?></div>
            <div class="kl">Coefficient</div>
        </div>
        <div class="kpi-cell">
            <div class="kv"><?= $nb_classes ?></div>
            <div class="kl">Classes</div>
        </div>
        <div class="kpi-cell">
            <div class="kv"><?= $nb_assignments ?></div>
            <div class="kl">Assignations</div>
        </div>
        <div class="kpi-cell">
            <div class="kv"><?= $nb_timetables ?></div>
            <div class="kl">Séances EDT</div>
        </div>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-7-desktop">

            <!-- Informations générales -->
            <div class="info-panel mb-4">
                <div class="info-panel-hdr">
                    <div class="ip-badge"><i class="fas fa-info-circle"></i></div>
                    <span class="ip-title">Informations Générales</span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Nom complet</span>
                    <span class="ir-value"><?= esc($subject['name']) ?></span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Code / Abréviation</span>
                    <span class="ir-value" style="background:#eef0ff;color:#3949ab;border-radius:6px;padding:.15rem .5rem;font-weight:800;"><?= esc($subject['code']) ?></span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Coefficient</span>
                    <div class="coeff-display">
                        <div class="coeff-bar-bg">
                            <div class="coeff-bar-fill" style="width:<?= min(100,($subject['coefficient']/10)*100) ?>%"></div>
                        </div>
                        <span class="coeff-num">×<?= number_format((float)$subject['coefficient'],2) ?></span>
                    </div>
                </div>
                <div class="info-row">
                    <span class="ir-label">Heures / Semaine</span>
                    <span class="ir-value"><?= $subject['hours_per_week'] ? number_format((float)$subject['hours_per_week'],1).'h' : '—' ?></span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Statut</span>
                    <span>
                        <?php if ($subject['is_active']): ?>
                        <span class="status-badge-active"><i class="fas fa-circle" style="font-size:.4rem;"></i> Active</span>
                        <?php else: ?>
                        <span class="status-badge-inactive"><i class="fas fa-circle" style="font-size:.4rem;"></i> Inactive</span>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Créée le</span>
                    <span class="ir-value"><?= date('d/m/Y à H:i', strtotime($subject['created_at'])) ?></span>
                </div>
                <div class="info-row">
                    <span class="ir-label">Dernière modification</span>
                    <span class="ir-value"><?= date('d/m/Y à H:i', strtotime($subject['updated_at'])) ?></span>
                </div>
                <?php if (!empty($subject['description'])): ?>
                <div style="padding:.75rem 1.3rem;border-top:1px solid #f8f8f8;">
                    <span class="ir-label" style="display:block;margin-bottom:.3rem;">Description</span>
                    <p style="font-size:.82rem;color:#555;line-height:1.65;"><?= esc($subject['description']) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Assignations -->
            <div class="info-panel">
                <div class="info-panel-hdr">
                    <div class="ip-badge" style="background:linear-gradient(135deg,#5a1a80,#8e44ad);"><i class="fas fa-user-tie"></i></div>
                    <span class="ip-title">Enseignants Assignés</span>
                    <span style="margin-left:auto;background:#f0e8ff;color:#8e44ad;border-radius:20px;font-size:.68rem;font-weight:700;padding:.15rem .5rem;"><?= $nb_assignments ?></span>
                </div>
                <?php if (!empty($assignments)): ?>
                <table class="at-table">
                    <thead><tr>
                        <th>Enseignant</th><th>Classe</th><th>Statut</th><th>Année</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($assignments as $a): ?>
                    <tr>
                        <td style="font-weight:700;color:#1a1a2e;"><?= esc($a['first_name'] . ' ' . $a['last_name']) ?></td>
                        <td><?= esc($a['class_name'] ?? '—') ?></td>
                        <td>
                            <?php if ($a['is_principal']): ?>
                            <span class="badge-principal">Titulaire</span>
                            <?php else: ?>
                            <span class="badge-suppl">Suppléant</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:#888;"><?= esc($a['academic_year']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-msg"><i class="fas fa-user-tie mr-1"></i>Aucun enseignant assigné à cette matière</div>
                <?php endif; ?>
            </div>

        </div>
        <div class="column is-5-desktop">

            <!-- Classes -->
            <div class="info-panel mb-4">
                <div class="info-panel-hdr">
                    <div class="ip-badge" style="background:linear-gradient(135deg,#0f4a35,#27ae60);"><i class="fas fa-chalkboard"></i></div>
                    <span class="ip-title">Classes Enseignant cette Matière</span>
                    <span style="margin-left:auto;background:#e9f7ef;color:#27ae60;border-radius:20px;font-size:.68rem;font-weight:700;padding:.15rem .5rem;"><?= $nb_classes ?></span>
                </div>
                <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $cl): ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem 1.3rem;border-bottom:1px solid #f8f8f8;">
                    <span style="font-size:.82rem;font-weight:700;color:#1a1a2e;"><?= esc($cl['name']) ?></span>
                    <span style="font-size:.7rem;color:#888;"><?= esc($cl['cycle_name'] ?? '—') ?></span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="empty-msg"><i class="fas fa-chalkboard mr-1"></i>Aucune classe ne suit cette matière</div>
                <?php endif; ?>
            </div>

            <!-- EDT séances -->
            <div class="info-panel">
                <div class="info-panel-hdr">
                    <div class="ip-badge" style="background:linear-gradient(135deg,#7b341e,#c0392b);"><i class="fas fa-calendar-week"></i></div>
                    <span class="ip-title">Séances Emploi du Temps</span>
                    <span style="margin-left:auto;background:#fdf2f0;color:#c0392b;border-radius:20px;font-size:.68rem;font-weight:700;padding:.15rem .5rem;"><?= $nb_timetables ?></span>
                </div>
                <?php if (!empty($timetables)): ?>
                <?php
                $days = [1=>'Lun',2=>'Mar',3=>'Mer',4=>'Jeu',5=>'Ven',6=>'Sam'];
                foreach (array_slice($timetables, 0, 8) as $tt):
                ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem 1.3rem;border-bottom:1px solid #f8f8f8;">
                    <span style="background:#f0f0ff;color:#5b6fd8;border-radius:6px;padding:.12rem .45rem;font-size:.7rem;font-weight:700;"><?= $days[$tt['day_of_week']] ?? '?' ?></span>
                    <span style="font-size:.79rem;color:#555;"><?= substr($tt['start_time'],0,5) ?> – <?= substr($tt['end_time'],0,5) ?></span>
                    <span style="font-size:.78rem;font-weight:600;color:#1a1a2e;"><?= esc($tt['class_name'] ?? '—') ?></span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="empty-msg"><i class="fas fa-calendar-week mr-1"></i>Aucune séance planifiée</div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>
<?= $this->endSection() ?>
