<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .user-view-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .user-view-hero { background:linear-gradient(135deg,#1b263b 0%,#274c77 58%,#0f6e8c 100%); border-radius:18px; box-shadow:0 18px 44px rgba(27,38,59,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .user-view-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .user-view-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .user-view-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .meta-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.9rem; }
    @media(max-width:700px){ .meta-grid { grid-template-columns:1fr; } }
    .meta-box { padding:.9rem 1rem; border-radius:12px; background:#f8fbfd; border:1px solid #edf1f4; }
    .meta-box .k { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#7a8596; margin-bottom:.25rem; }
    .meta-box .v { font-size:.95rem; font-weight:700; color:#1f2937; }
    .tag-soft { display:inline-flex; padding:.24rem .62rem; border-radius:18px; font-size:.72rem; font-weight:700; }
    .tag-role { background:#eef6ff; color:#275dad; border:1px solid #c7dcfb; }
    .tag-on { background:#e8faf2; color:#12754c; border:1px solid #bce8d1; }
    .tag-off { background:#fdeeee; color:#b02a37; border:1px solid #f5c2c7; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$userPermissions = [];
if (!empty($user['permissions'])) {
    $decodedUserPermissions = is_string($user['permissions']) ? json_decode($user['permissions'], true) : $user['permissions'];
    $userPermissions = is_array($decodedUserPermissions) ? $decodedUserPermissions : [];
}
?>
<div class="user-view-shell">
    <section class="user-view-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-id-badge" style="margin-right:6px;"></i>Fiche utilisateur</p>
                <h1 class="htitle"><?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?></h1>
                <p class="hsubtitle">Consultation complète du compte, de son rattachement organisationnel, de son activité récente et de ses actions d’administration associées.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right mb-0">
                    <a href="<?= base_url('admin/securite/users') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/edit') ?>" class="button is-warning">Modifier</a>
                </div>
            </div>
        </div>
    </section>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="pane">
                <div class="pane-hd">Identité et rattachement</div>
                <div class="pane-bd">
                    <div class="meta-grid">
                        <div class="meta-box"><div class="k">Nom d'utilisateur</div><div class="v"><?= esc($user['username']) ?></div></div>
                        <div class="meta-box"><div class="k">Email</div><div class="v"><?= esc($user['email']) ?></div></div>
                        <div class="meta-box"><div class="k">Permissions spécifiques</div><div class="v"><?= number_format(count($userPermissions)) ?> règle(s)</div></div>
                        <div class="meta-box"><div class="k">Rôle</div><div class="v"><span class="tag-soft tag-role"><?= esc($user['role_name'] ?? 'Non assigné') ?></span></div></div>
                        <div class="meta-box"><div class="k">Statut</div><div class="v"><?php if (!empty($user['is_active'])): ?><span class="tag-soft tag-on">Actif</span><?php else: ?><span class="tag-soft tag-off">Inactif</span><?php endif; ?></div></div>
                        <div class="meta-box"><div class="k">Date de création</div><div class="v"><?= !empty($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : '—' ?></div></div>
                        <div class="meta-box"><div class="k">Dernière connexion</div><div class="v"><?= !empty($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Jamais' ?></div></div>
                        <div class="meta-box"><div class="k">Identifiant interne</div><div class="v">#<?= (int) $user['id'] ?></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="column is-4-desktop">
            <div class="pane">
                <div class="pane-hd">Actions</div>
                <div class="pane-bd">
                    <div class="buttons is-flex-direction-column" style="width:100%;gap:.7rem;">
                        <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/permissions') ?>" class="button is-primary is-fullwidth">Permissions spécifiques</a>
                        <a href="<?= base_url('admin/securite/users/' . $user['id'] . '/edit') ?>" class="button is-warning is-fullwidth">Modifier le compte</a>
                        <button class="button is-danger is-fullwidth" onclick="confirmDelete(<?= (int) $user['id'] ?>)">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function confirmDelete(userId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
        window.location.href = '<?= base_url('admin/securite/users') ?>/' + userId + '/delete';
    }
}
</script>
<?= $this->endSection() ?>




