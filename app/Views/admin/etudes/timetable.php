<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ETUDES / TIMETABLE — Charte Orange/Ambre */
    .tt-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
    .tt-hero { background:linear-gradient(135deg,#784212 0%,#b7770d 50%,#e67e22 100%); border-radius:18px; box-shadow:0 18px 44px rgba(120,66,18,.28); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
    .tt-hero::before { content:''; position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,.06); }
    .tt-hero::after  { content:''; position:absolute; bottom:-90px; left:-40px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
    .tt-hero .eyebrow   { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.6rem; }
    .tt-hero .htitle    { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .5rem; }
    .tt-hero .hsubtitle { font-size:.875rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
    .tt-hero .htags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .tt-hero .htags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
    .tt-hero .btn-accent { background:#ffd166; border:none; color:#6e3410; font-weight:700; border-radius:9px; }
    .tt-hero .btn-accent:hover { background:#ffbc2e; color:#6e3410; }
    .tt-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
    .tt-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
    .hero-mini { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-cell { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
    .hero-mini-cell .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-cell .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
    .sco-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sco-card-hdr { padding:.9rem 1.4rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; }
    .sco-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; display:flex; align-items:center; gap:.5rem; }
    .sco-card-hdr-title .hbadge { width:30px; height:30px; border-radius:7px; background:linear-gradient(135deg,#784212,#e67e22); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .sco-card-body { padding:1.25rem 1.4rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.7rem 1rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem 1rem; font-size:.875rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#fff8f0; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .day-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .7rem; border-radius:20px; font-size:.72rem; font-weight:700; white-space:nowrap; }
    .day-1 { background:#e8f5e9; color:#1b5e20; border:1px solid #a5d6a7; }  /* Lundi */
    .day-2 { background:#e3f2fd; color:#0d47a1; border:1px solid #90caf9; }  /* Mardi */
    .day-3 { background:#fce4ec; color:#880e4f; border:1px solid #f48fb1; }  /* Mercredi */
    .day-4 { background:#fff8e1; color:#f57f17; border:1px solid #ffe082; }  /* Jeudi */
    .day-5 { background:#f3e5f5; color:#4a148c; border:1px solid #ce93d8; }  /* Vendredi */
    .day-6 { background:#fbe9e7; color:#bf360c; border:1px solid #ffab91; }  /* Samedi */
    .day-7 { background:#f5f5f5; color:#616161; border:1px solid #e0e0e0; }  /* Dimanche */
    .time-badge { font-family:monospace; font-size:.82rem; font-weight:700; color:#784212; background:#fef3e2; padding:.18rem .55rem; border-radius:6px; }
    .room-badge { background:#f5f5f5; color:#666; border-radius:20px; padding:.18rem .55rem; font-size:.72rem; font-weight:600; }
    .status-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .sb-on  { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .sb-off { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$days = [1=>'Lundi',2=>'Mardi',3=>'Mercredi',4=>'Jeudi',5=>'Vendredi',6=>'Samedi',7=>'Dimanche'];
$totalTT       = (int)($total_timetables ?? count($timetables ?? []));
$classesCov    = (int)($classes_covered ?? 0);
$teachersInv   = (int)($teachers_involved ?? 0);
$subjectsCov   = (int)($subjects_covered ?? 0);
?>
<div class="tt-shell">

    <section class="tt-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-calendar-alt" style="margin-right:6px;"></i>Module Études — Organisation Horaire</p>
                <h1 class="htitle">Emplois du Temps</h1>
                <p class="hsubtitle">Coordonnez les interventions des enseignants, salles de classe et créneaux horaires. Visualisation par classe ou par matière, contrôle de conflits, impression PDF.</p>
                <div class="htags">
                    <span class="tag"><span class="icon is-small"><i class="fas fa-clock"></i></span><span><?= number_format($totalTT) ?> créneaux</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span><?= number_format($classesCov) ?> classes couverts</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-chalkboard-teacher"></i></span><span><?= number_format($teachersInv) ?> enseignants</span></span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/timetable/create') ?>" class="button btn-accent is-small"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouveau Créneau</span></a>
                    <a href="<?= base_url('admin/etudes/timetable/print') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-print"></i></span><span>Imprimer</span></a>
                    <a href="<?= base_url('admin/etudes') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-home"></i></span><span>Études</span></a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini">
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($totalTT) ?></div><div class="msl">Créneaux</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($classesCov) ?></div><div class="msl">Classes</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($teachersInv) ?></div><div class="msl">Enseignants</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($subjectsCov) ?></div><div class="msl">Matières</div></div>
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
            <div class="sco-card-hdr-title"><div class="hbadge"><i class="fas fa-filter"></i></div>Filtres</div>
        </div>
        <div class="sco-card-body">
            <form method="GET" action="<?= base_url('admin/etudes/timetable') ?>">
                <div class="columns is-variable is-3 is-multiline">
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
                        <div class="field"><label class="label is-small">Enseignant</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="teacher_id">
                                <option value="">Tous les enseignants</option>
                                <?php foreach ($teachers ?? [] as $tch): ?>
                                <option value="<?= $tch['id'] ?>" <?= ($filters['teacher_id'] ?? '') == $tch['id'] ? 'selected' : '' ?>><?= esc(trim(($tch['first_name'] ?? '') . ' ' . ($tch['last_name'] ?? ''))) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Jour</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="day">
                                <option value="">Tous les jours</option>
                                <?php foreach ($days as $num => $name): ?>
                                <option value="<?= $num ?>" <?= ($filters['day'] ?? '') == $num ? 'selected' : '' ?>><?= $name ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                </div>
                <div class="buttons mt-2 mb-0">
                    <button type="submit" class="button is-small" style="background:linear-gradient(135deg,#784212,#e67e22);color:#fff;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button>
                    <a href="<?= base_url('admin/etudes/timetable') ?>" class="button is-small is-light" style="border-radius:8px;"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hbadge"><i class="fas fa-list"></i></div>
                Créneaux Horaires
                <span style="background:#fef3e2;color:#784212;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;"><?= number_format($totalTT) ?> créneau(x)</span>
            </div>
            <a href="<?= base_url('admin/etudes/timetable/create') ?>" class="button is-small" style="background:#ffd166;color:#6e3410;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouveau Créneau</span></a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($timetables)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Horaire</th>
                        <th>Classe</th>
                        <th>Matière</th>
                        <th>Enseignant</th>
                        <th>Salle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($timetables as $tt):
                    $day = (int)($tt['day_of_week'] ?? 1);
                    $dayLabel = $days[$day] ?? 'Inconnu';
                    $startH = substr($tt['start_time'] ?? '', 0, 5);
                    $endH   = substr($tt['end_time'] ?? '', 0, 5);
                    $teacherName = trim(($tt['teacher_first_name'] ?? '') . ' ' . ($tt['teacher_last_name'] ?? ''));
                    ?>
                    <tr>
                        <td><span class="day-badge day-<?= $day ?>"><?= esc($dayLabel) ?></span></td>
                        <td><span class="time-badge"><?= esc($startH) ?> – <?= esc($endH) ?></span></td>
                        <td>
                            <?php if (!empty($tt['class_name'])): ?>
                            <a href="<?= base_url('admin/etudes/timetable/class/' . ($tt['class_id'] ?? '')) ?>" style="font-weight:700;color:#1a1a2e;text-decoration:none;"><?= esc($tt['class_name']) ?></a>
                            <?php else: ?><span style="color:#bbb;">—</span><?php endif; ?>
                        </td>
                        <td><span style="font-size:.85rem;color:#333;"><?= esc($tt['subject_name'] ?? '—') ?></span></td>
                        <td>
                            <?php if (!empty(trim($teacherName))): ?>
                            <span style="font-size:.82rem;color:#555;"><?= esc($teacherName) ?></span>
                            <?php else: ?><span style="color:#ccc;">Non assigné</span><?php endif; ?>
                        </td>
                        <td><?php if (!empty($tt['room'])): ?><span class="room-badge"><i class="fas fa-door-open" style="font-size:.65rem;margin-right:3px;"></i><?= esc($tt['room']) ?></span><?php else: ?><span style="color:#ccc;font-size:.8rem;">—</span><?php endif; ?></td>
                        <td><?php if ($tt['is_active']): ?><span class="status-badge sb-on"><i class="fas fa-circle" style="font-size:.45rem;"></i> Actif</span><?php else: ?><span class="status-badge sb-off"><i class="fas fa-circle" style="font-size:.45rem;"></i> Inactif</span><?php endif; ?></td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/etudes/timetable/' . $tt['id'] . '/edit') ?>" class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                <form method="post" action="<?= base_url('admin/etudes/timetable/' . $tt['id'] . '/delete') ?>" style="display:inline;" onsubmit="return confirm('Supprimer ce créneau horaire ?')">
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
                <i class="fas fa-calendar-alt"></i>
                <span>Aucun créneau horaire configuré</span>
                <a href="<?= base_url('admin/etudes/timetable/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#784212,#e67e22);color:#fff;border:none;border-radius:8px;margin-top:.5rem;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer un créneau</span></a>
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
