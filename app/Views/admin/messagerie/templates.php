<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .tpl-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 14px;
        padding: 1.35rem 1.6rem;
        color: #fff;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .8rem;
    }
    .tpl-hero .hero-title {
        margin: 0;
        line-height: 1.24;
        font-size: 1.34rem;
        font-weight: 800;
        color: #fff;
    }
    .tpl-hero .hero-subtitle {
        margin: .35rem 0 0;
        line-height: 1.5;
        font-size: .84rem;
        color: rgba(255,255,255,.88);
    }

    .stat-card,
    .pro-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,.06);
        margin-bottom: 1.1rem;
        overflow: hidden;
    }
    .stat-card .card-content { padding: 1rem 1.1rem; }
    .stat-label {
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #8a8a8a;
        font-size: .72rem;
        font-weight: 700;
    }
    .stat-value {
        font-size: 1.55rem;
        font-weight: 800;
        margin-top: .32rem;
        line-height: 1;
        color: #2f2f2f;
    }
    .stat-accent-success { color: #1d8d57; }
    .stat-accent-info { color: #1f6dd8; }
    .stat-accent-warning { color: #c57b00; }

    .pro-card .card-header {
        background: #fafafa;
        border-bottom: 1px solid #f0f0f0;
        padding: .9rem 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pro-card .card-header-title {
        margin: 0;
        font-size: .92rem;
        font-weight: 700;
        color: #353535;
        display: flex;
        align-items: center;
        gap: .45rem;
    }
    .pro-card .card-content { padding: 1.1rem 1.2rem; }

    .pro-table { width: 100%; border-collapse: collapse; }
    .pro-table thead th {
        padding: .68rem .85rem;
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #888;
        font-weight: 700;
        border-bottom: 2px solid #f1f1f1;
        white-space: nowrap;
    }
    .pro-table tbody td {
        padding: .78rem .85rem;
        border-bottom: 1px solid #f4f4f4;
        vertical-align: middle;
        font-size: .86rem;
    }
    .pro-table tbody tr:hover td { background: #fafbff; }
    .pro-table tbody tr:last-child td { border-bottom: none; }

    .tpl-name {
        font-weight: 700;
        color: #2f2f2f;
        margin: 0;
        line-height: 1.2;
    }
    .tpl-id {
        color: #9a9a9a;
        font-size: .73rem;
        margin-top: .18rem;
    }
    .tpl-subject {
        font-weight: 600;
        color: #404040;
        margin: 0;
    }
    .tpl-preview {
        color: #999;
        font-size: .74rem;
        margin-top: .14rem;
        max-width: 320px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        border-radius: 20px;
        padding: .22rem .62rem;
        font-size: .69rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .chip-type-email { background: #e8f2ff; color: #205fb8; border-color: #bdd6ff; }
    .chip-type-sms { background: #efe8ff; color: #653abf; border-color: #d4c2ff; }
    .chip-type-whatsapp { background: #e8f9ef; color: #1f7a4f; border-color: #b9e9cc; }
    .chip-type-notification { background: #fff4e6; color: #a76400; border-color: #ffd9a8; }
    .chip-active { background: #e6f9f0; color: #1a7a4a; border-color: #b3e8cd; }
    .chip-inactive { background: #fdecea; color: #a32010; border-color: #f2bbb5; }

    .tiny-note {
        margin-top: .45rem;
        color: #8a8a8a;
        font-size: .73rem;
    }

    @media screen and (max-width: 768px) {
        .tpl-hero { padding: 1.05rem 1.08rem; }
        .tpl-hero .hero-title { font-size: 1.1rem; }
        .tpl-hero .hero-subtitle { font-size: .78rem; }
        .pro-table thead { display: none; }
        .pro-table,
        .pro-table tbody,
        .pro-table tr,
        .pro-table td {
            display: block;
            width: 100%;
        }
        .pro-table tr {
            border-bottom: 1px solid #ececec;
            padding: .5rem 0;
        }
        .pro-table td {
            border: none;
            padding: .28rem .1rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="tpl-hero">
    <div>
        <h1 class="hero-title">Gestion des Templates</h1>
        <p class="hero-subtitle">Bibliotheque de modeles pedagogiques reutilisables pour SMS, email, WhatsApp et notifications internes.</p>
    </div>
    <div class="buttons mb-0">
        <a href="<?= base_url('admin/messagerie') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-arrow-left"></i></span>
            <span>Retour</span>
        </a>
        <a href="<?= base_url('admin/messagerie/templates/create') ?>" class="button is-small" style="background:#ffb347;color:#402100;border:none;border-radius:8px;font-weight:700;">
            <span class="icon"><i class="fas fa-plus"></i></span>
            <span>Nouveau Template</span>
        </a>
    </div>
</div>

<?php
$templateList = $templates ?? [];
$totalTemplates = count($templateList);
$activeTemplates = count(array_filter($templateList, static function ($t) {
    return (int) ($t['is_active'] ?? 0) === 1;
}));
$inactiveTemplates = max(0, $totalTemplates - $activeTemplates);
$recentTemplates = count(array_filter($templateList, static function ($t) {
    return isset($t['created_at']) && strtotime((string) $t['created_at']) > strtotime('-7 days');
}));
?>

<div class="columns is-variable is-3">
    <div class="column is-3">
        <div class="stat-card">
            <div class="card-content">
                <p class="stat-label">Total Templates</p>
                <p class="stat-value"><?= $totalTemplates ?></p>
            </div>
        </div>
    </div>
    <div class="column is-3">
        <div class="stat-card">
            <div class="card-content">
                <p class="stat-label">Actifs</p>
                <p class="stat-value stat-accent-success"><?= $activeTemplates ?></p>
            </div>
        </div>
    </div>
    <div class="column is-3">
        <div class="stat-card">
            <div class="card-content">
                <p class="stat-label">Inactifs</p>
                <p class="stat-value stat-accent-info"><?= $inactiveTemplates ?></p>
            </div>
        </div>
    </div>
    <div class="column is-3">
        <div class="stat-card">
            <div class="card-content">
                <p class="stat-label">Recents (7 jours)</p>
                <p class="stat-value stat-accent-warning"><?= $recentTemplates ?></p>
            </div>
        </div>
    </div>
</div>

<div class="pro-card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="fas fa-filter"></i></span>
            Filtres de recherche
        </p>
    </header>
    <div class="card-content">
        <form method="GET" action="<?= base_url('admin/messagerie/templates') ?>">
            <div class="columns is-variable is-3">
                <div class="column is-3">
                    <div class="field">
                        <label class="label is-small">Type de template</label>
                        <div class="control">
                            <div class="select is-small is-fullwidth">
                                <select name="type">
                                    <option value="">Tous les types</option>
                                    <option value="SMS" <?= ($type ?? '') === 'SMS' ? 'selected' : '' ?>>SMS</option>
                                    <option value="EMAIL" <?= ($type ?? '') === 'EMAIL' ? 'selected' : '' ?>>Email</option>
                                    <option value="WHATSAPP" <?= ($type ?? '') === 'WHATSAPP' ? 'selected' : '' ?>>WhatsApp</option>
                                    <option value="NOTIFICATION" <?= ($type ?? '') === 'NOTIFICATION' ? 'selected' : '' ?>>Notification</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="field">
                        <label class="label is-small">Statut</label>
                        <div class="control">
                            <div class="select is-small is-fullwidth">
                                <select name="status">
                                    <option value="">Tous les statuts</option>
                                    <option value="1" <?= ($status ?? '') === '1' ? 'selected' : '' ?>>Actif</option>
                                    <option value="0" <?= ($status ?? '') === '0' ? 'selected' : '' ?>>Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label is-small">Recherche</label>
                        <div class="control has-icons-left">
                            <input class="input is-small" type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Nom, sujet, contenu...">
                            <span class="icon is-small is-left"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <div class="column is-2">
                    <div class="field">
                        <label class="label is-small">&nbsp;</label>
                        <div class="control">
                            <button type="submit" class="button is-small is-fullwidth" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;border-radius:8px;font-weight:700;">
                                <span class="icon"><i class="fas fa-search"></i></span>
                                <span>Filtrer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="pro-card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="fas fa-layer-group"></i></span>
            Bibliotheque des templates
            <span class="chip" style="background:#eee8ff;color:#5a35c5;border-color:#ddd0ff;margin-left:.35rem;"><?= $totalTemplates ?></span>
        </p>
    </header>
    <div class="card-content" style="padding-top:.55rem;">
        <div style="overflow-x:auto;">
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Sujet</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Utilisation</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($templateList)): ?>
                        <?php foreach ($templateList as $template): ?>
                        <tr>
                            <td>
                                <div>
                                    <p class="tpl-name"><?= esc($template['name']) ?></p>
                                    <p class="tpl-id">ID: <?= (int) $template['id'] ?></p>
                                </div>
                            </td>
                            <td>
                                <p class="tpl-subject"><?= esc($template['subject'] ?? 'Sans objet') ?></p>
                                <p class="tpl-preview"><?= esc(mb_substr((string) ($template['content'] ?? ''), 0, 72)) ?>...</p>
                            </td>
                            <td>
                                <?php
                                $typeClass = 'chip-type-notification';
                                $typeText = $template['type'] ?? 'N/A';
                                $typeIcon = 'bell';
                                $typeIconPrefix = 'fas';
                                switch ($template['type'] ?? '') {
                                    case 'EMAIL':
                                        $typeClass = 'chip-type-email';
                                        $typeText = 'Email';
                                        $typeIcon = 'envelope';
                                        break;
                                    case 'SMS':
                                        $typeClass = 'chip-type-sms';
                                        $typeText = 'SMS';
                                        $typeIcon = 'comment-dots';
                                        break;
                                    case 'WHATSAPP':
                                        $typeClass = 'chip-type-whatsapp';
                                        $typeText = 'WhatsApp';
                                        $typeIcon = 'whatsapp';
                                        $typeIconPrefix = 'fab';
                                        break;
                                    case 'NOTIFICATION':
                                        $typeClass = 'chip-type-notification';
                                        $typeText = 'Notification';
                                        $typeIcon = 'bell';
                                        $typeIconPrefix = 'fas';
                                        break;
                                }
                                ?>
                                <span class="chip <?= $typeClass ?>">
                                    <i class="<?= $typeIconPrefix ?> fa-<?= $typeIcon ?>" style="font-size:.63rem;"></i>
                                    <?= esc($typeText) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($template['is_active'] ?? false): ?>
                                    <span class="chip chip-active">Actif</span>
                                <?php else: ?>
                                    <span class="chip chip-inactive">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-weight:700;color:#1f6dd8;"><?= (int) ($template['usage_count'] ?? 0) ?></span>
                                <span style="color:#8f8f8f;font-size:.75rem;">fois</span>
                            </td>
                            <td style="white-space:nowrap;color:#777;font-size:.8rem;"><?= isset($template['created_at']) ? date('d/m/Y H:i', strtotime($template['created_at'])) : 'N/A' ?></td>
                            <td>
                                <div class="buttons are-small mb-0">
                                    <a href="<?= base_url('admin/messagerie/compose?template_id=' . (int) $template['id']) ?>" class="button is-small" style="background:#23b26d;color:#fff;border:none;border-radius:8px;" title="Utiliser ce template">
                                        <span class="icon is-small"><i class="fas fa-paper-plane"></i></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="has-text-centered">
                                <div style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.4rem;color:#b0b0b0;">
                                    <i class="fas fa-folder-open" style="font-size:2rem;opacity:.35;"></i>
                                    <p>Aucun template ne correspond aux filtres</p>
                                </div>
                                <a href="<?= base_url('admin/messagerie/templates/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;border-radius:8px;">
                                    <span class="icon"><i class="fas fa-plus"></i></span>
                                    <span>Creer un template</span>
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="pro-card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="fas fa-info-circle"></i></span>
            Guide rapide des variables
        </p>
    </header>
    <div class="card-content">
        <div class="content">
            <h6>Variables courantes :</h6>
            <ul>
                <li>{name} : Nom du destinataire</li>
                <li>{firstname} : Prenom du destinataire</li>
                <li>{email} : Email destinataire</li>
                <li>{phone} : Telephone destinataire</li>
                <li>{date} : Date actuelle</li>
                <li>{time} : Heure actuelle</li>
                <li>{school_name} : Nom de l'etablissement</li>
            </ul>

            <div class="notification is-info">
                <p><strong>Note:</strong> Les templates actifs sont disponibles dans l'ecran de composition pour accelerer les communications administratives et pedagogiques.</p>
            </div>
            <p class="tiny-note">Conseil metier: privilegier des formulations courtes, explicites et contextuelles pour les parents d'eleves.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>







