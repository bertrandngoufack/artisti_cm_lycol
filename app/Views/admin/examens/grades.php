<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / GESTION NOTES — Charte LyCol Premium
   Palette : #1d3557 → #2a6f97 → #52b788
═════════════════════════════════════════════════════════════ */
.grades-manage { padding-bottom: 2rem; }

/* ── HERO SECTION ── */
.grades-manage .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
    position: relative;
    overflow: hidden;
}
.grades-manage .hero-card::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -40px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}
.grades-manage .hero-card::after {
    content: '';
    position: absolute;
    bottom: -70px;
    left: -30px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
}
.grades-manage .hero-card .title,
.grades-manage .hero-card .subtitle { color: #fff; }
.grades-manage .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .4rem .8rem;
    border-radius: 20px;
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: .08em;
}
.grades-manage .info-badge {
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    padding: .5rem .9rem;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    margin-right: .6rem;
    margin-top: .8rem;
}

/* ── PANEL CARDS ── */
.grades-manage .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.grades-manage .panel-card .card-header { 
    border-bottom: 1px solid #f1f5f9; 
    background: #fafafa; 
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: .6rem;
}
.grades-manage .panel-card .card-header-title { 
    font-size: .92rem; 
    font-weight: 700; 
    color: #1d3557; 
    display: flex;
    align-items: center;
    gap: .5rem;
    margin: 0;
}
.grades-manage .panel-card .card-header-icon {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: linear-gradient(135deg, #2a6f97, #52b788);
    color: #fff;
    font-size: .75rem;
}
.grades-manage .card-content { padding: 1.2rem; }

/* ── FILTER GRID ── */
.grades-manage .filter-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0,1fr));
    gap: .8rem;
}
@media (max-width:1150px) { .grades-manage .filter-grid { grid-template-columns: repeat(3,minmax(0,1fr)); } }
@media (max-width:750px)  { .grades-manage .filter-grid { grid-template-columns: 1fr; } }
.grades-manage .field { margin-bottom: .8rem; }
.grades-manage .label { 
    font-size: .74rem; 
    font-weight: 700;
    text-transform: uppercase; 
    letter-spacing: .06em; 
    color: #7b8794; 
}
.grades-manage .input,
.grades-manage .select select {
    border-radius: 8px;
    border: 1px solid #d1dce6;
    font-size: .85rem;
}
.grades-manage .input:focus,
.grades-manage .select select:focus {
    border-color: #2a6f97;
    box-shadow: 0 0 0 3px rgba(42,111,151,.1);
}
.grades-manage .help { 
    font-size: .75rem; 
    color: #7b8794; 
    margin-top: .25rem; 
}

/* ── BUTTON STYLES ── */
.grades-manage .button {
    border-radius: 8px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    font-size: .75rem;
    border: none;
}
.grades-manage .btn-filter {
    background: linear-gradient(135deg, #1d3557, #2a6f97);
    color: #fff;
}
.grades-manage .btn-filter:hover {
    background: linear-gradient(135deg, #152a41, #234b6f);
}

/* ── TABLES ── */
.grades-manage .table-wrapper { 
    overflow-x: auto;
}
.grades-manage .clean-table { 
    width: 100%; 
    border-collapse: collapse; 
    font-size: .86rem; 
}
.grades-manage .clean-table thead th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
    background: #f8fafc;
    font-weight: 700;
}
.grades-manage .clean-table tbody td { 
    padding: .78rem 1rem; 
    border-bottom: 1px solid #f0f3f6; 
    vertical-align: middle;
}
.grades-manage .clean-table tr:hover td { background: #f8fafd; }
.grades-manage .clean-table tr:last-child td { border-bottom: none; }

/* ── STATUS PILLS ── */
.grades-manage .pill {
    display: inline-block;
    padding: .3rem .7rem;
    border-radius: 18px;
    font-size: .73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
}
.grades-manage .pill-scheduled { 
    background: #e0e7ff; 
    color: #3730a3;
    border: 1px solid #c7d2fe;
}
.grades-manage .pill-progress { 
    background: #fef3c7; 
    color: #92400e;
    border: 1px solid #fde68a;
}
.grades-manage .pill-completed { 
    background: #dcfce7; 
    color: #166534;
    border: 1px solid #86efac;
}
.grades-manage .pill-cancelled { 
    background: #fee2e2; 
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* ── PROGRESS BADGE ── */
.grades-manage .progress-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .35rem .8rem;
    border-radius: 12px;
    font-size: .73rem;
    font-weight: 700;
    background: #f0f4f8;
    color: #1d3557;
}
.grades-manage .progress-badge.complete {
    background: #dcfce7;
    color: #166534;
}
.grades-manage .progress-badge.partial {
    background: #fef3c7;
    color: #92400e;
}
.grades-manage .progress-badge.empty {
    background: #fee2e2;
    color: #991b1b;
}

/* ── PAGINATION ── */
.grades-manage .pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: .75rem;
    flex-wrap: wrap;
    padding: 1rem 1.2rem;
    border-top: 1px solid #f0f3f6;
    background: #f8fafc;
}
.grades-manage .pagination-info {
    font-size: .75rem;
    color: #7b8794;
    font-weight: 700;
}

/* ── KPI GRID ── */
.grades-manage .kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: .9rem;
}
@media (max-width:900px) { .grades-manage .kpi-grid { grid-template-columns: 1fr; } }
.grades-manage .kpi-card {
    background: #fff;
    border: 1px solid rgba(15,23,42,.08);
    border-radius: 20px;
    padding: 1.2rem 1rem;
    text-align: center;
    box-shadow: 0 8px 24px rgba(29,53,87,.07);
    position: relative;
    overflow: hidden;
    transition: box-shadow .18s, transform .15s;
}
.grades-manage .kpi-card:hover { 
    box-shadow: 0 14px 36px rgba(29,53,87,.13); 
    transform: translateY(-2px); 
}
.grades-manage .kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a6f97, #52b788);
}
.grades-manage .kpi-card .kv { 
    font-size: 1.7rem; 
    font-weight: 800; 
    color: #1d3557; 
}
.grades-manage .kpi-card .kl { 
    margin-top: .25rem; 
    font-size: .71rem; 
    letter-spacing: .07em; 
    text-transform: uppercase; 
    color: #7b8794; 
}

/* ── ACTION BUTTONS ── */
.grades-manage .action-buttons {
    display: flex;
    gap: .5rem;
    flex-wrap: wrap;
}
.grades-manage .action-buttons .button {
    padding: .4rem .6rem;
    font-size: .75rem;
    border-radius: 6px;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$currentPage = (int)($pagination['current_page'] ?? 1);
$totalPages = (int)($pagination['total_pages'] ?? 1);
$totalRows = (int)($pagination['total'] ?? 0);
$exams = $exams ?? [];
$filters = $filters ?? [];
$stats = $stats ?? [];

$queryBase = [
    'academic_year' => $filters['academic_year'] ?? '',
    'search' => $filters['search'] ?? '',
    'status' => $filters['status'] ?? '',
    'per_page' => $filters['per_page'] ?? 15,
];
?>

<div class="grades-manage">

    <!-- ══════════════════ NAVIGATION ══════════════════ -->
    <nav class="breadcrumb mb-4">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li class="is-active"><a href="#" aria-current="page">Gestion Notes</a></li>
        </ul>
    </nav>

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column">
                <p class="hero-eyebrow">
                    <span class="icon"><i class="fas fa-pen-alt"></i></span>
                    Suivi et saisie
                </p>
                <h1 class="title is-3 is-spaced">Gestion des Notes</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Suivez l'état de saisie des notes par examen et classe. Accès rapide à la saisie, consultation et export des résultats.
                </p>
                <div>
                    <span class="info-badge">
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <?= esc($filters['academic_year'] ?? $current_academic_year ?? '—') ?>
                    </span>
                    <span class="info-badge">
                        <span class="icon"><i class="fas fa-file-signature"></i></span>
                        <?= number_format($totalRows) ?> examen(s)
                    </span>
                </div>
            </div>
            <div class="column is-3 has-text-right-desktop">
                <a href="<?= base_url('admin/examens/exams/create') ?>" class="button" style="background: rgba(255,255,255,.22); border: 1.5px solid rgba(255,255,255,.55); color: #fff; font-weight: 700;">
                    <span class="icon"><i class="fas fa-plus"></i></span>
                    <span>Nouvel Examen</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ══════════════════ FILTERS ══════════════════ -->
    <div class="panel-card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fas fa-filter"></i></div>
            <h3 class="card-header-title">Filtres</h3>
        </div>
        <div class="card-content">
            <form method="get" action="<?= base_url('admin/examens/grades') ?>">
                <div class="filter-grid">
                    <div>
                        <label class="label">Année académique</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="academic_year">
                                    <option value="">Toutes années</option>
                                    <?php foreach (($available_academic_years ?? []) as $year): ?>
                                        <?php $yearValue = is_array($year) ? ($year['academic_year'] ?? '') : $year; ?>
                                        <option value="<?= esc($yearValue) ?>" <?= ($filters['academic_year'] ?? '') === $yearValue ? 'selected' : '' ?>>
                                            <?= esc($yearValue) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="label">Recherche (examen/classe)</label>
                        <div class="control">
                            <input 
                                class="input" 
                                type="text" 
                                name="search" 
                                value="<?= esc($filters['search'] ?? '') ?>" 
                                placeholder="Ex: Français, 6ème">
                        </div>
                    </div>

                    <div>
                        <label class="label">Statut examen</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="status">
                                    <option value="">Tous</option>
                                    <option value="SCHEDULED" <?= ($filters['status'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmé</option>
                                    <option value="IN_PROGRESS" <?= ($filters['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                                    <option value="COMPLETED" <?= ($filters['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                                    <option value="CANCELLED" <?= ($filters['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="label">Par page</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="per_page">
                                    <?php foreach ([10,15,25,50] as $pp): ?>
                                    <option value="<?= $pp ?>" <?= ((int)($filters['per_page'] ?? 15) === $pp) ? 'selected' : '' ?>>
                                        <?= $pp ?> lignes
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: flex-end;">
                        <button type="submit" class="button btn-filter is-fullwidth">
                            <span class="icon"><i class="fas fa-search"></i></span>
                            <span>Filtrer</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ══════════════════ GRADES TABLE ══════════════════ -->
    <div class="panel-card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fas fa-list"></i></div>
            <h3 class="card-header-title">Examens pour saisie de notes</h3>
        </div>
        <div class="table-wrapper">
            <table class="clean-table">
                <thead>
                    <tr>
                        <th>Examen</th>
                        <th>Classe</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Progression</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($exams)): ?>
                        <?php foreach ($exams as $exam): ?>
                            <?php
                            $gradesCount = (int)($exam['grades_count'] ?? 0);
                            $totalStudents = (int)($exam['total_students'] ?? 0);
                            $percentage = $totalStudents > 0 ? round(($gradesCount / $totalStudents) * 100, 1) : 0;
                            
                            // Progress badge class
                            $progressClass = 'empty';
                            if ($percentage >= 100) $progressClass = 'complete';
                            elseif ($percentage > 0) $progressClass = 'partial';

                            // Status pill class
                            $statusPill = 'pill-scheduled';
                            if (($exam['status'] ?? '') === 'IN_PROGRESS') $statusPill = 'pill-progress';
                            elseif (($exam['status'] ?? '') === 'COMPLETED') $statusPill = 'pill-completed';
                            elseif (($exam['status'] ?? '') === 'CANCELLED') $statusPill = 'pill-cancelled';

                            $statusLabel = [
                                'SCHEDULED' => 'Programmé',
                                'IN_PROGRESS' => 'En cours',
                                'COMPLETED' => 'Terminé',
                                'CANCELLED' => 'Annulé'
                            ][$exam['status'] ?? 'SCHEDULED'] ?? $exam['status'] ?? '?';
                            ?>
                            <tr>
                                <td><strong style="color:#1d3557;"><?= esc($exam['name']) ?></strong></td>
                                <td><?= esc($exam['class_name'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="pill" style="background: #e0e7ff; color: #3730a3;">
                                        <?= esc($exam['exam_type_translated'] ?? $exam['exam_type'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($exam['exam_date'] ?? 'now')) ?></td>
                                <td>
                                    <span class="pill <?= $statusPill ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="progress-badge <?= $progressClass ?>">
                                        <?= $gradesCount ?>/<?= $totalStudents ?> (<?= $percentage ?>%)
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= base_url('admin/examens/grades/enter/' . (int)$exam['id']) ?>" class="button" style="background: linear-gradient(135deg, #2a6f97, #52b788); color: #fff;">
                                            <span class="icon"><i class="fas fa-pen"></i></span>
                                            <span>Saisir</span>
                                        </a>
                                        <a href="<?= base_url('admin/examens/grades/view/' . (int)$exam['id']) ?>" class="button" style="background: #e0e7ff; color: #3730a3;">
                                            <span class="icon"><i class="fas fa-eye"></i></span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="has-text-centered" style="padding: 2rem; color: #7b8794;">
                                <i class="fas fa-inbox" style="font-size: 2rem; opacity: .3; display: block; margin-bottom: .5rem;"></i>
                                Aucun examen disponible pour la saisie de notes
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- ── PAGINATION ── -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Page <?= $currentPage ?> / <?= $totalPages ?> — <?= number_format($totalRows) ?> résultat(s)
            </div>
            <div class="buttons are-small mb-0">
                <?php if ($currentPage > 1): ?>
                <a class="button" href="<?= base_url('admin/examens/grades?' . http_build_query(array_merge($queryBase, ['page' => $currentPage - 1]))) ?>">
                    <span class="icon"><i class="fas fa-chevron-left"></i></span>
                    <span>Précédent</span>
                </a>
                <?php endif; ?>
                <?php if ($currentPage < $totalPages): ?>
                <a class="button" href="<?= base_url('admin/examens/grades?' . http_build_query(array_merge($queryBase, ['page' => $currentPage + 1]))) ?>">
                    <span class="icon"><i class="fas fa-chevron-right"></i></span>
                    <span>Suivant</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- ══════════════════ STATISTICS ══════════════════ -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kv"><?= number_format($stats['totalGrades'] ?? 0) ?></div>
            <div class="kl">Total notes saisies</div>
        </div>
        <div class="kpi-card">
            <div class="kv"><?= number_format((float)($stats['averageScore'] ?? 0), 2) ?></div>
            <div class="kl">Moyenne générale / 20</div>
        </div>
        <div class="kpi-card">
            <div class="kv"><?= number_format((float)($stats['passRate'] ?? 0), 1) ?>%</div>
            <div class="kl">Taux de réussite (≥10/20)</div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
