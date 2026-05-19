<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .sec-shell { display: flex; flex-direction: column; gap: 1.4rem; margin-bottom: 2rem; }
    .sec-hero {
        background: linear-gradient(135deg, #1b263b 0%, #274c77 58%, #0f6e8c 100%);
        border-radius: 18px;
        box-shadow: 0 18px 44px rgba(27, 38, 59, .28);
        color: #fff;
        padding: 2rem 2.2rem 1.7rem;
        position: relative;
        overflow: hidden;
    }
    .sec-hero::before { content: ''; position: absolute; top: -75px; right: -55px; width: 290px; height: 290px; border-radius: 50%; background: rgba(255,255,255,.06); }
    .sec-hero::after { content: ''; position: absolute; bottom: -80px; left: -35px; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.04); }
    .sec-hero .eyebrow { font-size: .68rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; opacity: .78; margin-bottom: .55rem; }
    .sec-hero .htitle { font-size: 1.82rem; font-weight: 800; color: #fff; line-height: 1.22; margin: 0 0 .45rem; }
    .sec-hero .hsubtitle { font-size: .88rem; color: rgba(255,255,255,.88); line-height: 1.6; margin: 0 0 1.1rem; max-width: 48rem; }
    .sec-hero .tag { background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.22); color: #fff; }

    .hero-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: .7rem; }
    .hero-cell { background: rgba(255,255,255,.12); border-radius: 10px; padding: .85rem .8rem; text-align: center; }
    .hero-cell .v { font-size: 1.75rem; font-weight: 800; line-height: 1; }
    .hero-cell .l { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; opacity: .78; margin-top: .18rem; }

    .kpi-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
    @media (max-width: 1023px) { .kpi-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .kpi-row { grid-template-columns: 1fr; } }
    .kpi-card { display: flex; gap: 1rem; align-items: center; padding: 1.2rem; border-radius: 14px; color: #fff; box-shadow: 0 8px 24px rgba(0,0,0,.08); text-decoration: none; }
    .kpi-card.k-users { background: linear-gradient(135deg, #1b263b, #274c77); }
    .kpi-card.k-sessions { background: linear-gradient(135deg, #0b6e4f, #3aa17e); }
    .kpi-card.k-alerts { background: linear-gradient(135deg, #8d5524, #d17a22); }
    .kpi-card.k-roles { background: linear-gradient(135deg, #5a189a, #7b2cbf); }
    .kpi-icon { width: 50px; height: 50px; border-radius: 12px; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
    .kpi-val { font-size: 1.85rem; font-weight: 800; line-height: 1; }
    .kpi-lbl { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: rgba(255,255,255,.85); margin-top: .18rem; }

    .sec-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 14px rgba(0,0,0,.06); overflow: hidden; }
    .sec-card-hdr { padding: .95rem 1.25rem; border-bottom: 1px solid #eff2f5; background: #f8fbfd; display: flex; justify-content: space-between; align-items: center; gap: .75rem; }
    .sec-card-title { font-size: .92rem; font-weight: 700; color: #2f3542; display: flex; align-items: center; gap: .55rem; }
    .sec-card-title .b { width: 30px; height: 30px; border-radius: 8px; background: linear-gradient(135deg, #1b263b, #0f6e8c); color: #fff; display: flex; align-items: center; justify-content: center; font-size: .78rem; }

    .pro-table { width: 100%; border-collapse: collapse; }
    .pro-table thead th { padding: .72rem .95rem; font-size: .69rem; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #7b8794; border-bottom: 2px solid #eef2f5; white-space: nowrap; }
    .pro-table tbody td { padding: .85rem .95rem; font-size: .87rem; border-bottom: 1px solid #f2f4f7; vertical-align: middle; }
    .pro-table tbody tr:hover td { background: #f5fbff; }
    .pro-table tbody tr:last-child td { border-bottom: none; }

    .soft-tag { display: inline-flex; align-items: center; gap: .3rem; border-radius: 18px; padding: .22rem .6rem; font-size: .72rem; font-weight: 700; }
    .st-on { background: #e8faf2; color: #12754c; border: 1px solid #bce8d1; }
    .st-off { background: #fdeeee; color: #b02a37; border: 1px solid #f5c2c7; }
    .st-role { background: #eef6ff; color: #275dad; border: 1px solid #c7dcfb; }

    .perm-cloud { display: flex; flex-wrap: wrap; gap: .35rem; }
    .perm-chip { background: #eef6ff; color: #245ca8; border-radius: 16px; padding: .18rem .55rem; font-size: .68rem; font-weight: 700; }

    .activity-list { display: flex; flex-direction: column; gap: .8rem; padding: 1rem 1.2rem 1.2rem; }
    .activity-item { display: flex; justify-content: space-between; gap: .85rem; padding-bottom: .8rem; border-bottom: 1px solid #f1f3f5; }
    .activity-item:last-child { padding-bottom: 0; border-bottom: none; }
    .activity-main { font-size: .84rem; color: #2f3542; }
    .activity-meta { font-size: .72rem; color: #8792a2; margin-top: .2rem; }

    .compliance-grid { display: grid; grid-template-columns: 1fr; gap: .65rem; padding: 1rem 1.2rem 1.2rem; }
    .compliance-row { display: flex; justify-content: space-between; align-items: center; gap: .8rem; border: 1px solid #e8eef5; background: #fbfdff; border-radius: 10px; padding: .62rem .7rem; }
    .compliance-title { font-size: .8rem; color: #26323f; font-weight: 700; }
    .compliance-note { font-size: .7rem; color: #8290a1; }
    .risk-meter { border-radius: 12px; padding: .75rem .8rem; border: 1px solid #e8eef5; background: linear-gradient(135deg,#f7fbff,#fff); }
    .risk-bar { width: 100%; height: 8px; border-radius: 99px; background: #e9eef5; overflow: hidden; margin-top: .45rem; }
    .risk-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg,#22b573,#f6ad55,#d64545); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$rolePermissions = static function ($raw) {
    if (is_array($raw)) {
        return $raw;
    }
    if (is_string($raw) && $raw !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
    return [];
};
?>
<div class="sec-shell">
    <section class="sec-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-shield-alt" style="margin-right:6px;"></i>Administration des accès et traçabilité</p>
                <h1 class="htitle">Module Sécurité</h1>
                <p class="hsubtitle">Supervision centralisée des utilisateurs, rôles, permissions et journaux d'audit. Cette vue sert de cockpit de gouvernance pour le contrôle d'accès de l'établissement.</p>
                <div class="tags mb-0">
                    <span class="tag"><i class="fas fa-users-cog" style="margin-right:5px;"></i><?= number_format($total_users ?? 0) ?> utilisateurs</span>
                    <span class="tag"><i class="fas fa-users" style="margin-right:5px;"></i><?= number_format($active_users ?? 0) ?> utilisateurs actifs</span>
                    <span class="tag"><i class="fas fa-user-tag" style="margin-right:5px;"></i><?= number_format($total_roles ?? 0) ?> rôles</span>
                    <span class="tag"><i class="fas fa-history" style="margin-right:5px;"></i><?= number_format($audit_today ?? 0) ?> traces aujourd'hui</span>
                </div>
            </div>
            <div class="column is-4-desktop">
                <div class="hero-grid">
                    <div class="hero-cell"><div class="v"><?= number_format($active_users ?? 0) ?></div><div class="l">Actifs</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format($active_sessions ?? 0) ?></div><div class="l">Sessions</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format($failed_attempts ?? 0) ?></div><div class="l">Alertes</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format($total_roles ?? 0) ?></div><div class="l">Rôles</div></div>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-row">
        <a href="<?= base_url('admin/securite/users') ?>" class="kpi-card k-users"><div class="kpi-icon"><i class="fas fa-users"></i></div><div><div class="kpi-val"><?= number_format($active_users ?? 0) ?></div><div class="kpi-lbl">Utilisateurs actifs</div></div></a>
        <a href="<?= base_url('admin/securite/logs') ?>" class="kpi-card k-sessions"><div class="kpi-icon"><i class="fas fa-user-clock"></i></div><div><div class="kpi-val"><?= number_format($active_sessions ?? 0) ?></div><div class="kpi-lbl">Sessions en cours</div></div></a>
        <a href="<?= base_url('admin/securite/audit') ?>" class="kpi-card k-alerts"><div class="kpi-icon"><i class="fas fa-exclamation-triangle"></i></div><div><div class="kpi-val"><?= number_format($failed_attempts ?? 0) ?></div><div class="kpi-lbl">Tentatives échouées</div></div></a>
        <a href="<?= base_url('admin/securite/roles') ?>" class="kpi-card k-roles"><div class="kpi-icon"><i class="fas fa-user-shield"></i></div><div><div class="kpi-val"><?= number_format($total_roles ?? 0) ?></div><div class="kpi-lbl">Rôles disponibles</div></div></a>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="sec-card">
                <div class="sec-card-hdr">
                    <div class="sec-card-title"><span class="b"><i class="fas fa-users"></i></span>Utilisateurs récents</div>
                    <a href="<?= base_url('admin/securite/users/create') ?>" class="button is-small is-primary">Nouvel utilisateur</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="pro-table">
                        <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Dernière connexion</th><th>Statut</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php if (!empty($recent_users)): ?>
                                <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td><strong style="color:#1f2937;"><?= esc($user['username']) ?></strong><div style="font-size:.76rem;color:#8a94a6;"><?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?></div></td>
                                    <td><span class="soft-tag st-role"><?= esc($user['role_name'] ?? 'Sans rôle') ?></span></td>
                                    <td><?= !empty($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Jamais' ?></td>
                                    <td><?php if (!empty($user['is_active'])): ?><span class="soft-tag st-on">Actif</span><?php else: ?><span class="soft-tag st-off">Inactif</span><?php endif; ?></td>
                                    <td><div class="buttons are-small mb-0"><a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-eye"></i></span></a><a href="<?= base_url('admin/securite/users/' . $user['id'] . '/edit') ?>" class="button is-warning is-light"><span class="icon is-small"><i class="fas fa-edit"></i></span></a><a href="<?= base_url('admin/securite/users/' . $user['id'] . '/permissions') ?>" class="button is-success is-light"><span class="icon is-small"><i class="fas fa-key"></i></span></a></div></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="has-text-centered">Aucun utilisateur enregistré</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="sec-card" style="margin-top:1rem;">
                <div class="sec-card-hdr">
                    <div class="sec-card-title"><span class="b"><i class="fas fa-user-tag"></i></span>Rôles et permissions</div>
                    <a href="<?= base_url('admin/securite/roles/create') ?>" class="button is-small is-primary">Nouveau rôle</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="pro-table">
                        <thead><tr><th>Rôle</th><th>Description</th><th>Utilisateurs</th><th>Permissions</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php if (!empty($roles)): ?>
                                <?php foreach ($roles as $role): ?>
                                <?php $perms = $rolePermissions($role['permissions'] ?? []); ?>
                                <tr>
                                    <td><strong><?= esc($role['name']) ?></strong></td>
                                    <td><?= esc($role['description'] ?? '—') ?></td>
                                    <td><span class="soft-tag st-role"><?= number_format($role['user_count'] ?? 0) ?> utilisateur(s)</span></td>
                                    <td><div class="perm-cloud"><?php foreach (array_slice($perms, 0, 4) as $permission): ?><span class="perm-chip"><?= esc($permission) ?></span><?php endforeach; ?><?php if (count($perms) > 4): ?><span class="perm-chip">+<?= count($perms) - 4 ?></span><?php endif; ?></div></td>
                                    <td><div class="buttons are-small mb-0"><a href="<?= base_url('admin/securite/roles/' . $role['id']) ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-eye"></i></span></a><a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/edit') ?>" class="button is-warning is-light"><span class="icon is-small"><i class="fas fa-edit"></i></span></a><a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/permissions') ?>" class="button is-success is-light"><span class="icon is-small"><i class="fas fa-key"></i></span></a></div></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="has-text-centered">Aucun rôle disponible</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="column is-4-desktop">
            <div class="sec-card">
                <div class="sec-card-hdr"><div class="sec-card-title"><span class="b"><i class="fas fa-history"></i></span>Activité récente</div></div>
                <div class="activity-list">
                    <?php if (!empty($recent_activities)): ?>
                        <?php foreach ($recent_activities as $activity): ?>
                            <div class="activity-item">
                                <div>
                                    <div class="activity-main"><strong><?= esc($activity['username'] ?? 'Système') ?></strong> · <?= esc($activity['action'] ?? '—') ?></div>
                                    <div class="activity-meta">Module <?= esc($activity['module'] ?? '—') ?> · IP <?= esc($activity['ip_address'] ?? '—') ?></div>
                                </div>
                                <div class="activity-meta"><?= !empty($activity['created_at']) ? date('d/m H:i', strtotime($activity['created_at'])) : '—' ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="has-text-centered has-text-grey">Aucune activité récente.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="sec-card" style="margin-top:1rem;">
                <div class="sec-card-hdr"><div class="sec-card-title"><span class="b"><i class="fas fa-bolt"></i></span>Actions rapides</div></div>
                <div style="padding:1rem 1.2rem;display:flex;flex-direction:column;gap:.7rem;">
                    <a href="<?= base_url('admin/securite/users') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-users"></i></span><span>Gérer les utilisateurs</span></a>
                    <a href="<?= base_url('admin/securite/roles') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-user-tag"></i></span><span>Gérer les rôles</span></a>
                    <a href="<?= base_url('admin/securite/permissions') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-key"></i></span><span>Voir les permissions</span></a>
                    <a href="<?= base_url('admin/securite/audit') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-file-shield"></i></span><span>Audit de sécurité</span></a>
                </div>
            </div>

            <div class="sec-card" style="margin-top:1rem;">
                <div class="sec-card-hdr"><div class="sec-card-title"><span class="b"><i class="fas fa-balance-scale"></i></span>Conformité Cameroun</div></div>
                <div class="compliance-grid">
                    <div class="compliance-row"><div><div class="compliance-title">Loi-cadre Éducation (98/004)</div><div class="compliance-note">Traçabilité des actes sensibles et responsabilité administrative.</div></div><span class="soft-tag st-on">Suivi</span></div>
                    <div class="compliance-row"><div><div class="compliance-title">Confidentialité des données élèves</div><div class="compliance-note">Contrôle d'accès par rôle et journalisation des modifications.</div></div><span class="soft-tag st-on">Actif</span></div>
                    <div class="compliance-row"><div><div class="compliance-title">Archivage et auditabilité</div><div class="compliance-note">Historique exploitable pour inspection interne/externe.</div></div><span class="soft-tag st-role"><?= number_format($critical_actions ?? 0) ?> actions critiques (7j)</span></div>
                    <div class="risk-meter">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;">
                            <strong style="font-size:.82rem;color:#2f3542;">Indice de risque sécurité</strong>
                            <span class="soft-tag <?= (($security_risk_score ?? 0) >= 60) ? 'st-off' : 'st-on' ?>"><?= number_format($security_risk_score ?? 0) ?>/100</span>
                        </div>
                        <div class="risk-bar"><div class="risk-fill" style="width: <?= max(0, min((int) ($security_risk_score ?? 0), 100)) ?>%;"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
