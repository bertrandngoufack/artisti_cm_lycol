<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ens-stats { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    .ens-stats .stats-hero {
        background: linear-gradient(135deg, #0f4c5c 0%, #2563eb 45%, #0f766e 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(15, 76, 92, 0.28);
        color: #fff;
        padding: 2rem;
    }
    .ens-stats .stats-hero .title,
    .ens-stats .stats-hero .subtitle { color: #fff; }
    .ens-stats .stats-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-stats .stats-hero .subtitle { line-height: 1.55; max-width: 66ch; margin-bottom: .8rem !important; }

    .ens-stats .hero-badge {
        background: rgba(7, 20, 38, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff;
        font-weight: 700;
    }
    .ens-stats .hero-btn-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .ens-stats .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-stats .hero-btn-secondary {
        background: rgba(255, 255, 255, .93);
        border-color: rgba(255, 255, 255, .96);
        color: #1d2f5e;
        font-weight: 700;
    }
    .ens-stats .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #162248; }

    .ens-stats .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .ens-stats .panel-card .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .85rem 1.2rem;
    }
    .ens-stats .panel-card .card-header-title { color: #1f2937; font-size: .92rem; }

    .ens-stats .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .7rem;
    }
    .ens-stats .kpi-box {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: .9rem 1rem;
        background: #fff;
    }
    .ens-stats .kpi-box .heading {
        font-size: .69rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #6b7280;
        font-weight: 700;
    }
    .ens-stats .kpi-box .value {
        margin-top: .4rem;
        font-size: 1.62rem;
        line-height: 1;
        font-weight: 800;
        color: #1f2937;
    }
    .ens-stats .kpi-box .meta {
        margin-top: .35rem;
        font-size: .77rem;
        color: #6b7280;
    }

    .ens-stats .specialization-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .65rem;
    }
    .ens-stats .spec-box {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: #fff;
        padding: .7rem .8rem;
    }
    .ens-stats .spec-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: .6rem;
    }
    .ens-stats .spec-name {
        font-size: .83rem;
        font-weight: 700;
        color: #1f2937;
    }
    .ens-stats .spec-count {
        font-size: .78rem;
        color: #374151;
        font-weight: 700;
    }
    .ens-stats .spec-progress {
        margin-top: .45rem;
        height: 8px;
        border-radius: 999px;
        background: #e5e7eb;
        overflow: hidden;
    }
    .ens-stats .spec-progress > span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #0f766e);
        border-radius: inherit;
    }

    .ens-stats .table thead th {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .ens-stats .table tbody td { vertical-align: middle; }
    .ens-stats .table tbody tr:hover { background: #f4f8ff; }

    .ens-stats .tag-specialization {
        background: #e0f2fe;
        color: #075985;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-stats .tag-qualification {
        background: #ede9fe;
        color: #5b21b6;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-stats .tag-seniority {
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        font-weight: 700;
    }

    .ens-stats .quick-btn {
        justify-content: flex-start;
        font-weight: 700;
        border-radius: 8px;
    }

    @media (max-width: 1200px) {
        .ens-stats .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 900px) {
        .ens-stats .specialization-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .ens-stats .stats-hero { padding: 1.4rem; }
        .ens-stats .stats-hero .title { font-size: 1.5rem !important; }
        .ens-stats .stats-hero .subtitle { max-width: none; font-size: .9rem !important; }
        .ens-stats .kpi-grid { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalTeachers = (int) ($total_teachers ?? 0);
$activeTeachers = (int) ($active_teachers ?? 0);
$inactiveTeachers = max(0, $totalTeachers - $activeTeachers);
$activityRate = $totalTeachers > 0 ? round(($activeTeachers / $totalTeachers) * 100, 1) : 0.0;

$teachersBySpecialization = $teachers_by_specialization ?? [];
$recentHires = $recent_hires ?? [];
$specializationTotal = array_sum(array_map('intval', $teachersBySpecialization));

$experienceYears = [];
foreach ($recentHires as $hire) {
    if (!empty($hire['hire_date'])) {
        $d1 = new DateTime($hire['hire_date']);
        $d2 = new DateTime();
        $experienceYears[] = $d1->diff($d2)->y;
    }
}
$avgExperience = count($experienceYears) > 0 ? round(array_sum($experienceYears) / count($experienceYears), 1) : 0.0;
?>

<div class="ens-stats">
    <section class="stats-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-chart-line"></i></span>&nbsp;Pilotage des ressources enseignantes
                </p>
                <h1 class="title is-3">Tableau de bord statistique enseignants</h1>
                <p class="subtitle is-6">
                    Suivi consolide des effectifs, specialisations et recrutements pour appuyer la planification pedagogique,
                    la gouvernance academique et la coherence inter-modules Enseignants, Etudes et Scolarite.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-users"></i></span>&nbsp;Total: <?= number_format($totalTeachers) ?>
                    </span>
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-user-check"></i></span>&nbsp;Actifs: <?= number_format($activeTeachers) ?>
                    </span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/list') ?>" class="button hero-btn-primary">
                        <span class="icon"><i class="fas fa-list"></i></span>
                        <span>Liste complete</span>
                    </a>
                    <a href="<?= base_url('admin/enseignants/create') ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-plus"></i></span>
                        <span>Nouvel enseignant</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="card panel-card">
        <div class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-link"><i class="fas fa-gauge-high"></i></span>
                &nbsp;Indicateurs globaux
            </p>
        </div>
        <div class="card-content">
            <div class="kpi-grid">
                <div class="kpi-box">
                    <div class="heading">Total enseignants</div>
                    <div class="value" style="color:#1d4ed8;"><?= number_format($totalTeachers) ?></div>
                    <div class="meta">Population enregistree</div>
                </div>
                <div class="kpi-box">
                    <div class="heading">Enseignants actifs</div>
                    <div class="value" style="color:#047857;"><?= number_format($activeTeachers) ?></div>
                    <div class="meta">Disponibles en annee en cours</div>
                </div>
                <div class="kpi-box">
                    <div class="heading">Taux d'activite</div>
                    <div class="value" style="color:#0f766e;"><?= number_format($activityRate, 1) ?>%</div>
                    <div class="meta">Actifs / total</div>
                </div>
                <div class="kpi-box">
                    <div class="heading">Moyenne anciennete</div>
                    <div class="value" style="color:#7c3aed;"><?= number_format($avgExperience, 1) ?> ans</div>
                    <div class="meta">Sur les recrutements recents</div>
                </div>
            </div>
        </div>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#2563eb;"><i class="fas fa-sitemap"></i></span>
                        &nbsp;Repartition par specialisation
                    </p>
                </div>
                <div class="card-content">
                    <?php if (!empty($teachersBySpecialization)): ?>
                        <div class="specialization-grid">
                            <?php foreach ($teachersBySpecialization as $spec => $count): ?>
                                <?php
                                $countValue = (int) $count;
                                $ratio = $specializationTotal > 0 ? round(($countValue / $specializationTotal) * 100, 1) : 0.0;
                                ?>
                                <div class="spec-box">
                                    <div class="spec-top">
                                        <div class="spec-name"><?= esc($spec) ?></div>
                                        <div class="spec-count"><?= $countValue ?> (<?= number_format($ratio, 1) ?>%)</div>
                                    </div>
                                    <div class="spec-progress"><span style="width: <?= min(100, $ratio) ?>%;"></span></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="has-text-centered" style="padding:1rem .2rem;">
                            <span class="icon is-large has-text-grey-light"><i class="fas fa-chart-pie fa-2x"></i></span>
                            <p class="has-text-grey" style="margin-top:.55rem;">Aucune donnee de specialisation disponible.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#0f766e;"><i class="fas fa-user-clock"></i></span>
                        &nbsp;Recrutements recents
                    </p>
                </div>
                <div class="card-content">
                    <div class="table-container">
                        <table class="table is-fullwidth is-hoverable">
                            <thead>
                                <tr>
                                    <th>Enseignant</th>
                                    <th>Specialisation</th>
                                    <th>Qualification</th>
                                    <th>Embauche</th>
                                    <th>Anciennete</th>
                                    <th class="has-text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentHires)): ?>
                                    <?php foreach ($recentHires as $teacher): ?>
                                        <?php
                                        $hireDate = !empty($teacher['hire_date']) ? date('d/m/Y', strtotime($teacher['hire_date'])) : 'Non definie';
                                        $seniority = '-';
                                        if (!empty($teacher['hire_date'])) {
                                            $d1 = new DateTime($teacher['hire_date']);
                                            $d2 = new DateTime();
                                            $diff = $d1->diff($d2);
                                            $seniority = $diff->y . ' an' . ($diff->y > 1 ? 's' : '') . ' ' . $diff->m . ' mois';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')) ?></strong>
                                                <br><small class="has-text-grey">ID #<?= (int) ($teacher['id'] ?? 0) ?></small>
                                            </td>
                                            <td>
                                                <span class="tag tag-specialization"><?= esc($teacher['specialization'] ?: 'Non definie') ?></span>
                                            </td>
                                            <td>
                                                <span class="tag tag-qualification"><?= esc($teacher['qualification'] ?: 'Non definie') ?></span>
                                            </td>
                                            <td><?= esc($hireDate) ?></td>
                                            <td><span class="tag tag-seniority"><?= esc($seniority) ?></span></td>
                                            <td class="has-text-right">
                                                <div class="buttons is-right are-small">
                                                    <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button is-light">
                                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                                    </a>
                                                    <a href="<?= base_url('admin/enseignants/edit/' . $teacher['id']) ?>" class="button is-light">
                                                        <span class="icon"><i class="fas fa-pen"></i></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="has-text-centered has-text-grey">Aucun recrutement recent disponible.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-pie"></i></span>
                        &nbsp;Synthese rapide
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <div class="kpi-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                        <div class="kpi-box" style="padding:.65rem .7rem;">
                            <div class="heading">Actifs</div>
                            <div class="value" style="font-size:1.35rem;color:#047857;"><?= number_format($activeTeachers) ?></div>
                        </div>
                        <div class="kpi-box" style="padding:.65rem .7rem;">
                            <div class="heading">Inactifs</div>
                            <div class="value" style="font-size:1.35rem;color:#b91c1c;"><?= number_format($inactiveTeachers) ?></div>
                        </div>
                        <div class="kpi-box" style="padding:.65rem .7rem;">
                            <div class="heading">Specialites</div>
                            <div class="value" style="font-size:1.35rem;color:#1d4ed8;"><?= count($teachersBySpecialization) ?></div>
                        </div>
                        <div class="kpi-box" style="padding:.65rem .7rem;">
                            <div class="heading">Cadre</div>
                            <div class="value" style="font-size:1.35rem;color:#7c3aed;">CMR</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#b45309;"><i class="fas fa-scale-balanced"></i></span>
                        &nbsp;Repere institutionnel
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <ul style="margin:0; padding-left:1rem; color:#6b7280; font-size:.79rem; line-height:1.6;">
                        <li>Assurer l'adequation profil enseignant et besoins de classe</li>
                        <li>Maintenir l'equilibre des affectations sur l'annee scolaire</li>
                        <li>Coordonner les donnees avec Etudes, Scolarite et Examens</li>
                        <li>Soutenir la qualite pedagogique et la redevabilite administrative</li>
                    </ul>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        &nbsp;Acces rapides
                    </p>
                </div>
                <div class="card-content" style="padding:.9rem 1.1rem;">
                    <div class="buttons" style="flex-direction:column; gap:.45rem; align-items:stretch;">
                        <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Liste enseignants</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/create') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-plus"></i></span>
                            <span>Ajouter enseignant</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/export/csv') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-download"></i></span>
                            <span>Exporter CSV</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Module Etudes / Classes</span>
                        </a>
                        <a href="<?= base_url('admin/scolarite/reports') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-file-chart-column"></i></span>
                            <span>Scolarite / Rapports</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
