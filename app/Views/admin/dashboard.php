<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .dashboard-shell {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        margin-top: 0.5rem;
        margin-bottom: 2rem;
    }

    .dashboard-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border-radius: 16px;
        padding: 2rem 1.5rem;
        box-shadow: 0 16px 32px rgba(102, 126, 234, 0.28);
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .dashboard-hero .title,
    .dashboard-hero .subtitle,
    .dashboard-hero .tag {
        color: inherit;
    }

    .dashboard-hero .title {
        line-height: 1.3;
        margin-bottom: 1rem !important;
    }

    .dashboard-hero .subtitle {
        opacity: 0.94;
        max-width: 46rem;
        line-height: 1.5;
        margin-top: 0.75rem;
    }

    .dashboard-hero .buttons {
        margin-top: 1.5rem;
    }

    .dashboard-hero .button {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        transition: all 0.2s ease;
    }

    .dashboard-hero .button:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
    }

    .dashboard-hero .button.is-warning {
        background: #ffb365;
        color: #363636;
    }

    .dashboard-hero .button.is-warning:hover {
        background: #ffa500;
    }

    .dashboard-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        justify-content: flex-end;
    }

    .dashboard-meta .tag {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
        min-height: 2.2rem;
    }

    .dashboard-card,
    .dashboard-panel,
    .dashboard-status,
    .action-tile {
        border-radius: 14px;
        min-height: 100%;
        display: flex;
        flex-direction: column;
    }

    .dashboard-card {
        border: 1px solid rgba(102, 126, 234, 0.14);
        box-shadow: 0 12px 24px rgba(16, 24, 40, 0.08);
        background: linear-gradient(180deg, #ffffff 0%, #f9f9ff 100%);
        overflow: hidden;
        height: 100%;
    }

    .dashboard-card .card-content {
        padding: 1rem 1.1rem;
        flex: 1;
    }

    .dashboard-card .card-footer {
        border-top: 1px solid rgba(102, 126, 234, 0.14);
        background: rgba(102, 126, 234, 0.03);
        margin-top: auto;
    }

    .dashboard-card .card-footer-item {
        font-weight: 600;
    }

    .dashboard-kicker {
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
    }

    .dashboard-value {
        font-size: 1.7rem;
        font-weight: 800;
        color: #2f2f4f;
        line-height: 1.1;
        margin-top: 0.35rem;
    }

    .dashboard-note {
        font-size: 0.84rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .dashboard-panel {
        border: 1px solid rgba(102, 126, 234, 0.14);
        box-shadow: 0 10px 22px rgba(16, 24, 40, 0.07);
    }

    .dashboard-panel .card-header {
        box-shadow: none;
        border-bottom: 1px solid rgba(102, 126, 234, 0.14);
    }

    .dashboard-panel .card-header-title {
        font-size: 0.98rem;
    }

    .dashboard-panel .card-content {
        padding: 1rem 1.1rem;
    }

    .compact-table th {
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.72rem;
        color: #4b5563;
    }

    .compact-table td {
        vertical-align: middle;
    }

    .action-tile {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        border: 1px solid rgba(102, 126, 234, 0.15);
        background: #fff;
        padding: 0.95rem 1rem;
        color: #20233a;
        transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
    }

    .action-tile:hover {
        transform: translateY(-2px);
        border-color: rgba(118, 75, 162, 0.35);
        box-shadow: 0 12px 18px rgba(16, 24, 40, 0.08);
        color: #2b2b52;
    }

    .action-icon {
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(118, 75, 162, 0.12);
        color: #764ba2;
        flex-shrink: 0;
    }

    .action-title {
        display: block;
        font-weight: 700;
        line-height: 1.2;
    }

    .action-help {
        display: block;
        margin-top: 0.15rem;
        font-size: 0.83rem;
        color: #6b7280;
    }

    .dashboard-status {
        border: 1px solid rgba(102, 126, 234, 0.14);
        box-shadow: 0 8px 16px rgba(16, 24, 40, 0.05);
        padding: 0.95rem 1rem;
        background: linear-gradient(180deg, #ffffff 0%, #fafaff 100%);
    }

    .status-label {
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 0.7rem;
        font-weight: 700;
        color: #6b7280;
    }

    .status-value {
        margin-top: 0.35rem;
        font-size: 1rem;
        font-weight: 700;
        color: #2f2f4f;
    }

    .status-help {
        margin-top: 0.2rem;
        font-size: 0.82rem;
        color: #6b7280;
    }

    .compliance-strip {
        border: 1px solid rgba(102, 126, 234, 0.15);
        border-radius: 14px;
        background: linear-gradient(180deg, #ffffff 0%, #f8f8ff 100%);
        padding: 1rem;
        box-shadow: 0 10px 20px rgba(16, 24, 40, 0.06);
    }

    .compliance-item {
        border-left: 3px solid #667eea;
        padding-left: 0.8rem;
    }

    .compliance-title {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        font-weight: 700;
    }

    .compliance-value {
        margin-top: 0.2rem;
        font-size: 0.98rem;
        color: #2f2f4f;
        font-weight: 700;
    }

    .compliance-help {
        margin-top: 0.2rem;
        font-size: 0.83rem;
        color: #6b7280;
    }

    @media screen and (max-width: 1023px) {
        .dashboard-meta {
            justify-content: flex-start;
            margin-top: 0.8rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-shell">
    <section class="dashboard-hero">
        <div class="columns is-vcentered is-variable is-4">
            <div class="column is-8-desktop">
                <p class="is-size-7 has-text-weight-semibold is-uppercase mb-3">Pilotage administratif centralise</p>
                <h1 class="title is-3 mb-4">Tableau de bord</h1>
                <p class="subtitle is-6 mb-0">
                    Suivi en temps reel des effectifs, de la tresorerie, des evaluations et des operations critiques pour un pilotage scolaire robuste et lisible.
                </p>
            </div>
            <div class="column is-4-desktop">
                <div class="dashboard-meta">
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <span><?= esc($current_academic_year ?? '') ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-clock"></i></span>
                        <span><?= date('d/m/Y H:i') ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-layer-group"></i></span>
                        <span><?= count($available_academic_years ?? []) ?> annees</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="buttons mt-4 mb-0">
            <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-light is-small">
                <span class="icon"><i class="fas fa-users"></i></span>
                <span>Voir eleves</span>
            </a>
            <a href="<?= base_url('admin/examens/grades') ?>" class="button is-warning is-small">
                <span class="icon"><i class="fas fa-file-alt"></i></span>
                <span>Voir notes</span>
            </a>
        </div>
    </section>

    <div class="columns is-multiline">
        <div class="column is-3-desktop is-6-tablet">
            <div class="card dashboard-card">
                <div class="card-content">
                    <p class="dashboard-kicker">Scolarite</p>
                    <p class="dashboard-value"><?= number_format($total_students ?? 0) ?></p>
                    <p class="dashboard-note">Eleves actifs enregistres.</p>
                </div>
                <footer class="card-footer">
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="card-footer-item">Detail</a>
                </footer>
            </div>
        </div>

        <div class="column is-3-desktop is-6-tablet">
            <div class="card dashboard-card">
                <div class="card-content">
                    <p class="dashboard-kicker">Etudes</p>
                    <p class="dashboard-value"><?= number_format($total_classes ?? 0) ?></p>
                    <p class="dashboard-note">Classes actives structurees.</p>
                </div>
                <footer class="card-footer">
                    <a href="<?= base_url('admin/etudes/classes') ?>" class="card-footer-item">Detail</a>
                </footer>
            </div>
        </div>

        <div class="column is-3-desktop is-6-tablet">
            <div class="card dashboard-card">
                <div class="card-content">
                    <p class="dashboard-kicker">Curriculum</p>
                    <p class="dashboard-value"><?= number_format($total_subjects ?? 0) ?></p>
                    <p class="dashboard-note">Matieres actives disponibles.</p>
                </div>
                <footer class="card-footer">
                    <a href="<?= base_url('admin/etudes/subjects') ?>" class="card-footer-item">Detail</a>
                </footer>
            </div>
        </div>

        <div class="column is-3-desktop is-6-tablet">
            <div class="card dashboard-card">
                <div class="card-content">
                    <p class="dashboard-kicker">Evaluations</p>
                    <p class="dashboard-value"><?= number_format($total_exams ?? 0) ?></p>
                    <p class="dashboard-note">Examens termines traces.</p>
                </div>
                <footer class="card-footer">
                    <a href="<?= base_url('admin/examens/grades') ?>" class="card-footer-item">Detail</a>
                </footer>
            </div>
        </div>
    </div>

    <div class="columns is-multiline">
        <div class="column is-6-desktop">
            <div class="card dashboard-panel">
                <header class="card-header">
                    <p class="card-header-title">Eleves recemment inscrits</p>
                </header>
                <div class="card-content">
                    <?php if (empty($recent_students)): ?>
                        <p class="has-text-grey">Aucun eleve recent.</p>
                    <?php else: ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-striped compact-table">
                                <thead>
                                    <tr>
                                        <th>Eleve</th>
                                        <th>Matricule</th>
                                        <th>Inscription</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_students as $student): ?>
                                        <tr>
                                            <td><?= esc(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) ?></td>
                                            <td><span class="tag is-info is-light"><?= esc($student['matricule'] ?? 'N/A') ?></span></td>
                                            <td><?= !empty($student['created_at']) ? date('d/m/Y', strtotime($student['created_at'])) : 'N/A' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="column is-6-desktop">
            <div class="card dashboard-panel">
                <header class="card-header">
                    <p class="card-header-title">Paiements recents</p>
                </header>
                <div class="card-content">
                    <?php if (empty($recent_payments)): ?>
                        <p class="has-text-grey">Aucun paiement recent.</p>
                    <?php else: ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-striped compact-table">
                                <thead>
                                    <tr>
                                        <th>Reference</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_payments as $payment): ?>
                                        <tr>
                                            <td><?= esc($payment['payment_number'] ?? (string) ($payment['id'] ?? 'N/A')) ?></td>
                                            <td><span class="tag is-success is-light"><?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</span></td>
                                            <td><?= !empty($payment['created_at']) ? date('d/m/Y', strtotime($payment['created_at'])) : 'N/A' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-panel">
        <header class="card-header">
            <p class="card-header-title">Actions rapides</p>
        </header>
        <div class="card-content">
            <div class="columns is-multiline">
                <div class="column is-3-desktop is-6-tablet">
                    <a href="<?= base_url('admin/scolarite/students/create') ?>" class="action-tile">
                        <span class="action-icon"><i class="fas fa-user-plus"></i></span>
                        <span>
                            <span class="action-title">Ajouter un eleve</span>
                            <span class="action-help">Creation d une fiche eleve.</span>
                        </span>
                    </a>
                </div>
                <div class="column is-3-desktop is-6-tablet">
                    <a href="<?= base_url('admin/examens/exams/create') ?>" class="action-tile">
                        <span class="action-icon"><i class="fas fa-file-signature"></i></span>
                        <span>
                            <span class="action-title">Creer un examen</span>
                            <span class="action-help">Preparation d une evaluation.</span>
                        </span>
                    </a>
                </div>
                <div class="column is-3-desktop is-6-tablet">
                    <a href="<?= base_url('admin/messagerie/messages/create') ?>" class="action-tile">
                        <span class="action-icon"><i class="fas fa-envelope"></i></span>
                        <span>
                            <span class="action-title">Envoyer un message</span>
                            <span class="action-help">Communication interne rapide.</span>
                        </span>
                    </a>
                </div>
                <div class="column is-3-desktop is-6-tablet">
                    <a href="<?= base_url('admin/statistiques/reports') ?>" class="action-tile">
                        <span class="action-icon"><i class="fas fa-chart-bar"></i></span>
                        <span>
                            <span class="action-title">Produire un rapport</span>
                            <span class="action-help">Suivi analytique global.</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="columns is-multiline">
        <div class="column is-3-desktop is-6-tablet">
            <div class="dashboard-status">
                <p class="status-label">Assignations</p>
                <p class="status-value"><?= number_format($total_assignments ?? 0) ?></p>
                <p class="status-help">Enseignant-classe-matiere actives.</p>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="dashboard-status">
                <p class="status-label">Cycles</p>
                <p class="status-value"><?= number_format($total_cycles ?? 0) ?></p>
                <p class="status-help">Cycles pedagogiques configures.</p>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="dashboard-status">
                <p class="status-label">Messagerie</p>
                <p class="status-value"><?= number_format($message_stats['pending'] ?? 0) ?> en attente</p>
                <p class="status-help"><?= number_format($message_stats['total'] ?? 0) ?> messages au total.</p>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="dashboard-status">
                <p class="status-label">Absences recentes</p>
                <p class="status-value"><?= number_format(count($recent_absences ?? [])) ?></p>
                <p class="status-help">Dernieres absences enregistrees.</p>
            </div>
        </div>
    </div>

    <div class="compliance-strip">
        <div class="columns is-multiline">
            <div class="column is-4-desktop">
                <div class="compliance-item">
                    <p class="compliance-title">Pilotage academique</p>
                    <p class="compliance-value">Cycles, classes et evaluations alignes</p>
                    <p class="compliance-help">Structure adaptee au suivi scolaire camerounais (annee, cycles, notes, absences).</p>
                </div>
            </div>
            <div class="column is-4-desktop">
                <div class="compliance-item">
                    <p class="compliance-title">Protection des donnees</p>
                    <p class="compliance-value">Acces controles et traces</p>
                    <p class="compliance-help">Sessions securisees, controle d acces par roles et journalisation des operations critiques.</p>
                </div>
            </div>
            <div class="column is-4-desktop">
                <div class="compliance-item">
                    <p class="compliance-title">Qualite administrative</p>
                    <p class="compliance-value">Vision unifiee du pilotage</p>
                    <p class="compliance-help">Indicateurs consolidant pedagogie, scolarite, finances et communication institutionnelle.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
