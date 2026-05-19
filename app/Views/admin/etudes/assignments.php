<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ETUDES / ASSIGNMENTS — Charte Violet/Aubergine */
    .asgn-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
    .asgn-hero { background:linear-gradient(135deg,#4a235a 0%,#6c3483 50%,#8e44ad 100%); border-radius:18px; box-shadow:0 18px 44px rgba(74,35,90,.28); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
    .asgn-hero::before { content:''; position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,.06); }
    .asgn-hero::after  { content:''; position:absolute; bottom:-90px; left:-40px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
    .asgn-hero .eyebrow   { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.6rem; }
    .asgn-hero .htitle    { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .5rem; }
    .asgn-hero .hsubtitle { font-size:.875rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
    .asgn-hero .htags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .asgn-hero .htags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
    .asgn-hero .btn-accent { background:#ffd166; border:none; color:#4a235a; font-weight:700; border-radius:9px; }
    .asgn-hero .btn-accent:hover { background:#ffbc2e; color:#4a235a; }
    .asgn-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
    .asgn-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
    .hero-mini { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-cell { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
    .hero-mini-cell .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-cell .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
    .sco-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sco-card-hdr { padding:.9rem 1.4rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; }
    .sco-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; display:flex; align-items:center; gap:.5rem; }
    .sco-card-hdr-title .hbadge { width:30px; height:30px; border-radius:7px; background:linear-gradient(135deg,#4a235a,#8e44ad); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .sco-card-body { padding:1.25rem 1.4rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.7rem 1rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem 1rem; font-size:.875rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#faf5ff; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .teacher-name { font-weight:700; color:#1a1a2e; font-size:.88rem; }
    .teacher-meta { font-size:.74rem; color:#888; margin-top:.15rem; }
    .sub-badge  { background:#f3e5f5; color:#6a1b9a; border-radius:20px; padding:.22rem .65rem; font-size:.72rem; font-weight:700; }
    .cls-badge  { background:#e8eaf6; color:#283593; border-radius:20px; padding:.22rem .65rem; font-size:.72rem; font-weight:700; }
    .year-badge { background:#e0f7fa; color:#006064; border-radius:20px; padding:.22rem .65rem; font-size:.72rem; font-weight:700; }
    .role-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .rb-principal  { background:#fff3e0; color:#e65100; border:1px solid #ffcc80; }
    .rb-substitute { background:#f9f9f9; color:#888; border:1px solid #e0e0e0; }
    .status-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .sb-on  { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .sb-off { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalAsgn     = count($assignments ?? []);
$activeAsgn    = count(array_filter($assignments ?? [], fn($a) => ($a['is_active'] ?? 0)));
$principalAsgn = count(array_filter($assignments ?? [], fn($a) => ($a['is_principal'] ?? 0)));
$yearsSet      = array_unique(array_column($assignments ?? [], 'academic_year'));
?>
<div class="asgn-shell">

    <section class="asgn-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-tie" style="margin-right:6px;"></i>Module Études — Ressources Pédagogiques</p>
                <h1 class="htitle">Assignations Enseignants</h1>
                <p class="hsubtitle">Associez chaque enseignant à une classe et une matière. Gérez les titulaires, suppléants et suivez les assignations par année académique. <?= number_format($totalAsgn) ?> assignation(s) configurée(s).</p>
                <div class="htags">
                    <span class="tag"><span class="icon is-small"><i class="fas fa-user-tie"></i></span><span><?= number_format($totalAsgn) ?> assignations</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-star"></i></span><span><?= number_format($principalAsgn) ?> titulaires</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-calendar-alt"></i></span><span><?= count($yearsSet) ?> année(s)</span></span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/assignments/create') ?>" class="button btn-accent is-small"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvelle Assignation</span></a>
                    <a href="<?= base_url('admin/etudes/timetable') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-calendar-alt"></i></span><span>Emplois du Temps</span></a>
                    <a href="<?= base_url('admin/etudes') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-home"></i></span><span>Études</span></a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini">
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($totalAsgn) ?></div><div class="msl">Assignations</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($activeAsgn) ?></div><div class="msl">Actives</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($principalAsgn) ?></div><div class="msl">Titulaires</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= count($yearsSet) ?></div><div class="msl">Années</div></div>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->has('success')): ?>
    <div class="notification is-success is-light" style="border-radius:10px;border-left:4px solid #27ae60;">
        <button class="delete"></button>
        <i class="fas fa-check-circle" style="margin-right:6px;"></i><?= esc(session('success')) ?>
    </div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
    <div class="notification is-danger is-light" style="border-radius:10px;border-left:4px solid #e74c3c;">
        <button class="delete"></button>
        <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i><?= esc(session('error')) ?>
    </div>
    <?php endif; ?>

    <!-- Filtres -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title"><div class="hbadge"><i class="fas fa-filter"></i></div>Filtres de Recherche</div>
        </div>
        <div class="sco-card-body">
            <form method="GET" action="<?= base_url('admin/etudes/assignments') ?>">
                <div class="columns is-variable is-3 is-multiline">
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Enseignant</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="teacher_id">
                                <option value="">Tous les enseignants</option>
                                <?php foreach ($teachers ?? [] as $tch): ?>
                                <option value="<?= $tch['id'] ?>" <?= ($filters['teacher_id'] ?? '') == $tch['id'] ? 'selected' : '' ?>><?= esc(trim(($tch['first_name'] ?? '') . ' ' . ($tch['last_name'] ?? ''))) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Classe</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="class_id">
                                <option value="">Toutes les classes</option>
                                <?php foreach ($classes ?? [] as $cls): ?>
                                <option value="<?= $cls['id'] ?>" <?= ($filters['class_id'] ?? '') == $cls['id'] ? 'selected' : '' ?>><?= esc($cls['name']) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Matière</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="subject_id">
                                <option value="">Toutes les matières</option>
                                <?php foreach ($subjects ?? [] as $sub): ?>
                                <option value="<?= $sub['id'] ?>" <?= ($filters['subject_id'] ?? '') == $sub['id'] ? 'selected' : '' ?>><?= esc($sub['name']) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Année académique</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="academic_year">
                                <option value="">Toutes les années</option>
                                <?php foreach ($available_academic_years ?? [] as $yr): ?>
                                <option value="<?= esc($yr) ?>" <?= ($filters['academic_year'] ?? '') === $yr ? 'selected' : '' ?>><?= esc($yr) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                </div>
                <div class="buttons mt-2 mb-0">
                    <button type="submit" class="button is-small" style="background:linear-gradient(135deg,#4a235a,#8e44ad);color:#fff;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button>
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-light" style="border-radius:8px;"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hbadge"><i class="fas fa-list"></i></div>
                Liste des Assignations
                <span style="background:#f3e5f5;color:#6a1b9a;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;"><?= number_format($totalAsgn) ?> assignation(s)</span>
            </div>
            <a href="<?= base_url('admin/etudes/assignments/create') ?>" class="button is-small" style="background:#ffd166;color:#4a235a;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvelle Assignation</span></a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($assignments)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Enseignant</th>
                        <th>Matière</th>
                        <th>Classe</th>
                        <th>Rôle</th>
                        <th>Année Académique</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assignments as $asgn):
                    $teacherFull = trim(($asgn['first_name'] ?? '') . ' ' . ($asgn['last_name'] ?? ''));
                    $isPrincipal = (bool)($asgn['is_principal'] ?? false);
                    ?>
                    <tr>
                        <td>
                            <div class="teacher-name"><?= esc($teacherFull ?: '—') ?></div>
                            <?php if (!empty($asgn['email'])): ?><div class="teacher-meta"><i class="fas fa-envelope" style="font-size:.65rem;margin-right:3px;"></i><?= esc($asgn['email']) ?></div><?php endif; ?>
                        </td>
                        <td><?php if (!empty($asgn['subject_name'])): ?><span class="sub-badge"><i class="fas fa-book" style="font-size:.65rem;margin-right:3px;"></i><?= esc($asgn['subject_name']) ?></span><?php else: ?><span style="color:#bbb;">—</span><?php endif; ?></td>
                        <td><?php if (!empty($asgn['class_name'])): ?><span class="cls-badge"><i class="fas fa-chalkboard" style="font-size:.65rem;margin-right:3px;"></i><?= esc($asgn['class_name']) ?></span><?php else: ?><span style="color:#bbb;">—</span><?php endif; ?></td>
                        <td>
                            <?php if ($isPrincipal): ?>
                            <span class="role-badge rb-principal"><i class="fas fa-star" style="font-size:.6rem;"></i> Titulaire</span>
                            <?php else: ?>
                            <span class="role-badge rb-substitute"><i class="fas fa-user" style="font-size:.6rem;"></i> Suppléant</span>
                            <?php endif; ?>
                        </td>
                        <td><?php if (!empty($asgn['academic_year'])): ?><span class="year-badge"><?= esc($asgn['academic_year']) ?></span><?php else: ?><span style="color:#bbb;">—</span><?php endif; ?></td>
                        <td><?php if ($asgn['is_active'] ?? false): ?><span class="status-badge sb-on"><i class="fas fa-circle" style="font-size:.45rem;"></i> Actif</span><?php else: ?><span class="status-badge sb-off"><i class="fas fa-circle" style="font-size:.45rem;"></i> Inactif</span><?php endif; ?></td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/etudes/assignments/view/' . $asgn['id']) ?>" class="button is-small is-light" style="border-radius:7px;" title="Voir"><span class="icon is-small"><i class="fas fa-eye"></i></span></a>
                                <a href="<?= base_url('admin/etudes/assignments/edit/' . $asgn['id']) ?>" class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                <form method="post" action="<?= base_url('admin/etudes/assignments/delete/' . $asgn['id']) ?>" style="display:inline;" onsubmit="return confirm('Supprimer cette assignation ?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="button is-small is-danger is-light" style="border-radius:7px;" title="Supprimer"><span class="icon is-small"><i class="fas fa-trash"></i></span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-tie"></i>
                <span>Aucune assignation configurée</span>
                <p style="font-size:.8rem;text-align:center;max-width:300px;margin-top:.3rem;">Créez des assignations pour associer enseignants, classes et matières</p>
                <a href="<?= base_url('admin/etudes/assignments/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#4a235a,#8e44ad);color:#fff;border:none;border-radius:8px;margin-top:.5rem;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer une assignation</span></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.notification .delete').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.notification').remove());
});
</script>
<?= $this->endSection() ?>
