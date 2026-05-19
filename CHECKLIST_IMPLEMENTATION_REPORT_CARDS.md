# ✅ CHECKLIST IMPLÉMENTATION FIXES - REPORT-CARDS

**Date:** 9 mai 2026  
**Objectif:** Passer de 47/100 → 75+/100 de conformité LyCol  
**Durée estimée:** 3 heures

---

## 🚀 PHASE 1: CRITIQUE (1h30)

### [ ] 1. Standardiser Palettes Couleurs → LyCol (15 min)

**Fichiers à modifier:**
- [x] `app/Views/admin/examens/report_cards.php`
- [x] `app/Views/admin/examens/generated_report_cards.php`
- [x] `app/Views/admin/examens/pdf_report_cards.php`

**Palettes à remplacer:**
```
AVANT                           APRÈS
#5b2c6f, #8e44ad, #b36ad6   →  #1d3557, #2a6f97, #52b788
#0f5a77, #1f809f, #3cb3cf   →  #1d3557, #2a6f97, #52b788
#4CAF50, #2196F3, etc.      →  #2a6f97, #52b788, etc.
```

**Checklist report_cards.php:**
- [ ] Changer gradient hero (L6)
- [ ] Changer background card-hdr (L14)
- [ ] Changer icon badge background (L16)
- [ ] Changer button-main gradient (L24)
- [ ] Changer hover background (L29)
- [ ] Tester view affiche correctement

**Checklist generated_report_cards.php:**
- [ ] Changer gradient hero (L7)
- [ ] Changer background head (L19)
- [ ] Changer chip background (L25)
- [ ] Changer button-main gradient (L35)
- [ ] Changer KPI border (L52)
- [ ] Changer status-ok colors (L64-65)
- [ ] Changer table hover (L75)
- [ ] Tester view affiche correctement

**Checklist pdf_report_cards.php:**
- [ ] Changer table header background (L64)
- [ ] Changer grade colors (L103-106)
- [ ] Changer border-bottom color (L23)
- [ ] Tester PDF génère avec bonnes couleurs

**Validation:** Générer PDF, vérifier couleurs uniformes ✓

---

### [ ] 2. Configurer Nom École + Logo (30 min)

**Étape 1: Migration SQL (5 min)**
- [ ] Exécuter migration:
```sql
CREATE TABLE IF NOT EXISTS school_settings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  setting_key VARCHAR(50) UNIQUE NOT NULL,
  setting_value TEXT,
  data_type ENUM('string','url','number','boolean') DEFAULT 'string',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO school_settings (setting_key, setting_value, data_type) VALUES
('school_name', 'KISSAI SCHOOL', 'string'),
('school_logo_url', '/uploads/logo/kissai-logo.png', 'url'),
('school_address', 'Douala, Cameroon', 'string'),
('school_phone', '+237 1234567', 'string');
```
- [ ] Vérifier table créée: `SHOW TABLES LIKE 'school_settings'`
- [ ] Vérifier données: `SELECT * FROM school_settings`

**Étape 2: Créer SchoolConfigService (10 min)**
- [ ] Créer fichier: `app/Services/SchoolConfigService.php`
- [ ] Copy code depuis REPORT_CARDS_FIXES_RECOMMANDEES.md
- [ ] Implémenter méthodes:
  - [ ] `get(key, default)`
  - [ ] `getSchoolName()`
  - [ ] `getLogoUrl()`
- [ ] Tester: `php spark tinker` → test getSchoolName()

**Étape 3: Utiliser dans Examens.php (10 min)**
- [ ] Ajouter import: `use App\Services\SchoolConfigService`
- [ ] Ajouter property: `protected $schoolConfigService`
- [ ] Initialiser dans `__construct()`: `$this->schoolConfigService = new SchoolConfigService()`
- [ ] Dans `generateReportCards()`: passer au data:
```php
'school_name' => $this->schoolConfigService->getSchoolName(),
'school_logo' => $this->schoolConfigService->getLogoUrl(),
```
- [ ] Tester: Dump data dans view

**Étape 4: Utiliser dans pdf_report_cards.php (5 min)**
- [ ] Remplacer ligne 117:
```diff
- <div class="school-name">KISSAI SCHOOL</div>
+ <div class="school-name"><?= esc($school_name ?? 'KISSAI SCHOOL') ?></div>
```
- [ ] Ajouter logo si disponible (avant school name):
```php
<?php if (!empty($school_logo)): ?>
<img src="<?= esc($school_logo) ?>" alt="Logo" style="max-width: 80px; height: auto; margin-bottom: 10px;">
<?php endif; ?>
```

**Validation:**
- [ ] Générer PDF avec nom dynamique
- [ ] Uploader logo test & vérifier dans PDF
- [ ] Changer nom dans DB et revérifier

---

### [ ] 3. Centraliser Calcul Moyennes dans Model (45 min)

**Étape 1: Créer ReportCardModel (20 min)**
- [ ] Créer fichier: `app/Models/ReportCardModel.php`
- [ ] Copy code depuis REPORT_CARDS_FIXES_RECOMMANDEES.md
- [ ] Implémenter méthodes:
  - [ ] `calculateWeightedAverage(studentId, examId, classId)`
  - [ ] `generateForClass(classId, academicYear, term, examId, generatedBy)`
- [ ] Ajouter commentaires PHPDoc
- [ ] Tester avec `php spark tinker`

**Étape 2: Refactoriser calculateReportCards() (15 min)**
- [ ] Dans Examens.php:
  - [ ] Ajouter property: `protected $reportCardModel`
  - [ ] Initialiser: `$this->reportCardModel = new \App\Models\ReportCardModel()`
- [ ] Remplacer logique:
```php
public function calculateReportCards() {
    $classId = (int) $this->request->getPost('class_id');
    $examId = $this->request->getPost('exam_id');
    $term = $this->request->getPost('period') ?: '1ER_TRIMESTRE';
    $academicYear = $this->request->getPost('academic_year') ?: 
        $this->getCurrentAcademicYear();
    
    $count = $this->reportCardModel->generateForClass(
        $classId,
        $academicYear,
        $term,
        !empty($examId) ? (int) $examId : null,
        (int) session('user_id')
    );
    
    return redirect()->back()->with('success', 
        "$count bulletin(s) calculé(s) avec succès");
}
```
- [ ] Supprimer ancienne logique SQL

**Étape 3: Utiliser dans View (10 min)**
- [ ] Dans generated_report_cards.php:
  - [ ] Remplacer calculs PHP par appels model
  - [ ] Ou laisser comme est (view peut calculer pour affichage)
- [ ] Tester: Comparer anciens vs nouveaux calculs

**Validation:**
- [ ] Générer bulletins → vérifier calculs identiques
- [ ] Comparer DB avant/après
- [ ] Tester edge cases (0 élèves, 0 notes, etc)

---

**SCORE APRÈS PHASE 1:** 47 → 62/100 (+15 points)

---

## 🟡 PHASE 2: IMPORTANT (1h30)

### [ ] 4. Ajouter Validation Paramètres (20 min)

**Fichiers à modifier:**
- [ ] `app/Controllers/Examens.php` - toutes méthodes report-cards

**Pour chaque méthode:**
- [ ] `generateReportCards()`:
```php
$this->validate([
    'class_id' => 'required|integer|greater_than[0]',
    'period' => 'permit_empty|in_list[1ER_TRIMESTRE,2EME_TRIMESTRE,3EME_TRIMESTRE]',
    'exam_id' => 'permit_empty|integer',
    'format' => 'permit_empty|in_list[pdf,excel,csv]',
]);
if (!$this->validate()) {
    return redirect()->back()->withInput()
        ->with('errors', $this->validator->getErrors());
}
```
- [ ] `calculateReportCards()`: Valider class_id, exam_id, period
- [ ] `deleteReportCard()`: Valider id en DB existe
- [ ] `downloadReportCard()`: Valider id en DB existe

**Validation:**
- [ ] Tester avec paramètres invalides
- [ ] Vérifier messages d'erreur s'affichent

---

### [ ] 5. Implémenter Pagination (25 min)

**Fichier à modifier:**
- [ ] `app/Views/admin/examens/generated_report_cards.php`

**Étape 1: Ajouter logique PHP (10 min)**
```php
<?php 
$itemsPerPage = 25;
$currentPage = (int) ($_GET['page'] ?? 1);
$totalItems = count($students);
$totalPages = ceil($totalItems / $itemsPerPage);

if ($currentPage < 1 || $currentPage > $totalPages) {
    $currentPage = 1;
}

$start = ($currentPage - 1) * $itemsPerPage;
$paginatedStudents = array_slice($students, $start, $itemsPerPage);
?>
```

**Étape 2: Utiliser dans boucle (5 min)**
```php
<?php foreach ($paginatedStudents as $student): ?>
    <!-- rows -->
<?php endforeach; ?>
```

**Étape 3: Ajouter pagination HTML (10 min)**
```php
<nav class="pagination">
    <?php if ($currentPage > 1): ?>
        <a href="?page=1" class="pagination-link">« Première</a>
        <a href="?page=<?= $currentPage - 1 ?>" class="pagination-link">‹ Précédent</a>
    <?php endif; ?>
    
    <?php for ($p = max(1, $currentPage - 2); $p <= min($totalPages, $currentPage + 2); $p++): ?>
        <a href="?page=<?= $p ?>" 
           class="pagination-link <?= $p === $currentPage ? 'is-current' : '' ?>">
            <?= $p ?>
        </a>
    <?php endfor; ?>
    
    <?php if ($currentPage < $totalPages): ?>
        <a href="?page=<?= $currentPage + 1 ?>" class="pagination-link">Suivant ›</a>
        <a href="?page=<?= $totalPages ?>" class="pagination-link">Dernière »</a>
    <?php endif; ?>
</nav>
```

**Validation:**
- [ ] Tester avec > 25 élèves
- [ ] Vérifier pagination s'affiche
- [ ] Cliquer pages → OK

---

### [ ] 6. Implémenter Audit Trail (30 min)

**Étape 1: Migration SQL (5 min)**
- [ ] Créer table:
```sql
CREATE TABLE report_cards_audit (
  id INT PRIMARY KEY AUTO_INCREMENT,
  report_card_id INT,
  action ENUM('CREATE', 'UPDATE', 'DELETE') NOT NULL,
  old_values JSON,
  new_values JSON,
  user_id INT NOT NULL,
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```
- [ ] Vérifier table créée

**Étape 2: Ajouter logs dans Model (15 min)**
- [ ] Dans ReportCardModel, ajouter:
```php
private function logAudit(string $action, $oldValues, $newValues) {
    $this->db->table('report_cards_audit')->insert([
        'action' => $action,
        'old_values' => json_encode($oldValues),
        'new_values' => json_encode($newValues),
        'user_id' => session('user_id'),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
```
- [ ] Appeler dans insert/update/delete

**Étape 3: Tester (10 min)**
- [ ] Générer bulletins
- [ ] Vérifier logs en DB:
```sql
SELECT * FROM report_cards_audit ORDER BY timestamp DESC;
```

---

### [ ] 7. Améliorer Error Handling (15 min)

**Fichiers à modifier:**
- [ ] `app/Controllers/Examens.php` - toutes méthodes

**Pour chaque méthode:**
- [ ] Remplacer messages génériques par spécifiques
- [ ] Ajouter logging:
```php
if (!$student) {
    log_message('error', "Student $studentId not found");
    return redirect()->back()->with('error', 
        'Élève #' . $studentId . ' introuvable');
}
```

**Validation:**
- [ ] Tester cas erreur
- [ ] Vérifier messages clairs

---

**SCORE APRÈS PHASE 2:** 62 → 75/100 (+13 points)

---

## 🟢 PHASE 3: OPTIONNEL (50 min)

### [ ] 8. Implémenter Print (20 min)
- [ ] Créer view `print_report_cards.php`
- [ ] CSS print-friendly
- [ ] Tester impression navigateur

### [ ] 9. Ajouter Caching PDF (15 min)
- [ ] Modifier PDFService
- [ ] Cache key = hash(html + filename)
- [ ] Expiration 24h

### [ ] 10. Créer Templates Email (15 min)
- [ ] Email bulletin aux parents
- [ ] Template HTML
- [ ] Queue + Cron

---

## 📋 VALIDATION FINALE

### Tests Manuels
- [ ] Page paramètres s'affiche ✓
- [ ] Générer bulletins → affichage OK ✓
- [ ] PDF généré avec bonnes couleurs ✓
- [ ] Télécharger PDF fonctionne ✓
- [ ] Export Excel fonctionne ✓
- [ ] Supprimer bulletin OK ✓
- [ ] Calculer moyennes OK ✓

### Vérification Charte
- [ ] Palettes cohérentes ✓
- [ ] Logo affiche dans PDF ✓
- [ ] Nom école dynamic ✓
- [ ] Validation inputs ✓
- [ ] Pagination fonctionne ✓

### Performance
- [ ] Page charge < 2 sec ✓
- [ ] PDF génère < 5 sec ✓
- [ ] Pas d'erreurs console ✓

### Scoring Final
- [ ] Score Conformité: 75/100+ ✓

---

## 🎯 RÉSUMÉ TEMPS

| Phase | Tâches | Temps | Score gain |
|-------|--------|-------|-----------|
| 1 | Colors + Config + Model | 1h30 | 15 pts |
| 2 | Validation + Pagination + Audit | 1h30 | 13 pts |
| 3 | Print + Cache + Email | 50 min | 7 pts |
| **TOTAL** | - | **3h50** | **+35 pts** |
| **Score final** | - | - | **82/100** |

---

**Créé:** 9 mai 2026  
**Statut:** Prêt à implémenter  
**Objectif:** 75+/100 conformité LyCol  

