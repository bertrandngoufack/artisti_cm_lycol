<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.stv-shell{display:flex;flex-direction:column;gap:1.35rem;margin-bottom:2rem}
.stv-hero{background:linear-gradient(135deg,#0f4c5c 0%,#1f7a8c 65%,#2a9d8f 100%);color:#fff;border-radius:18px;padding:1.8rem 2rem;box-shadow:0 16px 40px rgba(15,76,92,.28)}
.stv-hero .ey{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.5rem}
.stv-hero .tt{font-size:1.6rem;font-weight:800;color:#fff;margin:0 0 .35rem}
.stv-hero .sb{font-size:.84rem;color:rgba(255,255,255,.9);margin:0 0 .8rem}
.stv-hero .tag{background:rgba(255,255,255,.14);color:#fff;border:1px solid rgba(255,255,255,.2)}
.stv-hero .btn-ghost{background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);color:#fff;border-radius:8px}
.stv-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.8rem}
@media(max-width:900px){.stv-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.stv-grid{grid-template-columns:1fr}}
.kpi{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:1rem;text-align:center}
.kpi .v{font-size:1.55rem;font-weight:800;color:#0f4c5c;line-height:1}
.kpi .l{font-size:.67rem;font-weight:700;color:#98a2b3;text-transform:uppercase;letter-spacing:.05em;margin-top:.2rem}
.panel{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}
.panel-h{padding:.9rem 1.2rem;border-bottom:1px solid #f2f2f2;background:#fafafa;display:flex;align-items:center;gap:.5rem}
.panel-b{padding:1rem 1.2rem}
.pb{width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#0f4c5c,#1f7a8c);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem}
.pt{font-size:.9rem;font-weight:700;color:#2f2f4f}
.info-row{display:flex;justify-content:space-between;gap:1rem;padding:.55rem 0;border-bottom:1px dashed #f1f1f1}
.info-row:last-child{border-bottom:none}
.il{font-size:.74rem;font-weight:700;color:#98a2b3;text-transform:uppercase;letter-spacing:.05em}
.iv{font-size:.84rem;color:#1f2937;font-weight:600;text-align:right}
.badge{display:inline-flex;align-items:center;gap:.3rem;padding:.18rem .58rem;border-radius:18px;font-size:.7rem;font-weight:700}
.b-active{background:#e6f9f0;color:#1a7a4a;border:1px solid #b2e8cc}
.b-inactive{background:#fdecea;color:#a32010;border:1px solid #f5b8b0}
.tbl{width:100%;border-collapse:collapse}
.tbl th{padding:.65rem .8rem;font-size:.68rem;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #eaeaea;text-align:left}
.tbl td{padding:.68rem .8rem;border-bottom:1px solid #f2f2f2;font-size:.82rem;color:#374151;vertical-align:top}
.tbl tr:last-child td{border-bottom:none}
.empty{padding:1rem;color:#98a2b3;font-size:.82rem;text-align:center}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$absCount = is_array($absences ?? null) ? count($absences) : 0;
$incCount = is_array($discipline ?? null) ? count($discipline) : 0;
$status = $student['status'] ?? 'ACTIVE';
?>
<div class="stv-shell">
    <section class="stv-hero">
        <p class="ey"><i class="fas fa-user-graduate" style="margin-right:6px;"></i>Profil élève</p>
        <h1 class="tt"><?= esc(($student['last_name'] ?? '') . ' ' . ($student['first_name'] ?? '')) ?></h1>
        <p class="sb">Matricule: <strong style="color:#ffe8a0;"><?= esc($student['matricule'] ?? '—') ?></strong> · Classe: <strong style="color:#ffe8a0;"><?= esc($student['class_name'] ?? 'N/A') ?></strong></p>
        <div class="tags mb-0">
            <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($student['academic_year'] ?? ($current_academic_year ?? '—')) ?></span>
            <span class="tag"><i class="fas fa-user-check mr-1"></i><?= esc($status) ?></span>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/students/' . $student['id'] . '/edit') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-pen"></i></span><span>Modifier</span></a>
            <a href="<?= base_url('admin/scolarite/students') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour Liste</span></a>
        </div>
    </section>

    <div class="stv-grid">
        <div class="kpi"><div class="v"><?= $absCount ?></div><div class="l">Absences</div></div>
        <div class="kpi"><div class="v"><?= $incCount ?></div><div class="l">Incidents</div></div>
        <div class="kpi"><div class="v"><?= !empty($student['admission_date']) ? date('Y', strtotime($student['admission_date'])) : '—' ?></div><div class="l">Année admission</div></div>
        <div class="kpi"><div class="v"><?= !empty($student['date_of_birth']) ? date_diff(date_create($student['date_of_birth']), date_create('today'))->y : '—' ?></div><div class="l">Âge</div></div>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-5-desktop">
            <div class="panel">
                <div class="panel-h"><div class="pb"><i class="fas fa-id-card"></i></div><div class="pt">Dossier Administratif</div></div>
                <div class="panel-b">
                    <div class="info-row"><span class="il">Nom</span><span class="iv"><?= esc($student['last_name'] ?? '—') ?></span></div>
                    <div class="info-row"><span class="il">Prénom</span><span class="iv"><?= esc($student['first_name'] ?? '—') ?></span></div>
                    <div class="info-row"><span class="il">Date naissance</span><span class="iv"><?= !empty($student['date_of_birth']) ? date('d/m/Y', strtotime($student['date_of_birth'])) : '—' ?></span></div>
                    <div class="info-row"><span class="il">Genre</span><span class="iv"><?= ($student['gender'] ?? '') === 'M' ? 'Masculin' : 'Féminin' ?></span></div>
                    <div class="info-row"><span class="il">Nationalité</span><span class="iv"><?= esc($student['nationality'] ?? '—') ?></span></div>
                    <div class="info-row"><span class="il">Statut</span><span class="iv"><span class="badge <?= $status === 'ACTIVE' ? 'b-active' : 'b-inactive' ?>"><?= esc($status) ?></span></span></div>
                    <div class="info-row"><span class="il">Date admission</span><span class="iv"><?= !empty($student['admission_date']) ? date('d/m/Y', strtotime($student['admission_date'])) : '—' ?></span></div>
                    <div class="info-row"><span class="il">Classe</span><span class="iv"><?= esc($student['class_name'] ?? 'N/A') ?></span></div>
                    <div class="info-row"><span class="il">Parent</span><span class="iv"><?= esc($student['parent_name'] ?? '—') ?></span></div>
                    <div class="info-row"><span class="il">Téléphone parent</span><span class="iv"><?= esc($student['parent_phone'] ?? '—') ?></span></div>
                    <div class="info-row"><span class="il">Email parent</span><span class="iv"><?= esc($student['parent_email'] ?? '—') ?></span></div>
                </div>
            </div>
        </div>
        <div class="column is-7-desktop">
            <div class="panel mb-4">
                <div class="panel-h"><div class="pb"><i class="fas fa-calendar-times"></i></div><div class="pt">Historique Absences</div></div>
                <?php if ($absCount > 0): ?>
                <div style="overflow:auto;">
                    <table class="tbl">
                        <thead><tr><th>Date</th><th>Période</th><th>Motif</th><th>Justifiée</th></tr></thead>
                        <tbody>
                        <?php foreach ($absences as $a): ?>
                            <tr>
                                <td><?= !empty($a['date']) ? date('d/m/Y', strtotime($a['date'])) : '—' ?></td>
                                <td><?= esc($a['period'] ?? '—') ?></td>
                                <td><?= esc($a['reason'] ?? '—') ?></td>
                                <td><?= !empty($a['justified']) ? 'Oui' : 'Non' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?><div class="empty">Aucune absence enregistrée</div><?php endif; ?>
            </div>

            <div class="panel">
                <div class="panel-h"><div class="pb"><i class="fas fa-exclamation-triangle"></i></div><div class="pt">Historique Discipline</div></div>
                <?php if ($incCount > 0): ?>
                <div style="overflow:auto;">
                    <table class="tbl">
                        <thead><tr><th>Date</th><th>Type</th><th>Description</th><th>Sanction</th></tr></thead>
                        <tbody>
                        <?php foreach ($discipline as $d): ?>
                            <tr>
                                <td><?= !empty($d['incident_date']) ? date('d/m/Y', strtotime($d['incident_date'])) : '—' ?></td>
                                <td><?= esc($d['incident_type'] ?? '—') ?></td>
                                <td><?= esc($d['description'] ?? '—') ?></td>
                                <td><?= esc($d['sanction'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?><div class="empty">Aucun incident disciplinaire enregistré</div><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
