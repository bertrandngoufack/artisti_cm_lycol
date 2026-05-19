<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-reports { padding-bottom: 2rem; }
    .economat-reports .hero-card { background: linear-gradient(135deg, #1b4965 0%, #2c699a 58%, #76c893 100%); color: #fff; border-radius: 24px; padding: 2rem; box-shadow: 0 24px 60px rgba(44, 105, 154, 0.22); margin-bottom: 1.5rem; }
    .economat-reports .hero-card .title,
    .economat-reports .hero-card .subtitle,
    .economat-reports .hero-card .tag,
    .economat-reports .hero-card .label { color: #fff; }
    .economat-reports .hero-card .select select { background: rgba(255, 255, 255, 0.16); border-color: rgba(255, 255, 255, 0.3); color: #fff; }
    .economat-reports .hero-card .select::after { border-color: #fff; }
    .economat-reports .metric-card,
    .economat-reports .panel-card,
    .economat-reports .filters-box { border-radius: 20px; border: 1px solid rgba(15, 23, 42, 0.08); box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07); }
    .economat-reports .table thead th { font-size: .82rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
    .economat-reports .chart-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
    @media (max-width: 900px) { .economat-reports .chart-grid { grid-template-columns:1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$filters = $filters ?? [];
$summary = $reportSummary ?? [];
$paymentMethods = ['CASH' => 'Especes', 'CHECK' => 'Cheque', 'BANK_TRANSFER' => 'Virement', 'MOBILE_MONEY' => 'Mobile Money'];
$queryBase = $filters;
unset($queryBase['page']);
$totalRevenue = (float) ($summary['total_revenue'] ?? 0);
$overdueAmount = (float) ($summary['overdue_amount'] ?? 0);
$coverageRate = $totalRevenue > 0 ? (($totalRevenue - $overdueAmount) / $totalRevenue) * 100 : 0;
?>
<div class="container economat-reports">
    <?php if (!empty($economat_year_fallback) && !empty($economat_fallback_message)): ?>
        <article class="message is-warning is-light">
            <div class="message-body">
                <strong>Contexte académique:</strong> <?= esc($economat_fallback_message) ?>
            </div>
        </article>
    <?php endif; ?>

    <section class="hero-card">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-light is-medium mb-3">Pilotage financier</p>
                <h1 class="title is-3 mb-3">Rapports Economat</h1>
                <p class="subtitle is-6 mb-4">Lecture consolidée des encaissements de l'annee academique, ventilation par methode et synthese des dossiers a suivre.</p>
                <div class="tags">
                    <span class="tag is-light">Annee <?= esc($selected_academic_year) ?></span>
                    <span class="tag is-light"><?= number_format((int) ($summary['payment_count'] ?? 0), 0, ',', ' ') ?> paiements</span>
                    <span class="tag is-light"><?= number_format((int) ($summary['covered_students'] ?? 0), 0, ',', ' ') ?> eleves touches</span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="/admin/economat" class="button is-light">Tableau de bord</a>
                    <a href="/admin/economat/reports/export/csv?<?= http_build_query($filters) ?>" class="button is-primary is-inverted">Exporter CSV</a>
                </div>
            </div>
        </div>
    </section>

    <div class="box filters-box mb-5">
        <form method="GET" action="/admin/economat/reports">
            <div class="columns is-multiline">
                <div class="column is-3">
                    <label class="label">Annee academique</label>
                    <div class="select is-fullwidth">
                        <select name="academic_year">
                            <?php foreach ($available_academic_years as $year): ?>
                                <option value="<?= esc($year) ?>" <?= $year === $selected_academic_year ? 'selected' : '' ?>><?= esc($year) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-3">
                    <label class="label">Eleve</label>
                    <div class="select is-fullwidth">
                        <select name="student_id">
                            <option value="">Tous les eleves</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student['id'] ?>" <?= ($filters['student_id'] ?? '') === (string) $student['id'] ? 'selected' : '' ?>><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Type de frais</label>
                    <div class="select is-fullwidth">
                        <select name="fee_type_id">
                            <option value="">Tous</option>
                            <?php foreach ($feeTypes as $feeType): ?>
                                <option value="<?= $feeType['id'] ?>" <?= ($filters['fee_type_id'] ?? '') === (string) $feeType['id'] ? 'selected' : '' ?>><?= esc($feeType['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Statut</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <option value="">Tous</option>
                            <option value="paid" <?= ($filters['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Paye</option>
                            <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>A venir</option>
                            <option value="overdue" <?= ($filters['status'] ?? '') === 'overdue' ? 'selected' : '' ?>>En retard</option>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Recherche</label>
                    <input class="input" type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Reference, eleve, frais">
                </div>
                <div class="column is-12">
                    <div class="buttons">
                        <button type="submit" class="button is-info">Actualiser</button>
                        <a href="/admin/economat/reports?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-light">Reinitialiser</a>
                        <a href="/admin/economat/reports/export/csv?<?= http_build_query($filters) ?>" class="button is-success is-light">Telecharger CSV</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="columns is-multiline mb-2">
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Recettes filtrees</p><p class="title has-text-success"><?= number_format($totalRevenue, 0, ',', ' ') ?> FCFA</p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Paiements</p><p class="title has-text-link"><?= number_format((int) ($summary['payment_count'] ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Montant moyen</p><p class="title has-text-info"><?= number_format((float) ($summary['average_payment'] ?? 0), 0, ',', ' ') ?> FCFA</p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Taux de couverture</p><p class="title has-text-warning-dark"><?= number_format($coverageRate, 1) ?>%</p></div></div>
    </div>

    <div class="chart-grid mb-5">
        <div class="box panel-card">
            <h2 class="title is-5">Encaissements par methode</h2>
            <div class="content">
                <?php if (!empty($paymentMethodStats)): ?>
                    <?php foreach ($paymentMethodStats as $row): ?>
                        <?php $share = $totalRevenue > 0 ? (((float) $row['total_amount']) / $totalRevenue) * 100 : 0; ?>
                        <div class="mb-4">
                            <div class="level mb-1">
                                <div class="level-left"><strong><?= esc($paymentMethods[$row['payment_method']] ?? ($row['payment_method'] ?? 'N/A')) ?></strong></div>
                                <div class="level-right has-text-weight-semibold"><?= number_format((float) $row['total_amount'], 0, ',', ' ') ?> FCFA</div>
                            </div>
                            <progress class="progress is-info" value="<?= $share ?>" max="100"><?= number_format($share, 1) ?>%</progress>
                            <p class="is-size-7 has-text-grey"><?= number_format((int) $row['payment_count']) ?> paiement(s)</p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="has-text-grey">Aucune donnee disponible.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="box panel-card">
            <h2 class="title is-5">Repartition par type de frais</h2>
            <div class="content">
                <?php if (!empty($feeTypeStats)): ?>
                    <?php foreach ($feeTypeStats as $row): ?>
                        <?php $share = $totalRevenue > 0 ? (((float) $row['total_amount']) / $totalRevenue) * 100 : 0; ?>
                        <div class="mb-4">
                            <div class="level mb-1">
                                <div class="level-left"><strong><?= esc($row['name'] ?? 'N/A') ?></strong></div>
                                <div class="level-right has-text-weight-semibold"><?= number_format((float) $row['total_amount'], 0, ',', ' ') ?> FCFA</div>
                            </div>
                            <progress class="progress is-success" value="<?= $share ?>" max="100"><?= number_format($share, 1) ?>%</progress>
                            <p class="is-size-7 has-text-grey"><?= number_format((int) $row['payment_count']) ?> paiement(s)</p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="has-text-grey">Aucune donnee disponible.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="columns">
        <div class="column is-7">
            <div class="box panel-card">
                <div class="level mb-4">
                    <div class="level-left"><h2 class="title is-5 mb-0">Tendance mensuelle</h2></div>
                    <div class="level-right has-text-grey is-size-7">12 periodes maximum</div>
                </div>
                <div class="table-container">
                    <table class="table is-fullwidth is-hoverable">
                        <thead><tr><th>Periode</th><th>Nombre de paiements</th><th>Montant</th></tr></thead>
                        <tbody>
                            <?php if (!empty($monthlyTrend)): ?>
                                <?php foreach ($monthlyTrend as $row): ?>
                                    <tr>
                                        <td><?= esc($row['period_label'] ?? 'N/A') ?></td>
                                        <td><?= number_format((int) ($row['payment_count'] ?? 0), 0, ',', ' ') ?></td>
                                        <td><strong><?= number_format((float) ($row['total_amount'] ?? 0), 0, ',', ' ') ?> FCFA</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="has-text-centered has-text-grey">Aucune tendance exploitable.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="column is-5">
            <div class="box panel-card">
                <h2 class="title is-5">Points de vigilance</h2>
                <div class="content">
                    <p><strong>Dossiers marques en retard :</strong> <?= number_format((int) ($summary['overdue_count'] ?? 0), 0, ',', ' ') ?></p>
                    <p><strong>Montant cumule associe :</strong> <?= number_format($overdueAmount, 0, ',', ' ') ?> FCFA</p>
                    <p><strong>Recommandation :</strong> <?= (int) ($summary['overdue_count'] ?? 0) > 0 ? 'prioriser les relances et verifier les references de paiement manquantes.' : 'maintenir le suivi regulier des encaissements et la qualite des references.' ?></p>
                    <div class="buttons mt-4">
                        <a href="/admin/economat/payments/send-reminders" class="button is-warning is-light" onclick="return confirm('Envoyer les rappels sur les dossiers identifies ?')">Envoyer rappels</a>
                        <a href="/admin/economat/reminders" class="button is-light">Voir historique</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box panel-card mt-5">
        <div class="level mb-4">
            <div class="level-left"><h2 class="title is-5 mb-0">Paiements a suivre</h2></div>
            <div class="level-right"><a href="/admin/economat/payments?<?= http_build_query($queryBase) ?>" class="button is-small is-light">Ouvrir la liste complete</a></div>
        </div>
        <div class="table-container">
            <table class="table is-fullwidth is-hoverable">
                <thead><tr><th>Reference</th><th>Eleve</th><th>Frais</th><th>Date</th><th>Montant</th><th>Methode</th></tr></thead>
                <tbody>
                    <?php if (!empty($outstandingPayments)): ?>
                        <?php foreach ($outstandingPayments as $payment): ?>
                            <tr>
                                <td><strong><?= esc($payment['reference_number'] ?? 'N/A') ?></strong></td>
                                <td><?= esc($payment['student_name'] ?? 'N/A') ?></td>
                                <td><?= esc($payment['fee_type_name'] ?? 'N/A') ?></td>
                                <td><?= !empty($payment['payment_date']) ? date('d/m/Y', strtotime($payment['payment_date'])) : 'N/A' ?></td>
                                <td><?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</td>
                                <td><?= esc($paymentMethods[$payment['payment_method']] ?? ($payment['payment_method'] ?? 'N/A')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="has-text-centered has-text-grey">Aucun dossier a surveiller pour ces filtres.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


