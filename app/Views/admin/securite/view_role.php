<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .role-view-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .role-view-hero { background:linear-gradient(135deg,#2d1e5f 0%,#5a189a 60%,#7b2cbf 100%); border-radius:18px; box-shadow:0 18px 44px rgba(45,30,95,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .role-view-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .role-view-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .role-view-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#fbf8ff; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .meta-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.9rem; }
    @media(max-width:700px){ .meta-grid { grid-template-columns:1fr; } }
    .meta-box { padding:.9rem 1rem; border-radius:12px; background:#fcfbff; border:1px solid #eee9fb; }
    .meta-box .k { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#7a8596; margin-bottom:.25rem; }
    .meta-box .v { font-size:.95rem; font-weight:700; color:#1f2937; }
    .perm-cloud { display:flex; flex-wrap:wrap; gap:.45rem; }
    .perm-chip { background:#f3ebff; color:#6d28d9; border-radius:16px; padding:.2rem .58rem; font-size:.7rem; font-weight:700; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $permissions = !empty($role['permissions']) ? (is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?: []) : $role['permissions']) : []; ?>
<div class="role-view-shell">
    <section class="role-view-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-tag" style="margin-right:6px;"></i>Fiche rôle</p>
                <h1 class="htitle"><?= esc($role['name']) ?></h1>
                <p class="hsubtitle">Vue consolidée du rôle, de sa finalité, de sa volumétrie d’usage et des permissions actuellement actives sur la plateforme.</p>
            </div>
            <div class="column is-4 has-text-right-desktop"><div class="buttons is-right mb-0"><a href="<?= base_url('admin/securite/roles') ?>" class="button is-light">Retour</a><a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/edit') ?>" class="button is-warning">Modifier</a></div></div>
        </div>
    </section>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="pane">
                <div class="pane-hd">Identité du rôle</div>
                <div class="pane-bd">
                    <div class="meta-grid">
                        <div class="meta-box"><div class="k">Nom</div><div class="v"><?= esc($role['name']) ?></div></div>
                        <div class="meta-box"><div class="k">Statut</div><div class="v"><?= !empty($role['is_active']) ? 'Actif' : 'Inactif' ?></div></div>
                        <div class="meta-box"><div class="k">Utilisateurs assignés</div><div class="v"><?= (int) ($role['user_count'] ?? 0) ?></div></div>
                        <div class="meta-box"><div class="k">Permissions</div><div class="v"><?= count($permissions) ?></div></div>
                        <div class="meta-box"><div class="k">Création</div><div class="v"><?= !empty($role['created_at']) ? date('d/m/Y H:i', strtotime($role['created_at'])) : '—' ?></div></div>
                        <div class="meta-box"><div class="k">Mise à jour</div><div class="v"><?= !empty($role['updated_at']) ? date('d/m/Y H:i', strtotime($role['updated_at'])) : 'Jamais' ?></div></div>
                    </div>
                    <div class="meta-box" style="margin-top:1rem;"><div class="k">Description</div><div class="v" style="font-size:.88rem;font-weight:600;"><?= esc($role['description']) ?></div></div>
                </div>
            </div>
            <div class="pane" style="margin-top:1rem;">
                <div class="pane-hd">Permissions actives</div>
                <div class="pane-bd">
                    <?php if (!empty($permissions)): ?><div class="perm-cloud"><?php foreach ($permissions as $permission): ?><span class="perm-chip"><?= esc($permission) ?></span><?php endforeach; ?></div><?php else: ?>Aucune permission active.<?php endif; ?>
                </div>
            </div>
        </div>
        <div class="column is-4-desktop">
            <div class="pane">
                <div class="pane-hd">Actions</div>
                <div class="pane-bd">
                    <div class="buttons is-flex-direction-column" style="width:100%;gap:.7rem;">
                        <a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/permissions') ?>" class="button is-primary is-fullwidth">Gérer les permissions</a>
                        <a href="<?= base_url('admin/securite/roles/' . $role['id'] . '/edit') ?>" class="button is-warning is-fullwidth">Modifier</a>
                        <button class="button is-danger is-fullwidth" onclick="confirmDelete(<?= (int) $role['id'] ?>)">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function confirmDelete(roleId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce rôle ?')) {
        window.location.href = '<?= base_url('admin/securite/roles') ?>/' + roleId + '/delete';
    }
}
</script>
<?= $this->endSection() ?>




