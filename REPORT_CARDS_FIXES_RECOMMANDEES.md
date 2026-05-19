# 🔧 FIXES RECOMMANDÉES - MODULE REPORT-CARDS

## Priorités d'implémentation

---

## CRITIQUE 🔴

### 1. Standardiser les Palettes Couleurs à la Charte LyCol

**Charte officielle:**
```css
--primary:    #1d3557 (Navy)
--secondary:  #2a6f97 (Blue)
--tertiary:   #52b788 (Green)
--accent:     #f4a261 (Orange)
--light:      #e8e8e8 (Gray)
```

**Fichiers à modifier:**

#### 1.1 report_cards.php (Paramètres)
```diff
- .rp-hero{background:linear-gradient(135deg,#5b2c6f 0%,#8e44ad 56%,#b36ad6 100%);
+ .rp-hero{background:linear-gradient(135deg,#1d3557 0%,#2a6f97 56%,#52b788 100%);

- .rp-card-hdr{background:#fcf8ff;
+ .rp-card-hdr{background:#f0f2f5;

- .rp-card-title .b{background:linear-gradient(135deg,#5b2c6f,#8e44ad);
+ .rp-card-title .b{background:linear-gradient(135deg,#1d3557,#2a6f97);

- .btn-main{background:linear-gradient(135deg,#5b2c6f,#8e44ad);
+ .btn-main{background:linear-gradient(135deg,#1d3557,#2a6f97);

- .pro-table tbody tr:hover td{background:#faf5ff;}
+ .pro-table tbody tr:hover td{background:#f0f2f5;}
```

#### 1.2 generated_report_cards.php (Affichage)
```diff
- .rg-hero{background:linear-gradient(135deg,#0f5a77 0%,#1f809f 52%,#3cb3cf 100%);
+ .rg-hero{background:linear-gradient(135deg,#1d3557 0%,#2a6f97 52%,#52b788 100%);

- .rg-head{background:#f4fbff;
+ .rg-head{background:#f0f2f5;

- .rg-chip{background:linear-gradient(135deg,#0f5a77,#3cb3cf);
+ .rg-chip{background:linear-gradient(135deg,#1d3557,#52b788);

- .btn-main{background:linear-gradient(135deg,#0f5a77,#1f809f);
+ .btn-main{background:linear-gradient(135deg,#1d3557,#2a6f97);

- .kpi{border:1px solid #edf1f5;background:#fff;
+ .kpi{border:1px solid #d5dce0;background:#fff;

- .pro-table tbody tr:hover td{background:#f2fbff}
+ .pro-table tbody tr:hover td{background:#f0f2f5}

- .status-ok{background:#e8f9ef;color:#1c7b49;border:1px solid #bae8cd}
+ .status-ok{background:#e6f7e6;color:#1d6b2f;border:1px solid #52b788}
```

#### 1.3 pdf_report_cards.php (PDF)
```diff
- .grades-table th {background-color: #4CAF50;
+ .grades-table th {background-color: #2a6f97;

- .grade-excellent { color: #4CAF50; font-weight: bold; }
- .grade-good { color: #2196F3; font-weight: bold; }
+ .grade-excellent { color: #52b788; font-weight: bold; }
+ .grade-good { color: #2a6f97; font-weight: bold; }

- .total-row {background-color: #e8f5e8 !important;
+ .total-row {background-color: #e6f7e6 !important;

- border-bottom: 3px solid #4CAF50;
+ border-bottom: 3px solid #2a6f97;
```

**Temps estimé:** 15 min

---

### 2. Créer Configuration École (nom + logo)

**Étape 1: Migration SQL**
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
('school_logo_url', 'http://example.com/logo.png', 'url'),
('school_address', 'Douala, Cameroon', 'string'),
('school_phone', '+237 1234567', 'string');
```

**Étape 2: Créer Service**
```php
// app/Services/SchoolConfigService.php
<?php
namespace App\Services;

class SchoolConfigService {
    protected $db;
    protected $cache = [];
    
    public function __construct() {
        $this->db = \Config\Database::connect();
    }
    
    public function get(string $key, $default = null) {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }
        
        $result = $this->db->table('school_settings')
            ->select('setting_value')
            ->where('setting_key', $key)
            ->get()
            ->getRowArray();
            
        $value = $result['setting_value'] ?? $default;
        $this->cache[$key] = $value;
        return $value;
    }
    
    public function getSchoolName(): string {
        return $this->get('school_name', 'KISSAI SCHOOL');
    }
    
    public function getLogoUrl(): string {
        return $this->get('school_logo_url', '');
    }
}
```

**Étape 3: Utiliser dans Contrôleur**
```php
// app/Controllers/Examens.php
protected $schoolConfigService;

public function __construct() {
    // ... existing code ...
    $this->schoolConfigService = new \App\Services\SchoolConfigService();
}

public function generateReportCards() {
    // ... existing code ...
    $data = $this->prepareViewData([
        'school_name' => $this->schoolConfigService->getSchoolName(),
        'school_logo' => $this->schoolConfigService->getLogoUrl(),
        // ... other data ...
    ]);
}
```

**Étape 4: Utiliser dans Vue PDF**
```php
// app/Views/admin/examens/pdf_report_cards.php
<?php if (!empty($school_logo)): ?>
<img src="<?= esc($school_logo) ?>" alt="Logo" style="max-width: 80px; height: auto;">
<?php endif; ?>

<div class="school-name">
    <?= esc($school_name ?? 'KISSAI SCHOOL') ?>
</div>
```

**Temps estimé:** 30 min

---

### 3. Centraliser Calcul Moyennes dans Model

**Créer ReportCardModel**
```php
// app/Models/ReportCardModel.php
<?php
namespace App\Models;

use CodeIgniter\Model;

class ReportCardModel extends Model {
    protected $table = 'report_cards';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'student_id', 'class_id', 'academic_year', 'term',
        'total_marks', 'average_marks', 'rank', 'remarks',
        'generated_by', 'generated_at'
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    /**
     * Calcule la moyenne pondérée pour un étudiant
     * @param int $studentId
     * @param int $examId (optional)
     * @param int $classId (optional)
     * @return float
     */
    public function calculateWeightedAverage(
        int $studentId, 
        ?int $examId = null, 
        ?int $classId = null
    ): float {
        $builder = $this->db->table('grades g')
            ->select('
                SUM(g.marks_obtained * COALESCE(s.coefficient, 1)) as weighted_total,
                SUM(COALESCE(s.coefficient, 1)) as total_coefficient
            ')
            ->join('subjects s', 's.id = g.subject_id', 'left')
            ->where('g.student_id', $studentId);
            
        if ($examId) {
            $builder->where('g.exam_id', $examId);
        } elseif ($classId) {
            $builder->join('exams e', 'e.id = g.exam_id')
                    ->where('e.class_id', $classId);
        }
        
        $result = $builder->get()->getRowArray();
        
        if (empty($result) || $result['total_coefficient'] <= 0) {
            return 0.0;
        }
        
        return round(
            (float) $result['weighted_total'] / 
            (float) $result['total_coefficient'], 
            2
        );
    }
    
    /**
     * Génère les bulletins pour une classe (avec rankings)
     */
    public function generateForClass(
        int $classId,
        string $academicYear,
        string $term,
        ?int $examId = null,
        int $generatedBy = 1
    ): int {
        $db = \Config\Database::connect();
        $studentModel = new StudentModel();
        $students = $studentModel->getStudentsByClass($classId);
        
        $rows = [];
        foreach ($students as $student) {
            $average = $this->calculateWeightedAverage(
                (int) $student['id'],
                $examId,
                $classId
            );
            
            $rows[] = [
                'student_id' => (int) $student['id'],
                'class_id' => $classId,
                'academic_year' => $academicYear,
                'term' => $term,
                'average_marks' => $average,
                'generated_by' => $generatedBy,
                'generated_at' => date('Y-m-d H:i:s')
            ];
        }
        
        // Tri et assignation de ranking
        usort($rows, fn($a, $b) => $b['average_marks'] <=> $a['average_marks']);
        foreach ($rows as $i => &$row) {
            $row['rank'] = $i + 1;
        }
        
        // Insert/Update
        foreach ($rows as $row) {
            $existing = $this->where('student_id', $row['student_id'])
                            ->where('class_id', $row['class_id'])
                            ->where('academic_year', $row['academic_year'])
                            ->where('term', $row['term'])
                            ->first();
            
            if ($existing) {
                $this->update($existing['id'], $row);
            } else {
                $this->insert($row);
            }
        }
        
        return count($rows);
    }
}
```

**Utiliser dans Contrôleur**
```php
// app/Controllers/Examens.php
protected $reportCardModel;

public function __construct() {
    $this->reportCardModel = new \App\Models\ReportCardModel();
    // ...
}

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

**Temps estimé:** 45 min

---

## IMPORTANT 🟡

### 4. Ajouter Validation Paramètres

```php
// app/Controllers/Examens.php - Dans chaque méthode

public function generateReportCards() {
    $this->validate([
        'class_id' => 'required|integer|greater_than[0]',
        'period' => 'permit_empty|in_list[1ER_TRIMESTRE,2EME_TRIMESTRE,3EME_TRIMESTRE]',
        'exam_id' => 'permit_empty|integer|greater_than[0]',
        'format' => 'permit_empty|in_list[pdf,excel,csv]',
    ]);
    
    if (!$this->validate()) {
        return redirect()->back()->withInput()->with('errors', 
            $this->validator->getErrors());
    }
    
    // ... rest of code ...
}
```

**Temps estimé:** 20 min

---

### 5. Implémenter Pagination

```php
// app/Views/admin/examens/generated_report_cards.php

<?php 
$itemsPerPage = 25;
$currentPage = 1;
$totalItems = count($students);
$totalPages = ceil($totalItems / $itemsPerPage);

$start = ($currentPage - 1) * $itemsPerPage;
$paginatedStudents = array_slice($students, $start, $itemsPerPage);
?>

<table class="pro-table">
    <!-- thead -->
    <tbody>
        <?php foreach ($paginatedStudents as $student): ?>
        <!-- rows -->
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav class="pagination" role="navigation">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a class="pagination-link <?= $p === $currentPage ? 'is-current' : '' ?>"
           href="?page=<?= $p ?>">
            <?= $p ?>
        </a>
    <?php endfor; ?>
</nav>
```

**Temps estimé:** 25 min

---

### 6. Implémenter Audit Trail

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

```php
// Dans Examens.php - calculateReportCards()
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

**Temps estimé:** 30 min

---

## OPPORTUNITÉS 🟢

### 7. Implémenter Print vraiment

```php
// app/Controllers/Examens.php
public function printAllReportCards() {
    $classId = (int) $this->request->getPost('class_id');
    $period = $this->request->getPost('period');
    
    // Récupérer les données
    $students = // ...
    $reportCards = // ...
    
    // Afficher vue print-friendly
    return view('admin/examens/print_report_cards', [
        'students' => $students,
        'reportCards' => $reportCards,
        'period' => $period
    ]);
}
```

---

### 8. Ajouter Caching PDF

```php
// app/Services/PDFService.php
public function generatePDF(string $html, string $filename, 
    bool $cache = true, int $cacheMinutes = 1440) {
    
    $cacheKey = 'pdf_' . md5($html . $filename);
    
    if ($cache) {
        $cached = cache()->get($cacheKey);
        if ($cached) {
            return $this->downloadResponse($cached, $filename);
        }
    }
    
    $pdf = $this->generatePDFContent($html);
    
    if ($cache) {
        cache()->save($cacheKey, $pdf, $cacheMinutes * 60);
    }
    
    return $this->downloadResponse($pdf, $filename);
}
```

---

## RÉSUMÉ TEMPS

| Fix | Temps | Priorité |
|-----|-------|----------|
| 1. Palettes couleurs | 15 min | 🔴 |
| 2. Config école | 30 min | 🔴 |
| 3. Centraliser calculs | 45 min | 🔴 |
| 4. Validation | 20 min | 🟡 |
| 5. Pagination | 25 min | 🟡 |
| 6. Audit trail | 30 min | 🟡 |
| 7. Print | 20 min | 🟢 |
| 8. Caching | 15 min | 🟢 |
| **TOTAL** | **3 heures** | - |

---

**Généré:** 9 mai 2026
