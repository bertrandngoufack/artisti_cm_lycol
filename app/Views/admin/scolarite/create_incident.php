<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* === DISCIPLINE CREATE — Charte LyCol Rouge-Sombre === */
.disc-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
.disc-hero { background:linear-gradient(135deg,#3d0000 0%,#8b1a1a 55%,#c0392b 100%); border-radius:18px; box-shadow:0 16px 40px rgba(61,0,0,.32); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
.disc-hero::before { content:''; position:absolute; top:-70px; right:-70px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.05); }
.disc-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
.disc-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.5rem; }
.disc-hero .hero-title { font-size:1.7rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .45rem; }
.disc-hero .hero-sub { font-size:.875rem; color:rgba(255,255,255,.88); margin:0 0 1.1rem; max-width:46rem; }
.disc-hero .hero-tags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.15rem; }
.disc-hero .hero-tags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
.disc-hero .btn-back { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; font-weight:600; }
.disc-hero .btn-back:hover { background:rgba(255,255,255,.26); color:#fff; }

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

/* Live-search student */
.ls-wrap { position:relative; }
.ls-input { width:100%; padding:.65rem 1rem .65rem 2.5rem; border:2px solid #ddd; border-radius:10px; font-size:.88rem; transition:border-color .2s; }
.ls-input:focus { border-color:#c0392b; outline:none; box-shadow:0 0 0 3px rgba(192,57,43,.12); }
.ls-icon { position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:#999; font-size:.85rem; pointer-events:none; }
.ls-dropdown { position:absolute; top:calc(100% + 4px); left:0; right:0; background:#fff; border:1px solid #e0e0e0; border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,.12); max-height:220px; overflow-y:auto; z-index:200; display:none; }
.ls-dropdown.open { display:block; }
.ls-item { padding:.65rem 1rem; font-size:.85rem; cursor:pointer; display:flex; align-items:center; gap:.65rem; border-bottom:1px solid #f5f5f5; transition:background .15s; }
.ls-item:last-child { border-bottom:none; }
.ls-item:hover { background:#fff5f5; }
.ls-item .ls-avatar { width:32px; height:32px; border-radius:50%; background:linear-gradient(135deg,#3d0000,#8b1a1a); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.72rem; font-weight:700; flex-shrink:0; }
.ls-item .ls-name { font-weight:600; color:#363636; line-height:1.2; }
.ls-item .ls-mat  { font-size:.72rem; color:#888; }
.ls-no-result { padding:.8rem 1rem; color:#999; font-size:.85rem; text-align:center; }
.ls-selected-strip { display:none; align-items:center; gap:.75rem; background:#fff5f5; border:1px solid #f5b8b0; border-radius:10px; padding:.7rem 1rem; margin-top:.5rem; }
.ls-selected-strip.visible { display:flex; }
.ls-sel-avatar { width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,#3d0000,#8b1a1a); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.82rem; font-weight:700; flex-shrink:0; }
.ls-sel-name { font-weight:700; font-size:.88rem; color:#3d0000; }
.ls-sel-sub  { font-size:.72rem; color:#888; }
.ls-sel-clear { margin-left:auto; background:none; border:none; color:#c0392b; cursor:pointer; font-size:1rem; }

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

/* Conseils camerounais */
.conseil-panel { background:linear-gradient(135deg,#fff5f5,#fff8f8); border:1px solid #fde; border-radius:14px; padding:1.2rem 1.4rem; }
.conseil-title { font-weight:700; font-size:.85rem; color:#8b1a1a; display:flex; align-items:center; gap:.5rem; margin-bottom:.9rem; }
.conseil-grid { display:grid; grid-template-columns:1fr 1fr; gap:.7rem; }
@media(max-width:640px){ .conseil-grid{ grid-template-columns:1fr; } }
.conseil-item { display:flex; align-items:flex-start; gap:.55rem; font-size:.78rem; color:#666; line-height:1.5; }
.conseil-item .ci-dot { width:6px; height:6px; border-radius:50%; background:#c0392b; margin-top:.45rem; flex-shrink:0; }

/* Form field overrides */
.disc-field .label { font-weight:700; font-size:.82rem; color:#555; margin-bottom:.35rem; }
.disc-field .input, .disc-field .textarea, .disc-field .select select { border:2px solid #e8e8e8; border-radius:9px; font-size:.88rem; transition:border-color .2s, box-shadow .2s; }
.disc-field .input:focus, .disc-field .textarea:focus, .disc-field .select select:focus { border-color:#c0392b; box-shadow:0 0 0 3px rgba(192,57,43,.1); outline:none; }
.disc-field .input.is-danger, .disc-field .textarea.is-danger { border-color:#c0392b !important; }

.btn-submit { background:linear-gradient(135deg,#8b1a1a,#c0392b); border:none; color:#fff; font-weight:700; border-radius:10px; padding:.7rem 1.75rem; font-size:.9rem; transition:opacity .2s,transform .2s; }
.btn-submit:hover { opacity:.9; transform:translateY(-1px); color:#fff; }
.btn-cancel { background:#f5f5f5; border:1px solid #ddd; color:#666; font-weight:600; border-radius:10px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="disc-shell">

    <!-- HERO -->
    <div class="disc-hero">
        <div style="position:relative;z-index:1;">
            <div class="eyebrow"><i class="fas fa-exclamation-triangle"></i> &nbsp;Module Discipline — LyCol</div>
            <h1 class="hero-title">Enregistrer un Incident Disciplinaire</h1>
            <p class="hero-sub">Documentez rigoureusement les manquements au règlement intérieur selon les normes MINESEC.</p>
            <div class="hero-tags">
                <span class="tag"><i class="fas fa-calendar-alt" style="margin-right:.3rem"></i><?= esc($current_academic_year) ?></span>
                <span class="tag"><i class="fas fa-school" style="margin-right:.3rem"></i>Conseil de Discipline</span>
                <span class="tag"><i class="fas fa-gavel" style="margin-right:.3rem"></i>Suivi Sanction</span>
            </div>
            <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-back is-small">
                <span class="icon"><i class="fas fa-arrow-left"></i></span>
                <span>Retour à la liste</span>
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="notification is-danger is-light">
            <button class="delete" onclick="this.parentElement.remove()"></button>
            <strong>Erreurs de validation :</strong>
            <ul style="margin-top:.4rem;">
                <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                    <li>• <?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/discipline/store') ?>" method="post" id="disciplineForm">
        <?= csrf_field() ?>
        <input type="hidden" name="student_id" id="hiddenStudentId" value="<?= old('student_id') ?>">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

            <!-- COL GAUCHE : Élève + Type + Date/Heure + Lieu -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                <!-- Card : Sélection Élève -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-user-graduate"></i></div>
                        <span class="disc-card-hdr-title">Sélection de l'Élève</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Rechercher un élève *</label>
                            <div class="ls-wrap">
                                <span class="ls-icon"><i class="fas fa-search"></i></span>
                                <input type="text" id="studentSearch" class="ls-input" placeholder="Nom, prénom ou matricule..." autocomplete="off">
                                <div class="ls-dropdown" id="lsDropdown"></div>
                            </div>
                            <div class="ls-selected-strip<?= old('student_id') ? ' visible' : '' ?>" id="selectedStrip">
                                <div class="ls-sel-avatar" id="selAvatar">?</div>
                                <div>
                                    <div class="ls-sel-name" id="selName">—</div>
                                    <div class="ls-sel-sub" id="selSub"></div>
                                </div>
                                <button type="button" class="ls-sel-clear" id="clearStudent" title="Changer d'élève"><i class="fas fa-times"></i></button>
                            </div>
                            <?php $errors = session()->getFlashdata('errors'); ?>
                            <?php if (is_array($errors) && isset($errors['student_id'])): ?>
                                <p class="help is-danger"><?= esc($errors['student_id']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Card : Type d'Incident -->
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
                                    <input type="radio" name="incident_type" id="typeMinor" value="MINOR" <?= old('incident_type','MINOR')==='MINOR' ? 'checked' : '' ?> required>
                                    <label for="typeMinor"><i class="fas fa-exclamation-circle"></i> Mineur</label>
                                </div>
                                <div class="it-chip major">
                                    <input type="radio" name="incident_type" id="typeMajor" value="MAJOR" <?= old('incident_type')==='MAJOR' ? 'checked' : '' ?>>
                                    <label for="typeMajor"><i class="fas fa-exclamation-triangle"></i> Majeur</label>
                                </div>
                                <div class="it-chip critical">
                                    <input type="radio" name="incident_type" id="typeCritical" value="CRITICAL" <?= old('incident_type')==='CRITICAL' ? 'checked' : '' ?>>
                                    <label for="typeCritical"><i class="fas fa-skull-crossbones"></i> Critique</label>
                                </div>
                            </div>
                            <?php if (is_array($errors) && isset($errors['incident_type'])): ?>
                                <p class="help is-danger" style="margin-top:.5rem;"><?= esc($errors['incident_type']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Card : Date / Heure / Lieu -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-clock"></i></div>
                        <span class="disc-card-hdr-title">Date, Heure & Lieu</span>
                    </div>
                    <div class="disc-card-body">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="disc-field field">
                                <label class="label">Date de l'incident *</label>
                                <div class="control">
                                    <input class="input" type="date" name="incident_date"
                                           value="<?= old('incident_date', date('Y-m-d')) ?>" required
                                           max="<?= date('Y-m-d') ?>">
                                </div>
                                <?php if (is_array($errors) && isset($errors['incident_date'])): ?>
                                    <p class="help is-danger"><?= esc($errors['incident_date']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="disc-field field">
                                <label class="label">Heure</label>
                                <div class="control">
                                    <input class="input" type="time" name="incident_time"
                                           value="<?= old('incident_time') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="disc-field field" style="margin-top:.75rem;">
                            <label class="label">Lieu de l'incident</label>
                            <div class="control has-icons-left">
                                <input class="input" type="text" name="location"
                                       value="<?= old('location') ?>"
                                       placeholder="Ex: Salle de classe, Cour de récréation, Couloir…"
                                       maxlength="100">
                                <span class="icon is-small is-left"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- COL DROITE : Description + Sanction + Témoins + Notif -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                <!-- Card : Description -->
                <div class="disc-card">
                    <div class="disc-card-hdr">
                        <div class="hdr-icon"><i class="fas fa-file-alt"></i></div>
                        <span class="disc-card-hdr-title">Description des Faits</span>
                    </div>
                    <div class="disc-card-body">
                        <div class="disc-field field">
                            <label class="label">Description détaillée *</label>
                            <div class="control">
                                <textarea class="textarea" name="description" rows="5" required
                                          placeholder="Décrivez précisément les faits : comportement observé, contexte, personnes impliquées…"
                                          maxlength="1000"><?= old('description') ?></textarea>
                            </div>
                            <p class="help" id="descCount" style="text-align:right;"></p>
                            <?php if (is_array($errors) && isset($errors['description'])): ?>
                                <p class="help is-danger"><?= esc($errors['description']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Card : Sanction -->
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
                                          placeholder="Ex: Avertissement oral, Blâme, Exclusion temporaire, Conseil de discipline…"
                                          maxlength="500"><?= old('sanction') ?></textarea>
                            </div>
                            <?php if (is_array($errors) && isset($errors['sanction'])): ?>
                                <p class="help is-danger"><?= esc($errors['sanction']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="disc-field field">
                            <label class="label">Durée de la sanction</label>
                            <div class="control has-icons-left">
                                <input class="input" type="text" name="sanction_duration"
                                       value="<?= old('sanction_duration') ?>"
                                       placeholder="Ex: 3 jours, 1 semaine, jusqu'à fin trimestre…"
                                       maxlength="50">
                                <span class="icon is-small is-left"><i class="fas fa-hourglass-half"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card : Témoins + Notification parents -->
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
                                          placeholder="Noms des témoins (enseignants, élèves, personnel…)"
                                          maxlength="500"><?= old('witnesses') ?></textarea>
                            </div>
                        </div>
                        <div class="disc-field field" style="margin-top:.75rem;">
                            <label class="label">Notification des parents</label>
                            <label class="notify-toggle" for="parentNotified">
                                <span class="switch">
                                    <input type="checkbox" name="parent_notified" id="parentNotified" value="1"
                                           <?= old('parent_notified') ? 'checked' : '' ?>>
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
        </div>

        <!-- Conseils disciplinaires MINESEC -->
        <div class="conseil-panel" style="margin-top:1.25rem;">
            <div class="conseil-title">
                <i class="fas fa-balance-scale"></i>
                Références — Règlement Intérieur MINESEC (Circulaire N°18-0038/B2/MINESEC/IGE)
            </div>
            <div class="conseil-grid">
                <div class="conseil-item"><span class="ci-dot"></span>Avertissement : manquement léger, première récidive ou insolence</div>
                <div class="conseil-item"><span class="ci-dot"></span>Blâme : manquement grave, deuxième infraction ou perturbation</div>
                <div class="conseil-item"><span class="ci-dot"></span>Exclusion temporaire : renvoi de 1 à 8 jours sur décision du chef d'établissement</div>
                <div class="conseil-item"><span class="ci-dot"></span>Conseil de discipline : exclusion définitive ou renvoi définitif avec rapport</div>
                <div class="conseil-item"><span class="ci-dot"></span>Violence physique ou vol : saisine immédiate du proviseur et des forces de l'ordre</div>
                <div class="conseil-item"><span class="ci-dot"></span>Parents convoqués systématiquement pour tout incident MAJEUR ou CRITIQUE</div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display:flex; gap:.75rem; justify-content:flex-end; margin-top:1.25rem; padding-bottom:.5rem;">
            <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-cancel">
                <span class="icon"><i class="fas fa-times"></i></span>
                <span>Annuler</span>
            </a>
            <button type="submit" class="button btn-submit" id="submitBtn">
                <span class="icon"><i class="fas fa-save"></i></span>
                <span>Enregistrer l'incident</span>
            </button>
        </div>

    </form>
</div>

<!-- Data JS pour live-search -->
<script>
(function(){
    const students = <?= json_encode(array_map(function($s){ return [
        'id'       => $s->id,
        'first'    => $s->first_name,
        'last'     => $s->last_name,
        'mat'      => $s->matricule,
        'class'    => property_exists($s,'class_name') ? $s->class_name : '',
    ]; }, $students)) ?>;

    const searchInput  = document.getElementById('studentSearch');
    const dropdown     = document.getElementById('lsDropdown');
    const hiddenInput  = document.getElementById('hiddenStudentId');
    const strip        = document.getElementById('selectedStrip');
    const selAvatar    = document.getElementById('selAvatar');
    const selName      = document.getElementById('selName');
    const selSub       = document.getElementById('selSub');
    const clearBtn     = document.getElementById('clearStudent');

    function initials(f,l){ return ((f||'')[0]||'').toUpperCase() + ((l||'')[0]||'').toUpperCase() || '?'; }

    function selectStudent(s){
        hiddenInput.value = s.id;
        searchInput.value = '';
        dropdown.classList.remove('open');
        selAvatar.textContent = initials(s.first, s.last);
        selName.textContent   = s.last + ' ' + s.first;
        selSub.textContent    = s.mat + (s.class ? ' — ' + s.class : '');
        strip.classList.add('visible');
    }

    function renderDropdown(q){
        q = q.toLowerCase().trim();
        if(!q){ dropdown.classList.remove('open'); return; }
        const filtered = students.filter(s =>
            (s.first+' '+s.last+' '+s.mat).toLowerCase().includes(q)
        ).slice(0,10);
        if(!filtered.length){
            dropdown.innerHTML = '<div class="ls-no-result"><i class="fas fa-search"></i> Aucun élève trouvé</div>';
        } else {
            dropdown.innerHTML = filtered.map(s =>
                `<div class="ls-item" data-id="${s.id}">
                    <div class="ls-avatar">${initials(s.first,s.last)}</div>
                    <div>
                        <div class="ls-name">${s.last} ${s.first}</div>
                        <div class="ls-mat">${s.mat}${s.class ? ' — '+s.class : ''}</div>
                    </div>
                </div>`
            ).join('');
            dropdown.querySelectorAll('.ls-item').forEach(el => {
                el.addEventListener('mousedown', e => {
                    e.preventDefault();
                    const id = +el.dataset.id;
                    const s  = students.find(x => x.id===id);
                    if(s) selectStudent(s);
                });
            });
        }
        dropdown.classList.add('open');
    }

    searchInput.addEventListener('input', () => renderDropdown(searchInput.value));
    searchInput.addEventListener('blur',  () => setTimeout(()=>dropdown.classList.remove('open'),150));

    clearBtn.addEventListener('click', () => {
        hiddenInput.value = '';
        searchInput.value = '';
        strip.classList.remove('visible');
        searchInput.focus();
    });

    // Pre-select if old value
    const preId = <?= (int)(old('student_id') ?: 0) ?>;
    if(preId){ const s = students.find(x=>x.id===preId); if(s) selectStudent(s); }

    // Compteur description
    const desc = document.querySelector('textarea[name=description]');
    const cnt  = document.getElementById('descCount');
    if(desc && cnt){
        function updateCount(){ cnt.textContent = desc.value.length + '/1000 caractères'; }
        desc.addEventListener('input', updateCount);
        updateCount();
    }

    // Submit guard
    document.getElementById('disciplineForm').addEventListener('submit', function(e){
        if(!hiddenInput.value){
            e.preventDefault();
            searchInput.style.borderColor='#c0392b';
            searchInput.focus();
            alert('Veuillez sélectionner un élève.');
        }
    });
})();
</script>

<?= $this->endSection() ?>
