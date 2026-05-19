<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .bul-shell{display:flex;flex-direction:column;gap:1.2rem;margin-bottom:2rem}
    .bul-hero{background:linear-gradient(135deg,#7a2f2f 0%,#b34a3c 58%,#e28a57 100%);border-radius:18px;box-shadow:0 18px 42px rgba(122,47,47,.26);color:#fff;padding:1.9rem 2rem 1.55rem}
    .bul-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.8;margin-bottom:.45rem}
    .bul-hero .htitle{font-size:1.85rem;font-weight:800;line-height:1.22;color:#fff;margin:0}
    .bul-hero .hsubtitle{font-size:.9rem;line-height:1.6;color:rgba(255,255,255,.92);margin-top:.45rem}

    .bul-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}
    .bul-card-h{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#fff8f5;font-size:.92rem;font-weight:700;color:#363636}
    .bul-card-b{padding:1.2rem}
    .label{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:#6d6d6d}
    .input,.select select,.textarea{border-radius:8px}
    .btn-main{background:linear-gradient(135deg,#7a2f2f,#b34a3c);color:#fff;border:none;border-radius:8px;font-weight:700}

    .kpi-mini{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.7rem;margin-top:1rem}
    .kpi-mini article{background:#fff;border-radius:10px;padding:.65rem .8rem;border:1px solid #f2f2f2}
    .kpi-mini .k{font-size:.68rem;color:#888;text-transform:uppercase;letter-spacing:.08em}
    .kpi-mini .v{font-size:1.1rem;font-weight:800;color:#2f2f2f}

    @media (max-width:900px){.kpi-mini{grid-template-columns:1fr}}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bul-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/messagerie') ?>">Messagerie</a></li>
            <li class="is-active"><a href="#" aria-current="page">Envoi de bulletins</a></li>
        </ul>
    </nav>

    <section class="bul-hero">
        <p class="eyebrow"><i class="fas fa-graduation-cap" style="margin-right:6px;"></i>Communication scolaire</p>
        <h1 class="htitle">Envoi des Bulletins</h1>
        <p class="hsubtitle">Diffusion multicanale des bulletins vers les familles: SMS, WhatsApp Business et Email, avec suivi opérationnel.</p>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-success is-light"><button class="delete"></button><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger is-light"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="bul-card">
                <div class="bul-card-h"><i class="fas fa-paper-plane" style="margin-right:6px;"></i>Campagne d'envoi</div>
                <div class="bul-card-b">
                    <form method="POST" action="<?= base_url('admin/messagerie/send-bulletin/process') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Classe</label>
                                <div class="control">
                                    <div class="select is-fullwidth">
                                        <select name="class_id" required>
                                            <option value="">Sélectionner une classe</option>
                                            <?php foreach ($classes as $class): ?>
                                                <option value="<?= $class['id'] ?>"><?= esc($class['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Période Académique</label>
                                <div class="control">
                                    <div class="select is-fullwidth">
                                        <select name="period_id" required>
                                            <option value="">Sélectionner une période</option>
                                            <?php foreach ($periods as $period): ?>
                                                <option value="<?= $period['id'] ?>"><?= esc($period['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Canal d'envoi</label>
                        <div class="control">
                            <label class="radio">
                                <input type="radio" name="channel" value="sms" checked>
                                SMS
                            </label>
                            <label class="radio">
                                <input type="radio" name="channel" value="whatsapp">
                                WhatsApp Business
                            </label>
                            <label class="radio">
                                <input type="radio" name="channel" value="email">
                                Email
                            </label>
                            <label class="radio">
                                <input type="radio" name="channel" value="both">
                                SMS + WhatsApp
                            </label>
                            <label class="radio">
                                <input type="radio" name="channel" value="all">
                                Tous les canaux
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Template de message</label>
                        <div class="control">
                            <textarea class="textarea" name="message_template" rows="6" 
                                      placeholder="Template du message pour l'envoi de bulletins..." required>Bonjour {parent_name},

Les bulletins de {student_name} pour la période {period_name} sont disponibles.

Moyenne générale : {average}
Rang : {rank}/{total_students}

Consultez le bulletin complet sur votre espace parent.

Cordialement,
L'équipe pédagogique</textarea>
                        </div>
                        <p class="help">Variables disponibles : {parent_name}, {student_name}, {period_name}, {average}, {rank}, {total_students}</p>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="include_attachments" value="1">
                                Inclure le bulletin en pièce jointe (WhatsApp uniquement)
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="send_reminder" value="1">
                                Envoyer un rappel après 3 jours si non consulté
                            </label>
                        </div>
                    </div>

                    <div class="field is-grouped mt-4">
                        <div class="control">
                            <button type="submit" class="button btn-main">
                                <span class="icon"><i class="fas fa-paper-plane"></i></span>
                                <span>Envoyer les Bulletins</span>
                            </button>
                        </div>
                        <div class="control">
                            <button type="button" class="button is-info" onclick="previewMessage()">
                                <span class="icon"><i class="fas fa-eye"></i></span>
                                <span>Aperçu</span>
                            </button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="bul-card">
                <div class="bul-card-h"><i class="fas fa-chart-bar" style="margin-right:6px;"></i>Indicateurs de diffusion</div>
                <div class="bul-card-b">
                <div class="content">
                    <div class="level">
                        <div class="level-item has-text-centered">
                            <div>
                                <p class="heading">Bulletins envoyés ce mois</p>
                                <p class="title">1,234</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="level">
                        <div class="level-item has-text-centered">
                            <div>
                                <p class="heading">Taux de livraison</p>
                                <p class="title has-text-success">98.5%</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="level">
                        <div class="level-item has-text-centered">
                            <div>
                                <p class="heading">Taux de consultation</p>
                                <p class="title has-text-info">87.2%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kpi-mini">
                    <article><p class="k">Canaux actifs</p><p class="v">SMS/WA/Email</p></article>
                    <article><p class="k">Périmètre</p><p class="v">Parents</p></article>
                    <article><p class="k">Conformité</p><p class="v">Traçable</p></article>
                </div>
            </div>
        </div>

            <div class="bul-card" style="margin-top:1rem;">
                <div class="bul-card-h"><i class="fas fa-history" style="margin-right:6px;"></i>Derniers envois</div>
                <div class="bul-card-b">
                <div class="content">
                    <div class="notification is-light">
                        <p><strong>6ème A - 2ème Trimestre</strong></p>
                        <p class="is-size-7">Envoyé le 24/08/2025 à 14:30</p>
                        <p class="is-size-7">32 bulletins envoyés, 31 livrés</p>
                    </div>
                    
                    <div class="notification is-light">
                        <p><strong>5ème B - 2ème Trimestre</strong></p>
                        <p class="is-size-7">Envoyé le 23/08/2025 à 15:45</p>
                        <p class="is-size-7">28 bulletins envoyés, 28 livrés</p>
                    </div>
                    
                    <div class="notification is-light">
                        <p><strong>4ème A - 2ème Trimestre</strong></p>
                        <p class="is-size-7">Envoyé le 22/08/2025 à 16:20</p>
                        <p class="is-size-7">30 bulletins envoyés, 29 livrés</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div id="previewModal" class="modal">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">Aperçu du message</p>
            <button class="delete" aria-label="close" onclick="closePreview()"></button>
        </header>
        <section class="modal-card-body">
            <div id="previewContent">
                <!-- Le contenu de l'aperçu sera inséré ici -->
            </div>
        </section>
        <footer class="modal-card-foot">
            <button class="button is-success" onclick="closePreview()">Fermer</button>
        </footer>
    </div>
</div>

<script>
function previewMessage() {
    const template = document.querySelector('textarea[name="message_template"]').value;
    const channel = document.querySelector('input[name="channel"]:checked').value;
    
    // Simulation d'un aperçu avec des données d'exemple
    const preview = template
        .replace('{parent_name}', 'M. Dupont')
        .replace('{student_name}', 'Jean Dupont')
        .replace('{period_name}', '2ème Trimestre')
        .replace('{average}', '15.5/20')
        .replace('{rank}', '5')
        .replace('{total_students}', '32');
    
    document.getElementById('previewContent').innerHTML = `
        <div class="notification is-info">
            <p><strong>Canal :</strong> ${channelLabel(channel)}</p>
        </div>
        <div class="box">
            <pre style="white-space: pre-wrap; font-family: inherit;">${preview}</pre>
        </div>
    `;
    
    document.getElementById('previewModal').classList.add('is-active');
}

function closePreview() {
    document.getElementById('previewModal').classList.remove('is-active');
}

function channelLabel(channel) {
    const labels = {
        sms: 'SMS',
        whatsapp: 'WhatsApp Business',
        email: 'Email',
        both: 'SMS + WhatsApp',
        all: 'SMS + WhatsApp + Email'
    };

    return labels[channel] || channel.toUpperCase();
}

// Fermer le modal en cliquant sur le fond
document.querySelector('.modal-background').addEventListener('click', closePreview);
document.querySelectorAll('.notification .delete').forEach(function(btn){
    btn.addEventListener('click', function(){
        const wrapper = btn.closest('.notification');
        if (wrapper) {
            wrapper.remove();
        }
    });
});
</script>

<?= $this->endSection() ?>







