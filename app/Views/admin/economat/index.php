<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-dashboard {
        padding-bottom: 2rem;
    }

    .economat-dashboard .economat-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 28px;
        padding: 2.25rem;
        color: #fff;
        box-shadow: 0 28px 70px rgba(82, 67, 170, 0.24);
        margin-bottom: 1.75rem;
    }

    .economat-dashboard .economat-hero .title,
    .economat-dashboard .economat-hero .subtitle,
    .economat-dashboard .economat-hero .label,
    .economat-dashboard .economat-hero .button,
    .economat-dashboard .economat-hero strong {
        color: #fff;
    }

    .economat-dashboard .economat-hero .title {
        line-height: 1.25;
        margin-bottom: 0.85rem;
        text-wrap: balance;
    }

    .economat-dashboard .economat-hero .subtitle {
        line-height: 1.6;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.96);
        max-width: 50rem;
    }

    .economat-dashboard .economat-hero .columns {
        align-items: flex-start;
    }

    .economat-dashboard .hero-eyebrow {
        background: rgba(14, 24, 38, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-dashboard .year-chip {
        border: 1px solid rgba(255, 255, 255, 0.36);
        background: rgba(11, 20, 32, 0.28);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-dashboard .year-chip.is-selected {
        background: #ffffff;
        border-color: #ffffff;
        color: #2f2461;
    }

    .economat-dashboard .economat-hero .select select {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.28);
        color: #fff;
    }

    .economat-dashboard .economat-hero .select::after {
        border-color: #fff;
    }

    .economat-dashboard .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        justify-content: flex-end;
    }

    .economat-dashboard .hero-meta .tag {
        background: rgba(14, 24, 38, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-weight: 600;
    }

    .economat-dashboard .panel-card,
    .economat-dashboard .stat-card,
    .economat-dashboard .action-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
        height: 100%;
    }

    .economat-dashboard .action-card {
        display: block;
        color: inherit;
    }

    .economat-dashboard .action-card:hover {
        transform: translateY(-2px);
    }

    @media screen and (max-width: 1023px) {
        .economat-dashboard .hero-meta {
            justify-content: flex-start;
            margin-top: 1rem;
        }

        .economat-dashboard .economat-hero {
            padding: 1.5rem;
        }

        .economat-dashboard .economat-hero .title {
            font-size: 1.7rem;
        }

        .economat-dashboard .economat-hero .subtitle {
            font-size: 0.98rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container economat-dashboard">
    <?php if (!empty($economat_year_fallback) && !empty($economat_fallback_message)): ?>
        <article class="message is-warning is-light">
            <div class="message-body">
                <strong>Contexte académique:</strong> <?= esc($economat_fallback_message) ?>
            </div>
        </article>
    <?php endif; ?>

    <section class="economat-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Administration financière</p>
                <h1 class="title is-3 mb-3">Tableau de Bord Économat</h1>
                <p class="subtitle is-6 mb-4">Suivi des encaissements, retards et relances en cohérence avec l'année académique active et l'historique conservé.</p>
                <div class="tags">
                    <?php foreach ($available_academic_years as $year): ?>
                        <a class="tag year-chip <?= $year === $selected_academic_year ? 'is-selected' : '' ?>" href="/admin/economat?academic_year=<?= urlencode($year) ?>">
                            <?= esc($year) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="column is-4">
                <div class="field mb-4">
                    <label class="label mb-2">Annee academique</label>
                    <div class="control">
                        <div class="select is-fullwidth">
                            <select onchange="window.location.href='/admin/economat?academic_year=' + encodeURIComponent(this.value)">
                                <?php foreach ($available_academic_years as $year): ?>
                                    <option value="<?= esc($year) ?>" <?= $year === $selected_academic_year ? 'selected' : '' ?>><?= esc($year) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="hero-meta">
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <span><?= esc($selected_academic_year) ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-layer-group"></i></span>
                        <span><?= count($available_academic_years ?? []) ?> annees dynamiques</span>
                    </span>
                    <span class="tag is-medium">
                        <span><?= date('d/m/Y', strtotime($selected_academic_year_dates['start_date'] ?? $academic_year_start)) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end_date'] ?? $academic_year_end)) ?></span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="columns is-multiline mb-2">
        <div class="column is-3"><div class="box stat-card"><p class="heading">Recettes cumulées</p><p class="title is-4 has-text-success"><?= number_format((float) ($total_revenue ?? 0), 0, ',', ' ') ?> FCFA</p></div></div>
        <div class="column is-3"><div class="box stat-card"><p class="heading">Paiements reçus</p><p class="title is-4 has-text-link"><?= number_format((int) ($paid_payments ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box stat-card"><p class="heading">Échéances à venir</p><p class="title is-4 has-text-warning-dark"><?= number_format((int) ($pending_payments ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box stat-card"><p class="heading">Dossiers en retard</p><p class="title is-4 has-text-danger"><?= number_format((int) ($overdue_payments ?? 0), 0, ',', ' ') ?></p></div></div>
    </div>

    <div class="columns mb-2">
        <div class="column is-4">
            <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="box action-card">
                <p class="heading">Opérations</p>
                <h3 class="title is-5">Paiements</h3>
                <p>Consulter, filtrer, modifier et contrôler les encaissements.</p>
            </a>
        </div>
        <div class="column is-4">
            <a href="/admin/economat/reminders" class="box action-card">
                <p class="heading">Relances</p>
                <h3 class="title is-5">Historique des rappels</h3>
                <p>Suivre les relances envoyées par SMS, email et WhatsApp.</p>
            </a>
        </div>
        <div class="column is-4">
            <a href="/admin/economat/reports?academic_year=<?= urlencode($selected_academic_year) ?>" class="box action-card">
                <p class="heading">Décisionnel</p>
                <h3 class="title is-5">Rapports Economat</h3>
                <p>Exporter la situation financière et préparer les revues de gestion.</p>
            </a>
        </div>
    </div>

    <div class="columns">
        <div class="column is-8">
            <div class="box panel-card">
                <div class="level mb-4">
                    <div class="level-left"><h2 class="title is-5 mb-0">Derniers paiements</h2></div>
                    <div class="level-right"><a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-small is-light">Voir tout</a></div>
                </div>
                <div class="table-container">
                    <table class="table is-fullwidth is-hoverable">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Frais</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Méthode</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_payments)): ?>
                                <?php foreach ($recent_payments as $payment): ?>
                                    <tr>
                                        <td><?= esc($payment['student_name'] ?? 'N/A') ?></td>
                                        <td><?= esc($payment['fee_type_name'] ?? 'N/A') ?></td>
                                        <td><strong><?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</strong></td>
                                        <td><?= !empty($payment['payment_date']) ? date('d/m/Y', strtotime($payment['payment_date'])) : 'N/A' ?></td>
                                        <td><?= esc($payment['payment_method'] ?? 'N/A') ?></td>
                                        <td><a href="/admin/economat/payments/<?= $payment['id'] ?>" class="button is-small is-info is-light">Voir</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="has-text-centered has-text-grey">Aucun paiement récent pour cette année académique.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="column is-4">
            <div class="box panel-card mb-4">
                <h2 class="title is-5">Lecture rapide</h2>
                <div class="content">
                    <p><strong>Cycle académique :</strong> <?= esc($selected_academic_year) ?></p>
                    <p><strong>Période :</strong> <?= date('d/m/Y', strtotime($selected_academic_year_dates['start_date'] ?? $academic_year_start)) ?> au <?= date('d/m/Y', strtotime($selected_academic_year_dates['end_date'] ?? $academic_year_end)) ?></p>
                    <p><strong>Priorité du moment :</strong> <?= (int) ($overdue_payments ?? 0) > 0 ? 'relancer les impayés' : 'maintenir la régularité des encaissements' ?></p>
                </div>
            </div>
            <div class="box panel-card">
                <h2 class="title is-5">Actions immédiates</h2>
                <div class="buttons">
                    <a href="/admin/economat/payments/create?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-primary is-fullwidth">Nouveau paiement</a>
                    <a href="/admin/economat/payments/send-reminders" class="button is-warning is-light is-fullwidth" onclick="return confirm('Envoyer les rappels de paiement en retard ?')">Envoyer les rappels</a>
                    <a href="/admin/economat/fees" class="button is-info is-light is-fullwidth">Types de frais</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>