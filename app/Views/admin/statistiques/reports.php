<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-reports { padding-bottom:2rem; }
    .stat-reports .hero-card {
        background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
        color:#fff; border-radius:24px; padding:2rem 2.2rem;
        box-shadow:0 24px 60px rgba(29,53,87,.22); margin-bottom:1.4rem;
    }
    .stat-reports .hero-card .title, .stat-reports .hero-card .subtitle { color:#fff; }
    .stat-reports .hero-eyebrow { background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.45); color:#fff; font-weight:700; }
    .stat-reports .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-reports .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-reports .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#1d3557; }
    .stat-reports .report-card-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.9rem; padding:1.2rem; }
    @media (max-width:980px) { .stat-reports .report-card-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-reports .report-card-grid { grid-template-columns:1fr; } }
    .stat-reports .rpt-card { border-radius:16px; padding:1.1rem 1rem; border:1.5px solid rgba(42,111,151,.15); background:#f4f8fc; text-align:center; display:flex; flex-direction:column; align-items:center; gap:.45rem; }
    .stat-reports .rpt-card i { font-size:1.6rem; color:#2a6f97; }
    .stat-reports .rpt-card strong { font-size:.85rem; color:#1d3557; }
    .stat-reports .rpt-card p { font-size:.72rem; color:#7b8794; margin:0; }
    .stat-reports .rpt-card a { font-size:.78rem; font-weight:700; }
    .stat-reports .label { font-size:.82rem; font-weight:700; color:#374151; }
    .stat-reports .btn-generate { background:#1d3557; border-color:#1d3557; color:#fff; font-weight:700; }
    .stat-reports .btn-generate:hover { background:#152a43; border-color:#152a43; color:#fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="stat-reports">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Rapports</p>
                <h1 class="title is-3 is-spaced">Rapports statistiques</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Generez et exportez les rapports institutionnels conformes aux exigences du MINEDUB et du MINESEC camerounais.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Tableau de bord</a>
                </div>
            </div>
        </div>
    </section>

    <!-- RAPPORTS RAPIDES -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-info"><i class="fas fa-chart-bar"></i></span>
                <span>Acces directs aux rapports</span>
            </p>
        </header>
        <div class="report-card-grid">
            <div class="rpt-card">
                <i class="fas fa-user-graduate"></i>
                <strong>Eleves</strong>
                <p>Effectifs, genre, classes</p>
                <a href="<?= base_url('admin/statistiques/students') ?>" class="button is-small is-primary is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/students') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-pen-alt"></i>
                <strong>Notes</strong>
                <p>Performances, taux reussite</p>
                <a href="<?= base_url('admin/statistiques/grades') ?>" class="button is-small is-primary is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/grades') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-wallet"></i>
                <strong>Paiements</strong>
                <p>Recettes, methodes, mensuel</p>
                <a href="<?= base_url('admin/statistiques/financial') ?>" class="button is-small is-success is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/payments') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-user-slash"></i>
                <strong>Absences</strong>
                <p>Absences, tendances</p>
                <a href="<?= base_url('admin/statistiques/absences') ?>" class="button is-small is-warning is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/absences') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <strong>Enseignants</strong>
                <p>Corps enseignant, affectations</p>
                <a href="<?= base_url('admin/statistiques/teachers') ?>" class="button is-small is-info is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/teachers') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-book-open"></i>
                <strong>Academique</strong>
                <p>Classes, matieres, examens</p>
                <a href="<?= base_url('admin/statistiques/academic') ?>" class="button is-small is-info is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/academic') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-calendar-check"></i>
                <strong>Presence</strong>
                <p>Suivi de la presence</p>
                <a href="<?= base_url('admin/statistiques/attendance') ?>" class="button is-small is-warning is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/attendance') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
            <div class="rpt-card">
                <i class="fas fa-chart-bar"></i>
                <strong>Financier</strong>
                <p>Recettes, mensuels, methodes</p>
                <a href="<?= base_url('admin/statistiques/financial') ?>" class="button is-small is-success is-light mt-2 is-fullwidth">Consulter</a>
                <a href="<?= base_url('admin/statistiques/export/financial') ?>" class="button is-small is-light is-fullwidth">Export CSV</a>
            </div>
        </div>
    </div>

    <!-- RAPPORT PERSONNALISE -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-link"><i class="fas fa-cogs"></i></span>
                <span>Generer un rapport personnalise</span>
            </p>
        </header>
        <div class="card-content">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="notification is-danger is-light mb-3">
                    <button class="delete" onclick="this.parentElement.remove()"></button>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="<?= base_url('admin/statistiques/generate-custom-report') ?>">
                <?= csrf_field() ?>
                <div class="columns is-variable is-4">
                    <div class="column is-3">
                        <div class="field">
                            <label class="label">Type de rapport</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="report_type" required>
                                        <option value="">-- Selectionner --</option>
                                        <option value="students">Eleves</option>
                                        <option value="grades">Notes</option>
                                        <option value="payments">Paiements</option>
                                        <option value="absences">Absences</option>
                                        <option value="teachers">Enseignants</option>
                                        <option value="academic">Academique</option>
                                        <option value="financial">Financier</option>
                                        <option value="attendance">Presence</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-3">
                        <div class="field">
                            <label class="label">Format d'export</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="export_format" required>
                                        <option value="csv">CSV</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-3">
                        <div class="field">
                            <label class="label">Periode</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="period">
                                        <option value="current_month">Mois en cours</option>
                                        <option value="current_year">Annee en cours</option>
                                        <option value="last_month">Mois precedent</option>
                                        <option value="last_year">Annee precedente</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-3">
                        <div class="field">
                            <label class="label">&nbsp;</label>
                            <div class="control">
                                <button type="submit" class="button btn-generate is-fullwidth">
                                    <span class="icon"><i class="fas fa-file-export"></i></span>
                                    <span>Generer</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- HISTORIQUE -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-grey"><i class="fas fa-history"></i></span>
                <span>Historique des rapports generes</span>
            </p>
        </header>
        <div class="card-content">
            <p class="has-text-grey has-text-centered" style="padding:1rem 0;">Aucun rapport genere recemment via ce module.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
