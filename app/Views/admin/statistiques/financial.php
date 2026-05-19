<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-fin { padding-bottom:2rem; }
    .stat-fin .hero-card { background:linear-gradient(135deg,#235347 0%,#2d6a4f 55%,#74c69d 100%); color:#fff; border-radius:24px; padding:2rem 2.2rem; box-shadow:0 24px 60px rgba(35,83,71,.22); margin-bottom:1.4rem; }
    .stat-fin .hero-card .title, .stat-fin .hero-card .subtitle { color:#fff; }
    .stat-fin .hero-eyebrow { background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.45); color:#fff; font-weight:700; }
    .stat-fin .kpi-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.9rem; margin-bottom:1.4rem; }
    @media (max-width:980px) { .stat-fin .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-fin .kpi-grid { grid-template-columns:1fr; } }
    .stat-fin .kpi-card { background:#fff; border:1px solid rgba(15,23,42,.08); border-radius:20px; padding:1.2rem 1rem; text-align:center; box-shadow:0 8px 24px rgba(35,83,71,.07); position:relative; overflow:hidden; }
    .stat-fin .kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#2d6a4f,#74c69d); }
    .stat-fin .kpi-card .kv { font-size:1.5rem; font-weight:800; color:#235347; }
    .stat-fin .kpi-card .kl { margin-top:.25rem; font-size:.71rem; letter-spacing:.07em; text-transform:uppercase; color:#7b8794; }
    .stat-fin .kpi-card .ki { font-size:1.2rem; margin-bottom:.3rem; color:#2d6a4f; }
    .stat-fin .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-fin .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-fin .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#235347; }
    .stat-fin .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-fin .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-fin .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-fin .clean-table tr:last-child td { border-bottom:none; }
    .stat-fin .method-bar { height:10px; border-radius:999px; background:linear-gradient(90deg,#2d6a4f,#74c69d); display:inline-block; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
$totalRevenue   = (float) ($stats['totalRevenue'] ?? 0);
$monthlyRevenue = (float) ($stats['monthlyRevenue'] ?? 0);
$payMethods     = $stats['paymentMethods'] ?? [];
$totalPayCount  = array_sum(array_column($payMethods, 'count'));
?>
<div class="stat-fin">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Financier</p>
                <h1 class="title is-3 is-spaced">Statistiques financieres</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Recettes cumulees, methodes de paiement et tendances mensuelles de l'economat scolaire.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/economat/payments') ?>" class="button is-light">Economat</a>
                    <a href="<?= base_url('admin/statistiques/export/payments') ?>" class="button is-light"><span class="icon"><i class="fas fa-download"></i></span><span>Export</span></a>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-wallet"></i></div>
            <div class="kv"><?= number_format($totalRevenue, 0, ',', ' ') ?></div>
            <div class="kl">FCFA encaisses total</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-calendar-alt"></i></div>
            <div class="kv"><?= number_format($monthlyRevenue, 0, ',', ' ') ?></div>
            <div class="kl">FCFA ce mois</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-receipt"></i></div>
            <div class="kv"><?= number_format($totalPayCount) ?></div>
            <div class="kl">Transactions</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chart-line"></i></div>
            <div class="kv"><?= $totalPayCount > 0 ? number_format($totalRevenue / $totalPayCount, 0, ',', ' ') : '0' ?></div>
            <div class="kl">Moyenne / paiement FCFA</div>
        </article>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-pie"></i></span>
                        <span>Repartition par methode de paiement</span>
                    </p>
                </header>
                <div style="padding:1.2rem;display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;align-items:center;">
                    <div style="max-height:220px;"><canvas id="payMethodChart"></canvas></div>
                    <div style="display:flex;flex-direction:column;gap:.65rem;">
                        <?php
                        $colors = ['#2d6a4f', '#52b788', '#74c69d', '#95d5b2'];
                        $methodLabels = ['CASH' => 'Especes', 'BANK_TRANSFER' => 'Virement', 'MOBILE_MONEY' => 'Mobile Money', 'CHECK' => 'Cheque'];
                        foreach ($payMethods as $i => $pm):
                            $m = $pm['payment_method'] ?? $pm['method'] ?? 'N/A';
                            $cnt = (int) ($pm['count'] ?? $pm['nb'] ?? 0);
                            $tot = (float) ($pm['total'] ?? $pm['amount'] ?? 0);
                            $pct = $totalPayCount > 0 ? round($cnt / $totalPayCount * 100, 1) : 0;
                            $color = $colors[$i % count($colors)];
                        ?>
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:.2rem;">
                                <span><?= esc($methodLabels[$m] ?? $m) ?></span>
                                <strong><?= $pct ?>%</strong>
                            </div>
                            <div style="background:#edf2f7;border-radius:999px;height:7px;">
                                <div class="method-bar" style="width:<?= min($pct, 100) ?>%;background:<?= $color ?>;"></div>
                            </div>
                            <div style="font-size:.72rem;color:#7b8794;"><?= number_format($tot, 0, ',', ' ') ?> FCFA</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-bolt"></i></span>
                        <span>Liens croisés</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/economat/payments') ?>" class="button is-small is-light is-fullwidth">Gestion Paiements</a>
                        <a href="<?= base_url('admin/economat/reports') ?>" class="button is-small is-light is-fullwidth">Rapports Economat</a>
                        <a href="<?= base_url('admin/statistiques/reports') ?>" class="button is-small is-light is-fullwidth">Tous les rapports</a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">Tableau de bord</a>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-info-circle"></i></span>
                        <span>Contexte FCFA</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.82rem;color:#6b7280;line-height:1.7;">
                    <ul style="margin:0;padding-left:1rem;">
                        <li>Monnaie: Franc CFA CEMAC (XAF)</li>
                        <li>Echeances: cf calendrier MINEDUB</li>
                        <li>Reçus obligatoires par le MINFI</li>
                        <li>Comptabilite selon SYSCOHADA</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const pmData = <?= json_encode(array_values($payMethods), JSON_UNESCAPED_UNICODE) ?>;
const pmLabels = {'CASH':'Especes','BANK_TRANSFER':'Virement','MOBILE_MONEY':'Mobile Money','CHECK':'Cheque'};
new Chart(document.getElementById('payMethodChart'), {
    type:'doughnut',
    data:{
        labels: pmData.map(m => pmLabels[m.payment_method || m.method] || m.payment_method || m.method),
        datasets:[{ data: pmData.map(m => Number(m.count || m.nb || 0)), backgroundColor:['#2d6a4f','#52b788','#74c69d','#95d5b2'], borderWidth:0 }]
    },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom' } } }
});
</script>
<?= $this->endSection() ?>
