<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
.abs-shell { display:flex; flex-direction:column; gap:1.3rem; margin-bottom:2rem; }

/* ── Hero ──────────────────────────────────────────────── */
.abs-hero {
    background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 55%, #2a9d8f 100%);
    color:#fff; border-radius:18px; padding:1.9rem 2rem; position:relative; overflow:hidden;
    box-shadow:0 16px 40px rgba(15,76,92,.30);
}
.abs-hero::before { content:''; position:absolute; top:-70px; right:-60px; width:240px; height:240px;
    border-radius:50%; background:rgba(255,255,255,.07); }
.abs-hero::after  { content:''; position:absolute; bottom:-55px; right:60px; width:160px; height:160px;
    border-radius:50%; background:rgba(255,179,71,.08); }
.abs-hero .ey  { font-size:.67rem; font-weight:700; letter-spacing:.13em; text-transform:uppercase; opacity:.8; margin-bottom:.5rem; }
.abs-hero .tt  { font-size:1.62rem; font-weight:800; color:#fff; margin:0 0 .4rem; }
.abs-hero .sb  { font-size:.84rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 .9rem; max-width:46rem; }
.abs-hero .tag { background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.22); }
.abs-hero .btn-ghost { background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:8px; }
.abs-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }

/* ── Cards ─────────────────────────────────────────────── */
.abs-card  { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
.abs-card-h{ padding:.9rem 1.2rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.55rem; }
.abs-ic    { width:32px; height:32px; border-radius:9px; background:linear-gradient(135deg,#0f4c5c,#2a9d8f); color:#fff;
             display:flex; align-items:center; justify-content:center; font-size:.8rem; flex-shrink:0; }
.abs-tl    { font-size:.92rem; font-weight:700; color:#1a2b3c; }
.abs-c     { padding:1.2rem 1.3rem; }

/* ── Grid ──────────────────────────────────────────────── */
.grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
.grid-3 { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
@media(max-width:900px){ .grid-3 { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:680px){ .grid-3,.grid-2 { grid-template-columns:1fr; } }

/* ── Form controls ─────────────────────────────────────── */
.lb  { display:block; font-size:.74rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; }
.req { color:#e11d48; }
.inp { width:100%; border:1.5px solid #e2e8f0; border-radius:9px; padding:.6rem .8rem; font-size:.85rem; outline:none; transition:border-color .18s,box-shadow .18s; background:#fff; }
.inp:focus { border-color:#1f7a8c; box-shadow:0 0 0 3px rgba(31,122,140,.12); }
.txta { min-height:110px; resize:vertical; }
.help { font-size:.72rem; color:#94a3b8; margin-top:.22rem; }

/* ── Search student ────────────────────────────────────── */
.student-search-wrap { position:relative; margin-bottom:.6rem; }
.student-search-wrap .icon-left { position:absolute; left:.7rem; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:.8rem; pointer-events:none; }
.search-inp { padding-left:2rem !important; }
#studentSelect option.hidden { display:none; }

/* ── Period chips ──────────────────────────────────────── */
.period-row   { display:flex; gap:.65rem; flex-wrap:wrap; margin-top:.4rem; }
.period-chip  { display:inline-flex; align-items:center; gap:.4rem; border:1.5px solid #d1e8ec; background:#f0f9fc;
                color:#0f4c5c; border-radius:10px; padding:.46rem .8rem; font-size:.79rem; font-weight:700; cursor:pointer;
                transition:all .17s; }
.period-chip:hover, .period-chip:has(input:checked) { background:#0f4c5c; color:#fff; border-color:#0f4c5c; }
.period-chip input { display:none; }

/* ── Justified toggle ──────────────────────────────────── */
.toggle-row   { display:flex; gap:.65rem; flex-wrap:wrap; }
.toggle-chip  { display:inline-flex; align-items:center; gap:.4rem; border:1.5px solid #e2e8f0; background:#f8fafc;
                color:#475569; border-radius:10px; padding:.46rem .85rem; font-size:.79rem; font-weight:700; cursor:pointer;
                transition:all .17s; }
.toggle-chip:has(input:checked).chip-yes { background:#dcfce7; border-color:#4ade80; color:#166534; }
.toggle-chip:has(input:checked).chip-no  { background:#fee2e2; border-color:#f87171; color:#991b1b; }
.toggle-chip input { display:none; }

/* ── Alerts ────────────────────────────────────────────── */
.alert     { border-radius:10px; padding:.88rem 1rem; font-size:.83rem; line-height:1.55; margin-bottom:.5rem; }
.al-danger { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
.al-info   { background:#f0f9ff; border:1px solid #bae6fd; color:#075985; }
.al-warn   { background:#fffbeb; border:1px solid #fde68a; color:#92400e; }

/* ── Conseils panel ────────────────────────────────────── */
.conseils  { background:linear-gradient(135deg,#0f4c5c11,#2a9d8f08); border:1px solid #b2d8de; border-radius:14px; padding:1.15rem 1.25rem; }
.conseils h3{ font-size:.83rem; font-weight:800; color:#0f4c5c; text-transform:uppercase; letter-spacing:.06em; margin-bottom:.8rem; }
.conseil-item { display:flex; gap:.6rem; align-items:flex-start; margin-bottom:.6rem; font-size:.79rem; color:#334155; line-height:1.5; }
.conseil-item:last-child{ margin-bottom:0; }
.conseil-dot { width:6px; height:6px; border-radius:50%; background:#2a9d8f; flex-shrink:0; margin-top:.4rem; }

/* ── Submit ────────────────────────────────────────────── */
.submit    { display:flex; gap:.75rem; flex-wrap:wrap; align-items:center; padding-top:.5rem; }
.btn-save  { background:linear-gradient(135deg,#0f4c5c,#2a9d8f); color:#fff; border:none; border-radius:9px;
             padding:.7rem 1.4rem; font-weight:700; font-size:.87rem; transition:opacity .18s; }
.btn-save:hover { opacity:.88; color:#fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="abs-shell">

    <!-- ─── HERO ──────────────────────────────────────────────── -->
    <section class="abs-hero">
        <p class="ey"><i class="fas fa-calendar-plus" style="margin-right:6px;"></i>Scolarité · Suivi assiduité</p>
        <h1 class="tt">Nouvelle Absence</h1>
        <p class="sb">Enregistrement d'une absence élève avec période, motif et statut de justification pour le suivi pédagogique et administratif camerounais.</p>
        <div class="tags">
            <span class="tag"><i class="fas fa-calendar-alt mr-1"></i><?= esc($current_academic_year ?? '—') ?></span>
            <span class="tag"><i class="fas fa-user-graduate mr-1"></i><?= count($students ?? []) ?> élève(s) actif(s)</span>
            <span class="tag"><i class="fas fa-shield-alt mr-1"></i>Saisie sécurisée CSRF</span>
        </div>
        <div class="buttons mt-3 mb-0">
            <a href="<?= base_url('admin/scolarite/absences') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour Liste</span>
            </a>
            <a href="<?= base_url('admin/scolarite') ?>" class="button btn-ghost is-small">
                <span class="icon is-small"><i class="fas fa-home"></i></span><span>Dashboard Scolarité</span>
            </a>
        </div>
    </section>

    <!-- ─── FLASH ERRORS ─────────────────────────────────────── -->
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (!empty($errors)): ?>
    <div class="alert al-danger">
        <strong><i class="fas fa-exclamation-triangle mr-1"></i>Erreur de validation</strong>
        <ul style="margin:.4rem 0 0 1rem;">
            <?php foreach ($errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/scolarite/absences/store') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <!-- ─── SECTION 1: Élève & période ────────────────────── -->
        <div class="abs-card">
            <div class="abs-card-h">
                <div class="abs-ic"><i class="fas fa-user-graduate"></i></div>
                <div class="abs-tl">Identification de l'élève &amp; Période</div>
            </div>
            <div class="abs-c">
                <!-- Recherche rapide + sélecteur élève -->
                <div style="margin-bottom:1rem;">
                    <label class="lb"><i class="fas fa-search" style="margin-right:4px;"></i>Recherche rapide élève</label>
                    <div class="student-search-wrap">
                        <span class="icon-left"><i class="fas fa-search"></i></span>
                        <input type="text" id="studentSearch" class="inp search-inp"
                               placeholder="Tapez le nom, prénom ou matricule de l'élève...">
                    </div>
                    <div class="help">La liste des élèves ci-dessous se filtre en temps réel.</div>
                </div>

                <div class="grid-3">
                    <div style="grid-column:span 2;">
                        <label class="lb">Élève <span class="req">*</span></label>
                        <select name="student_id" id="studentSelect" class="inp" required>
                            <option value="">— Sélectionner un élève —</option>
                            <?php foreach (($students ?? []) as $s): ?>
                            <option value="<?= (int)$s->id ?>"
                                    data-search="<?= strtolower(esc($s->matricule . ' ' . $s->first_name . ' ' . $s->last_name)) ?>"
                                    <?= old('student_id') == $s->id ? 'selected' : '' ?>>
                                <?= esc($s->matricule) ?> · <?= esc($s->last_name . ' ' . $s->first_name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="help"><span id="studentCount"><?= count($students ?? []) ?></span> élève(s) affiché(s)</div>
                    </div>
                    <div>
                        <label class="lb">Date d'absence <span class="req">*</span></label>
                        <input class="inp" type="date" name="date"
                               value="<?= esc(old('date', date('Y-m-d'))) ?>" required>
                        <div class="help">Format: JJ/MM/AAAA</div>
                    </div>
                </div>

                <!-- Période -->
                <div style="margin-top:1.1rem;">
                    <label class="lb">Période <span class="req">*</span></label>
                    <?php $p = old('period', 'FULL_DAY'); ?>
                    <div class="period-row">
                        <label class="period-chip">
                            <input type="radio" name="period" value="MORNING" <?= $p === 'MORNING' ? 'checked' : '' ?>>
                            <i class="fas fa-sun"></i> Matin (demi-journée)
                        </label>
                        <label class="period-chip">
                            <input type="radio" name="period" value="AFTERNOON" <?= $p === 'AFTERNOON' ? 'checked' : '' ?>>
                            <i class="fas fa-cloud-sun"></i> Après-midi (demi-journée)
                        </label>
                        <label class="period-chip">
                            <input type="radio" name="period" value="FULL_DAY" <?= $p === 'FULL_DAY' ? 'checked' : '' ?>>
                            <i class="fas fa-calendar-day"></i> Journée complète
                        </label>
                    </div>
                    <div class="help">Les demi-journées comptent 0.5 absence, la journée complète compte 1 absence.</div>
                </div>
            </div>
        </div>

        <!-- ─── SECTION 2: Justification & motif ─────────────── -->
        <div class="abs-card">
            <div class="abs-card-h">
                <div class="abs-ic"><i class="fas fa-comment-dots"></i></div>
                <div class="abs-tl">Justification &amp; Motif</div>
            </div>
            <div class="abs-c">
                <div class="grid-2" style="margin-bottom:1rem;">
                    <div>
                        <label class="lb">Statut de justification</label>
                        <div class="toggle-row">
                            <?php $j = old('justified', '0'); ?>
                            <label class="toggle-chip chip-no">
                                <input type="radio" name="justified" value="0" <?= $j === '0' ? 'checked' : '' ?>>
                                <i class="fas fa-times-circle"></i> Non justifiée
                            </label>
                            <label class="toggle-chip chip-yes">
                                <input type="radio" name="justified" value="1" <?= $j === '1' ? 'checked' : '' ?>>
                                <i class="fas fa-check-circle"></i> Justifiée
                            </label>
                        </div>
                        <div class="help">Une absence justifiée requiert un justificatif officiel.</div>
                    </div>
                    <div>
                        <div class="al-warn" style="font-size:.76rem; padding:.65rem .8rem;">
                            <strong><i class="fas fa-info-circle mr-1"></i>Rappel réglementaire</strong><br>
                            Selon la réglementation MINESEC, une absence justifiée doit être accompagnée d'un certificat médical ou d'une lettre des parents dans les 48h.
                        </div>
                    </div>
                </div>

                <div>
                    <label class="lb">Motif détaillé <span class="req">*</span></label>
                    <textarea class="inp txta" name="reason"
                              placeholder="Ex: Maladie (fièvre typhoïde, paludisme), Deuil familial, Rendez-vous médical, Transport indisponible, Cérémonie familiale..."
                              required><?= esc(old('reason')) ?></textarea>
                    <div class="help">Minimum 10 caractères · Figurera dans le dossier élève et les rapports MINESEC.</div>
                </div>
            </div>
        </div>

        <!-- ─── SECTION 3: Conseils pédagogiques ─────────────── -->
        <div class="abs-card">
            <div class="abs-card-h">
                <div class="abs-ic"><i class="fas fa-lightbulb"></i></div>
                <div class="abs-tl">Conseils assiduité — Contexte camerounais</div>
            </div>
            <div class="abs-c">
                <div class="grid-2">
                    <div class="conseils">
                        <h3><i class="fas fa-book-open mr-1"></i>Suivi MINESEC</h3>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Au-delà de <strong>10 absences non justifiées</strong>, l'élève peut être convoqué au conseil de classe pour avertissement.</div></div>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Un taux d'absentéisme supérieur à <strong>20%</strong> entraîne l'exclusion de l'élève des examens officiels (BEPC/BAC).</div></div>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Les absences doivent être saisies dans les <strong>24h</strong> pour garantir la cohérence des relevés mensuels.</div></div>
                    </div>
                    <div class="conseils">
                        <h3><i class="fas fa-clipboard-list mr-1"></i>Bonnes pratiques</h3>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Contacter les parents/tuteurs par téléphone pour toute absence non signalée le jour même.</div></div>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Archiver les justificatifs physiques dans le dossier papier de l'élève au secrétariat.</div></div>
                        <div class="conseil-item"><div class="conseil-dot"></div><div>Signaler les absences répétées le lundi matin au conseiller pédagogique pour suivi.</div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── SUBMIT ─────────────────────────────────────────── -->
        <div class="abs-card">
            <div class="abs-c">
                <div class="submit">
                    <button type="submit" class="button btn-save">
                        <span class="icon"><i class="fas fa-save"></i></span>
                        <span>Enregistrer l'absence</span>
                    </button>
                    <a href="<?= base_url('admin/scolarite/absences') ?>" class="button is-light">
                        <span class="icon"><i class="fas fa-times"></i></span><span>Annuler</span>
                    </a>
                    <span style="font-size:.74rem; color:#94a3b8; margin-left:.5rem;">
                        <i class="fas fa-lock mr-1"></i>Formulaire protégé CSRF
                    </span>
                </div>
            </div>
        </div>

    </form>
</div>

<script>
// Live-search sur le sélecteur d'élèves
(function() {
    const searchInput = document.getElementById('studentSearch');
    const select      = document.getElementById('studentSelect');
    const countEl     = document.getElementById('studentCount');

    if (!searchInput || !select) return;

    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        let visible = 0;
        Array.from(select.options).forEach(opt => {
            if (!opt.value) return; // placeholder
            const searchData = opt.dataset.search || opt.text.toLowerCase();
            const match = !q || searchData.includes(q);
            opt.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        if (countEl) countEl.textContent = visible;
        // Reset selection if current selection is hidden
        const selected = select.options[select.selectedIndex];
        if (selected && selected.style.display === 'none') {
            select.value = '';
        }
    });
})();
</script>
<?= $this->endSection() ?>
