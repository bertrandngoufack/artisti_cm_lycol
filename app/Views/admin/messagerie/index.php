<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ========================================
       MESSAGERIE DASHBOARD - Charte LyCol
       Gradient principal: #667eea → #764ba2
    ======================================== */
    .msg-dashboard {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* ---- Hero Banner ---- */
    .msg-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 18px;
        box-shadow: 0 16px 40px rgba(102, 126, 234, 0.28);
        color: #fff;
        padding: 2rem 2.25rem 1.75rem;
        position: relative;
        overflow: hidden;
    }
    .msg-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 260px; height: 260px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .msg-hero::after {
        content: '';
        position: absolute;
        bottom: -80px; left: -30px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }
    .msg-hero .title,
    .msg-hero .subtitle,
    .msg-hero .label {
        color: #fff;
    }
    .msg-hero .title { line-height: 1.25; margin-bottom: 0.6rem !important; }
    .msg-hero .subtitle { opacity: 0.9; margin-top: 0; line-height: 1.55; }
    .msg-hero .eyebrow {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        opacity: 0.75;
        margin-bottom: 0.65rem;
    }
    .msg-hero .btn-ghost {
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.28);
        color: #fff;
        transition: background 0.2s;
    }
    .msg-hero .btn-ghost:hover {
        background: rgba(255,255,255,0.26);
        color: #fff;
    }
    .msg-hero .btn-accent {
        background: #ffb347;
        border: none;
        color: #3d2000;
        font-weight: 600;
        transition: background 0.2s;
    }
    .msg-hero .btn-accent:hover { background: #ffa020; }
    .msg-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        margin-top: 1rem;
    }
    .msg-hero-meta .tag {
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff;
        font-size: 0.73rem;
    }

    /* ---- KPI Cards ---- */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    @media screen and (max-width: 1023px) {
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media screen and (max-width: 600px) {
        .kpi-grid { grid-template-columns: 1fr; }
    }

    .kpi-card {
        border-radius: 14px;
        padding: 1.4rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 18px rgba(0,0,0,0.07);
        transition: transform 0.2s, box-shadow 0.2s;
        text-decoration: none;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 26px rgba(0,0,0,0.12);
    }
    .kpi-card.kpi-sent   { background: linear-gradient(135deg,#23b26d,#1a8c54); color:#fff; }
    .kpi-card.kpi-draft  { background: linear-gradient(135deg,#f6a623,#e08b00); color:#fff; }
    .kpi-card.kpi-total  { background: linear-gradient(135deg,#667eea,#764ba2); color:#fff; }
    .kpi-card.kpi-tpl    { background: linear-gradient(135deg,#3d8bff,#2070d8); color:#fff; }

    .kpi-icon {
        width: 54px; height: 54px;
        border-radius: 12px;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 1.5rem;
    }
    .kpi-body { min-width: 0; }
    .kpi-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        color: #fff;
    }
    .kpi-label {
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        opacity: 0.85;
        margin-top: 0.25rem;
    }
    .kpi-sub {
        font-size: 0.7rem;
        opacity: 0.7;
        margin-top: 0.2rem;
    }

    /* ---- Quick Actions ---- */
    .qa-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 0.85rem;
    }
    @media screen and (max-width: 1200px) {
        .qa-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media screen and (max-width: 600px) {
        .qa-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .qa-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.6rem;
        padding: 1.2rem 0.5rem 1rem;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        text-decoration: none;
        color: #363636;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
        transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
        border: 1.5px solid #f0f0f0;
    }
    .qa-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 22px rgba(102,126,234,0.15);
        background: #f9f7ff;
        border-color: #d0ccee;
        color: #363636;
    }
    .qa-btn .qa-icon {
        width: 46px; height: 46px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
        color: #fff;
    }
    .qa-btn .qa-icon.c1 { background: linear-gradient(135deg,#667eea,#764ba2); }
    .qa-btn .qa-icon.c2 { background: linear-gradient(135deg,#23b26d,#1a8c54); }
    .qa-btn .qa-icon.c3 { background: linear-gradient(135deg,#3d8bff,#2070d8); }
    .qa-btn .qa-icon.c4 { background: linear-gradient(135deg,#f6a623,#e08b00); }
    .qa-btn .qa-icon.c5 { background: linear-gradient(135deg,#e74c3c,#c0392b); }
    .qa-btn .qa-icon.c6 { background: linear-gradient(135deg,#1abc9c,#16a085); }

    /* ---- Section Cards ---- */
    .msg-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .msg-card-header {
        padding: 1rem 1.4rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f2f2f2;
        background: #fafafa;
    }
    .msg-card-header-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #363636;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .msg-card-header-title .icon-badge {
        width: 30px; height: 30px;
        border-radius: 7px;
        background: linear-gradient(135deg,#667eea,#764ba2);
        display: flex; align-items: center; justify-content: center;
        color: #fff;
        font-size: 0.8rem;
    }
    .msg-card-body { padding: 1.25rem 1.4rem; }

    /* ---- Status badges ---- */
    .badge-sent      { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .badge-draft     { background:#fff8e6; color:#9a6300; border:1px solid #ffd980; }
    .badge-delivered { background:#e6f0ff; color:#1a50aa; border:1px solid #b2ccff; }
    .badge-failed    { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }

    .status-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.65rem;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-badge::before {
        content: '';
        width: 6px; height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* ---- Recipient badges ---- */
    .rcpt-all      { background:#eee8ff; color:#5a35c5; }
    .rcpt-students { background:#e6f7ff; color:#0a6aaa; }
    .rcpt-parents  { background:#e6fff4; color:#0a7a40; }
    .rcpt-staff    { background:#fff3e6; color:#9a5500; }
    .rcpt-specific { background:#f4f4f4; color:#555; }
    .rcpt-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.6rem;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    /* ---- Table styles ---- */
    .msg-table { width: 100%; border-collapse: collapse; }
    .msg-table thead th {
        padding: 0.75rem 1rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #888;
        border-bottom: 2px solid #f2f2f2;
        white-space: nowrap;
    }
    .msg-table tbody td {
        padding: 0.85rem 1rem;
        font-size: 0.875rem;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }
    .msg-table tbody tr:hover td { background: #fafbff; }
    .msg-table tbody tr:last-child td { border-bottom: none; }
    .msg-title-main { font-weight: 600; color: #2c2c2c; margin-bottom: 2px; }
    .msg-title-preview { font-size: 0.76rem; color: #999; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; }

    /* ---- Template cards ---- */
    .tpl-list { display: flex; flex-direction: column; gap: 0.85rem; }
    .tpl-item {
        border: 1.5px solid #f0eeff;
        border-radius: 10px;
        padding: 0.9rem 1rem;
        background: #faf9ff;
        transition: border-color 0.18s, background 0.18s;
    }
    .tpl-item:hover { border-color: #c9c0f0; background: #f3f0ff; }
    .tpl-item-name { font-weight: 700; font-size: 0.87rem; color: #3a2a7a; margin-bottom: 2px; }
    .tpl-item-subject { font-size: 0.77rem; color: #888; margin-bottom: 0.4rem; }
    .tpl-item-preview { font-size: 0.75rem; color: #aaa; line-height: 1.4; }

    /* ---- Empty state ---- */
    .empty-state {
        display: flex; flex-direction: column; align-items: center;
        gap: 0.6rem; padding: 2.5rem 1rem;
        color: #bbb; font-size: 0.875rem;
    }
    .empty-state i { font-size: 2.5rem; opacity: 0.3; }

    /* ---- Year selector ---- */
    .year-select-wrap .select select {
        background: rgba(255,255,255,0.16);
        border-color: rgba(255,255,255,0.3);
        color: #fff;
        font-weight: 600;
    }
    .year-select-wrap .select::after { border-color: #fff !important; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="msg-dashboard">

    <!-- ============================================================
         HERO BANNER
    ============================================================ -->
    <section class="msg-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow">
                    <i class="fas fa-envelope-open-text" style="margin-right:6px;opacity:.8;"></i>
                    Module Communication — LyCol Gestion Scolaire
                </p>
                <h1 class="title is-3 mb-2">Messagerie Institutionnelle</h1>
                <p class="subtitle is-6">
                    Diffusez des messages aux parents, élèves et personnel.
                    Gérez vos modèles de communication et suivez vos notifications
                    en temps réel pour l'année académique
                    <strong style="color:#ffde9a;"><?= esc($current_academic_year ?? '—') ?></strong>.
                </p>
                <div class="buttons mt-4 mb-0">
                    <a href="<?= base_url('admin/messagerie/compose') ?>" class="button btn-accent is-small">
                        <span class="icon"><i class="fas fa-plus"></i></span>
                        <span>Nouveau message</span>
                    </a>
                    <a href="<?= base_url('admin/messagerie/messages') ?>" class="button btn-ghost is-small">
                        <span class="icon"><i class="fas fa-list-ul"></i></span>
                        <span>Journal des messages</span>
                    </a>
                    <a href="<?= base_url('admin/messagerie/templates') ?>" class="button btn-ghost is-small">
                        <span class="icon"><i class="fas fa-file-alt"></i></span>
                        <span>Modèles</span>
                    </a>
                </div>
                <div class="msg-hero-meta">
                    <span class="tag is-medium">
                        <span class="icon is-small"><i class="fas fa-calendar-alt"></i></span>
                        <span><?= esc($current_academic_year ?? '—') ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon is-small"><i class="fas fa-clock"></i></span>
                        <span><?= date('d/m/Y H:i') ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon is-small"><i class="fas fa-layer-group"></i></span>
                        <span><?= count($available_academic_years ?? []) ?> années disponibles</span>
                    </span>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <?php if (!empty($available_academic_years)): ?>
                <div class="field mb-4 year-select-wrap">
                    <label class="label is-small mb-1" style="color:rgba(255,255,255,.75);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;">
                        Filtre année académique
                    </label>
                    <div class="control">
                        <div class="select is-fullwidth is-small">
                            <select onchange="window.location.href='?year='+this.value">
                                <?php foreach ($available_academic_years as $yr): ?>
                                    <option value="<?= esc($yr) ?>" <?= ($yr === ($current_academic_year ?? '')) ? 'selected' : '' ?>>
                                        <?= esc($yr) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <!-- Mini live stats in hero -->
                <div class="columns is-multiline is-mobile is-variable is-2 mb-0">
                    <div class="column is-6">
                        <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:.9rem .75rem;text-align:center;">
                            <div style="font-size:1.8rem;font-weight:800;line-height:1;"><?= number_format($stats['total'] ?? 0) ?></div>
                            <div style="font-size:.7rem;opacity:.75;margin-top:.2rem;text-transform:uppercase;letter-spacing:.06em;">Total messages</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:.9rem .75rem;text-align:center;">
                            <div style="font-size:1.8rem;font-weight:800;line-height:1;"><?= number_format($stats['sent'] ?? 0) ?></div>
                            <div style="font-size:.7rem;opacity:.75;margin-top:.2rem;text-transform:uppercase;letter-spacing:.06em;">Envoyés</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:.9rem .75rem;text-align:center;">
                            <div style="font-size:1.8rem;font-weight:800;line-height:1;"><?= number_format($stats['draft'] ?? 0) ?></div>
                            <div style="font-size:.7rem;opacity:.75;margin-top:.2rem;text-transform:uppercase;letter-spacing:.06em;">Brouillons</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:.9rem .75rem;text-align:center;">
                            <div style="font-size:1.8rem;font-weight:800;line-height:1;"><?= number_format($stats['failed'] ?? 0) ?></div>
                            <div style="font-size:.7rem;opacity:.75;margin-top:.2rem;text-transform:uppercase;letter-spacing:.06em;">Échecs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         KPI CARDS ROW
    ============================================================ -->
    <div class="kpi-grid">
        <a href="<?= base_url('admin/messagerie/messages?status=SENT') ?>" class="kpi-card kpi-sent">
            <div class="kpi-icon"><i class="fas fa-paper-plane"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= number_format($sent_messages ?? 0) ?></div>
                <div class="kpi-label">Messages Envoyés</div>
                <div class="kpi-sub">Statut SENT</div>
            </div>
        </a>
        <a href="<?= base_url('admin/messagerie/messages?status=DRAFT') ?>" class="kpi-card kpi-draft">
            <div class="kpi-icon"><i class="fas fa-pencil-alt"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= number_format($draft_messages ?? 0) ?></div>
                <div class="kpi-label">Brouillons</div>
                <div class="kpi-sub">En attente d'envoi</div>
            </div>
        </a>
        <a href="<?= base_url('admin/messagerie/messages') ?>" class="kpi-card kpi-total">
            <div class="kpi-icon"><i class="fas fa-envelope"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= number_format($stats['total'] ?? 0) ?></div>
                <div class="kpi-label">Total Messages</div>
                <div class="kpi-sub">Toutes catégories</div>
            </div>
        </a>
        <a href="<?= base_url('admin/messagerie/templates') ?>" class="kpi-card kpi-tpl">
            <div class="kpi-icon"><i class="fas fa-file-alt"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= number_format(count($message_templates ?? [])) ?></div>
                <div class="kpi-label">Modèles</div>
                <div class="kpi-sub">Templates actifs</div>
            </div>
        </a>
    </div>

    <!-- ============================================================
         QUICK ACTIONS
    ============================================================ -->
    <div class="msg-card">
        <div class="msg-card-header">
            <div class="msg-card-header-title">
                <div class="icon-badge"><i class="fas fa-bolt"></i></div>
                Actions Rapides
            </div>
        </div>
        <div class="msg-card-body">
            <div class="qa-grid">
                <a href="<?= base_url('admin/messagerie/compose') ?>" class="qa-btn">
                    <div class="qa-icon c1"><i class="fas fa-plus"></i></div>
                    <span>Nouveau Message</span>
                </a>
                <a href="<?= base_url('admin/messagerie/messages') ?>" class="qa-btn">
                    <div class="qa-icon c2"><i class="fas fa-inbox"></i></div>
                    <span>Journal Messages</span>
                </a>
                <a href="<?= base_url('admin/messagerie/templates') ?>" class="qa-btn">
                    <div class="qa-icon c3"><i class="fas fa-file-alt"></i></div>
                    <span>Modèles</span>
                </a>
                <a href="<?= base_url('admin/messagerie/bulletins') ?>" class="qa-btn">
                    <div class="qa-icon c4"><i class="fas fa-graduation-cap"></i></div>
                    <span>Bulletins Scolaires</span>
                </a>
                <a href="<?= base_url('admin/messagerie/discipline') ?>" class="qa-btn">
                    <div class="qa-icon c5"><i class="fas fa-exclamation-triangle"></i></div>
                    <span>Notifications Discipline</span>
                </a>
                <a href="<?= base_url('admin/messagerie/settings') ?>" class="qa-btn">
                    <div class="qa-icon c6"><i class="fas fa-cog"></i></div>
                    <span>Configuration</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================================
         RECENT MESSAGES + TEMPLATES (two-column layout)
    ============================================================ -->
    <div class="columns is-variable is-4">

        <!-- Recent Messages Table -->
        <div class="column is-8">
            <div class="msg-card" style="height:100%;">
                <div class="msg-card-header">
                    <div class="msg-card-header-title">
                        <div class="icon-badge"><i class="fas fa-clock"></i></div>
                        Messages Récents
                        <span style="background:#eee8ff;color:#5a35c5;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;">
                            <?= count($recent_messages ?? []) ?>
                        </span>
                    </div>
                    <a href="<?= base_url('admin/messagerie/messages') ?>" class="button is-small" style="border:1.5px solid #e0d9ff;color:#667eea;border-radius:8px;font-weight:600;">
                        <span class="icon is-small"><i class="fas fa-list"></i></span>
                        <span>Tout voir</span>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <?php if (!empty($recent_messages)): ?>
                    <table class="msg-table">
                        <thead>
                            <tr>
                                <th>Sujet</th>
                                <th>Destinataires</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_messages as $msg): ?>
                            <tr>
                                <td>
                                    <div class="msg-title-main"><?= esc($msg['title']) ?></div>
                                    <div class="msg-title-preview"><?= esc(mb_substr($msg['content'], 0, 70)) ?>…</div>
                                </td>
                                <td>
                                    <?php
                                    $rcptMap = [
                                        'ALL'      => ['cls' => 'rcpt-all',      'icon' => 'broadcast-tower', 'lbl' => 'Tous'],
                                        'STUDENTS' => ['cls' => 'rcpt-students', 'icon' => 'user-graduate',   'lbl' => 'Élèves'],
                                        'PARENTS'  => ['cls' => 'rcpt-parents',  'icon' => 'users',           'lbl' => 'Parents'],
                                        'STAFF'    => ['cls' => 'rcpt-staff',    'icon' => 'user-tie',        'lbl' => 'Personnel'],
                                        'SPECIFIC' => ['cls' => 'rcpt-specific', 'icon' => 'user',            'lbl' => 'Spécifique'],
                                    ];
                                    $rt = $rcptMap[$msg['recipient_type']] ?? ['cls' => 'rcpt-specific', 'icon' => 'user', 'lbl' => esc($msg['recipient_type'])];
                                    ?>
                                    <span class="rcpt-badge <?= $rt['cls'] ?>">
                                        <i class="fas fa-<?= $rt['icon'] ?>" style="font-size:.65rem;"></i>
                                        <?= $rt['lbl'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $stMap = [
                                        'SENT'      => ['cls' => 'badge-sent',      'lbl' => 'Envoyé'],
                                        'DRAFT'     => ['cls' => 'badge-draft',     'lbl' => 'Brouillon'],
                                        'DELIVERED' => ['cls' => 'badge-delivered', 'lbl' => 'Livré'],
                                        'FAILED'    => ['cls' => 'badge-failed',    'lbl' => 'Échec'],
                                    ];
                                    $st = $stMap[$msg['status']] ?? ['cls' => 'badge-draft', 'lbl' => esc($msg['status'])];
                                    ?>
                                    <span class="status-badge <?= $st['cls'] ?>"><?= $st['lbl'] ?></span>
                                </td>
                                <td style="white-space:nowrap;font-size:.78rem;color:#888;">
                                    <?= date('d/m/Y', strtotime($msg['created_at'])) ?>
                                    <br><span style="font-size:.7rem;"><?= date('H:i', strtotime($msg['created_at'])) ?></span>
                                </td>
                                <td>
                                    <div class="buttons are-small mb-0">
                                        <a href="<?= base_url('admin/messagerie/messages/' . $msg['id'] . '/view') ?>"
                                           class="button is-light is-small" title="Voir" style="border-radius:7px;">
                                            <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                        </a>
                                        <?php if ($msg['status'] === 'DRAFT'): ?>
                                        <a href="<?= base_url('admin/messagerie/messages/' . $msg['id'] . '/resend') ?>"
                                           class="button is-warning is-light is-small" title="Renvoyer" style="border-radius:7px;">
                                            <span class="icon is-small"><i class="fas fa-paper-plane"></i></span>
                                        </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('admin/messagerie/messages/' . $msg['id'] . '/delete') ?>"
                                           class="button is-danger is-light is-small" title="Supprimer" style="border-radius:7px;"
                                           onclick="return confirm('Supprimer ce message ?')">
                                            <span class="icon is-small"><i class="fas fa-trash"></i></span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <span>Aucun message pour le moment</span>
                        <a href="<?= base_url('admin/messagerie/compose') ?>" class="button is-small is-primary mt-2" style="border-radius:8px;">
                            <span class="icon is-small"><i class="fas fa-plus"></i></span>
                            <span>Créer le premier message</span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Templates Sidebar -->
        <div class="column is-4">
            <div class="msg-card" style="height:100%;">
                <div class="msg-card-header">
                    <div class="msg-card-header-title">
                        <div class="icon-badge" style="background:linear-gradient(135deg,#3d8bff,#2070d8);"><i class="fas fa-file-alt"></i></div>
                        Modèles de Messages
                        <span style="background:#e6f0ff;color:#1a50aa;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;">
                            <?= count($message_templates ?? []) ?>
                        </span>
                    </div>
                    <a href="<?= base_url('admin/messagerie/templates/create') ?>"
                       class="button is-small" style="border:1.5px solid #bde0ff;color:#3d8bff;border-radius:8px;font-weight:600;">
                        <span class="icon is-small"><i class="fas fa-plus"></i></span>
                        <span>Nouveau</span>
                    </a>
                </div>
                <div class="msg-card-body">
                    <?php if (!empty($message_templates)): ?>
                    <div class="tpl-list">
                        <?php foreach ($message_templates as $tpl): ?>
                        <div class="tpl-item">
                            <div class="tpl-item-name">
                                <i class="fas fa-file-alt" style="font-size:.75rem;margin-right:.35rem;opacity:.55;"></i>
                                <?= esc($tpl['name']) ?>
                            </div>
                            <div class="tpl-item-subject"><?= esc($tpl['type'] ?? 'Général') ?></div>
                            <div class="tpl-item-preview"><?= esc(mb_substr($tpl['content'], 0, 90)) ?>…</div>
                            <div class="buttons are-small mt-3 mb-0">
                                <a href="<?= base_url('admin/messagerie/template/' . ($tpl['id'] ?? '')) ?>"
                                   class="button is-small is-light" style="border-radius:7px;">
                                    <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                    <span>Voir</span>
                                </a>
                                <a href="<?= base_url('admin/messagerie/compose?template=' . ($tpl['id'] ?? '')) ?>"
                                   class="button is-small" style="background:#667eea;color:#fff;border-radius:7px;border:none;">
                                    <span class="icon is-small"><i class="fas fa-paper-plane"></i></span>
                                    <span>Utiliser</span>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-state" style="padding:1.5rem .5rem;">
                        <i class="fas fa-file-alt"></i>
                        <span>Aucun modèle créé</span>
                        <a href="<?= base_url('admin/messagerie/templates/create') ?>" class="button is-small is-info mt-2" style="border-radius:8px;">
                            <span class="icon is-small"><i class="fas fa-plus"></i></span>
                            <span>Créer un modèle</span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div><!-- /columns -->

</div><!-- /msg-dashboard -->
<?= $this->endSection() ?>




