<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .template-create-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 14px;
        padding: 1.3rem 1.55rem;
        color: #fff;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .8rem;
    }
    .template-create-hero .hero-title {
        margin: 0;
        line-height: 1.24;
        font-size: 1.34rem;
        font-weight: 800;
        color: #fff;
    }
    .template-create-hero .hero-subtitle {
        margin: .36rem 0 0;
        line-height: 1.48;
        font-size: .83rem;
        color: rgba(255,255,255,.88);
    }
    .pro-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,.06);
        margin-bottom: 1.1rem;
        overflow: hidden;
    }
    .pro-card .card-header {
        background: #fafafa;
        border-bottom: 1px solid #f1f1f1;
    }
    .pro-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
    }
    .pro-card .card-content {
        padding: 1.2rem 1.25rem;
    }
    .field .label {
        font-size: .78rem;
        color: #5a5a5a;
        letter-spacing: .02em;
        text-transform: uppercase;
        font-weight: 700;
    }
    .help-box {
        background: #fafbff;
        border: 1px solid #edf0ff;
        border-radius: 10px;
        padding: .85rem .95rem;
        font-size: .77rem;
        color: #666;
        margin-top: .55rem;
    }
    .preview-panel {
        background: linear-gradient(135deg, #f8fbff, #f9f7ff);
        border: 1px solid #ecebff;
        border-radius: 10px;
        padding: .85rem .9rem;
        font-size: .78rem;
        color: #4c4c4c;
        min-height: 110px;
        white-space: pre-wrap;
    }
    .preview-title {
        font-size: .74rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #7c7c7c;
        margin-bottom: .45rem;
        font-weight: 700;
    }
    .mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: .76rem;
        background: #f5f5f5;
        border-radius: 6px;
        padding: .03rem .28rem;
    }
    @media screen and (max-width: 768px) {
        .template-create-hero { padding: 1rem 1.05rem; }
        .template-create-hero .hero-title { font-size: 1.1rem; }
        .template-create-hero .hero-subtitle { font-size: .78rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="template-create-hero">
    <div>
        <h1 class="hero-title">Nouveau Template de Message</h1>
        <p class="hero-subtitle">Creation d'un modele standardise pour des communications educatives claires et reutilisables.</p>
    </div>
    <div class="buttons mb-0">
        <a href="<?= base_url('admin/messagerie/templates') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-arrow-left"></i></span>
            <span>Retour templates</span>
        </a>
    </div>
</div>

<div class="columns is-variable is-4">
    <div class="column is-8">
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-file-alt"></i></span>
                    Parametres du template
                </p>
            </header>
            <div class="card-content">
                <form method="POST" action="<?= base_url('admin/messagerie/templates/store') ?>">
                    <?= csrf_field() ?>

                    <div class="field">
                        <label class="label">Nom du template *</label>
                        <div class="control">
                            <input class="input <?= isset($errors['name']) ? 'is-danger' : '' ?>"
                                   type="text"
                                   name="name"
                                   value="<?= old('name') ?>"
                                   placeholder="Ex: Notification bulletin trimestriel"
                                   required>
                        </div>
                        <?php if (isset($errors['name'])): ?>
                            <p class="help is-danger"><?= $errors['name'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label class="label">Type de template *</label>
                        <div class="control">
                            <div class="select is-fullwidth <?= isset($errors['type']) ? 'is-danger' : '' ?>">
                                <select name="type" required>
                                    <option value="">Selectionner un type</option>
                                    <option value="SMS" <?= old('type') === 'SMS' ? 'selected' : '' ?>>SMS</option>
                                    <option value="EMAIL" <?= old('type') === 'EMAIL' ? 'selected' : '' ?>>Email</option>
                                    <option value="WHATSAPP" <?= old('type') === 'WHATSAPP' ? 'selected' : '' ?>>WhatsApp</option>
                                    <option value="NOTIFICATION" <?= old('type') === 'NOTIFICATION' ? 'selected' : '' ?>>Notification interne</option>
                                </select>
                            </div>
                        </div>
                        <?php if (isset($errors['type'])): ?>
                            <p class="help is-danger"><?= $errors['type'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label class="label">Objet du message *</label>
                        <div class="control">
                            <input class="input <?= isset($errors['subject']) ? 'is-danger' : '' ?>"
                                   type="text"
                                   name="subject"
                                   value="<?= old('subject') ?>"
                                   placeholder="Ex: Bulletin de notes - {student_name}"
                                   required>
                        </div>
                        <?php if (isset($errors['subject'])): ?>
                            <p class="help is-danger"><?= $errors['subject'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label class="label">Variables JSON (optionnel)</label>
                        <div class="control">
                            <input class="input" type="text" name="variables"
                                   value="<?= old('variables') ?>"
                                   placeholder='["student_name","parent_name","date"]'>
                        </div>
                        <div class="help-box">Renseignez une liste JSON des variables employees pour faciliter la gouvernance des modeles.</div>
                    </div>

                    <div class="field">
                        <label class="label">Contenu du template *</label>
                        <div class="control">
                            <textarea class="textarea <?= isset($errors['content']) ? 'is-danger' : '' ?>"
                                      name="content"
                                      rows="12"
                                      placeholder="Contenu du template avec variables..."
                                      required><?= old('content') ?></textarea>
                        </div>
                        <?php if (isset($errors['content'])): ?>
                            <p class="help is-danger"><?= $errors['content'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="is_active" value="1" <?= old('is_active') ? 'checked' : '' ?>>
                                Template actif
                            </label>
                        </div>
                    </div>

                    <div class="field is-grouped mt-3">
                        <div class="control">
                            <button type="submit" class="button" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;border-radius:8px;font-weight:700;">
                                <span class="icon"><i class="fas fa-save"></i></span>
                                <span>Sauvegarder</span>
                            </button>
                        </div>
                        <div class="control">
                            <a href="<?= base_url('admin/messagerie/templates') ?>" class="button is-light" style="border-radius:8px;">
                                <span>Annuler</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="column is-4">
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-code"></i></span>
                    Variables frequentes
                </p>
            </header>
            <div class="card-content">
                <div class="content">
                    <ul>
                        <li><span class="mono">{date}</span> Date actuelle</li>
                        <li><span class="mono">{time}</span> Heure actuelle</li>
                        <li><span class="mono">{school_name}</span> Nom etablissement</li>
                        <li><span class="mono">{student_name}</span> Nom eleve</li>
                        <li><span class="mono">{student_class}</span> Classe</li>
                        <li><span class="mono">{parent_name}</span> Nom parent</li>
                        <li><span class="mono">{parent_phone}</span> Telephone parent</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-list"></i></span>
                    Navigation rapide
                </p>
            </header>
            <div class="card-content">
                <div class="content">
                    <p class="has-text-grey">Accedez a la bibliotheque et reutilisez les modeles depuis l'ecran de composition.</p>
                    <a href="<?= base_url('admin/messagerie/templates') ?>" class="button is-small" style="background:#eef2ff;color:#415cb5;border:1px solid #d9e1ff;border-radius:8px;">
                        <span class="icon"><i class="fas fa-eye"></i></span>
                        <span>Voir tous les templates</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-question-circle"></i></span>
                    Aide
                </p>
            </header>
            <div class="card-content">
                <div class="content">
                    <h6>Conseils metier :</h6>
                    <ul>
                        <li>Utilisez des variables pour personnaliser le message.</li>
                        <li>Conservez un ton institutionnel et bienveillant.</li>
                        <li>Evitez les textes trop longs pour les canaux mobiles.</li>
                        <li>Validez le rendu dans composition avant diffusion massive.</li>
                    </ul>

                    <h6>Exemple de template :</h6>
                    <div class="box">
                        <p><strong>Bonjour {parent_name},</strong></p>
                        <p>Nous vous informons que {student_name} a obtenu la note de {grade} en {subject_name}.</p>
                        <p>Cordialement,<br>L'équipe pédagogique</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prévisualisation en temps réel
    const contentTextarea = document.querySelector('textarea[name="content"]');
    const subjectInput = document.querySelector('input[name="subject"]');
    
    // Fonction pour remplacer les variables par des exemples
    function previewTemplate() {
        let content = contentTextarea.value;
        let subject = subjectInput ? subjectInput.value : '';
        
        // Remplacer les variables par des exemples
        const variables = {
            '{date}': new Date().toLocaleDateString('fr-FR'),
            '{time}': new Date().toLocaleTimeString('fr-FR'),
            '{school_name}': 'LYCOL - KISSAI SCHOOL',
            '{admin_name}': 'Administrateur',
            '{student_name}': 'Jean Dupont',
            '{student_firstname}': 'Jean',
            '{student_class}': '6ème A',
            '{student_id}': '12345',
            '{parent_name}': 'M. Dupont',
            '{parent_firstname}': 'Pierre',
            '{parent_email}': 'pierre.dupont@email.com',
            '{parent_phone}': '+237 123 456 789',
            '{class_name}': '6ème A',
            '{subject_name}': 'Mathématiques',
            '{grade}': '15/20',
            '{exam_date}': '25/08/2025'
        };
        
        Object.keys(variables).forEach(variable => {
            content = content.replace(new RegExp(variable, 'g'), variables[variable]);
            subject = subject.replace(new RegExp(variable, 'g'), variables[variable]);
        });
        
        // Afficher la prévisualisation
        console.log('Prévisualisation du sujet:', subject);
        console.log('Prévisualisation du contenu:', content);
    }
    
    // Écouter les changements
    if (contentTextarea) {
        contentTextarea.addEventListener('input', previewTemplate);
    }
    if (subjectInput) {
        subjectInput.addEventListener('input', previewTemplate);
    }
});
</script>

<?= $this->endSection() ?>







