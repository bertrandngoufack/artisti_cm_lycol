<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* === DISCIPLINE EDIT — Charte LyCol Rouge-Sombre === */
.disc-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
.disc-hero { background:linear-gradient(135deg,#3d0000 0%,#8b1a1a 55%,#c0392b 100%); border-radius:18px; box-shadow:0 16px 40px rgba(61,0,0,.32); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
.disc-hero::before { content:''; position:absolute; top:-70px; right:-70px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.05); }
.disc-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
.disc-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.5rem; }
.disc-hero .hero-title { font-size:1.7rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .45rem; }
.disc-hero .hero-sub { font-size:.875rem; color:rgba(255,255,255,.88); margin:0 0 1.1rem; }
.disc-hero .btn-back { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; font-weight:600; }
.disc-hero .btn-back:hover { background:rgba(255,255,255,.26); color:#fff; }

/* Student strip (hero bas) */
.student-strip { display:flex; align-items:center; gap:1rem; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); border-radius:12px; padding:.85rem 1.1rem; margin-top:1rem; }
.stu-avatar { width:48px; height:48px; border-radius:50%; background:rgba(255,255,255,.25); border:2px solid rgba(255,255,255,.4); display:flex; align-items:center; justify-content:center; font-size:1.15rem; font-weight:800; color:#fff; flex-shrink:0; }
.stu-name { font-weight:800; font-size:1rem; color:#fff; }
.stu-meta { font-size:.78rem; color:rgba(255,255,255,.75); display:flex; gap:.6rem; flex-wrap:wrap; margin-top:.15rem; }
.stu-meta span { display:flex; align-items:center; gap:.3rem; }

/* Incident type badge (current) */
.it-badge { display:inline-flex; align-items:center; gap:.4rem; padding:.28rem .8rem; border-radius:20px; font-size:.72rem; font-weight:700; margin-top:.3rem; }
.it-b-minor    { background:rgba(255,209,0,.25); border:1px solid rgba(255,209,0,.5); color:#ffd166; }
.it-b-major    { background:rgba(255,150,130,.2); border:1px solid rgba(255,150,130,.4); color:#ffb3a6; }
.it-b-critical { background:rgba(255,60,60,.2);  border:1px solid rgba(255,60,60,.4);  color:#ff9999; }

.disc-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.07); overflow:hidden; }
.disc-card-hdr { padding:.9rem 1.4rem; border-bottom:2px solid #f2f2f2; background:linear-gradient(90deg,#fff5f5,#fff); display:flex; align-items:center; gap:.65rem; }
.disc-card-hdr .hdr-icon { width:34px; height:34px; border-radius:8px; background:linear-gradient(135deg,#3d0000,#8b1a1a); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; flex-shrink:0; }
.disc-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; }
.disc-card-body { padding:1.4rem 1.5rem; }

/* Incident type chips */
.it-chips { display:flex; gap:.75rem; flex-wrap:wrap; margin-top:.35rem; }
.it-chip input[type=radio] { display:none; }
.it-chip label { display:flex; align-items:center; gap:.5rem; padding:.55rem 1.1rem; border-radius:30px; border:2px solid #ddd; font-weight:700; font-size:.8rem; cursor:pointer; transition:all .2s; user-select:none; }
.it-chip.minor label  { border-color:#e59b00; color:#9a6300; background:#fff8e6; }
.it-chip.major label  { border-color:#c0392b; color:#8b1a1a; background:#fdecea; }
.it-chip.critical label { border-color:#660000; color:#3d0000; background:#2a00001a; }
.it-chip.minor  input:checked ~ label { background:#ffd166; border-color:#9a6300; color:#3d1a00; box-shadow:0 3px 12px rgba(224,152,0,.35); }
.it-chip.major  input:checked ~ label { background:#c0392b; border-color:#8b1a1a; color:#fff; box-shadow:0 3px 12px rgba(192,57,43,.4); }
.it-chip.critical input:checked ~ label { background:#3d0000; border-color:#660000; color:#ffd6d6; box-shadow:0 3px 12px rgba(61,0,0,.5); }

/* Notify toggle */
.notify-toggle { display:flex; align-items:center; gap:.75rem; padding:.9rem 1rem; background:#fff8f8; border:1px solid #fde; border-radius:10px; cursor:pointer; }
.switch { position:relative; width:44px; height:24px; flex-shrink:0; }
.switch input { opacity:0; width:0; height:0; }
.slider { position:absolute; inset:0; background:#ddd; border-radius:24px; transition:.3s; cursor:pointer; }
.slider::before { content:''; position:absolute; left:3px; top:3px; width:18px; height:18px; background:#fff; border-radius:50%; transition:.3s; }
input:checked + .slider { background:#c0392b; }
input:checked + .slider::before { transform:translateX(20px); }
.notify-label { font-size:.88rem; font-weight:600; color:#3d0000; }
.notify-label small { display:block; font-weight:400; color:#888; font-size:.75rem; }

/* Form field overrides */
.disc-field .label { font-weight:700; font-size:.82rem; color:#555; margin-bottom:.35rem; }
.disc-field .input, .disc-field .textarea, .disc-field .select select { border:2px solid #e8e8e8; border-radius:9px; font-size:.88rem; transition:border-color .2s, box-shadow .2s; }
.disc-field .input:focus, .disc-field .textarea:focus, .disc-field .select select:focus { border-color:#c0392b; box-shadow:0 0 0 3px rgba(192,57,43,.1); outline:none; }

.btn-submit { background:linear-gradient(135deg,#8b1a1a,#c0392b); border:none; color:#fff; font-weight:700; border-radius:10px; padding:.7rem 1.75rem; font-size:.9rem; transition:opacity .2s,transform .2s; }
.btn-submit:hover { opacity:.9; transform:translateY(-1px); color:#fff; }
.btn-cancel { background:#f5f5f5; border:1px solid #ddd; color:#666; font-weight:600; border-radius:10px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$itBadgeClass = ['MINOR'=>'it-b-minor','MAJOR'=>'it-b-major','CRITICAL'=>'it-b-critical'];
$itLabel      = ['MINOR'=>'Mineur','MAJOR'=>'Majeur','CRITICAL'=>'Critique'];
$itIcon       = ['MINOR'=>'fa-exclamation-circle','MAJOR'=>'fa-exclamation-triangle','CRITICAL'=>'fa-skull-crossbones'];
$currentType  = old('incident_type', $incident->incident_type);
$initials     = mb_strtoupper(mb_substr($incident->first_name,0,1).''.mb_substr($incident->last_name,0,1));
?>

<div class="disc-shell">

    <!-- HERO -->
    <div class="disc-hero">
        <div style="position:relative;z-index:1;">
            <div class="eyebrow"><i class="fas fa-edit"></i> &nbsp;Modifier Incident — LyCol</div>
            <h1 class="hero-title">Modification de l'Incident #<?= $incident->id ?></h1>
            <p class="hero-sub">Corrigez ou complétez les informations de cet incident disciplinaire.</p>
            <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
                <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-back is-small">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour à la liste</span>
                </a>
                <a href="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/view') ?>" class="button btn-back is-small">
                    <span class="icon"><i class="fas fa-eye"></i></span>
                    <span>Voir détails</span>
                </a>
            </div>

            <!-- Student strip -->
            <div class="student-strip">
                <div class="stu-avatar"><?= esc($initials) ?></div>
                <div style="flex:1;">
                    <div class="stu-name"><?= esc($incident->last_name.' '.$incident->first_name) ?></div>
                    <div class="stu-meta">
                        <span><i class="fas fa-id-card"></i><?= esc($incident->matricule) ?></span>
                        <?php if (!empty($incident->class_name)): ?>
                            <span><i class="fas fa-chalkboard-teacher"></i><?= esc($incident->class_name) ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="it-badge <?= $itBadgeClass[$incident->incident_type] ?? '' ?>">
                        <i class="fas <?= $itIcon[$incident->incident_type] ?? 'fa-exclamation' ?>"></i>
                        Incident <?= $itLabel[$incident->incident_type] ?? $incident->incident_type ?>
                        — <?= date('d/m/Y', strtotime($incident->incident_date)) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="notification is-danger is-light">
            <button class="delete" onclick="this.parentElement.remove()"></button>
            <strong>Erreurs :</strong>
            <ul style="margin-top:.4rem;">
                <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                    <li>• <?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/discipline/'.$incident->id.'/update') ?>" method="post" id="editForm">
        <?= csrf_field() ?>

        <!-- Élève (non modifiable dans l'edit — info seulement) -->
        <input type="hidden" name="student_id" value="<?= (int)$incident->student_id ?>">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

            <!-- COL GAUCHE -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                <!-- Type incident -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-layer-group"></i></div>
                        <span class="disc-card-hdr-title">Gravité de l'Incident</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Type d'incident *</label>
                            <div class="it-chips">
                                <div class="it-chip minor">
                                    <input type="radio" name="incident_type" id="typeMinor" value="MINOR" <?= $currentType==='MINOR' ? 'checked' : '' ?> required>
                                    <label for="typeMinor"><i class="fas fa-exclamation-circle"></i> Mineur</label>
                                </div>
                                <div class="it-chip major">
                                    <input type="radio" name="incident_type" id="typeMajor" value="MAJOR" <?= $currentType==='MAJOR' ? 'checked' : '' ?>>
                                    <label for="typeMajor"><i class="fas fa-exclamation-triangle"></i> Majeur</label>
                                </div>
                                <div class="it-chip critical">
                                    <input type="radio" name="incident_type" id="typeCritical" value="CRITICAL" <?= $currentType==='CRITICAL' ? 'checked' : '' ?>>
                                    <label for="typeCritical"><i class="fas fa-skull-crossbones"></i> Critique</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Date / Heure / Lieu -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-clock"></i></div>
                        <span class="disc-card-hdr-title">Date, Heure & Lieu</span>
                    </div>
                    <div class="disc-card-body">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="disc-field field">
                                <label class="label">Date *</label>
                                <div class="control">
                                    <input class="input" type="date" name="incident_date"
                                           value="<?= old('incident_date', $incident->incident_date) ?>" required
                                           max="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            <div class="disc-field field">
                                <label class="label">Heure</label>
                                <div class="control">
                                    <input class="input" type="time" name="incident_time"
                                           value="<?= old('incident_time', $incident->incident_time) ?>">
                                </div>
                            </div>
                        </div>
                        <div class="disc-field field" style="margin-top:.75rem;">
                            <label class="label">Lieu</label>
                            <div class="control has-icons-left">
                                <input class="input" type="text" name="location"
                                       value="<?= old('location', esc($incident->location)) ?>"
                                       placeholder="Ex: Salle de classe, Cour…" maxlength="100">
                                <span class="icon is-small is-left"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Témoins + Notif -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-users"></i></div>
                        <span class="disc-card-hdr-title">Témoins & Notification</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Témoins</label>
                            <div class="control">
                                <textarea class="textarea" name="witnesses" rows="2"
                                          placeholder="Noms des témoins…" maxlength="500"><?= old('witnesses', esc($incident->witnesses)) ?></textarea>
                            </div>
                        </div>
                        <div class="disc-field field" style="margin-top:.75rem;">
                            <label class="label">Notification des parents</label>
                            <label class="notify-toggle" for="parentNotified">
                                <span class="switch">
                                    <input type="checkbox" name="parent_notified" id="parentNotified" value="1"
                                           <?= old('parent_notified', $incident->parent_notified) ? 'checked' : '' ?>>
                                    <span class="slider"></span>
                                </span>
                                <div class="notify-label">
                                    Parents informés
                                    <small>Cocher si les parents ont été contactés</small>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- COL DROITE -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                <!-- Description -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-file-alt"></i></div>
                        <span class="disc-card-hdr-title">Description des Faits</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Description détaillée *</label>
                            <div class="control">
                                <textarea class="textarea" name="description" rows="6" required
                                          maxlength="1000"><?= old('description', esc($incident->description)) ?></textarea>
                            </div>
                            <p class="help" id="descCount" style="text-align:right;"></p>
                        </div>
                    </div>
                </div>

                <!-- Sanction -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-gavel"></i></div>
                        <span class="disc-card-hdr-title">Sanction Appliquée</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Nature de la sanction *</label>
                            <div class="control">
                                <textarea class="textarea" name="sanction" rows="3" required
                                          maxlength="500"><?= old('sanction', esc($incident->sanction)) ?></textarea>
                            </div>
                        </div>
                        <div class="disc-field field" style="margin-top:.75rem;">
                            <label class="label">Durée de la sanction</label>
                            <div class="control has-icons-left">
                                <input class="input" type="text" name="sanction_duration"
                                       value="<?= old('sanction_duration', esc($incident->sanction_duration)) ?>"
                                       placeholder="Ex: 3 jours, 1 semaine…" maxlength="50">
                                <span class="icon is-small is-left"><i class="fas fa-hourglass-half"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Métadonnées -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-info-circle"></i></div>
                        <span class="disc-card-hdr-title">Informations Système</span>
                    </div>
                    <div class="disc-card-body">
                        <table class="table is-fullwidth is-narrow" style="font-size:.82rem;">
                            <tr>
                                <td style="color:#888; width:50%;">Année académique</td>
                                <td><strong><?= esc($incident->academic_year ?? $current_academic_year) ?></strong></td>
                            </tr>
                            <tr>
                                <td style="color:#888;">Créé le</td>
                                <td><?= $incident->created_at ? date('d/m/Y H:i', strtotime($incident->created_at)) : '—' ?></td>
                            </tr>
                            <tr>
                                <td style="color:#888;">Notif. envoyée</td>
                                <td>
                                    <?php if ($incident->notification_sent): ?>
                                        <span class="tag is-success is-small">Oui</span>
                                    <?php else: ?>
                                        <span class="tag is-light is-small">Non</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Actions -->
        <div style="display:flex; gap:.75rem; justify-content:flex-end; margin-top:1.25rem; padding-bottom:.5rem;">
            <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-cancel">
                <span class="icon"><i class="fas fa-times"></i></span>
                <span>Annuler</span>
            </a>
            <button type="submit" class="button btn-submit">
                <span class="icon"><i class="fas fa-save"></i></span>
                <span>Enregistrer les modifications</span>
            </button>
        </div>

    </form>
</div>

<script>
(function(){
    const desc = document.querySelector('textarea[name=description]');
    const cnt  = document.getElementById('descCount');
    if(desc && cnt){
        function updateCount(){ cnt.textContent = desc.value.length + '/1000 caractères'; }
        desc.addEventListener('input', updateCount);
        updateCount();
    }
})();
</script>

<?= $this->endSection() ?>
