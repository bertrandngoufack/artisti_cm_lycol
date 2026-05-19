<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ap-shell{display:flex;flex-direction:column;gap:1.35rem;margin-bottom:2rem}
    .ap-hero{background:linear-gradient(135deg,#1f6f5c 0%,#2a9d8f 58%,#55c3b6 100%);border-radius:18px;box-shadow:0 18px 42px rgba(31,111,92,.26);color:#fff;padding:1.9rem 2.1rem 1.6rem;position:relative;overflow:hidden}
    .ap-hero::before{content:'';position:absolute;top:-70px;right:-55px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,.06)}
    .ap-hero::after{content:'';position:absolute;bottom:-70px;left:-35px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04)}
    .ap-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.5rem}
    .ap-hero .htitle{font-size:1.72rem;font-weight:800;line-height:1.25;margin:0 0 .45rem;color:#fff}
    .ap-hero .hsubtitle{font-size:.87rem;line-height:1.6;margin:0;color:rgba(255,255,255,.88);max-width:46rem}

    .ap-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}
    .ap-card-hdr{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#f5fffc;display:flex;justify-content:space-between;align-items:center}
    .ap-card-title{font-size:.92rem;font-weight:700;color:#363636;display:flex;gap:.5rem;align-items:center}
    .ap-card-title .b{width:28px;height:28px;border-radius:7px;background:linear-gradient(135deg,#1f6f5c,#2a9d8f);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem}
    .ap-card-body{padding:1.2rem}

    .pgrid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.9rem}
    @media(max-width:980px){.pgrid{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(max-width:660px){.pgrid{grid-template-columns:1fr;}}

    .kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.8rem}
    @media(max-width:980px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(max-width:620px){.kpi-grid{grid-template-columns:1fr;}}
    .kpi{border:1px solid #e8f2ef;background:linear-gradient(180deg,#ffffff 0%,#f7fffc 100%);border-radius:12px;padding:.9rem .95rem}
    .kpi .k{font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:#7b7b7b;font-weight:700}
    .kpi .v{font-size:1.26rem;font-weight:800;color:#1f6f5c;line-height:1.1;margin-top:.35rem}
    .coherence-ok{border-left:4px solid #27ae60}
    .coherence-ko{border-left:4px solid #e67e22}

    .label{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:#6d6d6d}
    .input,.select select{border-radius:8px}
    .btn-main{background:linear-gradient(135deg,#1f6f5c,#2a9d8f);color:#fff;border:none;border-radius:8px;font-weight:700}

    .pro-table{width:100%;border-collapse:collapse}
    .pro-table thead th{padding:.7rem .9rem;font-size:.69rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#888;border-bottom:2px solid #f1f1f1;white-space:nowrap}
    .pro-table tbody td{padding:.82rem .9rem;font-size:.87rem;border-bottom:1px solid #f4f4f4;vertical-align:middle}
    .pro-table tbody tr:hover td{background:#f0fffb}
    .pro-table tbody tr:last-child td{border-bottom:none}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $selectedYear = $academicYear ?? $current_academic_year ?? ((new \Config\AcademicYear())->getCurrentAcademicYear()); ?>
<div class="ap-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li class="is-active"><a href="#" aria-current="page">Périodes Académiques</a></li>
        </ul>
    </nav>

    <section class="ap-hero">
        <div class="columns is-vcentered is-variable is-5">
            <div class="column is-8">
                <p class="eyebrow"><i class="fas fa-calendar-alt" style="margin-right:6px;"></i>Cadre Académique</p>
                <h1 class="htitle">Gestion des Périodes Académiques</h1>
                <p class="hsubtitle">Configurez les trimestres, leur calendrier, et maintenez la cohérence temporelle des examens, bulletins et statistiques.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <span class="tag is-light" style="border-radius:20px;font-weight:700;">Année <?= esc($selectedYear) ?></span>
            </div>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?><div class="notification is-success is-light" style="border-radius:10px;border-left:4px solid #27ae60;"><button class="delete"></button><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="notification is-danger is-light" style="border-radius:10px;border-left:4px solid #e74c3c;"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?><div class="notification is-danger is-light" style="border-radius:10px;border-left:4px solid #e74c3c;"><button class="delete"></button><ul><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <div class="ap-card">
        <div class="ap-card-hdr"><div class="ap-card-title"><span class="b"><i class="fas fa-filter"></i></span>Filtre Année + Création d'Année</div></div>
        <div class="ap-card-body">
            <div class="columns is-variable is-4">
                <div class="column is-6">
                    <form action="<?= base_url('admin/examens/academic-periods') ?>" method="get">
                        <div class="field">
                            <label class="label">Année académique</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="academic_year" onchange="this.form.submit()">
                                        <?php foreach (($availableYears ?? []) as $year): ?>
                                        <?php $val = $year['academic_year'] ?? ''; ?>
                                        <option value="<?= esc($val) ?>" <?= $val == $selectedYear ? 'selected' : '' ?>><?= esc($val) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="column is-6">
                    <form action="<?= base_url('admin/examens/academic-periods/create-year') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="field">
                            <label class="label">Nouvelle année académique</label>
                            <div class="field has-addons mb-0">
                                <p class="control is-expanded"><input class="input" type="text" name="academic_year" placeholder="2026-2027" pattern="\d{4}-\d{4}" required></p>
                                <p class="control"><button type="submit" class="button btn-main"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer</span></button></p>
                            </div>
                            <p class="help">Format requis: AAAA-AAAA</p>
                        </div>
                    </form>
                </div>
            </div>
            <?php if ($currentPeriod): ?>
                <div class="notification is-success is-light mt-2 mb-0" style="border-radius:10px;">
                    <strong>Période actuelle:</strong> <?= esc($currentPeriod['name']) ?> (<?= date('d/m/Y', strtotime($currentPeriod['start_date'])) ?> - <?= date('d/m/Y', strtotime($currentPeriod['end_date'])) ?>)
                </div>
            <?php else: ?>
                <div class="notification is-warning is-light mt-2 mb-0" style="border-radius:10px;">Aucune période active pour l'année <?= esc($selectedYear) ?>.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="ap-card">
        <div class="ap-card-hdr"><div class="ap-card-title"><span class="b"><i class="fas fa-chart-line"></i></span>Vue d'Ensemble</div></div>
        <div class="ap-card-body">
            <div class="kpi-grid mb-3">
                <div class="kpi"><div class="k">Périodes Configurées</div><div class="v"><?= (int) (($overview['total'] ?? 0)) ?></div></div>
                <div class="kpi"><div class="k">À Venir</div><div class="v"><?= (int) (($overview['upcoming'] ?? 0)) ?></div></div>
                <div class="kpi"><div class="k">En Cours</div><div class="v"><?= (int) (($overview['in_progress'] ?? 0)) ?></div></div>
                <div class="kpi"><div class="k">Terminées</div><div class="v"><?= (int) (($overview['finished'] ?? 0)) ?></div></div>
            </div>

            <?php $coherent = (bool) ($coherenceReport['is_coherent'] ?? false); ?>
            <div class="notification is-light <?= $coherent ? 'coherence-ok' : 'coherence-ko' ?> mb-0" style="border-radius:10px;">
                <strong>Contrôle de cohérence :</strong>
                <?php if ($coherent): ?>
                    calendrier académique cohérent pour <?= esc($selectedYear) ?> (types complets et sans chevauchement).
                    Intervalles inter-trimestres détectés: <?= (int) ($coherenceReport['gaps'] ?? 0) ?>.
                <?php else: ?>
                    incohérences détectées pour <?= esc($selectedYear) ?>.
                    Types manquants: <?= esc(implode(', ', (array) ($coherenceReport['missing_types'] ?? [])) ?: 'aucun') ?>;
                    chevauchements: <?= (int) ($coherenceReport['overlaps'] ?? 0) ?>.
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="ap-card">
        <div class="ap-card-hdr"><div class="ap-card-title"><span class="b"><i class="fas fa-sliders-h"></i></span>Configuration des Périodes</div></div>
        <div class="ap-card-body">
            <div class="pgrid">
            <?php if (!empty($periods)): ?>
                <?php foreach ($periods as $period): ?>
                <div style="border:1px solid #edf2f7;border-radius:12px;padding:.9rem;background:#fcfffe;">
                    <h4 style="font-weight:700;color:#1f6f5c;margin-bottom:.6rem;"><?= esc($period['name']) ?></h4>
                    <form action="<?= base_url('admin/examens/academic-periods/update') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="period_id" value="<?= $period['id'] ?>">
                        <div class="field"><label class="label">Date de début</label><input class="input" type="date" name="start_date" value="<?= esc($period['start_date']) ?>" required></div>
                        <div class="field"><label class="label">Date de fin</label><input class="input" type="date" name="end_date" value="<?= esc($period['end_date']) ?>" required></div>
                        <button type="submit" class="button btn-main is-fullwidth"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Mettre à jour</span></button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="notification is-warning is-light">Aucune période configurée pour l'année <?= esc($selectedYear) ?>.</div>
            <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!empty($periodStats)): ?>
    <div class="ap-card">
        <div class="ap-card-hdr"><div class="ap-card-title"><span class="b"><i class="fas fa-table"></i></span>Calendrier Académique</div></div>
        <div style="overflow-x:auto;">
            <table class="pro-table">
                <thead><tr><th>Période</th><th>Début</th><th>Fin</th><th>Durée</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($periodStats as $stats): ?>
                    <?php
                    $statusClass = 'is-light';
                    if (($stats['status'] ?? '') === 'En cours') $statusClass = 'is-success';
                    elseif (($stats['status'] ?? '') === 'Terminé') $statusClass = 'is-danger';
                    elseif (($stats['status'] ?? '') === 'À venir') $statusClass = 'is-warning';
                    ?>
                    <tr>
                        <td><strong><?= esc($stats['name']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($stats['start_date'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($stats['end_date'])) ?></td>
                        <td><?= esc($stats['duration']) ?></td>
                        <td><span class="tag <?= $statusClass ?>"><?= esc($stats['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.notification .delete').forEach(btn => btn.addEventListener('click', () => btn.closest('.notification').remove()));
</script>
<?= $this->endSection() ?>
