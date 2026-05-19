<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* SCOLARITE / DISCIPLINE — Charte LyCol Rouge-Sombre */
    .disc-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
    .disc-hero { background:linear-gradient(135deg,#3d0000 0%,#8b1a1a 55%,#c0392b 100%); border-radius:18px; box-shadow:0 16px 40px rgba(61,0,0,.3); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
    .disc-hero::before { content:''; position:absolute; top:-70px; right:-70px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.05); }
    .disc-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
    .disc-hero .hero-eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.6rem; }
    .disc-hero .hero-title   { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .5rem; }
    .disc-hero .hero-subtitle{ font-size:.875rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
    .disc-hero .hero-tags    { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .disc-hero .hero-tags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
    .disc-hero .btn-accent { background:#ffd166; border:none; color:#3d0000; font-weight:700; border-radius:9px; }
    .disc-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
    .disc-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
    .hero-mini-stats { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-stat { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
    .hero-mini-stat .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-stat .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
    .kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
    @media(max-width:1023px){ .kpi-row{grid-template-columns:repeat(2,1fr);} }
    @media(max-width:600px) { .kpi-row{grid-template-columns:1fr;} }
    .kpi-card { border-radius:14px; padding:1.35rem 1.2rem; display:flex; align-items:center; gap:1rem; box-shadow:0 4px 18px rgba(0,0,0,.07); text-decoration:none; transition:transform .2s,box-shadow .2s; }
    .kpi-card:hover { transform:translateY(-3px); box-shadow:0 8px 26px rgba(0,0,0,.12); }
    .kpi-card.k-total    { background:linear-gradient(135deg,#3d0000,#8b1a1a); }
    .kpi-card.k-minor    { background:linear-gradient(135deg,#9a6300,#e59b00); }
    .kpi-card.k-major    { background:linear-gradient(135deg,#8b1a1a,#c0392b); }
    .kpi-card.k-critical { background:linear-gradient(135deg,#1a1a1a,#4a0000); }
    .kpi-icon { width:52px; height:52px; border-radius:12px; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.4rem; color:#fff; }
    .kpi-val { font-size:1.9rem; font-weight:800; color:#fff; line-height:1; }
    .kpi-lbl { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.82); margin-top:.2rem; }
    .kpi-sub { font-size:.68rem; color:rgba(255,255,255,.6); margin-top:.15rem; }
    .sco-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sco-card-hdr { padding:.9rem 1.4rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; }
    .sco-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; display:flex; align-items:center; gap:.5rem; }
    .sco-card-hdr-title .hdr-badge { width:30px; height:30px; border-radius:7px; background:linear-gradient(135deg,#3d0000,#8b1a1a); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .sco-card-body { padding:1.25rem 1.4rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.7rem 1rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem 1rem; font-size:.875rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#fff5f5; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .itbadge { display:inline-flex; align-items:center; gap:.3rem; padding:.25rem .7rem; border-radius:20px; font-size:.72rem; font-weight:700; }
    .it-minor    { background:#fff8e6; color:#9a6300; border:1px solid #ffd980; }
    .it-major    { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .it-critical { background:#2a0000; color:#ff9999; border:1px solid #660000; }
    .nbadge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .nb-sent    { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .nb-pending { background:#fff8e6; color:#9a6300; border:1px solid #ffd980; }
    .cbadge { background:#eee8ff; color:#5a35c5; border-radius:20px; padding:.22rem .65rem; font-size:.72rem; font-weight:700; }
    .stu-name { font-weight:700; color:#1a2a35; margin-bottom:2px; }
    .stu-meta  { font-size:.74rem; color:#aaa; }
    .pager-bar { display:flex; align-items:center; justify-content:space-between; padding:1rem 1.4rem; border-top:1px solid #f2f2f2; flex-wrap:wrap; gap:.5rem; }
    .pager-info { font-size:.78rem; color:#888; }
    .pager-nav { display:flex; gap:.4rem; }
    .pager-btn { display:flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; font-size:.8rem; font-weight:600; border:1.5px solid #e8e8e8; color:#555; text-decoration:none; transition:all .18s; }
    .pager-btn:hover { border-color:#8b1a1a; color:#8b1a1a; background:#fff5f5; }
    .pager-btn.active { background:linear-gradient(135deg,#3d0000,#8b1a1a); color:#fff; border-color:transparent; }
    .pager-btn.disabled { opacity:.35; cursor:not-allowed; pointer-events:none; }
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$pagination = $pagination ?? ['page' => 1, 'per_page' => 10, 'total' => count($incidents ?? []), 'total_pages' => 1];
$queryBase  = array_filter([
    'academic_year' => $filters['academic_year'] ?? null,
    'student_id'    => $filters['student_id'] ?? null,
    'class_id'      => $filters['class_id'] ?? null,
    'incident_type' => $filters['incident_type'] ?? null,
    'date_from'     => $filters['date_from'] ?? null,
    'date_to'       => $filters['date_to'] ?? null,
    'per_page'      => $filters['per_page'] ?? 10,
], static fn($v) => $v !== null && $v !== '');
$currentPage  = (int)($pagination['page'] ?? 1);
$totalPages   = (int)($pagination['total_pages'] ?? 1);
$totalInc     = (int)($incidentStats['total_incidents'] ?? 0);
$minorInc     = (int)($incidentStats['minor_incidents'] ?? 0);
$majorInc     = (int)($incidentStats['major_incidents'] ?? 0);
$criticalInc  = (int)($incidentStats['critical_incidents'] ?? 0);
?>
<div class="disc-shell">

    <section class="disc-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="hero-eyebrow"><i class="fas fa-exclamation-triangle" style="margin-right:6px;"></i>Module Scolarité — Incidents Disciplinaires</p>
                <h1 class="hero-title">Gestion de la Discipline</h1>
                <p class="hero-subtitle">Enregistrement et suivi des incidents disciplinaires, sanctions et notifications parents sur l'année académique <strong style="color:#ffd8a0;"><?= esc($current_academic_year ?? '—') ?></strong>. <?= number_format($totalInc) ?> incident(s) enregistré(s).</p>
                <div class="hero-tags">
                    <span class="tag"><span class="icon is-small"><i class="fas fa-calendar-alt"></i></span><span><?= esc($current_academic_year ?? '—') ?></span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-clock"></i></span><span>Du <?= date('d/m/Y', strtotime($academic_year_dates['start_date'] ?? 'now')) ?> au <?= date('d/m/Y', strtotime($academic_year_dates['end_date'] ?? 'now')) ?></span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-exclamation-circle"></i></span><span><?= number_format($totalInc) ?> incident(s)</span></span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/scolarite/discipline/create') ?>" class="button btn-accent is-small"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvel Incident</span></a>
                    <a href="<?= base_url('admin/scolarite/discipline/notifications') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-bell"></i></span><span>Notifications</span></a>
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-user-graduate"></i></span><span>Élèves</span></a>
                    <a href="<?= base_url('admin/scolarite/absences') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-calendar-times"></i></span><span>Absences</span></a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini-stats">
                    <div class="hero-mini-stat"><div class="msv"><?= number_format($totalInc) ?></div><div class="msl">Total incidents</div></div>
                    <div class="hero-mini-stat"><div class="msv"><?= number_format($minorInc) ?></div><div class="msl">Mineurs</div></div>
                    <div class="hero-mini-stat"><div class="msv"><?= number_format($majorInc) ?></div><div class="msl">Majeurs</div></div>
                    <div class="hero-mini-stat"><div class="msv"><?= number_format($criticalInc) ?></div><div class="msl">Critiques</div></div>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-row">
        <a href="<?= base_url('admin/scolarite/discipline') ?>" class="kpi-card k-total">
            <div class="kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div><div class="kpi-val"><?= number_format($totalInc) ?></div><div class="kpi-lbl">Total Incidents</div><div class="kpi-sub">Tous niveaux</div></div>
        </a>
        <a href="<?= base_url('admin/scolarite/discipline?incident_type=MINOR') ?>" class="kpi-card k-minor">
            <div class="kpi-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div><div class="kpi-val"><?= number_format($minorInc) ?></div><div class="kpi-lbl">Incidents Mineurs</div><div class="kpi-sub">Faible gravité</div></div>
        </a>
        <a href="<?= base_url('admin/scolarite/discipline?incident_type=MAJOR') ?>" class="kpi-card k-major">
            <div class="kpi-icon"><i class="fas fa-fire"></i></div>
            <div><div class="kpi-val"><?= number_format($majorInc) ?></div><div class="kpi-lbl">Incidents Majeurs</div><div class="kpi-sub">Gravité élevée</div></div>
        </a>
        <a href="<?= base_url('admin/scolarite/discipline?incident_type=CRITICAL') ?>" class="kpi-card k-critical">
            <div class="kpi-icon"><i class="fas fa-skull-crossbones"></i></div>
            <div><div class="kpi-val"><?= number_format($criticalInc) ?></div><div class="kpi-lbl">Incidents Critiques</div><div class="kpi-sub">Urgence absolue</div></div>
        </a>
    </div>

    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title"><div class="hdr-badge"><i class="fas fa-filter"></i></div>Filtres de Recherche</div>
        </div>
        <div class="sco-card-body">
            <form method="GET" action="<?= base_url('admin/scolarite/discipline') ?>">
                <div class="columns is-variable is-3 is-multiline">
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Année</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="academic_year">
                                <?php foreach ($available_academic_years as $year): ?>
                                <option value="<?= esc($year) ?>" <?= $year === $filters['academic_year'] ? 'selected' : '' ?>><?= esc($year) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Élève</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="student_id">
                                <option value="">Tous les élèves</option>
                                <?php foreach ($students as $student): ?>
                                <option value="<?= $student->id ?>" <?= $student->id == ($filters['student_id'] ?? '') ? 'selected' : '' ?>><?= esc($student->first_name . ' ' . $student->last_name) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Classe</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="class_id">
                                <option value="">Toutes classes</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= $class->id ?>" <?= $class->id == ($filters['class_id'] ?? '') ? 'selected' : '' ?>><?= esc($class->name) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Type incident</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="incident_type">
                                <option value="">Tous types</option>
                                <option value="MINOR"    <?= ($filters['incident_type'] ?? '') === 'MINOR'    ? 'selected' : '' ?>>Mineur</option>
                                <option value="MAJOR"    <?= ($filters['incident_type'] ?? '') === 'MAJOR'    ? 'selected' : '' ?>>Majeur</option>
                                <option value="CRITICAL" <?= ($filters['incident_type'] ?? '') === 'CRITICAL' ? 'selected' : '' ?>>Critique</option>
                            </select></div></div></div>
                    </div>
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Date début</label>
                            <div class="control"><input class="input is-small" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></div></div>
                    </div>
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Date fin</label>
                            <div class="control"><input class="input is-small" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></div></div>
                    </div>
                    <div class="column is-1">
                        <div class="field"><label class="label is-small">Par page</label>
                            <div class="control"><div class="select is-small is-fullwidth"><select name="per_page">
                                <?php foreach ([5,10,20,50] as $opt): ?>
                                <option value="<?= $opt ?>" <?= (int)($filters['per_page'] ?? 10) === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                </div>
                <div class="buttons mt-2 mb-0">
                    <button type="submit" class="button is-small" style="background:linear-gradient(135deg,#3d0000,#8b1a1a);color:#fff;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button>
                    <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button is-small is-light" style="border-radius:8px;"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a>
                    <a href="<?= base_url('admin/scolarite/discipline/notifications/send-all') ?>" class="button is-small" style="background:linear-gradient(135deg,#9a6300,#e59b00);color:#fff;border:none;border-radius:8px;font-weight:600;" onclick="return confirm('Envoyer toutes les notifications en attente ?')"><span class="icon is-small"><i class="fas fa-paper-plane"></i></span><span>Notifier en masse</span></a>
                </div>
            </form>
        </div>
    </div>

    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hdr-badge"><i class="fas fa-list"></i></div>
                Liste des Incidents Disciplinaires
                <span style="background:#fff5f5;color:#8b1a1a;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;"><?= number_format((int)($pagination['total'] ?? count($incidents ?? []))) ?> résultat(s)</span>
            </div>
            <a href="<?= base_url('admin/scolarite/discipline/create') ?>" class="button is-small" style="background:#ffd166;color:#3d0000;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvel Incident</span></a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($incidents)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Lieu</th>
                        <th>Sanction</th>
                        <th>Notification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $incident):
                    $typeMap = [
                        'MINOR'    => ['cls'=>'it-minor',   'lbl'=>'Mineur',   'icon'=>'exclamation-circle'],
                        'MAJOR'    => ['cls'=>'it-major',   'lbl'=>'Majeur',   'icon'=>'fire'],
                        'CRITICAL' => ['cls'=>'it-critical','lbl'=>'Critique', 'icon'=>'skull-crossbones'],
                    ];
                    $it = $typeMap[$incident->incident_type ?? ''] ?? ['cls'=>'it-minor','lbl'=>esc($incident->incident_type ?? '—'),'icon'=>'question'];
                    ?>
                    <tr>
                        <td><div class="stu-name"><?= esc(($incident->last_name ?? '') . ' ' . ($incident->first_name ?? '')) ?></div><div class="stu-meta"><?= esc($incident->matricule ?? '') ?></div></td>
                        <td><?php if (!empty($incident->class_name)): ?><span class="cbadge"><?= esc($incident->class_name) ?></span><?php else: ?><span style="color:#bbb;font-size:.78rem;">—</span><?php endif; ?></td>
                        <td style="white-space:nowrap;">
                            <strong style="font-size:.85rem;"><?= date('d/m/Y', strtotime($incident->incident_date ?? 'now')) ?></strong>
                            <?php if (!empty($incident->incident_time)): ?><br><span class="stu-meta"><?= esc(substr($incident->incident_time, 0, 5)) ?></span><?php endif; ?>
                        </td>
                        <td>
                            <span class="itbadge <?= $it['cls'] ?>">
                                <i class="fas fa-<?= $it['icon'] ?>" style="font-size:.65rem;"></i>
                                <?= $it['lbl'] ?>
                            </span>
                        </td>
                        <td><?php if (!empty($incident->location)): ?><span style="font-size:.82rem;color:#555;"><?= esc($incident->location) ?></span><?php else: ?><span style="color:#bbb;font-size:.78rem;">—</span><?php endif; ?></td>
                        <td style="max-width:160px;">
                            <span style="font-size:.8rem;color:#444;"><?= esc(mb_strimwidth($incident->sanction ?? '—', 0, 70, '…')) ?></span>
                            <?php if (!empty($incident->sanction_duration)): ?><br><span class="stu-meta"><?= esc($incident->sanction_duration) ?></span><?php endif; ?>
                        </td>
                        <td>
                            <?php if ($incident->notification_sent): ?>
                                <span class="nbadge nb-sent"><i class="fas fa-check" style="font-size:.65rem;"></i> Envoyée</span>
                            <?php else: ?>
                                <span class="nbadge nb-pending"><i class="fas fa-clock" style="font-size:.65rem;"></i> En attente</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/scolarite/discipline/' . $incident->id . '/view') ?>" class="button is-small is-light" style="border-radius:7px;" title="Voir"><span class="icon is-small"><i class="fas fa-eye"></i></span></a>
                                <a href="<?= base_url('admin/scolarite/discipline/' . $incident->id . '/edit') ?>" class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                <?php if (!$incident->notification_sent): ?>
                                <a href="<?= base_url('admin/scolarite/discipline/' . $incident->id . '/notify') ?>" class="button is-small" style="background:#e6f9f0;color:#1a7a4a;border:1px solid #b2e8cc;border-radius:7px;" title="Notifier parents" onclick="return confirm('Envoyer la notification aux parents ?')"><span class="icon is-small"><i class="fas fa-bell"></i></span></a>
                                <?php endif; ?>
                                <form method="post" action="<?= base_url('admin/scolarite/discipline/' . $incident->id . '/delete') ?>" style="display:inline;"
                                      onsubmit="return confirm('Supprimer cet incident ?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="button is-small is-danger is-light" style="border-radius:7px;" title="Supprimer"><span class="icon is-small"><i class="fas fa-trash"></i></span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-shield-alt"></i>
                <span>Aucun incident disciplinaire enregistré pour ces critères</span>
                <div class="buttons mt-2">
                    <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button is-small is-light" style="border-radius:8px;">Réinitialiser</a>
                    <a href="<?= base_url('admin/scolarite/discipline/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#3d0000,#8b1a1a);color:#fff;border:none;border-radius:8px;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvel Incident</span></a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($totalPages > 1): ?>
        <div class="pager-bar">
            <div class="pager-info">Page <?= $currentPage ?> / <?= $totalPages ?> &nbsp;—&nbsp; <?= number_format((int)($pagination['total'] ?? 0)) ?> incident(s) au total</div>
            <div class="pager-nav">
                <a href="<?= base_url('admin/scolarite/discipline?' . http_build_query(array_merge($queryBase, ['page' => 1]))) ?>" class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>" title="Première"><i class="fas fa-angle-double-left"></i></a>
                <a href="<?= base_url('admin/scolarite/discipline?' . http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]))) ?>" class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>"><i class="fas fa-angle-left"></i></a>
                <?php for ($p = max(1, $currentPage - 2); $p <= min($totalPages, $currentPage + 2); $p++): ?>
                <a href="<?= base_url('admin/scolarite/discipline?' . http_build_query(array_merge($queryBase, ['page' => $p]))) ?>" class="pager-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <a href="<?= base_url('admin/scolarite/discipline?' . http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]))) ?>" class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"><i class="fas fa-angle-right"></i></a>
                <a href="<?= base_url('admin/scolarite/discipline?' . http_build_query(array_merge($queryBase, ['page' => $totalPages]))) ?>" class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>" title="Dernière"><i class="fas fa-angle-double-right"></i></a>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>
<?= $this->endSection() ?>
