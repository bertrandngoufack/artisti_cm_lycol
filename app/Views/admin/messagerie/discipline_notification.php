<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .discipline-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 14px;
        padding: 1.3rem 1.55rem;
        color: #fff;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .8rem;
        flex-wrap: wrap;
    }
    .discipline-hero .hero-title {
        margin: 0;
        line-height: 1.24;
        font-size: 1.34rem;
        font-weight: 800;
        color: #fff;
    }
    .discipline-hero .hero-subtitle {
        margin: .36rem 0 0;
        line-height: 1.5;
        font-size: .84rem;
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
        padding: .88rem 1.2rem;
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
    .pro-card .card-content { padding: 1.18rem 1.25rem; }
    .field .label {
        font-size: .77rem;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #606060;
    }
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .65rem;
    }
    .stat-pill {
        background: #f9faff;
        border: 1px solid #edf0ff;
        border-radius: 10px;
        padding: .65rem .72rem;
    }
    .stat-pill .k { font-size: .68rem; color: #8a8a8a; text-transform: uppercase; letter-spacing: .04em; font-weight: 700; }
    .stat-pill .v { font-size: 1.14rem; color: #323232; font-weight: 800; line-height: 1.1; margin-top: .28rem; }
    .incident-list {
        display: flex;
        flex-direction: column;
        gap: .55rem;
    }
    .incident-row {
        border: 1px solid #efefef;
        background: #fff;
        border-radius: 10px;
        padding: .7rem .76rem;
    }
    .incident-title {
        margin: 0;
        font-size: .84rem;
        font-weight: 700;
        color: #2f2f2f;
    }
    .incident-meta {
        margin-top: .26rem;
        color: #888;
        font-size: .74rem;
        line-height: 1.4;
    }
    .button-soft {
        background: #eef2ff;
        color: #425eb9;
        border: 1px solid #d9e1ff;
        border-radius: 8px;
        font-weight: 600;
    }
    @media screen and (max-width: 768px) {
        .discipline-hero { padding: 1.03rem 1.05rem; }
        .discipline-hero .hero-title { font-size: 1.1rem; }
        .discipline-hero .hero-subtitle { font-size: .78rem; }
        .stat-grid { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$stats = $disciplineStats ?? [];
$recentItems = $recentDisciplineNotifications ?? [];
?>

<div class="discipline-hero">
    <div>
        <h1 class="hero-title">Notification de Discipline</h1>
        <p class="hero-subtitle">Communication rapide et tracee avec les familles pour les incidents disciplinaires.</p>
    </div>
    <div class="buttons mb-0">
        <a href="<?= base_url('admin/messagerie') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-arrow-left"></i></span>
            <span>Retour</span>
        </a>
    </div>
</div>

<div class="columns is-variable is-4">
    <div class="column is-8">
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
                    Envoi de notifications disciplinaires
                </p>
            </header>
            <div class="card-content">
                <form method="POST" action="<?= base_url('admin/messagerie/send-discipline/process') ?>">
                    <?= csrf_field() ?>

                    <div class="field">
                        <label class="label">Type de discipline</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="discipline_type" required>
                                    <option value="">Selectionner le type</option>
                                    <?php foreach ($disciplineTypes as $key => $value): ?>
                                        <option value="<?= $key ?>"><?= esc($value) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Eleves concernes</label>
                        <div class="control">
                            <div class="select is-fullwidth is-multiple">
                                <select name="student_ids[]" multiple required>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?= (int) $student['id'] ?>">
                                            <?= esc($student['name'] . ' ' . $student['firstname']) ?> (<?= esc($student['class']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <p class="help">Maintenez Ctrl (ou Cmd) pour selectionner plusieurs eleves.</p>
                    </div>

                    <div class="field">
                        <label class="label">Canal d'envoi</label>
                        <div class="control">
                            <label class="radio"><input type="radio" name="channel" value="sms" checked> SMS</label>
                            <label class="radio"><input type="radio" name="channel" value="whatsapp"> WhatsApp</label>
                            <label class="radio"><input type="radio" name="channel" value="email"> Email</label>
                            <label class="radio"><input type="radio" name="channel" value="both"> SMS + WhatsApp</label>
                            <label class="radio"><input type="radio" name="channel" value="all"> Tous les canaux</label>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Message personnalise</label>
                        <div class="control">
                            <textarea class="textarea" name="message_content" rows="7" required>Bonjour {parent_name},

Nous vous informons que {student_name} a eu un incident de discipline de type {discipline_type} aujourd'hui.

{details}

Nous vous invitons a prendre contact avec l'etablissement pour plus d'informations.

Cordialement,
L'equipe pedagogique</textarea>
                        </div>
                        <p class="help">Variables disponibles: {parent_name}, {student_name}, {discipline_type}, {details}</p>
                    </div>

                    <div class="columns is-variable is-2">
                        <div class="column is-4">
                            <label class="checkbox"><input type="checkbox" name="urgent" value="1"> Marquer comme urgent</label>
                        </div>
                        <div class="column is-4">
                            <label class="checkbox"><input type="checkbox" name="send_copy_admin" value="1"> Copier l'administration</label>
                        </div>
                        <div class="column is-4">
                            <label class="checkbox"><input type="checkbox" name="schedule_followup" value="1"> Programmer un suivi</label>
                        </div>
                    </div>

                    <div class="field is-grouped mt-3">
                        <div class="control">
                            <button type="submit" class="button" style="background:linear-gradient(135deg,#f1ad2b,#d7880e);color:#fff;border:none;border-radius:8px;font-weight:700;">
                                <span class="icon"><i class="fas fa-paper-plane"></i></span>
                                <span>Envoyer les notifications</span>
                            </button>
                        </div>
                        <div class="control">
                            <button type="button" class="button button-soft" onclick="previewMessage()">
                                <span class="icon"><i class="fas fa-eye"></i></span>
                                <span>Apercu</span>
                            </button>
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
                    <span class="icon"><i class="fas fa-chart-pie"></i></span>
                    Statistiques discipline
                </p>
            </header>
            <div class="card-content">
                <div class="stat-grid">
                    <div class="stat-pill">
                        <div class="k">Total incidents</div>
                        <div class="v"><?= (int) ($stats['total_incidents'] ?? 0) ?></div>
                    </div>
                    <div class="stat-pill">
                        <div class="k">Notifications envoyees</div>
                        <div class="v"><?= (int) ($stats['notifications_sent'] ?? 0) ?></div>
                    </div>
                    <div class="stat-pill">
                        <div class="k">Niveau mineur</div>
                        <div class="v"><?= (int) ($stats['minor_incidents'] ?? 0) ?></div>
                    </div>
                    <div class="stat-pill">
                        <div class="k">Niveau majeur</div>
                        <div class="v"><?= (int) ($stats['major_incidents'] ?? 0) ?></div>
                    </div>
                    <div class="stat-pill" style="grid-column: span 2;">
                        <div class="k">Niveau critique</div>
                        <div class="v" style="color:#b82515;"><?= (int) ($stats['critical_incidents'] ?? 0) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-history"></i></span>
                    Dernieres notifications envoyees
                </p>
            </header>
            <div class="card-content">
                <?php if (!empty($recentItems)): ?>
                    <div class="incident-list">
                        <?php foreach ($recentItems as $item): ?>
                            <?php
                            $sentDate = !empty($item['sent_at']) ? $item['sent_at'] : ($item['created_at'] ?? null);
                            $recipientCount = 0;
                            if (!empty($item['recipient_ids'])) {
                                $decoded = json_decode((string) $item['recipient_ids'], true);
                                if (is_array($decoded)) {
                                    $recipientCount = count($decoded);
                                }
                            }
                            ?>
                            <div class="incident-row">
                                <p class="incident-title"><?= esc($item['title'] ?? 'Notification discipline') ?></p>
                                <p class="incident-meta">
                                    <?= $sentDate ? date('d/m/Y H:i', strtotime($sentDate)) : 'Date inconnue' ?>
                                    <?php if (!empty($item['sender_name'])): ?>
                                        - par <?= esc($item['sender_name']) ?>
                                    <?php endif; ?>
                                    <?php if ($recipientCount > 0): ?>
                                        - <?= $recipientCount ?> eleve(s)
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:.75rem;color:#b3b3b3;">
                        <i class="fas fa-inbox" style="font-size:1.8rem;opacity:.35;"></i>
                        <span>Aucune notification recente.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-bolt"></i></span>
                    Templates rapides
                </p>
            </header>
            <div class="card-content">
                <div class="buttons" style="display:grid;grid-template-columns:1fr;gap:.42rem;">
                    <button class="button is-small is-fullwidth button-soft" onclick="loadTemplate('absence')">Absence non justifiee</button>
                    <button class="button is-small is-fullwidth button-soft" onclick="loadTemplate('retard')">Retard repete</button>
                    <button class="button is-small is-fullwidth button-soft" onclick="loadTemplate('comportement')">Probleme de comportement</button>
                    <button class="button is-small is-fullwidth button-soft" onclick="loadTemplate('travail')">Travail non rendu</button>
                    <button class="button is-small is-fullwidth button-soft" onclick="loadTemplate('sanction')">Sanction disciplinaire</button>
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
    const template = document.querySelector('textarea[name="message_content"]').value;
    const channel = document.querySelector('input[name="channel"]:checked').value;
    const disciplineType = document.querySelector('select[name="discipline_type"]').value;
    
    // Simulation d'un aperçu avec des données d'exemple
    const preview = template
        .replace('{parent_name}', 'M. Dupont')
        .replace('{student_name}', 'Jean Dupont')
        .replace('{discipline_type}', disciplineType || 'ABSENCE')
        .replace('{details}', 'L\'élève était absent ce matin sans justification.');
    
    document.getElementById('previewContent').innerHTML = `
        <div class="notification is-warning">
            <p><strong>Canal :</strong> ${channel.toUpperCase()}</p>
            <p><strong>Type :</strong> ${disciplineType || 'ABSENCE'}</p>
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

function loadTemplate(type) {
    const templates = {
        'absence': 'Bonjour {parent_name},\n\nNous vous informons que {student_name} etait absent(e) aujourd\'hui sans justification.\n\nMerci de nous fournir un justificatif dans les plus brefs delais.\n\nCordialement,\nL\'equipe pedagogique',
        'retard': 'Bonjour {parent_name},\n\nNous vous informons que {student_name} est arrive(e) en retard ce matin.\n\nCe retard est enregistre dans le suivi disciplinaire.\n\nCordialement,\nL\'equipe pedagogique',
        'comportement': 'Bonjour {parent_name},\n\nNous vous informons que {student_name} a eu un probleme de comportement en classe aujourd\'hui.\n\nNous vous invitons a prendre contact avec l\'etablissement.\n\nCordialement,\nL\'equipe pedagogique',
        'travail': 'Bonjour {parent_name},\n\nNous vous informons que {student_name} n\'a pas rendu le travail demande pour aujourd\'hui.\n\nMerci de verifier le cahier de textes et de nous contacter si necessaire.\n\nCordialement,\nL\'equipe pedagogique',
        'sanction': 'Bonjour {parent_name},\n\nNous vous informons qu\'une sanction disciplinaire a ete prononcee a l\'encontre de {student_name}.\n\nNous vous invitons a contacter la vie scolaire pour un entretien.\n\nCordialement,\nL\'equipe pedagogique'
    };
    
    document.querySelector('textarea[name="message_content"]').value = templates[type];
}

// Fermer le modal en cliquant sur le fond
document.querySelector('.modal-background').addEventListener('click', closePreview);
</script>

<?= $this->endSection() ?>







