<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .compose-shell { display: flex; flex-direction: column; gap: 1.2rem; margin-bottom: 2rem; }
    .compose-shell .columns { align-items: flex-start; }
    .compose-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 18px;
        box-shadow: 0 16px 40px rgba(102, 126, 234, 0.28);
        color: #fff;
        padding: 1.9rem 2.1rem 1.55rem;
    }
    .compose-hero .eyebrow {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }
    .compose-hero .hero-title {
        color: #fff;
        line-height: 1.24;
        font-size: 1.55rem;
        font-weight: 800;
        margin: 0;
    }
    .compose-hero .hero-subtitle {
        color: rgba(255,255,255,.92);
        margin-top: .55rem;
        margin-bottom: 0;
        line-height: 1.55;
        font-size: .92rem;
    }

    .cmp-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,.06);
        overflow: hidden;
    }
    .cmp-card-header {
        padding: .9rem 1.2rem;
        border-bottom: 1px solid #f2f2f2;
        background: #fafafe;
        font-size: .92rem;
        font-weight: 700;
        color: #363636;
    }
    .cmp-card-body { padding: 1.2rem; }

    .label {
        font-size: .73rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #6d6d6d;
    }
    .input, .textarea, .select select { border-radius: 8px; }

    .btn-main {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
    }
    .btn-main:hover { color: #fff; }

    .tpl-item {
        border: 1px solid #ece9ff;
        border-radius: 10px;
        background: #faf9ff;
        padding: .8rem .9rem;
        margin-bottom: .7rem;
    }
    .tpl-name { font-size: .85rem; font-weight: 700; color: #43308f; margin-bottom: .15rem; }
    .tpl-type { font-size: .68rem; color: #866fd6; text-transform: uppercase; letter-spacing: .08em; margin-bottom: .35rem; }
    .tpl-preview { font-size: .75rem; color: #888; line-height: 1.45; margin-bottom: .5rem; }
    .meta-line { font-size: .78rem; color: #8a8a8a; margin-top: .35rem; }
    .sidebar-stack { display: flex; flex-direction: column; gap: 1rem; }

    @media screen and (max-width: 1023px) {
        .compose-shell { gap: 1rem; }
        .compose-hero { padding: 1.4rem 1.2rem 1.15rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="compose-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/messagerie') ?>">Messagerie</a></li>
            <li class="is-active"><a href="#" aria-current="page">Composer</a></li>
        </ul>
    </nav>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger is-light"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <section class="compose-hero">
        <p class="eyebrow"><i class="fas fa-pen" style="margin-right:6px;"></i>Communication institutionnelle</p>
        <h1 class="hero-title">Composer un message</h1>
        <p class="hero-subtitle">Préparez des communications ciblées aux élèves, parents et personnel avec support des templates pédagogiques.</p>
    </section>

    <div class="columns is-variable is-4 is-multiline">
        <div class="column is-8-desktop is-12-tablet">
            <div class="cmp-card">
                <div class="cmp-card-header"><i class="fas fa-edit" style="margin-right:6px;"></i>Rédaction</div>
                <div class="cmp-card-body">
                    <form method="POST" action="<?= base_url('admin/messagerie/messages/store') ?>">
                        <?= csrf_field() ?>
                        
                        <div class="field">
                            <label class="label">Titre du message *</label>
                            <div class="control">
                                <input class="input <?= isset($errors['title']) ? 'is-danger' : '' ?>"
                                    type="text"
                                    name="title"
                                    value="<?= old('title', $selected_template['subject'] ?? '') ?>"
                                    placeholder="Ex: Rappel des évaluations du 3e trimestre"
                                    required>
                            </div>
                            <?php if (isset($errors['title'])): ?>
                                <p class="help is-danger"><?= $errors['title'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field">
                            <label class="label">Type de destinataire *</label>
                            <div class="control">
                                <div class="select is-fullwidth <?= isset($errors['recipient_type']) ? 'is-danger' : '' ?>">
                                    <select name="recipient_type" required>
                                        <option value="">Sélectionner le type de destinataire</option>
                                        <option value="ALL" <?= old('recipient_type') === 'ALL' ? 'selected' : '' ?>>Tous les utilisateurs</option>
                                        <option value="STUDENTS" <?= old('recipient_type') === 'STUDENTS' ? 'selected' : '' ?>>Tous les élèves</option>
                                        <option value="PARENTS" <?= old('recipient_type') === 'PARENTS' ? 'selected' : '' ?>>Tous les parents</option>
                                        <option value="STAFF" <?= old('recipient_type') === 'STAFF' ? 'selected' : '' ?>>Tout le personnel</option>
                                        <option value="SPECIFIC" <?= old('recipient_type') === 'SPECIFIC' ? 'selected' : '' ?>>Destinataires spécifiques</option>
                                    </select>
                                </div>
                            </div>
                            <?php if (isset($errors['recipient_type'])): ?>
                                <p class="help is-danger"><?= $errors['recipient_type'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field" id="specific-recipients" style="display: none;">
                            <label class="label">Destinataires spécifiques</label>
                            <div class="control">
                                <textarea class="textarea <?= isset($errors['recipient_ids']) ? 'is-danger' : '' ?>"
                                          name="recipient_ids"
                                          placeholder="Entrez les IDs des destinataires séparés par des virgules (ex: 1,2,3)"><?= old('recipient_ids') ?></textarea>
                            </div>
                            <p class="help">Entrez les IDs des utilisateurs séparés par des virgules</p>
                            <?php if (isset($errors['recipient_ids'])): ?>
                                <p class="help is-danger"><?= $errors['recipient_ids'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field">
                            <label class="label">Contenu du message *</label>
                            <div class="control">
                                <textarea class="textarea <?= isset($errors['content']) ? 'is-danger' : '' ?>"
                                          id="message-content"
                                          name="content"
                                          rows="10"
                                          placeholder="Contenu du message..."
                                          required><?= old('content', $selected_template['content'] ?? '') ?></textarea>
                            </div>
                            <p class="meta-line">Longueur du message: <strong id="content-length">0</strong> caractères</p>
                            <?php if (isset($errors['content'])): ?>
                                <p class="help is-danger"><?= $errors['content'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field">
                            <div class="control">
                                <label class="checkbox">
                                    <input type="checkbox" name="send_immediately" value="1">
                                    Envoyer immédiatement
                                </label>
                            </div>
                            <p class="help">Si non coché, le message sera sauvegardé comme brouillon</p>
                        </div>

                        <div class="field is-grouped">
                            <div class="control">
                                <button type="submit" class="button btn-main">
                                    <span class="icon"><i class="fas fa-save"></i></span>
                                    <span>Enregistrer</span>
                                </button>
                            </div>
                            <div class="control">
                                <a href="<?= base_url('admin/messagerie') ?>" class="button is-light">
                                    <span>Annuler</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4-desktop is-12-tablet">
            <div class="sidebar-stack">
                <div class="cmp-card">
                    <div class="cmp-card-header"><i class="fas fa-file-alt" style="margin-right:6px;"></i>Templates disponibles</div>
                    <div class="cmp-card-body">
                        <?php if (!empty($templates)): ?>
                            <?php foreach ($templates as $template): ?>
                                <div class="tpl-item">
                                    <div class="tpl-name"><?= esc($template['name']) ?></div>
                                    <div class="tpl-type"><?= esc($template['type'] ?? 'N/A') ?></div>
                                    <div class="tpl-preview"><?= esc(substr($template['content'], 0, 110)) ?>...</div>
                                    <button class="button is-small is-info"
                                            onclick="useTemplate(<?= htmlspecialchars(json_encode($template)) ?>)">
                                        <span class="icon"><i class="fas fa-copy"></i></span>
                                        <span>Utiliser</span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="has-text-grey">Aucun template disponible</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="cmp-card">
                    <div class="cmp-card-header"><i class="fas fa-question-circle" style="margin-right:6px;"></i>Aide composition</div>
                    <div class="cmp-card-body">
                        <div class="content">
                            <h6>Variables disponibles :</h6>
                            <ul>
                                <li><code>{nom}</code> - Nom de l'élève</li>
                                <li><code>{prenom}</code> - Prénom de l'élève</li>
                                <li><code>{classe}</code> - Classe de l'élève</li>
                                <li><code>{date}</code> - Date actuelle</li>
                            </ul>
                            
                            <h6>Types de destinataires :</h6>
                            <ul>
                                <li><strong>Tous</strong> : Envoi à tous les utilisateurs</li>
                                <li><strong>Élèves</strong> : Envoi à tous les élèves</li>
                                <li><strong>Parents</strong> : Envoi à tous les parents</li>
                                <li><strong>Personnel</strong> : Envoi au personnel</li>
                                <li><strong>Spécifique</strong> : Envoi à des utilisateurs spécifiques</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const recipientTypeSelect = document.querySelector('select[name="recipient_type"]');
    const specificRecipientsDiv = document.getElementById('specific-recipients');
    const contentInput = document.getElementById('message-content');
    const contentLength = document.getElementById('content-length');
    
    recipientTypeSelect.addEventListener('change', function() {
        if (this.value === 'SPECIFIC') {
            specificRecipientsDiv.style.display = 'block';
        } else {
            specificRecipientsDiv.style.display = 'none';
        }
    });
    
    // Initialiser l'affichage
    if (recipientTypeSelect.value === 'SPECIFIC') {
        specificRecipientsDiv.style.display = 'block';
    }

    const refreshCount = function() {
        if (!contentInput || !contentLength) {
            return;
        }
        contentLength.textContent = (contentInput.value || '').length;
    };

    if (contentInput) {
        contentInput.addEventListener('input', refreshCount);
    }
    refreshCount();

    document.querySelectorAll('.notification .delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const notice = btn.closest('.notification');
            if (notice) {
                notice.remove();
            }
        });
    });
});

function useTemplate(template) {
    document.querySelector('input[name="title"]').value = template.subject || template.name || '';
    const contentArea = document.querySelector('textarea[name="content"]');
    contentArea.value = template.content || '';
    const count = document.getElementById('content-length');
    if (count) {
        count.textContent = (contentArea.value || '').length;
    }
}
</script>

<?= $this->endSection() ?>







