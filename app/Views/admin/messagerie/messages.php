<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .page-header-bar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 14px;
        padding: 1.4rem 1.75rem;
        color: #fff;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .page-header-bar .hero-title {
        color: #fff;
        margin: 0;
        line-height: 1.25;
        font-size: 1.38rem;
        font-weight: 800;
    }
    .page-header-bar .hero-subtitle {
        color: rgba(255,255,255,.88);
        margin: .42rem 0 0;
        font-size: .84rem;
        line-height: 1.55;
    }

    .filter-card, .list-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,.06);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    .filter-card .card-header,
    .list-card .card-header {
        padding: .9rem 1.4rem;
        border-bottom: 1px solid #f2f2f2;
        background: #fafafa;
        display: flex; align-items: center; justify-content: space-between;
    }
    .filter-card .card-header-title,
    .list-card .card-header-title {
        font-weight: 700;
        font-size: .93rem;
        color: #363636;
        display: flex; align-items: center; gap: .5rem;
    }
    .card-body-pad { padding: 1.25rem 1.4rem; }

    /* Status badges */
    .badge { display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .6rem;border-radius:20px;font-size:.7rem;font-weight:700;white-space:nowrap; }
    .badge::before { content:'';width:6px;height:6px;border-radius:50%;background:currentColor; }
    .badge-sent      { background:#e6f9f0;color:#1a7a4a;border:1px solid #b2e8cc; }
    .badge-draft     { background:#fff8e6;color:#9a6300;border:1px solid #ffd980; }
    .badge-delivered { background:#e6f0ff;color:#1a50aa;border:1px solid #b2ccff; }
    .badge-failed    { background:#fdecea;color:#a32010;border:1px solid #f5b8b0; }

    /* Recipient badges */
    .rbadge { display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .6rem;border-radius:20px;font-size:.7rem;font-weight:600; }
    .rcpt-all      { background:#eee8ff;color:#5a35c5; }
    .rcpt-students { background:#e6f7ff;color:#0a6aaa; }
    .rcpt-parents  { background:#e6fff4;color:#0a7a40; }
    .rcpt-staff    { background:#fff3e6;color:#9a5500; }
    .rcpt-specific { background:#f4f4f4;color:#555; }

    /* Pro table */
    .pro-table { width:100%;border-collapse:collapse; }
    .pro-table thead th {
        padding:.7rem 1rem;font-size:.7rem;font-weight:700;text-transform:uppercase;
        letter-spacing:.06em;color:#888;border-bottom:2px solid #f2f2f2;white-space:nowrap;
    }
    .pro-table tbody td {
        padding:.8rem 1rem;font-size:.875rem;border-bottom:1px solid #f5f5f5;vertical-align:middle;
    }
    .pro-table tbody tr:hover td { background:#fafbff; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .msg-title { font-weight:600;color:#2c2c2c; }
    .msg-preview { font-size:.75rem;color:#aaa;max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }

    /* Pagination */
    .pager-bar { display:flex;align-items:center;justify-content:space-between;padding:1rem 1.4rem;border-top:1px solid #f2f2f2;flex-wrap:wrap;gap:.5rem; }
    .pager-info { font-size:.8rem;color:#888; }
    .pager-nav { display:flex;gap:.4rem; }
    .pager-btn { display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;font-size:.8rem;font-weight:600;border:1.5px solid #e8e8e8;color:#555;text-decoration:none;transition:all .18s; }
    .pager-btn:hover { border-color:#667eea;color:#667eea;background:#f0edff; }
    .pager-btn.active { background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border-color:transparent; }
    .pager-btn.disabled { opacity:.35;cursor:not-allowed;pointer-events:none; }

    @media screen and (max-width: 768px) {
        .page-header-bar {
            padding: 1.1rem 1.1rem;
            gap: .75rem;
        }
        .page-header-bar .hero-title { font-size: 1.12rem; }
        .page-header-bar .hero-subtitle { font-size: .78rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="page-header-bar">
    <div>
        <h1 class="hero-title">
            <span class="icon" style="margin-right:.4rem;"><i class="fas fa-envelope"></i></span>
            Journal des Messages
        </h1>
        <p class="hero-subtitle">Gestion et suivi de toutes les communications</p>
    </div>
    <div class="buttons mb-0">
        <a href="<?= base_url('admin/messagerie') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Retour</span>
        </a>
        <a href="<?= base_url('admin/messagerie/compose') ?>" class="button is-small" style="background:#ffb347;color:#3d2000;border:none;border-radius:8px;font-weight:600;">
            <span class="icon is-small"><i class="fas fa-plus"></i></span>
            <span>Nouveau Message</span>
        </a>
    </div>
</div>

<!-- Filtres -->
<div class="filter-card">
    <div class="card-header">
        <div class="card-header-title">
            <i class="fas fa-filter" style="color:#667eea;"></i>
            Filtres de recherche
        </div>
    </div>
    <div class="card-body-pad">
        <form method="GET" action="<?= base_url('admin/messagerie/messages') ?>">
            <div class="columns is-variable is-3">
                <div class="column is-3">
                    <div class="field">
                        <label class="label is-small">Statut</label>
                        <div class="control">
                            <div class="select is-fullwidth is-small">
                                <select name="status">
                                    <option value="">Tous les statuts</option>
                                    <option value="DRAFT"     <?= ($status ?? '') === 'DRAFT'     ? 'selected' : '' ?>>Brouillon</option>
                                    <option value="SENT"      <?= ($status ?? '') === 'SENT'      ? 'selected' : '' ?>>Envoyé</option>
                                    <option value="DELIVERED" <?= ($status ?? '') === 'DELIVERED' ? 'selected' : '' ?>>Livré</option>
                                    <option value="FAILED"    <?= ($status ?? '') === 'FAILED'    ? 'selected' : '' ?>>Échoué</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="field">
                        <label class="label is-small">Destinataires</label>
                        <div class="control">
                            <div class="select is-fullwidth is-small">
                                <select name="recipient_type">
                                    <option value="">Tous les types</option>
                                    <option value="ALL"      <?= ($recipient_type ?? '') === 'ALL'      ? 'selected' : '' ?>>Tous</option>
                                    <option value="STUDENTS" <?= ($recipient_type ?? '') === 'STUDENTS' ? 'selected' : '' ?>>Élèves</option>
                                    <option value="PARENTS"  <?= ($recipient_type ?? '') === 'PARENTS'  ? 'selected' : '' ?>>Parents</option>
                                    <option value="STAFF"    <?= ($recipient_type ?? '') === 'STAFF'    ? 'selected' : '' ?>>Personnel</option>
                                    <option value="SPECIFIC" <?= ($recipient_type ?? '') === 'SPECIFIC' ? 'selected' : '' ?>>Spécifique</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label is-small">Recherche libre</label>
                        <div class="control has-icons-left">
                            <input class="input is-small" type="text" name="search"
                                   value="<?= esc($search ?? '') ?>"
                                   placeholder="Titre, contenu...">
                            <span class="icon is-small is-left"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <div class="column is-2">
                    <div class="field">
                        <label class="label is-small">&nbsp;</label>
                        <div class="control">
                            <button type="submit" class="button is-small is-fullwidth"
                                    style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;border-radius:8px;font-weight:600;">
                                <span class="icon is-small"><i class="fas fa-search"></i></span>
                                <span>Filtrer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des messages -->
<div class="list-card">
    <div class="card-header">
        <div class="card-header-title">
            <i class="fas fa-envelope" style="color:#667eea;"></i>
            Messages
            <span style="background:#eee8ff;color:#5a35c5;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;">
                <?= number_format($pager['total'] ?? count($messages ?? [])) ?>
            </span>
        </div>
    </div>
    <div style="overflow-x:auto;">
        <?php if (!empty($messages)): ?>
        <table class="pro-table">
            <thead>
                <tr>
                    <th>Sujet / Contenu</th>
                    <th>Destinataires</th>
                    <th>Statut</th>
                    <th>Expéditeur</th>
                    <th>Créé le</th>
                    <th>Envoyé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $message): ?>
                <?php
                $rcptMap = [
                    'ALL'      => ['cls' => 'rcpt-all',      'icon' => 'broadcast-tower', 'lbl' => 'Tous'],
                    'STUDENTS' => ['cls' => 'rcpt-students', 'icon' => 'user-graduate',   'lbl' => 'Élèves'],
                    'PARENTS'  => ['cls' => 'rcpt-parents',  'icon' => 'users',           'lbl' => 'Parents'],
                    'STAFF'    => ['cls' => 'rcpt-staff',    'icon' => 'user-tie',        'lbl' => 'Personnel'],
                    'SPECIFIC' => ['cls' => 'rcpt-specific', 'icon' => 'user',            'lbl' => 'Spécifique'],
                ];
                $rt = $rcptMap[$message['recipient_type']] ?? ['cls' => 'rcpt-specific', 'icon' => 'user', 'lbl' => esc($message['recipient_type'])];
                $stMap = [
                    'SENT'      => ['cls' => 'badge-sent',      'lbl' => 'Envoyé'],
                    'DRAFT'     => ['cls' => 'badge-draft',     'lbl' => 'Brouillon'],
                    'DELIVERED' => ['cls' => 'badge-delivered', 'lbl' => 'Livré'],
                    'FAILED'    => ['cls' => 'badge-failed',    'lbl' => 'Échec'],
                ];
                $st = $stMap[$message['status']] ?? ['cls' => 'badge-draft', 'lbl' => esc($message['status'])];
                ?>
                <tr>
                    <td>
                        <div class="msg-title"><?= esc($message['title']) ?></div>
                        <div class="msg-preview"><?= esc(mb_substr($message['content'], 0, 80)) ?>…</div>
                    </td>
                    <td>
                        <span class="rbadge <?= $rt['cls'] ?>">
                            <i class="fas fa-<?= $rt['icon'] ?>" style="font-size:.65rem;"></i>
                            <?= $rt['lbl'] ?>
                        </span>
                    </td>
                    <td><span class="badge <?= $st['cls'] ?>"><?= $st['lbl'] ?></span></td>
                    <td style="font-size:.82rem;"><?= esc($message['sender_name'] ?? 'Système') ?></td>
                    <td style="font-size:.78rem;color:#888;white-space:nowrap;">
                        <?= date('d/m/Y', strtotime($message['created_at'])) ?>
                        <br><span style="font-size:.7rem;"><?= date('H:i', strtotime($message['created_at'])) ?></span>
                    </td>
                    <td style="font-size:.78rem;color:#888;white-space:nowrap;">
                        <?php if (!empty($message['sent_at'])): ?>
                            <?= date('d/m/Y', strtotime($message['sent_at'])) ?>
                            <br><span style="font-size:.7rem;"><?= date('H:i', strtotime($message['sent_at'])) ?></span>
                        <?php else: ?>
                            <span style="color:#bbb;font-style:italic;">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="buttons are-small mb-0">
                            <a href="<?= base_url('admin/messagerie/message/' . $message['id']) ?>"
                               class="button is-small is-light" style="border-radius:7px;" title="Voir le détail">
                                <span class="icon is-small"><i class="fas fa-eye"></i></span>
                            </a>
                            <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/resend') ?>"
                               class="button is-small <?= ($message['status']==='DRAFT') ? 'is-success' : 'is-info' ?> is-light" style="border-radius:7px;"
                               title="<?= ($message['status']==='DRAFT') ? 'Envoyer' : 'Réenvoyer' ?>">
                                <span class="icon is-small"><i class="fas fa-<?= ($message['status']==='DRAFT') ? 'paper-plane' : 'redo' ?>"></i></span>
                            </a>
                            <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/delete') ?>"
                               class="button is-small is-danger is-light" style="border-radius:7px;" title="Supprimer"
                               onclick="return confirm('Supprimer ce message définitivement ?')">
                                <span class="icon is-small"><i class="fas fa-trash"></i></span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;align-items:center;gap:.6rem;padding:3rem 1rem;color:#bbb;font-size:.875rem;">
            <i class="fas fa-inbox" style="font-size:2.5rem;opacity:.25;"></i>
            <span>Aucun message ne correspond aux critères</span>
            <a href="<?= base_url('admin/messagerie/messages') ?>" class="button is-small is-light mt-1" style="border-radius:8px;">
                Réinitialiser les filtres
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager) && $pager['total_pages'] > 1): ?>
    <div class="pager-bar">
        <div class="pager-info">
            Page <?= $pager['current_page'] ?> / <?= $pager['total_pages'] ?>
            &nbsp;—&nbsp; <?= number_format($pager['total']) ?> messages au total
        </div>
        <div class="pager-nav">
            <a href="<?= base_url('admin/messagerie/messages?page=1') ?>"
               class="pager-btn <?= $pager['current_page'] <= 1 ? 'disabled' : '' ?>" title="Première page">
                <i class="fas fa-angle-double-left"></i>
            </a>
            <a href="<?= base_url('admin/messagerie/messages?page=' . ($pager['previous_page'] ?? 1)) ?>"
               class="pager-btn <?= !$pager['has_previous'] ? 'disabled' : '' ?>">
                <i class="fas fa-angle-left"></i>
            </a>
            <?php
            $range = 2;
            $start = max(1, $pager['current_page'] - $range);
            $end   = min($pager['total_pages'], $pager['current_page'] + $range);
            for ($p = $start; $p <= $end; $p++): ?>
            <a href="<?= base_url('admin/messagerie/messages?page=' . $p) ?>"
               class="pager-btn <?= $p === $pager['current_page'] ? 'active' : '' ?>">
                <?= $p ?>
            </a>
            <?php endfor; ?>
            <a href="<?= base_url('admin/messagerie/messages?page=' . ($pager['next_page'] ?? $pager['total_pages'])) ?>"
               class="pager-btn <?= !$pager['has_next'] ? 'disabled' : '' ?>">
                <i class="fas fa-angle-right"></i>
            </a>
            <a href="<?= base_url('admin/messagerie/messages?page=' . $pager['total_pages']) ?>"
               class="pager-btn <?= $pager['current_page'] >= $pager['total_pages'] ? 'disabled' : '' ?>" title="Dernière page">
                <i class="fas fa-angle-double-right"></i>
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>








