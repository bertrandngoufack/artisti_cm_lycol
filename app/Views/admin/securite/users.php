<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .usr-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .usr-hero { background:linear-gradient(135deg,#1b263b 0%,#274c77 58%,#0f6e8c 100%); border-radius:18px; box-shadow:0 18px 44px rgba(27,38,59,.28); color:#fff; padding:1.95rem 2.15rem 1.65rem; }
    .usr-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .usr-hero .htitle { font-size:1.78rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
    .usr-hero .hsubtitle { font-size:.88rem; color:rgba(255,255,255,.88); margin:0; max-width:46rem; line-height:1.6; }
    .usr-hero .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); }

    .usr-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .usr-hdr { padding:.95rem 1.2rem; border-bottom:1px solid #eef2f5; background:#f8fbfd; display:flex; justify-content:space-between; align-items:center; gap:.75rem; }
    .usr-title { font-size:.92rem; font-weight:700; color:#2f3542; display:flex; gap:.55rem; align-items:center; }
    .usr-title .b { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#1b263b,#0f6e8c); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.78rem; }

    .flt-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:.75rem; }
    @media(max-width:1000px){ .flt-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
    @media(max-width:700px){ .flt-grid { grid-template-columns:1fr; } }

    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#6d7684; }
    .input,.select select { border-radius:8px; }

    .kpi-row { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.85rem; }
    @media(max-width:840px){ .kpi-row { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:540px){ .kpi-row { grid-template-columns:1fr; } }
    .kpi { background:#fff; border-radius:12px; border:1px solid #eef2f5; padding:1rem; text-align:center; }
    .kpi .v { font-size:1.6rem; font-weight:800; color:#234d75; line-height:1; }
    .kpi .l { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#8692a0; margin-top:.25rem; }

    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.72rem .95rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#7b8794; border-bottom:2px solid #eef2f5; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem .95rem; font-size:.87rem; border-bottom:1px solid #f2f4f7; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#f5fbff; }
    .avatar { width:34px; height:34px; border-radius:50%; object-fit:cover; border:2px solid #e7eef5; }

    .s-tag { display:inline-flex; align-items:center; gap:.3rem; border-radius:18px; padding:.22rem .58rem; font-size:.72rem; font-weight:700; }
    .t-on { background:#e8faf2; color:#12754c; border:1px solid #bce8d1; }
    .t-off { background:#fdeeee; color:#b02a37; border:1px solid #f5c2c7; }
    .t-role { background:#eef6ff; color:#275dad; border:1px solid #c7dcfb; }

    .foot-actions { padding:1rem 1.2rem; display:flex; gap:.65rem; flex-wrap:wrap; border-top:1px solid #eef2f5; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="usr-shell">
    <section class="usr-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-users-cog" style="margin-right:6px;"></i>Administration des comptes</p>
                <h1 class="htitle">Gestion des Utilisateurs</h1>
                <p class="hsubtitle">Contrôle des comptes d'accès, des rôles assignés, du statut opérationnel et de l'activité récente des utilisateurs de la plateforme.</p>
                <div class="tags mt-4 mb-0">
                    <span class="tag"><?= number_format($total_users ?? 0) ?> utilisateurs</span>
                    <span class="tag"><?= number_format($active_users ?? 0) ?> actifs</span>
                    <span class="tag"><?= number_format($today_logins ?? 0) ?> connexions aujourd'hui</span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/securite/users/create') ?>" class="button is-primary">
                    <span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvel utilisateur</span>
                </a>
            </div>
        </div>
    </section>

    <div class="usr-card">
        <div class="usr-hdr"><div class="usr-title"><span class="b"><i class="fas fa-filter"></i></span>Filtres</div></div>
        <div style="padding:1rem 1.2rem;">
            <form method="GET" action="<?= base_url('admin/securite/users') ?>">
                <div class="flt-grid">
                    <div class="field mb-0">
                        <label class="label">Recherche</label>
                        <div class="control"><input class="input" type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Nom, email, rôle"></div>
                    </div>
                    <div class="field mb-0">
                        <label class="label">Rôle</label>
                        <div class="control"><div class="select is-fullwidth"><select name="role_id">
                            <option value="">Tous les rôles</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= ($role_id ?? '') == $role['id'] ? 'selected' : '' ?>><?= esc($role['name']) ?></option>
                            <?php endforeach; ?>
                        </select></div></div>
                    </div>
                    <div class="field mb-0">
                        <label class="label">Statut</label>
                        <div class="control"><div class="select is-fullwidth"><select name="status">
                            <option value="">Tous</option>
                            <option value="1" <?= ($status ?? '') === '1' ? 'selected' : '' ?>>Actif</option>
                            <option value="0" <?= ($status ?? '') === '0' ? 'selected' : '' ?>>Inactif</option>
                        </select></div></div>
                    </div>
                    <div class="field mb-0" style="display:flex;align-items:flex-end;">
                        <button type="submit" class="button is-info is-fullwidth"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button>
                    </div>
                    <div class="field mb-0" style="display:flex;align-items:flex-end;">
                        <a href="<?= base_url('admin/securite/users') ?>" class="button is-light is-fullwidth"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="kpi-row">
        <div class="kpi"><div class="v"><?= number_format($total_users ?? 0) ?></div><div class="l">Total utilisateurs</div></div>
        <div class="kpi"><div class="v"><?= number_format($active_users ?? 0) ?></div><div class="l">Actifs</div></div>
        <div class="kpi"><div class="v"><?= number_format($inactive_users ?? 0) ?></div><div class="l">Inactifs</div></div>
        <div class="kpi"><div class="v"><?= number_format($today_logins ?? 0) ?></div><div class="l">Connexions du jour</div></div>
    </div>

    <div class="usr-card">
        <div class="usr-hdr">
            <div class="usr-title"><span class="b"><i class="fas fa-list"></i></span>Liste des utilisateurs</div>
            <span class="s-tag t-role"><?= count($users ?? []) ?> résultat(s)</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="pro-table">
                <thead>
                    <tr><th>ID</th><th>Avatar</th><th>Compte</th><th>Email</th><th>Rôle</th><th>Dernière connexion</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= (int) $user['id'] ?></td>
                            <td><img class="avatar" src="<?= isset($user['avatar']) && $user['avatar'] ? base_url('uploads/avatars/' . $user['avatar']) : base_url('assets/images/default-avatar.png') ?>" alt="Avatar"></td>
                            <td><strong><?= esc($user['username']) ?></strong><div style="font-size:.76rem;color:#8a94a6;"><?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?></div></td>
                            <td><?= esc($user['email']) ?></td>
                            <td><span class="s-tag t-role"><?= esc($user['role_name'] ?? 'N/A') ?></span></td>
                            <td><?= !empty($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Jamais' ?></td>
                            <td><?php if (!empty($user['is_active'])): ?><span class="s-tag t-on">Actif</span><?php else: ?><span class="s-tag t-off">Inactif</span><?php endif; ?></td>
                            <td>
                                <div class="buttons are-small mb-0">
                                    <a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light" title="Voir"><span class="icon is-small"><i class="fas fa-eye"></i></span></a>
                                    <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/edit') ?>" class="button is-warning is-light" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                    <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/permissions') ?>" class="button is-success is-light" title="Permissions"><span class="icon is-small"><i class="fas fa-key"></i></span></a>
                                    <?php if ($user['id'] != session()->get('user_id')): ?>
                                        <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/delete') ?>" class="button is-danger is-light" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"><span class="icon is-small"><i class="fas fa-trash"></i></span></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="has-text-centered">Aucun utilisateur trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($pager) && $pager): ?>
            <div style="padding:1rem 1.2rem;border-top:1px solid #eef2f5;"><?= $pager->links() ?></div>
        <?php endif; ?>
        <div class="foot-actions">
            <a href="<?= base_url('admin/securite/permissions') ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-key"></i></span><span>Référentiel permissions</span></a>
            <a href="<?= base_url('admin/securite/audit') ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-file-shield"></i></span><span>Audit sécurité</span></a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
