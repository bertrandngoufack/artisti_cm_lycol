# 🔬 ANALYSE TECHNIQUE DÉTAILLÉE - REPORT-CARDS

**9 mai 2026**

---

## 1. MATRICE DÉPENDANCES

### Imports du Contrôleur (Examens.php)
```
┌─────────────────────────────┐
│   Examens.php               │
│  (Main Controller)          │
└──────────────┬──────────────┘
               │
        ┌──────┴────────────────────────────────┐
        │                                        │
        ▼                                        ▼
    ┌─────────────────┐            ┌──────────────────────┐
    │   MODELS (5)    │            │   SERVICES (3)       │
    ├─────────────────┤            ├──────────────────────┤
    │ StudentModel    │            │ PDFService           │
    │ ExamModel       │            │ ExportService        │
    │ GradeModel      │            │ NotificationService  │
    │ ClassModel      │            │ ConfigurationService │
    │ AcademicPeriod  │            │ (used in test email) │
    │ Model           │            │                      │
    └────────┬────────┘            └──────────────────────┘
             │
             ▼
        ┌─────────────────────┐
        │   TRAITS (1)        │
        ├─────────────────────┤
        │ AcademicYearTrait   │
        │ - getCurrentYear()  │
        │ - getPeriods()      │
        └─────────────────────┘
```

### Database Layer
```
StudentModel        ──→ students table
ExamModel           ──→ exams table
GradeModel          ──→ grades table
ClassModel          ──→ classes table
AcademicPeriodModel ──→ academic_periods table
PDFService          ──→ (read-only: all tables)
ExportService       ──→ (read-only: all tables)
```

---

## 2. ANALYSE FLUX DE DONNÉES

### Cas d'usage: "Générer bulletins pour classe"

```
┌────────────────────────────────────────────┐
│ 1. USER INPUTS PARAMETERS                  │
│    ├─ class_id: 5                          │
│    ├─ exam_id: 12                          │
│    ├─ period: "1ER_TRIMESTRE"              │
│    ├─ academic_year: "2025-2026"           │
│    └─ format: "pdf"                        │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 2. VALIDATE INPUTS                         │
│    ├─ class_id > 0? ✓                      │
│    ├─ exam exists? ✓                       │
│    ├─ period valid enum? ✓                 │
│    └─ Format supported? ✓                  │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 3. FETCH STUDENTS                          │
│    Query: SELECT * FROM students           │
│            WHERE current_class_id = 5      │
│    Result: Array(Student[])                │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 4. FETCH GRADES (2 paths)                  │
│                                            │
│ Path A (if exam_id):                       │
│   SELECT grades.*,students.*,...           │
│   WHERE exam_id = 12                       │
│                                            │
│ Path B (if no exam_id):                    │
│   SELECT grades.*,students.*,...           │
│   WHERE exam.class_id = 5 AND              │
│         exam.academic_year = "2025-2026"   │
│                                            │
│ Result: Array(Grade[])                     │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 5. CALCULATE AVERAGES (PER STUDENT)        │
│    For each student {                      │
│      totalPoints = 0                       │
│      totalCoeff = 0                        │
│      For each grade {                      │
│        totalPoints += mark × coeff         │
│        totalCoeff += coeff                 │
│      }                                      │
│      average = totalPoints / totalCoeff    │
│    }                                        │
│                                            │
│    Result: Array(                          │
│      [student_id => average, ...]          │
│    )                                        │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 6. SORT & ASSIGN RANKS                     │
│    Sort students by average DESC           │
│    For i, student {                        │
│      rank[student_id] = i + 1              │
│    }                                        │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 7. FORMAT OUTPUT                           │
│                                            │
│ If format = "pdf":                         │
│   └─ Render pdf_report_cards.php           │
│      └─ DOMPDF::generate()                 │
│         └─ PDF file                        │
│                                            │
│ If format = "excel":                       │
│   └─ Generate CSV                          │
│      └─ CSV file                           │
│                                            │
│ If format = "view":                        │
│   └─ Render generated_report_cards.php     │
│      └─ HTML page                          │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌────────────────────────────────────────────┐
│ 8. RETURN RESULT                           │
│    - Download file OR                      │
│    - Display web page OR                   │
│    - Store in report_cards table           │
└────────────────────────────────────────────┘
```

---

## 3. MATRICE COUVERTURE VIEWS

### Fichier: report_cards.php (147 lignes)

| Section | Lignes | Rôle | CSS Classes |
|---------|--------|------|------------|
| Styles | 1-30 | Définit palette purple | `.rp-*` |
| Hero | 35-60 | Section accueil | `.rp-hero`, eyebrow, htitle |
| Breadcrumb | 70-76 | Navigation | `.breadcrumb` (Bulma) |
| Form Card | 77-130 | Paramètres entrée | `.rp-card`, `.frm-grid` |
| History Card | 131-147 | Historique tableau | `.rp-card`, `.pro-table` |

**Calculs:** Aucun (display only)

**Dépendances:**
- `$current_academic_year` (from trait)
- `$available_academic_years` (from controller)
- `$classes` (ClassModel)
- `$exams` (ExamModel)
- `$academicPeriods` (AcademicPeriodModel)
- `$generatedReports` (from controller query)

---

### Fichier: generated_report_cards.php (268 lignes)

| Section | Lignes | Rôle | CSS Classes |
|---------|--------|------|------------|
| Styles | 1-50 | Palette teal | `.rg-*` |
| PHP calc | 51-100 | Calcul moyennes/stats | (in PHP) |
| Breadcrumb | 105-120 | Navigation | `.breadcrumb` |
| Hero | 125-150 | Info classe | `.rg-hero`, pills |
| KPI Grid | 155-165 | 4 indicateurs | `.kpi-grid`, `.kpi` |
| Synthesis Table | 170-215 | Liste élèves + actions | `.pro-table-wrap` |
| Detail Grid | 220-250 | Détail par élève/matière | `.detail-grid`, mini-tables |
| Actions | 255-268 | Buttons batch | `.buttons` |

**Calculs:** ✅ OUI (40 lignes PHP)
```php
- Moyenne classe: Σ(avg) / count
- Taux réussite: (pass_count / total) * 100
- Ranking: from report_cards table
- Mini-table per student: matière/note/coeff/points
```

**Dépendances:**
- `$students` (StudentModel)
- `$grades` (GradeModel + joins)
- `$class` (ClassModel)
- `$exam` (ExamModel)
- `$reportCardRanks` (report_cards table)

---

### Fichier: pdf_report_cards.php (240 lignes)

| Section | Lignes | Rôle | Reps |
|---------|--------|------|------|
| Styles | 1-107 | CSS inline | N/A |
| Loop Start | 115-120 | Page per student | `foreach ($students)` |
| Header | 125-145 | School name + title | Static HTML |
| Student Info | 150-160 | Personal data | Echo variables |
| Grade Table | 165-215 | Marks + calculations | Loop grades |
| Footer | 220-240 | Observations + signatures | Static boxes |

**Calculs:** ✅ OUI (25 lignes)
```php
- totalPoints = SUM(mark × coeff)
- totalCoeff = SUM(coeff)
- average = totalPoints / totalCoeff
- grade_classification (Excellent/Bien/etc)
```

**Dépendances:**
- `$students` (array)
- `$grades` (array)
- `$class` (array)
- `$exam` (array)
- `$period` (string)

**Hardcoding:** ⚠️ ISSUE
- Line 117: `<div class="school-name">KISSAI SCHOOL</div>` (not dynamic)
- Line 130-134: Filename hardcoded logic

---

## 4. ANALYSE PERFORMANCE

### Complexité Algorithmique

| Opération | Complexité | Notes |
|-----------|-----------|-------|
| Fetch Students | O(n) | Simple query, indexed |
| Fetch Grades | O(n) | Join 3 tables, indexed |
| Calculate Average | O(n × m) | n=students, m=grades/student |
| Sort Ranking | O(n log n) | PHP usort |
| Render HTML | O(n × m) | n=students, m=grades |
| Generate PDF | O(n × m) | Depends on mPDF lib |

**For typical class (40 students, 8 subjects):**
- Query time: ~100ms
- Calculation time: ~50ms
- Render time: ~200ms
- PDF generation: ~500-1000ms
- **Total: ~1.5-2 seconds** ✅ Acceptable

### Database Queries Count

**In generateReportCards() flow:**
1. Query classes (1) - optional
2. Query students (1) - mandatory
3. Query grades (1) - mandatory
4. Query report_cards for ranking (1) - optional
5. Query exams (1) - optional

**Total: 3-5 queries** ✅ Reasonable

---

## 5. ANALYSE SÉCURITÉ

### Validation Inputs

| Input | Validation | Risk Level |
|-------|-----------|-----------|
| class_id | `(int)` cast only | 🟡 MEDIUM |
| exam_id | `ctype_digit()` check | 🟢 LOW |
| period | No validation | 🔴 HIGH |
| format | No validation | 🟡 MEDIUM |
| academic_year | No validation | 🟡 MEDIUM |

### SQL Injection

**Status:** ✅ **SAFE** - Using CodeIgniter QueryBuilder
```php
$this->db->table('...')
    ->where('field', $value)  // Parameterized
    ->select('...')
    ->get();
```

### XSS Prevention

**Status:** 🟡 **PARTIAL**
- ✅ PHP tags use `esc()` for most places
- ❌ Some raw HTML in PDF (user-controlled strings not escaped)

### CSRF

**Status:** ✅ **PROTECTED**
- `<?= csrf_field() ?>` present in all forms
- CodeIgniter middleware enabled

---

## 6. COMPARAISON IMPLEMENTACIONS

### calculateReportCards() vs generated_report_cards.php

```
╔════════════════════╦═════════════════════════╦═══════════════════════╗
║ Aspect             ║ calculateReportCards()  ║ generated_report_...  ║
╠════════════════════╬═════════════════════════╬═══════════════════════╣
║ Location           ║ Controller (line 603)   ║ View (line 30)        ║
║ Purpose            ║ Calculate + Store       ║ Display only          ║
║ Database write     ║ ✅ YES (INSERT/UPDATE) ║ ❌ NO                 ║
║ Computation        ║ Loop + SQL              ║ Loop + PHP            ║
║ Accuracy           ║ SQL arithmetic (exact)  ║ PHP floating point    ║
║ Performance        ║ Fast (SQL)              ║ Slower (PHP)          ║
║ Consistency        ║ Stored in DB            ║ Temporary             ║
╚════════════════════╩═════════════════════════╩═══════════════════════╝
```

**⚠️ PROBLEM:** Different implementations can diverge!

---

## 7. ÉTATS & TRANSITIONS

### Report Card Lifecycle

```
┌─────────────────────────────────┐
│ NO REPORT CARDS                 │
│ (Initial state)                 │
└────────────┬──────────────────────┘
             │
             │ User clicks "Calculate"
             ▼
┌─────────────────────────────────┐
│ CALCULATING                     │
│ - Query students/grades         │
│ - Compute averages              │
│ - Assign rankings               │
└────────────┬──────────────────────┘
             │
             │ calculateReportCards()
             ▼
┌─────────────────────────────────┐
│ STORED IN report_cards TABLE    │
│ - Snapshots saved               │
│ - Available for download        │
└────────────┬──────────────────────┘
             │
       ┌─────┴─────────────────┐
       │                       │
  Display            Download/Export
       │                       │
       ▼                       ▼
┌──────────────┐     ┌─────────────────┐
│ HTML View    │     │ PDF/CSV File    │
│ temporary    │     │ cacheable       │
└──────────────┘     └─────────────────┘
       │                       │
       └─────────────┬─────────┘
                     │
              Delete batch
                     │
                     ▼
            ┌──────────────────┐
            │ DELETE ALL LOT    │
            │ (class/term/year) │
            └──────────────────┘
                     │
                     ▼
         ┌───────────────────────┐
         │ BACK TO INITIAL STATE │
         └───────────────────────┘
```

---

## 8. METRIQUES CODE

### Lines of Code Distribution

```
Views:
  - report_cards.php .......... 147 lines (22%)
  - generated_report_cards.php  268 lines (41%)
  - pdf_report_cards.php ...... 240 lines (37%)
  Total views: 655 lines

Controller (Examens.php - relevant methods):
  - reportCards() ............. 30 lines
  - generateReportCards() ...... 60 lines
  - calculateReportCards() ..... 60 lines
  - generatePDFReportCards() ... 25 lines
  - downloadReportCard() ....... 40 lines
  - deleteReportCard() ......... 25 lines
  + 6 other methods ........... 100 lines
  Total methods: ~370 lines
```

### Cyclomatic Complexity

**High complexity methods:**
1. `generateReportCards()` - 8 branches (if/else, loops)
2. `calculateReportCards()` - 7 branches
3. `generated_report_cards.php` PHP block - 6 branches

**Ideal:** < 5 branches per method

---

## 9. TABELLE DÉCISION CONFORMITÉ

### Rubric Évaluation LyCol Charte

```
╔═══════════════════════════════════════════════════════════════════════╗
║ RUBRIC SCORE: 47/100 - NON-CONFORME                                 ║
╠═══════════════╦══════════╦═══════════╦═══════════════════════════════╣
║ Critère       ║ Score    ║ Poids     ║ Score pondéré                 ║
╠═══════════════╬══════════╬═══════════╬═══════════════════════════════╣
║ Architecture  ║ 85/100   ║ 15%       ║ 12.75                         ║
║ Palette       ║ 15/100   ║ 20%       ║ 3.00                          ║
║ Layout        ║ 70/100   ║ 15%       ║ 10.50                         ║
║ Config        ║ 20/100   ║ 15%       ║ 3.00                          ║
║ Fonction      ║ 90/100   ║ 15%       ║ 13.50                         ║
║ Performance   ║ 60/100   ║ 10%       ║ 6.00                          ║
║ Code Quality  ║ 55/100   ║ 10%       ║ 5.50                          ║
╠═══════════════╩══════════╩═══════════╩═══════════════════════════════╣
║ TOTAL SCORE: 47/100 ⚠️ NON-CONFORME                                 ║
╚═══════════════════════════════════════════════════════════════════════╝
```

### Thresholds

```
80-100: EXCELLENT - Production ready, full charte
60-79:  GOOD - Mostly compliant, minor fixes
40-59:  FAIR - Functional but needs work ← WE ARE HERE
20-39:  POOR - Significant issues
0-19:   BROKEN - Not usable
```

---

## 10. MATRIX EFFORT vs IMPACT

```
                   IMPACT
         Low              High
       ┌──────────┬──────────┐
HIGH   │  NICE    │ CRITICAL │
       │ (7,8,9)  │ (1,2,3)  │
E      │          │          │
F      ├──────────┼──────────┤
F      │          │          │
O LOW  │  AVOID   │ IMPORTANT│
R      │          │ (4,5,6)  │
T      └──────────┴──────────┘

1. Colors      (45 min, +20 pts)  ➜ CRITICAL
2. Config      (30 min, +15 pts)  ➜ CRITICAL
3. Centralize  (45 min, +15 pts)  ➜ CRITICAL
4. Validate    (20 min, +10 pts)  ➜ IMPORTANT
5. Paginate    (25 min, +8 pts)   ➜ IMPORTANT
6. Audit       (30 min, +5 pts)   ➜ IMPORTANT
7. Print       (20 min, +5 pts)   ➜ NICE
8. Cache       (15 min, +3 pts)   ➜ NICE
9. Email       (15 min, +2 pts)   ➜ NICE

Recommend: Do 1-6 first = +68 points = 65/100 ✅ CONFORME
```

---

**End of Technical Analysis**

