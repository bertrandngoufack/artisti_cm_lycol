<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ── Page wrapper ───────────────────────────────────────────── */
    .ens-list { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    /* ── Hero ───────────────────────────────────────────────────── */
    .ens-list .list-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(102, 126, 234, 0.26);
        color: #fff;
        padding: 2rem;
    }
    .ens-list .list-hero .title,
    .ens-list .list-hero .subtitle { color: #fff; }
    .ens-list .list-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-list .list-hero .subtitle { line-height: 1.55; max-width: 56ch; margin-bottom: .9rem !important; }

    .ens-list .hero-badge {
        background: rgba(10, 20, 40, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff; font-weight: 700;
    }
    .ens-list .hero-btn-primary {
        background: #0f4c5c; border-color: #0f4c5c;
        color: #fff; font-weight: 700;
    }
    .ens-list .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-list .hero-btn-secondary {
        background: rgba(255,255,255,.92); border-color: rgba(255,255,255,.96);
        color: #2d1f4f; font-weight: 700;
    }
    .ens-list .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #21163b; }

    /* ── Metric cards ───────────────────────────────────────────── */
    .ens-list .metric-card {
        border-radius: 18px; border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 10px 28px rgba(15,23,42,.06); transition: box-shadow .18s;
    }
    .ens-list .metric-card:hover { box-shadow: 0 18px 40px rgba(102,126,234,.15); }
    .ens-list .metric-card .heading {
        font-size: .76rem; text-transform: uppercase;
        letter-spacing: .07em; color: #6b7280; font-weight: 600;
    }
    .ens-list .metric-card .big-num { font-size: 2.2rem; font-weight: 800; line-height: 1; margin: .4rem 0 .2rem; }
    .ens-list .metric-card .meta-label { font-size: .78rem; color: #9ca3af; }

    /* ── Filter bar ─────────────────────────────────────────────── */
    .ens-list .filter-card {
        border-radius: 18px; border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 8px 20px rgba(15,23,42,.05);
    }
    .ens-list .filter-card .label { font-size: .82rem; font-weight: 600; color: #374151; }
    .ens-list .btn-search { background: #667eea; border-color: #667eea; color: #fff; font-weight: 700; }
    .ens-list .btn-search:hover { background: #5068d8; border-color: #5068d8; color: #fff; }
    .ens-list .btn-reset { background: #f3f4f6; border-color: #d1d5db; color: #374151; font-weight: 600; }
    .ens-list .btn-reset:hover { background: #e5e7eb; border-color: #9ca3af; color: #1f2937; }

    /* ── Table panel ────────────────────────────────────────────── */
    .ens-list .table-card {
        border-radius: 20px; border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 10px 28px rgba(15,23,42,.06); overflow: hidden;
    }
    .ens-list .table thead th {
        font-size: .78rem; text-transform: uppercase; letter-spacing: .07em;
        color: #6b7280; background: #f9fafb; border-bottom: 2px solid #e5e7eb; padding: .85rem 1rem;
    }
    .ens-list .table tbody td { vertical-align: middle; padding: .85rem 1rem; }
    .ens-list .table tbody tr:hover { background: #f8f7ff; }

    .ens-list .teacher-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 800; font-size: .92rem; flex-shrink: 0;
    }
    .ens-list .teacher-name { font-weight: 700; color: #1f2937; font-size: .92rem; }
    .ens-list .teacher-id  { font-size: .74rem; color: #9ca3af; }

    .ens-list .tag-spec    { background: #ede9fe; color: #5b21b6; font-weight: 600; border-radius: 6px; }
    .ens-list .tag-active  { background: #d1fae5; color: #065f46; font-weight: 700; border-radius: 6px; }
    .ens-list .tag-inactive{ background: #fee2e2; color: #991b1b; font-weight: 700; border-radius: 6px; }
    .ens-list .tag-none    { background: #f3f4f6; color: #6b7280; border-radius: 6px; }

    .ens-list .btn-view  { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
    .ens-list .btn-view:hover  { background: #dbeafe; border-color: #93c5fd; color: #1e40af; }
    .ens-list .btn-edit  { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .ens-list .btn-edit:hover  { background: #fef3c7; border-color: #fbbf24; color: #78350f; }
    .ens-list .btn-subj  { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .ens-list .btn-subj:hover  { background: #dcfce7; border-color: #86efac; color: #14532d; }
    .ens-list .btn-class { background: #faf5ff; border-color: #e9d5ff; color: #6b21a8; }
    .ens-list .btn-class:hover { background: #f3e8ff; border-color: #d8b4fe; color: #581c87; }

    .ens-list .pagination-link.is-current { background: #667eea; border-color: #667eea; color: #fff; }
    .ens-list .pager-info { font-size: .83rem; color: #6b7280; }

    .ens-list .action-bar {
        border-radius: 18px; border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 8px 18px rgba(15,23,42,.05);
        padding: 1.1rem 1.4rem; display: flex; flex-wrap: wrap; gap: .65rem; align-items: center;
    }
    .ens-list .btn-abar { font-weight: 700; border-radius: 9px; }
    .ens-list .btn-stat { background: #0f4c5c; border-color: #0f4c5c; color: #fff; }
    .ens-list .btn-stat:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-list .btn-csv  { background: #d97706; border-color: #d97706; color: #fff; }
    .ens-list .btn-csv:hover  { background: #b45309; border-color: #b45309; color: #fff; }
    .ens-list .btn-home { background: #6b7280; border-color: #6b7280; color: #fff; }
    .ens-list .btn-home:hover { background: #4b5563; border-color: #4b5563; color: #fff; }

    @media (max-width: 768px) {
        .ens-list .list-hero { padding: 1.4rem; }
        .ens-list .list-hero .title { font-size: 1.5rem !important; }
        .ens-list .list-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$teachers        = $teachers        ?? [];
$specializations = $specializations ?? [];
$pager           = $pager           ?? ['total'=>0,'total_pages'=>1,'current_page'=>1,'has_previous'=>false,'has_next'=>false,'per_page'=>10];
$filters         = $filters         ?? [];
$search          = $filters['search']         ?? '';
$specialization  = $filters['specialization'] ?? '';
$status          = $filters['status']         ?? '';

$totalActive   = count(array_filter($teachers, static fn($t) => !empty($t['is_active'])));
$totalInactive = count($teachers) - $totalActive;
$specs         = count(array_unique(array_filter(array_column($teachers, 'specialization'))));

function ens_initiales(string $fn, string $ln): string {
    return mb_strtoupper(mb_substr($fn, 0, 1) . mb_substr($ln, 0, 1));
}
?>

<div class="ens-list">

    <!-- HERO -->
    <section class="list-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-chalkboard-teacher"></i></span>&nbsp;Corps enseignant
                </p>
                <h1 class="title is-3">Liste des Enseignants</h1>
                <p class="subtitle is-6">
                    Suivi opérationnel des profils, spécialisations, statuts et accès rapides vers affectations matières et responsabilités de classe conformément aux exigences du MINESEC.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-users"></i></span>&nbsp;<?= number_format((int)($pager['total']), 0, ',', ' ') ?> enseignants
                    </span>
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-calendar-alt"></i></span>&nbsp;<?= esc($current_academic_year ?? 'N/A') ?>
                    </span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/create') ?>" class="button hero-btn-primary">
                        <span class="icon"><i class="fas fa-plus"></i></span>
                        <span>Nouvel Enseignant</span>
                    </a>
                    <a href="<?= base_url('admin/enseignants') ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-home"></i></span>
                        <span>Tableau de bord</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- MÉTRIQUES -->
    <div class="columns is-multiline">
        <div class="column is-3">
            <div class="box metric-card has-text-centered">
                <p class="heading">Total (page courante)</p>
                <p class="big-num has-text-link"><?= count($teachers) ?></p>
                <p class="meta-label">sur <?= number_format((int)($pager['total'])) ?> total</p>
            </div>
        </div>
        <div class="column is-3">
            <div class="box metric-card has-text-centered">
                <p class="heading">Actifs</p>
                <p class="big-num has-text-success"><?= $totalActive ?></p>
                <p class="meta-label">profils actifs (page)</p>
            </div>
        </div>
        <div class="column is-3">
            <div class="box metric-card has-text-centered">
                <p class="heading">Inactifs</p>
                <p class="big-num has-text-danger"><?= $totalInactive ?></p>
                <p class="meta-label">profils inactifs (page)</p>
            </div>
        </div>
        <div class="column is-3">
            <div class="box metric-card has-text-centered">
                <p class="heading">Spécialisations</p>
                <p class="big-num" style="color:#7c3aed;"><?= $specs ?></p>
                <p class="meta-label">disciplines distinctes</p>
            </div>
        </div>
    </div>

    <!-- FILTRES -->
    <div class="box filter-card">
        <form method="GET" action="<?= base_url('admin/enseignants/list') ?>">
            <div class="columns is-vcentered">
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Recherche libre</label>
                        <div class="control has-icons-left">
                            <input class="input" type="text" name="search"
                                   value="<?= esc($search) ?>"
                                   placeholder="Nom, prénom, email…">
                            <span class="icon is-left"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="field">
                        <label class="label">Spécialisation</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="specialization">
                                    <option value="">Toutes</option>
                                    <?php foreach ($specializations as $spec): ?>
                                        <option value="<?= esc($spec) ?>" <?= $specialization === $spec ? 'selected' : '' ?>><?= esc($spec) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-2">
                    <div class="field">
                        <label class="label">Statut</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="status">
                                    <option value="">Tous</option>
                                    <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Actif</option>
                                    <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="field">
                        <label class="label">&nbsp;</label>
                        <div class="buttons">
                            <button type="submit" class="button btn-search">
                                <span class="icon"><i class="fas fa-search"></i></span>
                                <span>Filtrer</span>
                            </button>
                            <a href="<?= base_url('admin/enseignants/list') ?>" class="button btn-reset">
                                <span class="icon"><i class="fas fa-times"></i></span>
                                <span>Réinitialiser</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- TABLEAU -->
    <div class="box table-card p-0">
        <div style="padding:.9rem 1.3rem; background:#f9fafb; border-bottom:1px solid #e5e7eb; border-radius:20px 20px 0 0;">
            <div class="level mb-0">
                <div class="level-left">
                    <strong class="is-size-6">
                        <span class="icon has-text-link"><i class="fas fa-users"></i></span>
                        Enseignants
                        <span class="tag is-light ml-2"><?= (int)($pager['total']) ?></span>
                    </strong>
                </div>
                <div class="level-right">
                    <span class="is-size-7 has-text-grey">
                        Page <?= (int)$pager['current_page'] ?> / <?= (int)$pager['total_pages'] ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="table is-fullwidth is-hoverable">
                <thead>
                    <tr>
                        <th>Enseignant</th>
                        <th>Spécialisation</th>
                        <th>Qualification</th>
                        <th>Contact</th>
                        <th>Embauche</th>
                        <th>Statut</th>
                        <th style="min-width:230px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($teachers)): ?>
                        <?php foreach ($teachers as $t): ?>
                        <tr>
                            <td>
                                <div class="is-flex is-align-items-center" style="gap:.75rem;">
                                    <div class="teacher-avatar">
                                        <?= ens_initiales((string)($t['first_name'] ?? ''), (string)($t['last_name'] ?? '')) ?>
                                    </div>
                                    <div>
                                        <div class="teacher-name"><?= esc(trim(($t['first_name'] ?? '') . ' ' . ($t['last_name'] ?? ''))) ?></div>
                                        <div class="teacher-id">ID #<?= (int)$t['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($t['specialization'])): ?>
                                    <span class="tag tag-spec"><?= esc($t['specialization']) ?></span>
                                <?php else: ?>
                                    <span class="tag tag-none">Non définie</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="is-size-7 has-text-grey-dark"><?= esc($t['qualification'] ?? '—') ?></span></td>
                            <td>
                                <div class="is-size-7">
                                    <div>
                                        <span class="icon is-small has-text-link"><i class="fas fa-envelope"></i></span>
                                        <a href="mailto:<?= esc($t['email']) ?>" class="has-text-link"><?= esc($t['email']) ?></a>
                                    </div>
                                    <?php if (!empty($t['phone'])): ?>
                                    <div class="mt-1 has-text-grey">
                                        <span class="icon is-small"><i class="fas fa-phone"></i></span>
                                        <?= esc($t['phone']) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="is-size-7 has-text-grey-dark"><?= !empty($t['hire_date']) ? date('d/m/Y', strtotime($t['hire_date'])) : '—' ?></span></td>
                            <td>
                                <?php if (!empty($t['is_active'])): ?>
                                    <span class="tag tag-active"><span class="icon is-small"><i class="fas fa-circle"></i></span>&nbsp;Actif</span>
                                <?php else: ?>
                                    <span class="tag tag-inactive"><span class="icon is-small"><i class="fas fa-circle"></i></span>&nbsp;Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="buttons are-small" style="flex-wrap:nowrap; gap:.35rem;">
                                    <a href="<?= base_url('admin/enseignants/show/' . (int)$t['id']) ?>" class="button btn-view" title="Voir le profil">
                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                        <span>Profil</span>
                                    </a>
                                    <a href="<?= base_url('admin/enseignants/edit/' . (int)$t['id']) ?>" class="button btn-edit" title="Modifier">
                                        <span class="icon"><i class="fas fa-edit"></i></span>
                                    </a>
                                    <a href="<?= base_url('admin/enseignants/subjects/' . (int)$t['id']) ?>" class="button btn-subj" title="Matières">
                                        <span class="icon"><i class="fas fa-book"></i></span>
                                        <span>Matières</span>
                                    </a>
                                    <a href="<?= base_url('admin/enseignants/classes/' . (int)$t['id']) ?>" class="button btn-class" title="Classes">
                                        <span class="icon"><i class="fas fa-chalkboard"></i></span>
                                        <span>Classes</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="has-text-centered" style="padding:3rem 1rem;">
                                <span class="icon is-large has-text-grey-light">
                                    <i class="fas fa-user-slash fa-2x"></i>
                                </span>
                                <p class="has-text-grey mt-3">Aucun enseignant ne correspond à ces critères.</p>
                                <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small mt-3">Réinitialiser les filtres</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <?php if ($pager['total_pages'] > 1): ?>
        <div style="padding:1rem 1.2rem; border-top:1px solid #e5e7eb;">
            <nav class="pagination is-centered is-small" role="navigation" aria-label="pagination">
                <?php if ($pager['has_previous']): ?>
                    <a class="pagination-previous" href="<?= base_url('admin/enseignants/list?' . http_build_query(array_merge($filters, ['page' => $pager['previous_page']]))) ?>">
                        <span class="icon"><i class="fas fa-chevron-left"></i></span><span>Précédent</span>
                    </a>
                <?php else: ?>
                    <a class="pagination-previous" disabled><span class="icon"><i class="fas fa-chevron-left"></i></span><span>Précédent</span></a>
                <?php endif; ?>
                <?php if ($pager['has_next']): ?>
                    <a class="pagination-next" href="<?= base_url('admin/enseignants/list?' . http_build_query(array_merge($filters, ['page' => $pager['next_page']]))) ?>">
                        <span>Suivant</span><span class="icon"><i class="fas fa-chevron-right"></i></span>
                    </a>
                <?php else: ?>
                    <a class="pagination-next" disabled><span>Suivant</span><span class="icon"><i class="fas fa-chevron-right"></i></span></a>
                <?php endif; ?>
                <ul class="pagination-list">
                    <?php
                    $startPage = max(1, $pager['current_page'] - 2);
                    $endPage   = min($pager['total_pages'], $pager['current_page'] + 2);
                    if ($startPage > 1): ?>
                        <li><a class="pagination-link" href="<?= base_url('admin/enseignants/list?' . http_build_query(array_merge($filters, ['page' => 1]))) ?>">1</a></li>
                        <?php if ($startPage > 2): ?><li><span class="pagination-ellipsis">&hellip;</span></li><?php endif; ?>
                    <?php endif; ?>
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <li>
                            <?php if ($i == $pager['current_page']): ?>
                                <a class="pagination-link is-current" aria-current="page"><?= $i ?></a>
                            <?php else: ?>
                                <a class="pagination-link" href="<?= base_url('admin/enseignants/list?' . http_build_query(array_merge($filters, ['page' => $i]))) ?>"><?= $i ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endfor; ?>
                    <?php if ($endPage < $pager['total_pages']): ?>
                        <?php if ($endPage < $pager['total_pages'] - 1): ?><li><span class="pagination-ellipsis">&hellip;</span></li><?php endif; ?>
                        <li><a class="pagination-link" href="<?= base_url('admin/enseignants/list?' . http_build_query(array_merge($filters, ['page' => $pager['total_pages']]))) ?>"><?= $pager['total_pages'] ?></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <p class="pager-info has-text-centered mt-2">
                Affichage de <?= (((int)$pager['current_page'] - 1) * (int)$pager['per_page']) + 1 ?>
                à <?= min((int)$pager['current_page'] * (int)$pager['per_page'], (int)$pager['total']) ?>
                sur <?= number_format((int)$pager['total']) ?> enseignants
            </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- BARRE ACTIONS RAPIDES -->
    <div class="action-bar">
        <strong class="mr-2 has-text-grey-dark">Actions rapides :</strong>
        <a href="<?= base_url('admin/enseignants/statistics') ?>" class="button btn-abar btn-stat">
            <span class="icon"><i class="fas fa-chart-bar"></i></span><span>Statistiques</span>
        </a>
        <a href="<?= base_url('admin/enseignants/export/csv') ?>" class="button btn-abar btn-csv">
            <span class="icon"><i class="fas fa-file-csv"></i></span><span>Exporter CSV</span>
        </a>
        <a href="<?= base_url('admin/etudes/assignments') ?>" class="button btn-abar is-info">
            <span class="icon"><i class="fas fa-link"></i></span><span>Assignations EDT</span>
        </a>
        <a href="<?= base_url('admin/enseignants') ?>" class="button btn-abar btn-home">
            <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Tableau de bord</span>
        </a>
    </div>

</div>
<?= $this->endSection() ?>
