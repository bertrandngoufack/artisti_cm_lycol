<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .role-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .role-hero { background:linear-gradient(135deg,#2d1e5f 0%,#5a189a 60%,#7b2cbf 100%); border-radius:18px; box-shadow:0 18px 44px rgba(45,30,95,.28); color:#fff; padding:1.95rem 2.15rem 1.65rem; }
    .role-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .role-hero .htitle { font-size:1.78rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
    .role-hero .hsubtitle { font-size:.88rem; color:rgba(255,255,255,.88); margin:0; max-width:46rem; line-height:1.6; }
    .role-hero .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); }
    .role-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .role-hdr { padding:.95rem 1.2rem; border-bottom:1px solid #eef2f5; background:#fbf8ff; display:flex; justify-content:space-between; align-items:center; gap:.75rem; }
    .role-title { font-size:.92rem; font-weight:700; color:#2f3542; display:flex; gap:.55rem; align-items:center; }
    .role-title .b { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#2d1e5f,#7b2cbf); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.78rem; }
    .flt-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.75rem; }
    @media(max-width:900px){ .flt-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:560px){ .flt-grid { grid-template-columns:1fr; } }
    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#6d7684; }
    .input,.select select { border-radius:8px; }
    .kpi-row { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.85rem; }
    @media(max-width:840px){ .kpi-row { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:540px){ .kpi-row { grid-template-columns:1fr; } }
    .kpi { background:#fff; border-radius:12px; border:1px solid #eef2f5; padding:1rem; text-align:center; }
    .kpi .v { font-size:1.6rem; font-weight:800; color:#5a189a; line-height:1; }
    .kpi .l { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#8692a0; margin-top:.25rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.72rem .95rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#7b8794; border-bottom:2px solid #eef2f5; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem .95rem; font-size:.87rem; border-bottom:1px solid #f2f4f7; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#faf5ff; }
    .s-tag { display:inline-flex; align-items:center; gap:.3rem; border-radius:18px; padding:.22rem .58rem; font-size:.72rem; font-weight:700; }
    .t-on { background:#eee8ff; color:#6332bb; border:1px solid #d9cbff; }
    .t-off { background:#fdeeee; color:#b02a37; border:1px solid #f5c2c7; }
    .perm-cloud { display:flex; flex-wrap:wrap; gap:.35rem; }
    .perm-chip { background:#f3ebff; color:#6d28d9; border-radius:16px; padding:.18rem .55rem; font-size:.68rem; font-weight:700; }
    .compliance-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.8rem; }
    @media(max-width:840px){ .compliance-grid { grid-template-columns:1fr; } }
    .compliance-item { border:1px solid #ece7fb; border-radius:12px; padding:.85rem .9rem; background:#fdfbff; }
    .compliance-item .k { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#7b8794; }
    .compliance-item .v { margin-top:.2rem; font-size:.9rem; color:#263445; font-weight:700; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="role-shell">
    <section class="role-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-shield" style="margin-right:6px;"></i>Gouvernance des accès</p>
                <h1 class="htitle">Gestion des Rôles</h1>
                <p class="hsubtitle">Centralisez les rôles fonctionnels de l’établissement, les périmètres de permission et la répartition des utilisateurs pour une politique d’accès claire et traçable.</p>
                <div class="tags mt-4 mb-0">
                    <span class="tag"><?= number_format($total_roles ?? 0) ?> rôles</span>
                    <span class="tag"><?= number_format($assigned_users ?? 0) ?> utilisateurs assignés</span>
                    <span class="tag"><?= number_format($active_roles ?? 0) ?> rôles actifs</span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/securite/roles/create') ?>" class="button is-primary"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouveau rôle</span></a>
            </div>
        </div>
    </section>

    <div class="role-card">
        <div class="role-hdr"><div class="role-title"><span class="b"><i class="fas fa-filter"></i></span>Filtres</div></div>
        <div style="padding:1rem 1.2rem;">
            <form method="GET" action="<?= base_url('admin/securite/roles') ?>">
                <div class="flt-grid">
                    <div class="field mb-0"><label class="label">Recherche</label><div class="control"><input class="input" type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Nom ou description"></div></div>
                    <div class="field mb-0"><label class="label">Statut</label><div class="control"><div class="select is-fullwidth"><select name="status"><option value="">Tous</option><option value="1" <?= ($status ?? '') === '1' ? 'selected' : '' ?>>Actif</option><option value="0" <?= ($status ?? '') === '0' ? 'selected' : '' ?>>Inactif</option></select></div></div></div>
                    <div class="field mb-0" style="display:flex;align-items:flex-end;"><button type="submit" class="button is-info is-fullwidth"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button></div>
                    <div class="field mb-0" style="display:flex;align-items:flex-end;"><a href="<?= base_url('admin/securite/roles') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a></div>
                </div>
            </form>
        </div>
    </div>

    <div class="kpi-row">
        <div class="kpi"><div class="v"><?= number_format($total_roles ?? 0) ?></div><div class="l">Total rôles</div></div>
        <div class="kpi"><div class="v"><?= number_format($active_roles ?? 0) ?></div><div class="l">Actifs</div></div>
        <div class="kpi"><div class="v"><?= number_format($inactive_roles ?? 0) ?></div><div class="l">Inactifs</div></div>
        <div class="kpi"><div class="v"><?= number_format($assigned_users ?? 0) ?></div><div class="l">Utilisateurs assignés</div></div>
    </div>

    <div class="role-card">
        <div class="role-hdr"><div class="role-title"><span class="b"><i class="fas fa-balance-scale"></i></span>Conformité et gouvernance</div></div>
        <div style="padding:1rem 1.2rem;">
            <div class="compliance-grid">
                <div class="compliance-item"><div class="k">Référentiel légal</div><div class="v">Loi-cadre éducation et traçabilité des actes</div></div>
                <div class="compliance-item"><div class="k">Catalogue permissions</div><div class="v"><?= number_format($permissions_catalog ?? 0) ?> permissions actives</div></div>
                <div class="compliance-item"><div class="k">Mouvements rôle (7j)</div><div class="v"><?= number_format($role_changes_week ?? 0) ?> modifications auditées</div></div>
            </div>
            <?php if (!empty($inactive_assigned_roles)): ?>
                <div class="notification is-warning is-light" style="margin-top:.85rem;">
                    <?= number_format($inactive_assigned_roles) ?> rôle(s) inactif(s) encore assigné(s) à des utilisateurs. Recommandation: régulariser les affectations.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="role-card">
        <div class="role-hdr">
            <div class="role-title"><span class="b"><i class="fas fa-list"></i></span>Liste des rôles</div>
            <span class="s-tag t-on"><?= count($roles ?? []) ?> résultat(s)</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="pro-table">
                <thead>
                    <tr><th>ID</th><th>Rôle</th><th>Utilisateurs</th><th>Permissions</th><th>Statut</th><th>Création</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $role): ?>
                        <?php $permissions = json_decode($role['permissions'] ?? '[]', true) ?: []; ?>
                        <tr>
                            <td><?= (int) $role['id'] ?></td>
                            <td><strong><?= esc($role['name']) ?></strong><div style="font-size:.76rem;color:#8a94a6;"><?= esc($role['description'] ?? '—') ?></div></td>
                            <td><span class="s-tag t-on"><?= number_format($role['user_count'] ?? 0) ?> utilisateur(s)</span></td>
                            <td><div class="perm-cloud"><?php foreach (array_slice($permissions, 0, 4) as $permission): ?><span class="perm-chip"><?= esc($permission) ?></span><?php endforeach; ?><?php if (count($permissions) > 4): ?><span class="perm-chip">+<?= count($permissions) - 4 ?></span><?php endif; ?></div></td>
                            <td><?php if (!empty($role['is_active'])): ?><span class="s-tag t-on">Actif</span><?php else: ?><span class="s-tag t-off">Inactif</span><?php endif; ?></td>
                            <td><?= !empty($role['created_at']) ? date('d/m/Y H:i', strtotime($role['created_at'])) : '—' ?></td>
                            <td>
                                <div class="buttons are-small mb-0">
                                    <a href="<?= base_url('admin/securite/roles/' . $role['id']) ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-eye"></i></span></a>
                                    <a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/edit') ?>" class="button is-warning is-light"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                    <a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/permissions') ?>" class="button is-success is-light"><span class="icon is-small"><i class="fas fa-key"></i></span></a>
                                    <?php if (($role['user_count'] ?? 0) == 0): ?><a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/delete') ?>" class="button is-danger is-light" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rôle ?')"><span class="icon is-small"><i class="fas fa-trash"></i></span></a><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="has-text-centered">Aucun rôle trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($pager) && $pager): ?><div style="padding:1rem 1.2rem;border-top:1px solid #eef2f5;"><?= $pager->links() ?></div><?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>







