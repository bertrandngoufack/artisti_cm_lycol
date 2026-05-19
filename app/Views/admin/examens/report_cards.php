<?php 
$this->extend('admin/layout');
helper('school');
$colors = school_colors();
?>

<?= $this->section('styles') ?>
<style>
    .rcard-shell { display: flex; flex-direction: column; gap: 1.35rem; margin-bottom: 2rem; }
    
    .rcard-hero { 
        background: linear-gradient(135deg, <?= $colors['primary'] ?> 0%, <?= $colors['secondary'] ?> 55%, <?= $colors['accent'] ?> 100%);
        border-radius: 24px;
        box-shadow: 0 18px 42px rgba(29, 53, 87, 0.27);
        color: #fff;
        padding: 2rem 2.2rem 1.8rem;
        position: relative;
        overflow: hidden;
    }
    .rcard-hero::before {
        content: '';
        position: absolute;
        top: -75px;
        right: -50px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
    }
    .rcard-hero::after {
        content: '';
        position: absolute;
        bottom: -70px;
        left: -40px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
    }
    .rcard-hero .eyebrow { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; opacity: 0.82; margin-bottom: 0.5rem; }
    .rcard-hero .htitle { font-size: 1.78rem; font-weight: 800; line-height: 1.22; margin: 0 0 0.5rem; color: #fff; }
    .rcard-hero .hsubtitle { font-size: 0.88rem; line-height: 1.62; margin: 0; color: rgba(255, 255, 255, 0.9); max-width: 50rem; }
    
    .rcard-badge { 
        display: inline-block;
        padding: 0.35rem 0.9rem;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 1rem;
    }
    
    .rcard { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07); overflow: hidden; }
    .rcard-hdr {
        padding: 1rem 1.3rem;
        border-bottom: 1px solid #f0f2f5;
        background: linear-gradient(to right, rgba(29, 53, 87, 0.04), rgba(82, 183, 136, 0.04));
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .rcard-title { font-size: 0.95rem; font-weight: 700; color: #213449; display: flex; gap: 0.6rem; align-items: center; }
    .rcard-icon { 
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: linear-gradient(135deg, <?= $colors['primary'] ?>, <?= $colors['secondary'] ?>);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.82rem;
    }
    .rcard-body { padding: 1.3rem; }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.9rem;
    }
    @media (max-width: 900px) { .form-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 650px) { .form-grid { grid-template-columns: 1fr; } }
    
    .form-group { display: flex; flex-direction: column; }
    .form-group .label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6d7d8f; margin-bottom: 0.45rem; font-weight: 600; }
    .form-group .input, .form-group .select select { 
        border-radius: 8px;
        border: 1px solid #e0e6ed;
        padding: 0.6rem 0.75rem;
        font-size: 0.87rem;
        transition: all 0.2s ease;
    }
    .form-group .select { position: relative; }
    .form-group .select select { appearance: none; padding-right: 2.2rem; background: #fff; }
    .form-group .select::after {
        content: '▼';
        position: absolute;
        right: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.65rem;
        color: #6d7d8f;
        pointer-events: none;
    }
    .form-group .input:focus, .form-group .select select:focus { 
        border-color: <?= $colors['secondary'] ?>;
        box-shadow: 0 0 0 3px rgba(42, 111, 151, 0.08);
        outline: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, <?= $colors['primary'] ?>, <?= $colors['secondary'] ?>);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.87rem;
        padding: 0.65rem 1.2rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary:hover { box-shadow: 0 4px 12px rgba(29, 53, 87, 0.25); transform: translateY(-1px); }
    .btn-secondary { background: #f0f2f5; color: #313d4a; border: none; border-radius: 8px; padding: 0.65rem 1.2rem; cursor: pointer; }
    .btn-secondary:hover { background: #e4e8ec; }
    
    .btn-group { display: flex; gap: 0.6rem; flex-wrap: wrap; }
    
    .table-wrap { overflow-x: auto; }
    .pro-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }
    .pro-table thead th {
        padding: 0.8rem 0.95rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #7f8d9f;
        border-bottom: 2px solid #f0f2f5;
        background: #f8fafb;
        white-space: nowrap;
    }
    .pro-table tbody td {
        padding: 0.85rem 0.95rem;
        font-size: 0.87rem;
        color: #33485f;
        border-bottom: 1px solid #f0f2f5;
        vertical-align: middle;
    }
    .pro-table tbody tr:hover td { background: rgba(82, 183, 136, 0.03); }
    
    .status-tag {
        display: inline-block;
        padding: 0.35rem 0.7rem;
        border-radius: 16px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-tag.info { background: #e3f2fd; color: #1976d2; }
    .status-tag.success { background: #e8f5e9; color: #388e3c; }
    .status-tag.warning { background: #fff3e0; color: #f57c00; }
    
    .checkbox-group { display: flex; gap: 1.2rem; flex-wrap: wrap; margin: 1rem 0; }
    .checkbox-item { display: flex; align-items: center; gap: 0.5rem; }
    .checkbox-item input[type="checkbox"] { cursor: pointer; width: 18px; height: 18px; }
    .checkbox-item label { cursor: pointer; font-size: 0.87rem; color: #333; user-select: none; }
    
    .empty-state { text-align: center; padding: 2rem; color: #999; }
    .empty-state .icon { font-size: 2.5rem; opacity: 0.3; margin-bottom: 1rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="rcard-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li class="is-active"><a href="#" aria-current="page">Bulletins de Notes</a></li>
        </ul>
    </nav>

    <!-- HERO SECTION -->
    <section class="rcard-hero is-spaced">
        <div class="columns is-vcentered is-variable is-5">
            <div class="column is-8">
                <p class="eyebrow"><i class="fas fa-file-alt"></i> Module Examens</p>
                <h1 class="htitle is-spaced">Bulletins de Notes</h1>
                <p class="hsubtitle">Générez, recalculez et exportez les bulletins de façon fiable, par classe, période et année académique. <?= esc(school_name()) ?></p>
            </div>
        </div>
        <span class="rcard-badge">
            <i class="fas fa-calendar"></i> <?= esc($filters['academic_year'] ?? $current_academic_year ?? '—') ?>
        </span>
    </section>

    <!-- FORM CARD -->
    <div class="rcard">
        <div class="rcard-hdr">
            <div class="rcard-title">
                <span class="rcard-icon"><i class="fas fa-cogs"></i></span>
                <span>Paramètres de Génération</span>
            </div>
        </div>
        <div class="rcard-body">
            <form action="<?= base_url('admin/examens/report-cards/generate') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-grid">
                    <!-- Année académique -->
                    <div class="form-group">
                        <label class="label" for="academic_year">Année académique</label>
                        <div class="select">
                            <select id="academic_year" name="academic_year" required>
                                <?php foreach (($available_academic_years ?? []) as $year): ?>
                                    <?php $yearValue = is_array($year) ? ($year['academic_year'] ?? '') : $year; ?>
                                    <option value="<?= esc($yearValue) ?>" <?= ($filters['academic_year'] ?? $current_academic_year ?? '') === $yearValue ? 'selected' : '' ?>>
                                        <?= esc($yearValue) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Classe -->
                    <div class="form-group">
                        <label class="label" for="class_id">Classe *</label>
                        <div class="select">
                            <select id="class_id" name="class_id" required>
                                <option value="">Sélectionner une classe</option>
                                <?php foreach (($classes ?? []) as $class): ?>
                                    <option value="<?= $class['id'] ?>" <?= (string) old('class_id', (string) ($filters['class_id'] ?? '')) === (string) $class['id'] ? 'selected' : '' ?>>
                                        <?= esc($class['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Examen -->
                    <div class="form-group">
                        <label class="label" for="exam_id">Examen (optionnel)</label>
                        <div class="select">
                            <select id="exam_id" name="exam_id">
                                <option value="">Tous les examens</option>
                                <?php foreach (($exams ?? []) as $exam): ?>
                                    <option value="<?= $exam['id'] ?>" <?= (string) old('exam_id', (string) ($filters['exam_id'] ?? '')) === (string) $exam['id'] ? 'selected' : '' ?>>
                                        <?= esc($exam['name']) ?> - <?= date('d/m/Y', strtotime($exam['exam_date'])) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Période -->
                    <div class="form-group">
                        <label class="label" for="period">Période</label>
                        <div class="select">
                            <select id="period" name="period">
                                <option value="">Toutes les périodes</option>
                                <?php foreach (($academicPeriods ?? []) as $periodKey => $periodLabel): ?>
                                    <option value="<?= esc($periodKey) ?>" <?= (string) old('period', (string) ($filters['period'] ?? '')) === (string) $periodKey ? 'selected' : '' ?>>
                                        <?= esc($periodLabel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Format -->
                    <div class="form-group">
                        <label class="label" for="format">Format de sortie</label>
                        <div class="select">
                            <select id="format" name="format" required>
                                <option value="pdf" <?= old('format', 'pdf') == 'pdf' ? 'selected' : '' ?>>PDF</option>
                                <option value="excel" <?= old('format') == 'excel' ? 'selected' : '' ?>>Excel</option>
                                <option value="csv" <?= old('format') == 'csv' ? 'selected' : '' ?>>CSV</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Options supplémentaires -->
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" id="include_rankings" name="include_rankings" value="1" <?= old('include_rankings') ? 'checked' : '' ?>>
                        <label for="include_rankings"><i class="fas fa-trophy"></i> Inclure les classements</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="include_comments" name="include_comments" value="1" <?= old('include_comments') ? 'checked' : '' ?>>
                        <label for="include_comments"><i class="fas fa-comment-dots"></i> Inclure les commentaires</label>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="btn-group" style="margin-top: 1.5rem;">
                    <button type="submit" formaction="<?= base_url('admin/examens/report-cards/calculate') ?>" class="btn-secondary" title="Recalculer les moyennes de toutes les notes">
                        <i class="fas fa-calculator"></i> Calculer Moyennes
                    </button>
                    <button type="submit" class="btn-primary" title="Générer les bulletins au format sélectionné">
                        <i class="fas fa-file-pdf"></i> Générer les Bulletins
                    </button>
                    <a href="<?= base_url('admin/examens') ?>" class="btn-secondary"><i class="fas fa-times"></i> Annuler</a>
                </div>
            </form>
        </div>
    </div>

    <!-- HISTORY CARD -->
    <div class="rcard">
        <div class="rcard-hdr">
            <div class="rcard-title">
                <span class="rcard-icon"><i class="fas fa-history"></i></span>
                <span>Historique des Générations (<?= count($generatedReports ?? []) ?>)</span>
            </div>
        </div>
        <div class="rcard-body">
            <?php if (!empty($generatedReports)): ?>
                <div class="table-wrap">
                    <table class="pro-table">
                        <thead>
                            <tr>
                                <th>Date Génération</th>
                                <th>Classe</th>
                                <th>Période</th>
                                <th>Format</th>
                                <th>Élèves</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($generatedReports as $report): ?>
                            <tr>
                                <td><strong><?= date('d/m/Y H:i', strtotime($report['generated_at'])) ?></strong></td>
                                <td><?= esc($report['class_name']) ?></td>
                                <td><?= esc($report['period'] ?? '—') ?></td>
                                <td><span class="status-tag info"><?= strtoupper($report['format']) ?></span></td>
                                <td><span style="background: rgba(82, 183, 136, 0.1); padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 700; font-size: 0.8rem;"><?= esc($report['student_count']) ?></span></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= base_url('admin/examens/report-cards/download/' . $report['id']) ?>" class="btn-secondary" title="Télécharger" style="font-size: 0.75rem; padding: 0.4rem 0.7rem;">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <form method="post" action="<?= base_url('admin/examens/report-cards/delete/' . $report['id']) ?>" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce lot de bulletins ? Cette action est irréversible.');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-secondary" title="Supprimer" style="font-size: 0.75rem; padding: 0.4rem 0.7rem;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon"><i class="fas fa-inbox"></i></div>
                    <p><strong>Aucun bulletin généré</strong></p>
                    <p style="font-size: 0.85rem; margin-top: 0.5rem;">Remplissez le formulaire ci-dessus et générez votre premier lot de bulletins.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- INFO SIDEBAR -->
    <div style="background: linear-gradient(135deg, rgba(29, 53, 87, 0.05), rgba(82, 183, 136, 0.05)); border-left: 3px solid <?= $colors['primary'] ?>; padding: 1.2rem; border-radius: 8px; margin-top: 1.5rem;">
        <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6d7d8f; margin-bottom: 0.8rem; font-weight: 700;">
            <i class="fas fa-info-circle"></i> Informations Réglementaires
        </p>
        <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.82rem; color: #555; line-height: 1.8;">
            <li><strong>MINESEC:</strong> Secondaire (6ème→Terminale), 3 trimestres, seuil réussite 10/20</li>
            <li><strong>MINEDUB:</strong> Primaire (CP→CM2), évaluation continue</li>
            <li><strong>Loi 98/004:</strong> Loi d'orientation de l'éducation au Cameroun</li>
            <li><strong>Redoublement:</strong> Envisagé si moyenne < 8/20</li>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>
