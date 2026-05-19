<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / LISTE CRUD — Charte LyCol
═════════════════════════════════════════════════════════════ */
.exam-list { padding-bottom: 2rem; }

/* ── HERO ── */
.exam-list .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.exam-list .hero-card .title,
.exam-list .hero-card .subtitle { color: #fff; }
.exam-list .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.exam-list .btn-export {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.exam-list .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }

/* ── PANEL CARDS ── */
.exam-list .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.exam-list .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.exam-list .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── TABLES ── */
.exam-list .clean-table { width: 100%; border-collapse: collapse; font-size: .86rem; }
.exam-list .clean-table th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
}
.exam-list .clean-table td { padding: .78rem 1rem; border-bottom: 1px solid #f0f3f6; }
.exam-list .clean-table tr:last-child td { border-bottom: none; }
.exam-list .clean-table tr:hover td { background: #f8fafd; }

/* ── PILLS ── */
.exam-list .pill {
    display: inline-block;
    padding: .2rem .55rem;
    border-radius: 999px;
    font-size: .74rem;
    font-weight: 700;
}
.exam-list .pill-scheduled { background: #e0e7ff; color: #3730a3; }
.exam-list .pill-progress { background: #fef3c7; color: #92400e; }
.exam-list .pill-completed { background: #dcfce7; color: #166534; }
.exam-list .pill-cancelled { background: #fee2e2; color: #991b1b; }
.exam-list .pill-continuous { background: #f3e8ff; color: #6b21a8; }
.exam-list .pill-midterm { background: #dbeafe; color: #0369a1; }
.exam-list .pill-final { background: #fed7aa; color: #92400e; }
.exam-list .pill-competitive { background: #fce7f3; color: #9d174d; }

/* ── FORM FILTERS ── */
.exam-list .form-section { background: #f9fafc; padding: 1.2rem; border-radius: 16px; }
.exam-list .form-section label { font-size: .82rem; font-weight: 700; color: #6b7280; }
.exam-list .form-section input,
.exam-list .form-section select {
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    font-size: .86rem;
}
.exam-list .form-section input:focus,
.exam-list .form-section select:focus {
    border-color: #2a6f97;
    box-shadow: 0 0 0 3px rgba(42,111,151,.1);
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$exams = $exams ?? [];
$filters = $filters ?? [];
$pager = $pager ?? null;
$academicPeriods = $academicPeriods ?? [];
?>

<div class="exam-list">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-list-ul"></i></span>&nbsp;
                    Gestion / Examens
                </p>
                <h1 class="title is-3 is-spaced">Gestion des Examens</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Planifiez les évaluations, suivez leur exécution, saisissez les notes et générez les bulletins scolaires selon les normes MINESEC–MINEDUB du Cameroun.
                </p>
            </div>
            <div class="column is-5 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/examens') ?>" class="button btn-export">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Retour</span>
                    </a>
                    <a href="<?= base_url('admin/examens/exams/create') ?>" class="button btn-export">
                        <span class="icon"><i class="fas fa-plus-circle"></i></span><span>Nouvel Examen</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════ FILTRES ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-info"><i class="fas fa-filter"></i></span>
                <span>Filtres et sélection</span>
            </p>
        </header>
        <div class="card-content form-section">
            <form method="get" action="<?= base_url('admin/examens/exams') ?>">
                <div class="columns is-multiline is-vcentered">
                    <div class="column is-3">
                        <label class="label">Année académique</label>
                        <div class="select is-fullwidth">
                            <select name="academic_year">
                                <option value="">Tous</option>
                                <?php if (!empty($academicPeriods)): ?>
                                    <?php foreach (array_unique(array_column($academicPeriods, 'academic_year')) as $year): ?>
                                    <option value="<?= esc($year) ?>" <?= ($filters['academic_year'] ?? '') === $year ? 'selected' : '' ?>>
                                        <?= esc($year) ?>
                                    </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="column is-3">
                        <label class="label">Recherche (nom/classe)</label>
                        <input class="input" type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Exam ou classe...">
                    </div>
                    <div class="column is-2">
                        <label class="label">Statut</label>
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
                    <div class="column is-2">
                        <label class="label">Par page</label>
                        <div class="select is-fullwidth">
                            <select name="per_page">
                                <option value="10" <?= ((int)($filters['per_page'] ?? 20) === 10) ? 'selected' : '' ?>>10</option>
                                <option value="20" <?= ((int)($filters['per_page'] ?? 20) === 20) ? 'selected' : '' ?>>20</option>
                                <option value="30" <?= ((int)($filters['per_page'] ?? 20) === 30) ? 'selected' : '' ?>>30</option>
                                <option value="50" <?= ((int)($filters['per_page'] ?? 20) === 50) ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                    </div>
                    <div class="column is-2 is-flex is-align-items-flex-end">
                        <button type="submit" class="button is-info is-fullwidth">
                            <span class="icon"><i class="fas fa-search"></i></span>
                            <span>Filtrer</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ══════════════════ LISTE EXAMENS ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-success"><i class="fas fa-layer-group"></i></span>
                <span>Examens (<?= count($exams) ?> résultats)</span>
            </p>
        </header>
        <div style="overflow-x:auto;">
            <table class="clean-table">
                <thead>
                    <tr>
                        <th>Examen</th>
                        <th>Classe</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Coeff.</th>
                        <th>Statut</th>
                        <th style="width:180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($exams)): ?>
                        <?php foreach ($exams as $exam): ?>
                        <?php
                        $statusPill = 'pill-scheduled';
                        if (strpos($exam['status'] ?? '', 'IN_PROGRESS') !== false) $statusPill = 'pill-progress';
                        elseif (strpos($exam['status'] ?? '', 'COMPLETED') !== false) $statusPill = 'pill-completed';
                        elseif (strpos($exam['status'] ?? '', 'CANCELLED') !== false) $statusPill = 'pill-cancelled';

                        $typePill = 'pill-continuous';
                        if (strpos($exam['exam_type'] ?? '', 'MIDTERM') !== false) $typePill = 'pill-midterm';
                        elseif (strpos($exam['exam_type'] ?? '', 'FINAL') !== false) $typePill = 'pill-final';
                        elseif (strpos($exam['exam_type'] ?? '', 'COMPETITIVE') !== false) $typePill = 'pill-competitive';
                        ?>
                        <tr>
                            <td><strong><?= esc($exam['name'] ?? 'N/A') ?></strong></td>
                            <td><?= esc($exam['class_name'] ?? 'N/A') ?></td>
                            <td><span class="pill <?= $typePill ?>"><?= esc($exam['exam_type_translated'] ?? $exam['exam_type'] ?? 'N/A') ?></span></td>
                            <td><?= $exam['exam_date'] ? date_format(date_create($exam['exam_date']), 'd/m/Y') : 'N/A' ?></td>
                            <td><?= number_format((float)($exam['total_marks'] ?? 0), 2) ?></td>
                            <td><?= number_format((float)($exam['coefficient'] ?? 1), 2) ?></td>
                            <td><span class="pill <?= $statusPill ?>"><?= esc($exam['status_translated'] ?? $exam['status'] ?? 'N/A') ?></span></td>
                            <td>
                                <div style="display:flex;gap:.4rem;">
                                    <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/view') ?>" class="button is-small is-light" title="Voir">
                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                    </a>
                                    <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/edit') ?>" class="button is-small is-light" title="Modifier">
                                        <span class="icon"><i class="fas fa-edit"></i></span>
                                    </a>
                                    <a href="<?= base_url('admin/examens/grades/enter/' . (int)($exam['id'] ?? 0)) ?>" class="button is-small is-light" title="Notes">
                                        <span class="icon"><i class="fas fa-pencil-alt"></i></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="has-text-centered has-text-grey" style="padding:3rem;">Aucun examen trouvé avec les filtres appliqués.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (!empty($pager)): ?>
        <div style="padding:1.2rem;border-top:1px solid #edf2f7;display:flex;justify-content:center;">
            <?= $pager->links() ?>
        </div>
        <?php endif; ?>
    </div>

</div><!-- .exam-list -->

<?= $this->endSection() ?>
