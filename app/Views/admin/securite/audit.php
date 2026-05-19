<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$actionClassMap = [
    'CREATE' => 'is-success',
    'READ' => 'is-info',
    'UPDATE' => 'is-warning',
    'DELETE' => 'is-danger',
    'LOGIN' => 'is-primary',
    'LOGOUT' => 'is-light',
    'EXPORT' => 'is-link',
    'IMPORT' => 'is-info',
    'ASSIGN' => 'is-link',
    'REMOVE' => 'is-warning'
];
?>
<div class="level">
    <div class="level-left">
        <div class="level-item">
            <?= $this->extend('admin/layout') ?>

            <?= $this->section('styles') ?>
            <style>
                .aud-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
                .aud-hero { background:linear-gradient(135deg,#3d1f1f 0%,#7f1d1d 58%,#b91c1c 100%); border-radius:18px; box-shadow:0 18px 44px rgba(61,31,31,.28); color:#fff; padding:1.95rem 2.15rem 1.65rem; }
                .aud-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
                .aud-hero .htitle { font-size:1.78rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
                .aud-hero .hsubtitle { font-size:.88rem; color:rgba(255,255,255,.88); margin:0; max-width:46rem; line-height:1.6; }
                .aud-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
                .aud-hdr { padding:.95rem 1.2rem; border-bottom:1px solid #eef2f5; background:#fff8f8; display:flex; justify-content:space-between; align-items:center; gap:.75rem; }
                .aud-title { font-size:.92rem; font-weight:700; color:#2f3542; display:flex; gap:.55rem; align-items:center; }
                .aud-title .b { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#7f1d1d,#b91c1c); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.78rem; }
                .flt-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.75rem; }
                @media(max-width:900px){ .flt-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
                @media(max-width:560px){ .flt-grid { grid-template-columns:1fr; } }
                .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#6d7684; }
                .input,.select select { border-radius:8px; }
                .kpi-row { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.85rem; }
                @media(max-width:840px){ .kpi-row { grid-template-columns:repeat(2,minmax(0,1fr)); } }
                @media(max-width:540px){ .kpi-row { grid-template-columns:1fr; } }
                .kpi { background:#fff; border-radius:12px; border:1px solid #eef2f5; padding:1rem; text-align:center; }
                .kpi .v { font-size:1.6rem; font-weight:800; color:#991b1b; line-height:1; }
                .kpi .l { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#8692a0; margin-top:.25rem; }
                .pro-table { width:100%; border-collapse:collapse; }
                .pro-table thead th { padding:.72rem .95rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#7b8794; border-bottom:2px solid #eef2f5; white-space:nowrap; }
                .pro-table tbody td { padding:.82rem .95rem; font-size:.87rem; border-bottom:1px solid #f2f4f7; vertical-align:middle; }
                .pro-table tbody tr:hover td { background:#fff6f6; }
            </style>
            <?= $this->endSection() ?>

            <?= $this->section('content') ?>
            <?php
            $actionClassMap = [
                'CREATE' => 'is-success',
                'READ' => 'is-info',
                'UPDATE' => 'is-warning',
                'DELETE' => 'is-danger',
                'LOGIN' => 'is-primary',
                'LOGOUT' => 'is-light',
                'EXPORT' => 'is-link',
                'IMPORT' => 'is-info',
                'ASSIGN' => 'is-link',
                'REMOVE' => 'is-warning',
            ];
            ?>
            <div class="aud-shell">
                <section class="aud-hero">
                    <div class="columns is-vcentered is-variable is-6">
                        <div class="column is-8-desktop">
                            <p class="eyebrow"><i class="fas fa-file-shield" style="margin-right:6px;"></i>Traçabilité et conformité</p>
                            <h1 class="htitle">Audit de Sécurité</h1>
                            <p class="hsubtitle">Analyse détaillée des actions sensibles, des changements de données et des opérations effectuées par les utilisateurs sur les modules critiques de la plateforme.</p>
                        </div>
                        <div class="column is-4 has-text-right-desktop">
                            <a href="<?= base_url('admin/securite') ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour module</span></a>
                        </div>
                    </div>
                </section>

                <div class="aud-card">
                    <div class="aud-hdr"><div class="aud-title"><span class="b"><i class="fas fa-filter"></i></span>Filtres d’audit</div></div>
                    <div style="padding:1rem 1.2rem;">
                        <form method="GET" action="<?= base_url('admin/securite/audit') ?>">
                            <div class="flt-grid">
                                <div class="field mb-0"><label class="label">Module</label><div class="control"><div class="select is-fullwidth"><select name="module"><option value="">Tous les modules</option><?php foreach ($modules as $key => $name): ?><option value="<?= $key ?>" <?= ($module ?? '') == $key ? 'selected' : '' ?>><?= esc($name) ?></option><?php endforeach; ?></select></div></div></div>
                                <div class="field mb-0"><label class="label">Action</label><div class="control"><div class="select is-fullwidth"><select name="action"><option value="">Toutes les actions</option><?php foreach ($actions as $key => $name): ?><option value="<?= $key ?>" <?= ($action ?? '') == $key ? 'selected' : '' ?>><?= esc($name) ?></option><?php endforeach; ?></select></div></div></div>
                                <div class="field mb-0"><label class="label">Utilisateur</label><div class="control"><div class="select is-fullwidth"><select name="user_id"><option value="">Tous les utilisateurs</option><?php foreach ($users as $user): ?><option value="<?= $user['id'] ?>" <?= ($user_id ?? '') == $user['id'] ? 'selected' : '' ?>><?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?></option><?php endforeach; ?></select></div></div></div>
                                <div class="field mb-0" style="display:flex;align-items:flex-end;"><button type="submit" class="button is-info is-fullwidth"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button></div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="kpi-row">
                    <div class="kpi"><div class="v"><?= number_format($total_logs ?? 0) ?></div><div class="l">Total logs</div></div>
                    <div class="kpi"><div class="v"><?= number_format($today_logs ?? 0) ?></div><div class="l">Aujourd’hui</div></div>
                    <div class="kpi"><div class="v"><?= number_format($week_logs ?? 0) ?></div><div class="l">Cette semaine</div></div>
                    <div class="kpi"><div class="v"><?= number_format($active_users ?? 0) ?></div><div class="l">Utilisateurs actifs</div></div>
                </div>

                <div class="aud-card">
                    <div class="aud-hdr">
                        <div class="aud-title"><span class="b"><i class="fas fa-history"></i></span>Journal d’audit</div>
                        <div class="buttons are-small mb-0">
                            <a href="<?= base_url('admin/securite/audit/export') ?>" class="button is-info is-light">Exporter</a>
                            <a href="<?= base_url('admin/securite/audit/clear-old') ?>" class="button is-warning is-light" onclick="return confirm('Supprimer les logs de plus de 30 jours ?')">Nettoyer</a>
                            <a href="<?= base_url('admin/securite/audit/clear-all') ?>" class="button is-danger is-light" onclick="return confirm('Supprimer tous les logs ? Cette action est irréversible.')">Vider</a>
                        </div>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="pro-table">
                            <thead>
                                <tr><th>Date/Heure</th><th>Utilisateur</th><th>Action</th><th>Table</th><th>Détail</th><th>IP</th><th>User Agent</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($logs)): ?>
                                    <?php foreach ($logs as $log): ?>
                                    <?php $actionClass = $actionClassMap[strtoupper($log['action'] ?? '')] ?? 'is-light'; ?>
                                    <tr>
                                        <td><?= !empty($log['created_at']) ? date('d/m/Y H:i:s', strtotime($log['created_at'])) : '—' ?></td>
                                        <td><strong><?= esc($log['username'] ?? 'Système') ?></strong></td>
                                        <td><span class="tag <?= $actionClass ?>"><?= esc($log['action'] ?? '—') ?></span></td>
                                        <td><span class="tag is-light"><?= esc($log['table_name'] ?? 'N/A') ?></span></td>
                                        <td><?= !empty($log['record_id']) ? 'Enregistrement ID ' . (int) $log['record_id'] : 'Aucun détail' ?></td>
                                        <td><?= esc($log['ip_address'] ?? 'N/A') ?></td>
                                        <td><?= esc(substr($log['user_agent'] ?? 'N/A', 0, 50)) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="has-text-centered">Aucun log trouvé</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (isset($pager) && $pager): ?><div style="padding:1rem 1.2rem;border-top:1px solid #eef2f5;"><?= $pager->links() ?></div><?php endif; ?>
                </div>
            </div>
            <?= $this->endSection() ?>
        </p>
    </header>
    <div class="card-content">
        <div class="buttons">
            <a href="<?= base_url('admin/securite/audit/export') ?>" class="button is-info">
                <span class="icon"><i class="fas fa-download"></i></span>
                <span>Exporter les Logs</span>
            </a>
            <button class="button is-warning" onclick="clearOldLogs()">
                <span class="icon"><i class="fas fa-trash"></i></span>
                <span>Nettoyer les Anciens Logs</span>
            </button>
            <button class="button is-danger" onclick="clearAllLogs()">
                <span class="icon"><i class="fas fa-trash-alt"></i></span>
                <span>Vider tous les Logs</span>
            </button>
        </div>
    </div>
</div>

<script>
function clearOldLogs() {
    if (confirm('Supprimer les logs de plus de 30 jours ?')) {
        // Logique de suppression des anciens logs
        window.location.href = '<?= base_url('admin/securite/audit/clear-old') ?>';
    }
}

function clearAllLogs() {
    if (confirm('Êtes-vous sûr de vouloir supprimer TOUS les logs ? Cette action est irréversible !')) {
        // Logique de suppression de tous les logs
        window.location.href = '<?= base_url('admin/securite/audit/clear-all') ?>';
    }
}
</script>

<?= $this->endSection() ?>






