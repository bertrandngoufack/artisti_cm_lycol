<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .perm-index-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .perm-index-hero { background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 58%,#2563eb 100%); border-radius:18px; box-shadow:0 18px 44px rgba(15,23,42,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .perm-index-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .perm-index-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .perm-index-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:46rem; }
    .card-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
    @media(max-width:760px){ .card-grid { grid-template-columns:1fr; } }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .perm-chip { display:inline-flex; align-items:center; margin:.18rem .24rem .18rem 0; padding:.22rem .58rem; background:#eef6ff; color:#275dad; border:1px solid #c7dcfb; border-radius:16px; font-size:.7rem; font-weight:700; }
    .role-card { border:1px solid #edf1f4; border-radius:12px; padding:1rem; background:#fbfdff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="perm-index-shell">
    <section class="perm-index-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-lock" style="margin-right:6px;"></i>Référentiel d’accès</p>
                <h1 class="htitle"><?= esc($title ?? 'Gestion des Permissions') ?></h1>
                <p class="hsubtitle">Vue consolidée des permissions disponibles par module et de leur distribution actuelle sur les rôles actifs du système.</p>
            </div>
            <div class="column is-4 has-text-right-desktop"><div class="buttons is-right mb-0"><a href="<?= base_url('admin/securite') ?>" class="button is-light">Retour module</a><a href="<?= base_url('admin/securite/roles') ?>" class="button is-primary">Gérer les rôles</a></div></div>
        </div>
    </section>

    <div class="card-grid">
        <?php if (isset($permissions) && is_array($permissions)): ?>
            <?php foreach ($permissions as $module => $modulePermissions): ?>
                <div class="pane">
                    <div class="pane-hd"><?= esc(ucfirst($module)) ?></div>
                    <div class="pane-bd">
                        <?php foreach ($modulePermissions as $permissionKey => $description): ?>
                            <div style="margin-bottom:.65rem;">
                                <span class="perm-chip"><?= esc($permissionKey) ?></span>
                                <div style="font-size:.83rem;color:#5f6b7a;margin-top:.2rem;"><?= esc($description) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="pane">
        <div class="pane-hd">Attribution par rôle</div>
        <div class="pane-bd">
            <div class="card-grid">
                <?php foreach ($roles as $role): ?>
                    <?php $rolePermissions = !empty($role['permissions']) ? (is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?: []) : $role['permissions']) : []; ?>
                    <div class="role-card">
                        <div style="display:flex;justify-content:space-between;gap:.8rem;align-items:flex-start;">
                            <div>
                                <div style="font-size:1rem;font-weight:700;color:#243447;"><?= esc($role['name']) ?></div>
                                <div style="font-size:.82rem;color:#697586;"><?= esc($role['description'] ?? 'Aucune description') ?></div>
                            </div>
                            <a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/permissions') ?>" class="button is-small is-light">Modifier</a>
                        </div>
                        <div style="margin-top:.8rem;">
                            <?php if (!empty($rolePermissions)): ?>
                                <?php foreach ($rolePermissions as $permission): ?><span class="perm-chip"><?= esc($permission) ?></span><?php endforeach; ?>
                            <?php else: ?>
                                <span class="has-text-grey">Aucune permission attribuée</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>






