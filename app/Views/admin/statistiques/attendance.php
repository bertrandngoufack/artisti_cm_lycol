<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-att { padding-bottom:2rem; }
    .stat-att .hero-card { background:linear-gradient(135deg,#7c3aed 0%,#4f46e5 55%,#2a6f97 100%); color:#fff; border-radius:24px; padding:2rem 2.2rem; box-shadow:0 24px 60px rgba(79,70,229,.22); margin-bottom:1.4rem; }
    .stat-att .hero-card .title, .stat-att .hero-card .subtitle { color:#fff; }
    .stat-att .hero-eyebrow { background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.45); color:#fff; font-weight:700; }
    .stat-att .kpi-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.9rem; margin-bottom:1.4rem; }
    @media (max-width:700px) { .stat-att .kpi-grid { grid-template-columns:1fr; } }
    .stat-att .kpi-card { background:#fff; border:1px solid rgba(15,23,42,.08); border-radius:20px; padding:1.2rem 1rem; text-align:center; box-shadow:0 8px 24px rgba(79,70,229,.07); position:relative; overflow:hidden; }
    .stat-att .kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#7c3aed,#2a6f97); }
    .stat-att .kpi-card .kv { font-size:1.7rem; font-weight:800; color:#4f46e5; }
    .stat-att .kpi-card .kl { margin-top:.25rem; font-size:.71rem; letter-spacing:.07em; text-transform:uppercase; color:#7b8794; }
    .stat-att .kpi-card .ki { font-size:1.2rem; margin-bottom:.3rem; color:#7c3aed; }
    .stat-att .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-att .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-att .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#4f46e5; }
    .stat-att .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-att .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-att .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-att .clean-table tr:last-child td { border-bottom:none; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$attStats = $stats ?? [];
$totalAbs = (int) ($attStats['total_absences'] ?? $attStats['total'] ?? $attStats['totalAbsences'] ?? 0);
$presentPct = (float) ($attStats['presence_rate'] ?? $attStats['presentRate'] ?? 0);
$absentPct = $presentPct > 0 ? 100 - $presentPct : 0;
$monthlyTrend = $attStats['monthly_trend'] ?? $attStats['monthlyTrend'] ?? [];
?>
<div class="stat-att">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Presence</p>
                <h1 class="title is-3 is-spaced">Statistiques de presence</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Suivi de l'assiduité des eleves, outil de veille obligatoire selon la reglementation scolaire camerounaise.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/statistiques/absences') ?>" class="button is-light">Absences</a>
                    <a href="<?= base_url('admin/statistiques/export/attendance') ?>" class="button is-light"><span class="icon"><i class="fas fa-download"></i></span><span>Export</span></a>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-user-slash"></i></div>
            <div class="kv"><?= number_format($totalAbs) ?></div>
            <div class="kl">Absences enregistrees</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-user-check"></i></div>
            <div class="kv"><?= $presentPct > 0 ? number_format($presentPct, 1) . '%' : 'N/A' ?></div>
            <div class="kl">Taux de presence</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-calendar-times"></i></div>
            <div class="kv"><?= $absentPct > 0 ? number_format($absentPct, 1) . '%' : 'N/A' ?></div>
            <div class="kl">Taux d'absenteisme</div>
        </article>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-chart-line"></i></span>
                        <span>Tendance mensuelle des absences</span>
                    </p>
                </header>
                <div style="padding:1.2rem;min-height:200px;">
                    <?php if (!empty($monthlyTrend)): ?>
                        <canvas id="attendanceTrendChart" style="max-height:200px;"></canvas>
                    <?php else: ?>
                        <p class="has-text-grey has-text-centered" style="padding:2rem 0;">Aucune donnee de tendance mensuelle disponible.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-list"></i></span>
                        <span>Donnees mensuelles</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Periode</th><th>Absences</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($monthlyTrend)): ?>
                                <?php foreach ($monthlyTrend as $mt): ?>
                                <tr>
                                    <td><?= esc($mt['month'] ?? $mt['period'] ?? $mt['label'] ?? 'N/A') ?></td>
                                    <td><strong><?= number_format((int) ($mt['count'] ?? $mt['total'] ?? 0)) ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="has-text-centered has-text-grey" style="padding:1.5rem;">Aucune donnee disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-danger"><i class="fas fa-exclamation-triangle"></i></span>
                        <span>Seuils reglementaires</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.82rem;color:#6b7280;line-height:1.7;">
                    <ul style="margin:0;padding-left:1rem;">
                        <li>Seuil d'alerte: &ge; 3 absences injustifiees/trimestre</li>
                        <li>Exclusion possible apres 10 absences injustifiees</li>
                        <li>Obligation de presence: Arrete N°38/B1/1464/MINEDUB</li>
                        <li>Signalement obligatoire aux parents sous 24h</li>
                    </ul>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-bolt"></i></span>
                        <span>Actions rapides</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/statistiques/absences') ?>" class="button is-small is-light is-fullwidth">Gestion absences</a>
                        <a href="<?= base_url('admin/scolarite') ?>" class="button is-small is-light is-fullwidth">Scolarite</a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">Tableau de bord</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($monthlyTrend)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const attTrend = <?= json_encode(array_values($monthlyTrend), JSON_UNESCAPED_UNICODE) ?>;
new Chart(document.getElementById('attendanceTrendChart'), {
    type:'bar',
    data:{
        labels: attTrend.map(r => r.month || r.period || r.label || ''),
        datasets:[{ label:'Absences', data: attTrend.map(r => Number(r.count || r.total || 0)), backgroundColor:'#7c3aed', borderRadius:6 }]
    },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false } } }
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
