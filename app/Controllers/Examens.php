<?php

namespace App\Controllers;

use App\Models\ExamModel;
use App\Models\GradeModel;
use App\Models\StudentModel;
use App\Models\AcademicPeriodModel;
use App\Services\PDFService;
use App\Services\ExportService;
use App\Services\NotificationService;
use App\Traits\AcademicYearTrait;

class Examens extends BaseController
{
    use AcademicYearTrait;
    
    protected $examModel;
    protected $gradeModel;
    protected $studentModel;
    protected $classModel;
    protected $db;
    protected $pdfService;
    protected $exportService;
    protected $notificationService;

    public function __construct()
    {
        $this->examModel = new ExamModel();
        $this->gradeModel = new GradeModel();
        $this->studentModel = new StudentModel();
        $this->classModel = new \App\Models\ClassModel();
        $this->db = \Config\Database::connect();
        $this->pdfService = new PDFService();
        $this->exportService = new ExportService();
        $this->notificationService = new NotificationService();
        
        // Initialiser l'année scolaire
        $this->initAcademicYear();
    }

    public function index()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $recentExams = $this->examModel->getRecentExamsByAcademicYear(10, $academicYear);
        
        // Traduire les types et statuts des examens
        foreach ($recentExams as &$exam) {
            $exam['exam_type_translated'] = $this->translateExamType($exam['exam_type']);
            $exam['status_translated'] = $this->translateStatus($exam['status']);
        }
        
        $data = $this->prepareViewData([
            'title' => 'Module Examens',
            'stats' => $this->examModel->getExamStatsByAcademicYear($academicYear),
            'recentExams' => $recentExams,
            'academicPeriods' => $this->getAcademicPeriods()
        ]);

        return view('admin/examens/dashboard', $data);
    }

    public function exams()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $search = trim((string) $this->request->getGet('search'));
        $status = trim((string) $this->request->getGet('status'));
        $perPage = max(10, min(100, (int) ($this->request->getGet('per_page') ?? 20)));

        $exams = $this->examModel->getExamsPaginatedByAcademicYear($academicYear, $perPage, [
            'search' => $search,
            'status' => $status,
        ]);
        
        // Traduire les types et statuts des examens
        foreach ($exams as &$exam) {
            $exam['exam_type_translated'] = $this->translateExamType($exam['exam_type']);
            $exam['status_translated'] = $this->translateStatus($exam['status']);
        }
        
        $data = $this->prepareViewData([
            'title' => 'Gestion des Examens',
            'exams' => $exams,
            'pager' => $this->examModel->getExamsPager(),
            'filters' => [
                'academic_year' => $academicYear,
                'search' => $search,
                'status' => $status,
                'per_page' => $perPage,
            ],
            'academicPeriods' => $this->getAcademicPeriods()
        ]);

        return view('admin/examens/exams', $data);
    }

    public function createExam()
    {
        $data = $this->prepareViewData([
            'title' => 'Nouvel Examen',
            'classes' => $this->getClasses(),
            'academicPeriods' => $this->getAcademicPeriods(),
            'subjects' => $this->getSubjects()
        ]);

        return view('admin/examens/create_exam', $data);
    }

    public function storeExam()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'exam_type' => 'required|in_list[CONTINUOUS,MIDTERM,FINAL,COMPETITIVE]',
            'class_id' => 'required|integer',
            'exam_date' => 'required|valid_date',
            'total_marks' => 'required|numeric|greater_than[0]',
            'coefficient' => 'permit_empty|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $examData = [
            'name' => $this->request->getPost('name'),
            'exam_type' => $this->request->getPost('exam_type'),
            'class_id' => $this->request->getPost('class_id'),
            'exam_date' => $this->request->getPost('exam_date'),
            'total_marks' => $this->request->getPost('total_marks'),
            'coefficient' => $this->request->getPost('coefficient') ?: 1.0,
            'academic_year' => $this->getCurrentAcademicYear(),
            'status' => 'SCHEDULED'
        ];

        if ($this->examModel->insert($examData)) {
            try {
                $this->sendExamNotifications($examData);
            } catch (\Throwable $exception) {
                log_message('error', 'Exam notification failure after exam creation: {message}', [
                    'message' => $exception->getMessage(),
                ]);
            }
            
            return redirect()->to('admin/examens/exams')->with('success', 'Examen créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création');
        }
    }

    public function editExam($id)
    {
        $exam = $this->examModel->find($id);
        
        if (!$exam) {
            return redirect()->to('admin/examens/exams')->with('error', 'Examen non trouvé');
        }

        $data = [
            'title' => 'Modifier l\'Examen',
            'exam' => $exam,
            'classes' => $this->getClasses(),
            'academicPeriods' => $this->getAcademicPeriods(),
            'subjects' => $this->getSubjects()
        ];

        return view('admin/examens/edit_exam', $data);
    }

    public function updateExam($id)
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'exam_type' => 'required|in_list[CONTINUOUS,MIDTERM,FINAL,COMPETITIVE]',
            'class_id' => 'required|integer',
            'exam_date' => 'required|valid_date',
            'total_marks' => 'required|numeric|greater_than[0]',
            'coefficient' => 'permit_empty|numeric|greater_than[0]',
            'status' => 'permit_empty|in_list[SCHEDULED,IN_PROGRESS,COMPLETED,CANCELLED]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $examData = [
            'name' => $this->request->getPost('name'),
            'exam_type' => $this->request->getPost('exam_type'),
            'class_id' => $this->request->getPost('class_id'),
            'exam_date' => $this->request->getPost('exam_date'),
            'total_marks' => $this->request->getPost('total_marks'),
            'coefficient' => $this->request->getPost('coefficient') ?: 1.0,
            'status' => $this->request->getPost('status') ?: 'SCHEDULED'
        ];

        if ($this->examModel->update($id, $examData)) {
            return redirect()->to('admin/examens/exams')->with('success', 'Examen modifié avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification');
        }
    }

    public function deleteExam($id)
    {
        if ($this->examModel->delete($id)) {
            return redirect()->to('admin/examens/exams')->with('success', 'Examen supprimé avec succès');
        } else {
            return redirect()->back()->with('error', 'Erreur lors de la suppression');
        }
    }

    public function grades()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $search = trim((string) $this->request->getGet('search'));
        $status = trim((string) $this->request->getGet('status'));
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = max(5, min(100, (int) ($this->request->getGet('per_page') ?? 15)));

        $allExams = $this->examModel->getRecentExamsByAcademicYear(300, $academicYear);
        $filteredExams = [];

        foreach ($allExams as $exam) {
            $exam['grades_count'] = (int) $this->gradeModel->where('exam_id', $exam['id'])->countAllResults();
            $exam['total_students'] = (int) $this->studentModel->where('current_class_id', $exam['class_id'])->countAllResults();

            if ($search !== '') {
                $nameMatch = stripos((string) ($exam['name'] ?? ''), $search) !== false;
                $classMatch = stripos((string) ($exam['class_name'] ?? ''), $search) !== false;
                if (!$nameMatch && !$classMatch) {
                    continue;
                }
            }

            if ($status !== '' && strtoupper((string) ($exam['status'] ?? '')) !== strtoupper($status)) {
                continue;
            }

            $filteredExams[] = $exam;
        }

        $total = count($filteredExams);
        $offset = ($page - 1) * $perPage;
        $exams = array_slice($filteredExams, $offset, $perPage);
        
        // Traduire les types et statuts des examens
        foreach ($exams as &$exam) {
            $exam['exam_type_translated'] = $this->translateExamType($exam['exam_type']);
            $exam['status_translated'] = $this->translateStatus($exam['status']);
        }
        
        $data = $this->prepareViewData([
            'title' => 'Gestion des Notes',
            'exams' => $exams,
            'stats' => $this->examModel->getExamStatsByAcademicYear($academicYear),
            'filters' => [
                'academic_year' => $academicYear,
                'search' => $search,
                'status' => $status,
                'per_page' => $perPage,
            ],
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => max(1, (int) ceil($total / $perPage)),
            ],
            'academicPeriods' => $this->getAcademicPeriods($academicYear),
        ]);

        return view('admin/examens/grades', $data);
    }

    public function viewGrades($examId)
    {
        return $this->viewExam($examId);
    }

    public function enterGrades($examId)
    {
        $exam = $this->examModel->getExamWithDetails($examId);
        
        if (!$exam) {
            return redirect()->to('admin/examens/grades')->with('error', 'Examen non trouvé');
        }

        $students = $this->studentModel->getStudentsByClass($exam['class_id']);
        $subjectModel = new \App\Models\SubjectModel();
        $subjects = $subjectModel->getSubjectsByClass($exam['class_id']);
        if (empty($subjects)) {
            $subjects = $subjectModel->getActiveSubjects();
        }

        $selectedSubjectId = (int) ($this->request->getGet('subject_id') ?? 0);
        if ($selectedSubjectId <= 0 && !empty($subjects)) {
            $selectedSubjectId = (int) $subjects[0]['id'];
        }

        $existingGrades = [];
        if ($selectedSubjectId > 0) {
            $existingGrades = $this->gradeModel
                ->where('exam_id', $examId)
                ->where('subject_id', $selectedSubjectId)
                ->findAll();
        }

        $data = [
            'title' => 'Saisie des Notes',
            'exam' => $exam,
            'students' => $students,
            'grades' => $existingGrades,
            'subjects' => $subjects,
            'selectedSubjectId' => $selectedSubjectId,
            'passMark' => round(((float) ($exam['total_marks'] ?? 20)) / 2, 2),
        ];

        return view('admin/examens/enter_grades', $data);
    }

    public function storeGrades()
    {
        $examId = (int) $this->request->getPost('exam_id');
        $subjectId = (int) $this->request->getPost('subject_id');
        $grades = $this->request->getPost('grades');

        $exam = $this->examModel->find($examId);
        if (!$exam) {
            return redirect()->back()->withInput()->with('error', 'Examen introuvable pour la saisie des notes');
        }

        $subjectModel = new \App\Models\SubjectModel();
        $subjects = $subjectModel->getSubjectsByClass((int) $exam['class_id']);
        if (empty($subjects)) {
            $subjects = $subjectModel->getActiveSubjects();
        }
        $allowedSubjectIds = array_map(static fn ($subject) => (int) $subject['id'], $subjects);

        if ($subjectId <= 0 || !in_array($subjectId, $allowedSubjectIds, true)) {
            return redirect()->back()->withInput()->with('error', 'Matière invalide pour cette classe');
        }

        if (!$grades || !is_array($grades)) {
            return redirect()->back()->with('error', 'Aucune note à enregistrer');
        }

        $studentsByClass = $this->studentModel->getStudentsByClass((int) $exam['class_id']);
        $allowedStudentIds = array_map(static fn ($student) => (int) $student['id'], $studentsByClass);

        $maxMarks = (float) ($exam['total_marks'] ?? 20);
        $successCount = 0;
        $processedCount = 0;
        $errors = [];

        try {
            $this->db->transBegin();

            foreach ($grades as $studentId => $gradeData) {
                $studentId = (int) $studentId;
                $rawMarks = $gradeData['marks'] ?? null;
                if ($rawMarks === null || trim((string) $rawMarks) === '') {
                    // Skip empty rows to allow progressive subject entry.
                    continue;
                }

                $processedCount++;
                $marks = is_numeric($rawMarks) ? (float) $rawMarks : null;
                $comments = trim((string) ($gradeData['comments'] ?? ''));
                $savepoint = 'sp_grade_' . $studentId;

                $this->db->query('SAVEPOINT ' . $savepoint);

                try {
                    if (!in_array($studentId, $allowedStudentIds, true)) {
                        throw new \RuntimeException("Élève {$studentId} non autorisé pour la classe de cet examen");
                    }

                    if ($marks === null || !$this->gradeModel->validateGrade($marks, $maxMarks)) {
                        throw new \RuntimeException("Note invalide pour l'élève ID {$studentId}: {$marks}/{$maxMarks}");
                    }

                    $existingGrade = $this->gradeModel->where('exam_id', $examId)
                        ->where('student_id', $studentId)
                        ->where('subject_id', $subjectId)
                        ->first();

                    $gradePayload = [
                        'exam_id' => $examId,
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'marks_obtained' => $marks,
                        'remarks' => $comments,
                    ];

                    if ($existingGrade) {
                        if (!$this->gradeModel->update($existingGrade['id'], $gradePayload)) {
                            throw new \RuntimeException("Erreur lors de la mise à jour de la note pour l'élève {$studentId}");
                        }
                    } else {
                        if (!$this->gradeModel->insert($gradePayload)) {
                            throw new \RuntimeException("Erreur lors de l'insertion de la note pour l'élève {$studentId}");
                        }
                    }

                    $this->db->query('RELEASE SAVEPOINT ' . $savepoint);
                    $successCount++;
                } catch (\Throwable $studentError) {
                    $this->db->query('ROLLBACK TO SAVEPOINT ' . $savepoint);
                    $errors[] = $studentError->getMessage();
                }
            }

            if ($successCount > 0) {
                if (!$this->examModel->update($examId, ['status' => 'COMPLETED'])) {
                    throw new \RuntimeException('Échec de la mise à jour du statut de l\'examen');
                }
                $this->db->transCommit();
            } else {
                $this->db->transRollback();
                if ($processedCount === 0) {
                    return redirect()->back()->withInput()->with('error', 'Aucune note renseignée. Saisissez au moins une note avant enregistrement.');
                }
                return redirect()->back()->withInput()->with('error', 'Aucune note enregistrée. Vérifiez les données soumises.');
            }

        } catch (\Throwable $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()
                ->with('error', 'Transaction annulée: ' . $e->getMessage());
        }

        if (!empty($errors)) {
            return redirect()->to('admin/examens/grades/enter/' . $examId . '?subject_id=' . $subjectId)
                ->with('warning', 'Enregistrement partiel: ' . $successCount . ' note(s) sauvegardée(s), ' . count($errors) . ' erreur(s).')
                ->with('errors', $errors);
        }

        return redirect()->to('admin/examens/grades/enter/' . $examId . '?subject_id=' . $subjectId)
            ->with('success', "{$successCount} note(s) enregistrée(s) avec succès");
    }

    public function updateGrade($id)
    {
        $grade = $this->gradeModel->find($id);
        if (!$grade) {
            return redirect()->to('admin/examens/grades')->with('error', 'Note non trouvée');
        }

        $exam = $this->examModel->find((int) $grade['exam_id']);
        if (!$exam) {
            return redirect()->to('admin/examens/grades')->with('error', 'Examen lié introuvable');
        }

        $maxMarks = (float) ($exam['total_marks'] ?? 20);
        $subjectId = (int) ($grade['subject_id'] ?? 0);

        $marks = $this->request->getPost('marks_obtained');
        $remarks = $this->request->getPost('remarks');

        if (!is_numeric($marks) || !$this->gradeModel->validateGrade((float) $marks, $maxMarks)) {
            return redirect()->back()->withInput()->with('error', 'Note invalide. La valeur doit être entre 0 et ' . $maxMarks . '.');
        }

        $this->gradeModel->update($id, [
            'marks_obtained' => $marks,
            'remarks' => $remarks,
        ]);

        $redirect = 'admin/examens/grades/enter/' . $grade['exam_id'];
        if ($subjectId > 0) {
            $redirect .= '?subject_id=' . $subjectId;
        }

        return redirect()->to($redirect)->with('success', 'Note mise à jour avec succès');
    }

    public function deleteGrade($id)
    {
        $grade = $this->gradeModel->find($id);
        if (!$grade) {
            return redirect()->to('admin/examens/grades')->with('error', 'Note non trouvée');
        }

        $examId = $grade['exam_id'];
        $this->gradeModel->delete($id);

        return redirect()->to('admin/examens/grades/enter/' . $examId)->with('success', 'Note supprimée avec succès');
    }

    public function reportCards()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $selectedClassId = (int) ($this->request->getGet('class_id') ?? 0);
        $selectedExamId = (int) ($this->request->getGet('exam_id') ?? 0);
        $selectedPeriod = (string) ($this->request->getGet('period') ?? '');

        $generatedReports = $this->db->table('report_cards rc')
            ->select('MIN(rc.id) as id, MAX(rc.generated_at) as generated_at, rc.term as period, rc.academic_year, c.name as class_name, COUNT(DISTINCT rc.student_id) as student_count, "pdf" as format')
            ->join('classes c', 'c.id = rc.class_id', 'left')
            ->where('rc.academic_year', $academicYear)
            ->groupBy('rc.class_id, rc.term, c.name, rc.academic_year')
            ->orderBy('rc.generated_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = $this->prepareViewData([
            'title' => 'Bulletins de Notes',
            'classes' => $this->classModel->getActiveClasses(),
            'exams' => $this->examModel->getRecentExamsByAcademicYear(200, $academicYear),
            'academicPeriods' => $this->getAcademicPeriods($academicYear),
            'generatedReports' => $generatedReports,
            'filters' => [
                'academic_year' => $academicYear,
                'class_id' => $selectedClassId,
                'exam_id' => $selectedExamId,
                'period' => $selectedPeriod,
            ],
        ]);

        return view('admin/examens/report_cards', $data);
    }

    public function generateReportCards()
    {
        // Récupérer les paramètres depuis GET ou POST
        $classId = (int) ($this->request->getGet('class_id') ?? $this->request->getPost('class_id') ?? 0);
        $examIdRaw = $this->request->getGet('exam_id') ?? $this->request->getPost('exam_id');
        $examId = (!empty($examIdRaw) && ctype_digit((string) $examIdRaw)) ? (int) $examIdRaw : 0;
        $period = (string) ($this->request->getGet('period') ?? $this->request->getPost('period') ?? '');
        $format = $this->request->getGet('format') ?? $this->request->getPost('format');

        $exam = null;
        if ($examId > 0) {
            $exam = $this->examModel->find($examId);
            if (!$exam) {
                return redirect()->to('admin/examens/report-cards')->with('error', 'Examen introuvable pour la génération des bulletins');
            }
        }

        // Si on a un examId depuis le lien, récupérer les informations de l'examen
        if ($exam && $classId <= 0) {
            $classId = (int) $exam['class_id'];
        }

        if ($exam && $classId > 0 && (int) $exam['class_id'] !== $classId) {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Incohérence: cet examen n\'appartient pas à la classe sélectionnée');
        }

        $academicYear = $this->request->getGet('academic_year') ?? $this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear();
        $passMark = $exam ? round(((float) ($exam['total_marks'] ?? 20)) / 2, 2) : 10.0;

        $students = $classId > 0 ? $this->studentModel->getStudentsByClass($classId) : [];

        $grades = [];
        if ($examId > 0) {
            $grades = $this->gradeModel->getGradesByExam($examId);
        } elseif ($classId > 0) {
            $grades = $this->db->table('grades g')
                ->select('g.*, s.first_name, s.last_name, s.matricule, sub.name as subject_name, sub.coefficient as subject_coefficient, e.id as exam_id, e.name as exam_name, e.total_marks as exam_total_marks')
                ->join('students s', 's.id = g.student_id')
                ->join('subjects sub', 'sub.id = g.subject_id', 'left')
                ->join('exams e', 'e.id = g.exam_id')
                ->where('e.class_id', $classId)
                ->where('e.academic_year', $academicYear)
                ->orderBy('s.last_name', 'ASC')
                ->get()
                ->getResultArray();
        }

        $reportCardRanks = [];
        if ($classId > 0 && $period !== '') {
            $rows = $this->db->table('report_cards')
                ->select('student_id, rank')
                ->where('class_id', $classId)
                ->where('academic_year', $academicYear)
                ->where('term', $period)
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $reportCardRanks[(int) $row['student_id']] = (int) ($row['rank'] ?? 0);
            }
        }

        $data = $this->prepareViewData([
            'title' => 'Bulletins Générés',
            'class_id' => $classId,
            'exam_id' => $examId > 0 ? $examId : null,
            'period' => $period,
            'format' => $format,
            'academic_year' => $academicYear,
            'class' => $classId ? $this->classModel->find($classId) : null,
            'exam' => $exam,
            'students' => $students,
            'grades' => $grades,
            'reportCardRanks' => $reportCardRanks,
            'classes' => $this->classModel->getActiveClasses(),
            'academicPeriods' => $this->getAcademicPeriods($academicYear),
            'pass_mark' => $passMark,
        ]);

        return view('admin/examens/generated_report_cards', $data);
    }

    public function calculateReportCards()
    {
        $classId = (int) $this->request->getPost('class_id');
        $examId = $this->request->getPost('exam_id');
        $term = $this->request->getPost('period') ?: '1ER_TRIMESTRE';
        $academicYear = $this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear();

        if ($classId <= 0) {
            return redirect()->back()->with('error', 'Classe invalide pour le calcul des bulletins');
        }

        $students = $this->studentModel->getStudentsByClass($classId);
        if (empty($students)) {
            return redirect()->back()->with('error', 'Aucun élève trouvé pour cette classe');
        }

        $rows = [];
        foreach ($students as $student) {
            $builder = $this->db->table('grades g')
                ->select('AVG(g.marks_obtained) as avg_marks, COUNT(g.id) as grade_count, SUM(g.marks_obtained * COALESCE(s.coefficient, 1)) as weighted_marks, SUM(COALESCE(s.coefficient, 1)) as total_coefficient')
                ->join('exams e', 'e.id = g.exam_id')
                ->join('subjects s', 's.id = g.subject_id', 'left')
                ->where('g.student_id', (int) $student['id'])
                ->where('e.class_id', $classId)
                ->where('e.academic_year', $academicYear);

            if (!empty($examId) && ctype_digit((string) $examId)) {
                $builder->where('e.id', (int) $examId);
            }

            $stats = $builder->get()->getRowArray();
            $average = isset($stats['avg_marks']) ? (float) $stats['avg_marks'] : 0.0;
            $weightedAverage = 0.0;
            if ($stats && ($stats['total_coefficient'] ?? 0) > 0) {
                $weightedAverage = (float) $stats['weighted_marks'] / (float) $stats['total_coefficient'];
            }
            $gradeCount = (int) ($stats['grade_count'] ?? 0);

            $rows[] = [
                'student_id' => (int) $student['id'],
                'average_marks' => round($weightedAverage, 2),
                'total_marks' => round($average, 2),
                'grade_count' => $gradeCount,
            ];
        }

        usort($rows, static function ($a, $b) {
            return $b['average_marks'] <=> $a['average_marks'];
        });

        $generatedBy = (int) (session('user_id') ?: 1);
        foreach ($rows as $index => $row) {
            $payload = [
                'student_id' => $row['student_id'],
                'class_id' => $classId,
                'academic_year' => $academicYear,
                'term' => $term,
                'total_marks' => $row['total_marks'],
                'average_marks' => $row['average_marks'],
                'rank' => $index + 1,
                'generated_by' => $generatedBy,
                'generated_at' => date('Y-m-d H:i:s'),
            ];

            $existing = $this->db->table('report_cards')
                ->where('student_id', $row['student_id'])
                ->where('class_id', $classId)
                ->where('academic_year', $academicYear)
                ->where('term', $term)
                ->get()
                ->getRowArray();

            if ($existing) {
                $this->db->table('report_cards')->where('id', $existing['id'])->update($payload);
            } else {
                $this->db->table('report_cards')->insert($payload);
            }
        }

        return redirect()->back()->with('success', count($rows) . ' bulletin(s) recalculé(s) avec succès');
    }

    // Génération effective des PDF pour les bulletins
    public function generatePDFReportCards()
    {
        $classId = $this->request->getPost('class_id');
        $examId = $this->request->getPost('exam_id');
        $period = $this->request->getPost('period');

        $students = $this->studentModel->getStudentsByClass($classId);
        $grades = $examId ? $this->gradeModel->getGradesByExam($examId) : [];
        $class = $this->getClassById($classId);
        $exam = (!empty($examId) && ctype_digit((string) $examId)) ? $this->examModel->find((int) $examId) : null;

        $html = view('admin/examens/pdf_report_cards', [
            'students' => $students,
            'grades' => $grades,
            'class' => $class,
            'period' => $period,
            'exam' => $exam,
        ]);

        $className = $class['name'] ?? ('classe_' . (string) $classId);
        $filename = "bulletins_{$className}_{$period}_" . date('Y-m-d') . ".pdf";
        
        return $this->pdfService->generatePDF($html, $filename);
    }

    public function generateStudentPdf()
    {
        $studentId = (int) $this->request->getPost('student_id');
        $classId = (int) $this->request->getPost('class_id');
        $examId = $this->request->getPost('exam_id');
        $period = $this->request->getPost('period') ?: '1ER_TRIMESTRE';

        if ($studentId <= 0 || $classId <= 0) {
            return redirect()->back()->with('error', 'Paramètres invalides pour le PDF individuel');
        }

        $student = $this->studentModel->find($studentId);
        if (!$student) {
            return redirect()->back()->with('error', 'Élève introuvable');
        }

        $grades = [];
        $exam = null;
        if (!empty($examId) && ctype_digit((string) $examId)) {
            $exam = $this->examModel->find((int) $examId);
            $grades = array_values(array_filter(
                $this->gradeModel->getGradesByExam((int) $examId),
                static fn($g) => (int) $g['student_id'] === $studentId
            ));
        }

        $html = view('admin/examens/pdf_report_cards', [
            'students' => [$student],
            'grades' => $grades,
            'class' => $this->getClassById($classId),
            'period' => $period,
            'exam' => $exam,
        ]);

        $filename = 'bulletin_' . $studentId . '_' . date('Ymd_His') . '.pdf';
        return $this->pdfService->generatePDF($html, $filename);
    }

    public function generateStudentExcel()
    {
        $studentId = (int) $this->request->getPost('student_id');
        $examId = $this->request->getPost('exam_id');

        if ($studentId <= 0 || empty($examId) || !ctype_digit((string) $examId)) {
            return redirect()->back()->with('error', 'Paramètres invalides pour l\'export Excel individuel');
        }

        $student = $this->studentModel->find($studentId);
        if (!$student) {
            return redirect()->back()->with('error', 'Élève introuvable');
        }

        $grades = array_values(array_filter(
            $this->gradeModel->getGradesByExam((int) $examId),
            static fn($g) => (int) $g['student_id'] === $studentId
        ));

        $csv = "matricule,nom,prenom,note,appreciation\n";
        foreach ($grades as $grade) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s\n",
                $student['matricule'] ?? '',
                $student['last_name'] ?? '',
                $student['first_name'] ?? '',
                $grade['marks_obtained'] ?? '0',
                str_replace(',', ' ', (string) ($grade['remarks'] ?? ''))
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="bulletin_' . $studentId . '.csv"')
            ->setBody($csv);
    }

    public function downloadReportCard($id)
    {
        $reportId = 0;
        if (is_numeric($id) && ctype_digit((string) $id)) {
            $reportId = (int) $id;
        } elseif (strtolower((string) $id) === 'id') {
            // Fallback ergonomique pour l'URL documentation /download/id.
            $latest = $this->db->table('report_cards')
                ->select('id')
                ->orderBy('generated_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            if (!$latest || empty($latest['id'])) {
                return redirect()->to('admin/examens/report-cards')->with('error', 'Aucun bulletin disponible pour téléchargement');
            }

            $reportId = (int) $latest['id'];
        } else {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Identifiant bulletin invalide. Utilisez un identifiant numérique');
        }

        $report = $this->db->table('report_cards rc')
            ->select('rc.*, s.first_name, s.last_name, s.matricule, c.name as class_name')
            ->join('students s', 's.id = rc.student_id', 'left')
            ->join('classes c', 'c.id = rc.class_id', 'left')
            ->where('rc.id', $reportId)
            ->get()
            ->getRowArray();

        if (!$report) {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Bulletin non trouvé');
        }

        $student = $this->studentModel->find((int) $report['student_id']);
        if (!$student) {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Élève introuvable pour ce bulletin');
        }

        $class = $this->classModel->find((int) $report['class_id']);

        // Récupération des notes pour produire un bulletin professionnel complet.
        $grades = $this->db->table('grades g')
            ->select('g.*, sub.name as subject_name, sub.coefficient as subject_coefficient, e.id as exam_id, e.name as exam_name, e.total_marks as exam_total_marks')
            ->join('exams e', 'e.id = g.exam_id')
            ->join('subjects sub', 'sub.id = g.subject_id', 'left')
            ->where('g.student_id', (int) $report['student_id'])
            ->where('e.class_id', (int) $report['class_id'])
            ->where('e.academic_year', (string) $report['academic_year'])
            ->orderBy('e.exam_date', 'ASC')
            ->get()
            ->getResultArray();

        $reportCardRanks = [
            (int) $report['student_id'] => (int) ($report['rank'] ?? 0),
        ];

        $html = view('admin/examens/pdf_report_cards', [
            'students' => [$student],
            'grades' => $grades,
            'class' => $class,
            'period' => (string) ($report['term'] ?? ''),
            'exam' => null,
            'academic_year' => (string) ($report['academic_year'] ?? ''),
            'pass_mark' => 10.0,
            'reportCardRanks' => $reportCardRanks,
        ]);

        $studentLabel = trim(($report['first_name'] ?? '') . '_' . ($report['last_name'] ?? ''));
        $studentLabel = preg_replace('/[^A-Za-z0-9_\-]/', '_', $studentLabel) ?: 'eleve';
        $filename = 'bulletin_' . $studentLabel . '_' . $reportId . '.pdf';

        return $this->pdfService->generatePDF($html, $filename);
    }

    public function deleteReportCard($id)
    {
        $report = $this->db->table('report_cards')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$report) {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Bulletin introuvable pour suppression');
        }

        $deleted = $this->db->table('report_cards')
            ->where('class_id', (int) $report['class_id'])
            ->where('academic_year', (string) $report['academic_year'])
            ->where('term', (string) $report['term'])
            ->delete();

        if (!$deleted) {
            return redirect()->to('admin/examens/report-cards')->with('error', 'Erreur lors de la suppression du lot de bulletins');
        }

        return redirect()->to('admin/examens/report-cards')->with('success', 'Lot de bulletins supprimé avec succès');
    }

    public function downloadAllPdf()
    {
        return $this->generatePDFReportCards();
    }

    public function exportAllExcel()
    {
        $classId = (int) $this->request->getPost('class_id');
        $period = $this->request->getPost('period') ?: '1ER_TRIMESTRE';
        $academicYear = $this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear();

        $rows = $this->db->table('report_cards rc')
            ->select('s.matricule, s.last_name, s.first_name, rc.average_marks, rc.rank')
            ->join('students s', 's.id = rc.student_id', 'left')
            ->where('rc.class_id', $classId)
            ->where('rc.term', $period)
            ->where('rc.academic_year', $academicYear)
            ->orderBy('rc.rank', 'ASC')
            ->get()
            ->getResultArray();

        $csv = "matricule,nom,prenom,moyenne,rang\n";
        foreach ($rows as $row) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s\n",
                $row['matricule'] ?? '',
                str_replace(',', ' ', (string) ($row['last_name'] ?? '')),
                str_replace(',', ' ', (string) ($row['first_name'] ?? '')),
                $row['average_marks'] ?? '0',
                $row['rank'] ?? ''
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="bulletins_' . $classId . '_' . date('Ymd_His') . '.csv"')
            ->setBody($csv);
    }

    public function printAllReportCards()
    {
        return redirect()->back()->with('success', 'Préparation de l\'impression des bulletins effectuée');
    }

    public function statistics()
    {
        try {
            $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();

            $data = $this->prepareViewData([
                'title' => 'Statistiques des Examens',
                'selected_academic_year' => $academicYear,
                'stats' => $this->getExamStatistics($academicYear),
                'chartData' => $this->getChartData($academicYear)
            ]);

            return view('admin/examens/statistics', $data);
        } catch (\Throwable $e) {
            // Log l'erreur et retourner une page d'erreur simple
            log_message('error', 'Erreur dans statistics: ' . $e->getMessage());
            
            return view('admin/examens/statistics_simple', [
                'title' => 'Statistiques des Examens',
                'error' => $e->getMessage()
            ]);
        }
    }

    // Exports de statistiques (PDF, Excel, CSV)
    public function exportStatistics()
    {
        $format = $this->request->getGet('format') ?? 'pdf';
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $period = $this->request->getGet('period') ?? $academicYear;

        $stats = $this->getExamStatistics($academicYear);
        $chartData = $this->getChartData($academicYear);

        switch ($format) {
            case 'pdf':
                return $this->exportService->exportStatisticsPDF($stats, $chartData, $period);
            case 'excel':
                return $this->exportService->exportStatisticsExcel($stats, $chartData, $period);
            case 'csv':
                return $this->exportService->exportStatisticsCSV($stats, $chartData, $period);
            default:
                return redirect()->back()->with('error', 'Format d\'export non supporté');
        }
    }

    // Gestion des périodes académiques
    public function academicPeriods()
    {
        $academicPeriodModel = new \App\Models\AcademicPeriodModel();
        $academicYear = $this->request->getGet('academic_year') ?: $academicPeriodModel->getCurrentAcademicYear();
        $periodStats = $academicPeriodModel->getPeriodStats($academicYear);

        $overview = [
            'total' => count($periodStats),
            'upcoming' => 0,
            'in_progress' => 0,
            'finished' => 0,
        ];

        foreach ($periodStats as $stat) {
            $status = (string) ($stat['status'] ?? '');
            if ($status === 'À venir') {
                $overview['upcoming']++;
            } elseif ($status === 'En cours') {
                $overview['in_progress']++;
            } elseif ($status === 'Terminé') {
                $overview['finished']++;
            }
        }
        
        $data = [
            'title' => 'Gestion des Périodes Académiques',
            'periods' => $academicPeriodModel->getActivePeriods($academicYear),
            'currentPeriod' => $academicPeriodModel->getCurrentPeriod($academicYear),
            'periodStats' => $periodStats,
            'academicYear' => $academicYear,
            'availableYears' => $academicPeriodModel->getAvailableAcademicYears(),
            'overview' => $overview,
            'coherenceReport' => $academicPeriodModel->getYearCoherenceReport($academicYear),
        ];

        return view('admin/examens/academic_periods', $data);
    }

    public function updateAcademicPeriod()
    {
        $periodId = $this->request->getPost('period_id');
        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');

        $rules = [
            'period_id' => 'required|integer',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Mettre à jour la période académique
        $periodModel = new \App\Models\AcademicPeriodModel();
        $periodData = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        if ($periodModel->updatePeriod($periodId, $periodData)) {
            return redirect()->back()->with('success', 'Période académique mise à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', $periodModel->getLastDomainError() ?: 'Erreur lors de la mise à jour');
        }
    }

    public function createAcademicYear()
    {
        $academicYear = $this->request->getPost('academic_year');
        
        $rules = [
            'academic_year' => 'required|regex_match[/^\d{4}-\d{4}$/]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $periodModel = new \App\Models\AcademicPeriodModel();

        if (!$periodModel->isValidAcademicYear($academicYear)) {
            return redirect()->back()->withInput()->with('error', 'Format invalide: utilisez AAAA-AAAA avec une année de fin égale à année de début + 1.');
        }
        
        // Vérifier si l'année académique existe déjà
        if ($periodModel->academicYearExists($academicYear)) {
            return redirect()->back()->withInput()->with('error', 'Cette année académique existe déjà');
        }

        // Créer les périodes par défaut
        if ($periodModel->createDefaultPeriods($academicYear)) {
            return redirect()->back()->with('success', 'Nouvelle année académique créée avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', $periodModel->getLastDomainError() ?: 'Erreur lors de la création de l\'année académique');
        }
    }

    // Notifications pour les examens
    public function sendExamNotifications($examData)
    {
        $students = $this->studentModel->getStudentsByClass($examData['class_id']);
        
        foreach ($students as $student) {
            $message = "Nouvel examen programmé : {$examData['name']} le " . date('d/m/Y', strtotime($examData['exam_date']));
            
            // Notification par email
            $this->notificationService->sendEmail(
                $student['parent_email'],
                'Nouvel Examen Programmé',
                $message
            );
            
            // Notification par SMS
            if (!empty($student['parent_phone'])) {
                $this->notificationService->sendSMS(
                    $student['parent_phone'],
                    $message
                );
            }
            
            // Notification WhatsApp
            if (!empty($student['parent_phone'])) {
                $this->notificationService->sendWhatsApp(
                    $student['parent_phone'],
                    $message
                );
            }
        }
    }

    private function getExamStats()
    {
        return [
            'totalExams' => $this->examModel->countAllResults(),
            'completedExams' => $this->examModel->getCompletedExams()->count(),
            'pendingExams' => $this->examModel->where('status', 'PROGRAMMÉ')->countAllResults()
        ];
    }

    private function getExamStatistics(?string $academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        $summary = $this->examModel->getExamStatsByAcademicYear($academicYear);

        $overall = $this->db->table('grades g')
            ->select('AVG(CASE WHEN e.total_marks > 0 THEN (g.marks_obtained / e.total_marks) * 20 ELSE NULL END) as average_score, SUM(CASE WHEN g.marks_obtained >= (e.total_marks / 2) THEN 1 ELSE 0 END) as passed_count, COUNT(*) as total_count')
            ->join('exams e', 'e.id = g.exam_id')
            ->where('e.academic_year', $academicYear)
            ->get()
            ->getRowArray();

        $performanceBySubject = $this->db->table('grades g')
            ->select('sub.name as subject_name, AVG(CASE WHEN e.total_marks > 0 THEN (g.marks_obtained / e.total_marks) * 20 ELSE NULL END) as average_score, SUM(CASE WHEN g.marks_obtained >= (e.total_marks / 2) THEN 1 ELSE 0 END) as passed, COUNT(*) as total')
            ->join('exams e', 'e.id = g.exam_id')
            ->join('subjects sub', 'sub.id = g.subject_id', 'left')
            ->where('e.academic_year', $academicYear)
            ->groupBy('sub.id, sub.name')
            ->orderBy('average_score', 'DESC')
            ->get()
            ->getResultArray();

        $performanceByClass = $this->db->table('grades g')
            ->select('c.name as class_name, AVG(CASE WHEN e.total_marks > 0 THEN (g.marks_obtained / e.total_marks) * 20 ELSE NULL END) as average_score, SUM(CASE WHEN g.marks_obtained >= (e.total_marks / 2) THEN 1 ELSE 0 END) as passed, COUNT(*) as total, ROUND((SUM(CASE WHEN g.marks_obtained >= (e.total_marks / 2) THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as pass_rate')
            ->join('exams e', 'e.id = g.exam_id')
            ->join('students s', 's.id = g.student_id')
            ->join('classes c', 'c.id = s.current_class_id', 'left')
            ->where('e.academic_year', $academicYear)
            ->groupBy('c.id, c.name')
            ->orderBy('average_score', 'DESC')
            ->get()
            ->getResultArray();

        $performanceByGender = $this->db->table('grades g')
            ->select('s.gender, AVG(CASE WHEN e.total_marks > 0 THEN (g.marks_obtained / e.total_marks) * 20 ELSE NULL END) as average_score, SUM(CASE WHEN g.marks_obtained >= (e.total_marks / 2) THEN 1 ELSE 0 END) as passed, COUNT(*) as total')
            ->join('exams e', 'e.id = g.exam_id')
            ->join('students s', 's.id = g.student_id')
            ->where('e.academic_year', $academicYear)
            ->groupBy('s.gender')
            ->orderBy('average_score', 'DESC')
            ->get()
            ->getResultArray();

        $topStudents = $this->db->table('grades g')
            ->select('s.id, s.first_name, s.last_name, s.matricule, c.name as class_name, AVG(CASE WHEN e.total_marks > 0 THEN (g.marks_obtained / e.total_marks) * 20 ELSE NULL END) as average_score, COUNT(g.id) as exam_count')
            ->join('exams e', 'e.id = g.exam_id')
            ->join('students s', 's.id = g.student_id')
            ->join('classes c', 'c.id = s.current_class_id', 'left')
            ->where('e.academic_year', $academicYear)
            ->groupBy('s.id, s.first_name, s.last_name, s.matricule, c.name')
            ->orderBy('average_score', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $averageScores = [];
        foreach ($performanceBySubject as $subject) {
            $averageScores[] = [
                'name' => $subject['subject_name'] ?? 'N/A',
                'average_score' => (float) ($subject['average_score'] ?? 0),
                'passed' => (int) ($subject['passed'] ?? 0),
                'total' => (int) ($subject['total'] ?? 0),
            ];
        }

        $passRates = [];
        foreach ($performanceBySubject as $subject) {
            $total = (int) ($subject['total'] ?? 0);
            $passed = (int) ($subject['passed'] ?? 0);
            $passRates[] = [
                'name' => $subject['subject_name'] ?? 'N/A',
                'passed' => $passed,
                'total' => $total,
                'pass_rate' => $total > 0 ? round(($passed / $total) * 100, 1) : 0,
            ];
        }

        $bestClass = $performanceByClass[0] ?? null;
        $overallTotal = (int) ($overall['total_count'] ?? 0);
        $overallPassed = (int) ($overall['passed_count'] ?? 0);
        $overallAverage = round((float) ($overall['average_score'] ?? 0), 2);
        $overallPassRate = $overallTotal > 0 ? round(($overallPassed / $overallTotal) * 100, 1) : 0;

        return [
            'averageScores' => [
                'overall' => $overallAverage,
                'bySubject' => $averageScores
            ],
            'passRates' => [
                'overall' => $overallPassRate,
                'bySubject' => $passRates
            ],
            'topStudents' => $topStudents,
            'performanceByClass' => $performanceByClass,
            'performanceBySubject' => $performanceBySubject,
            'performanceByGender' => $performanceByGender,
            'bestClass' => $bestClass,
            'topClasses' => array_slice($performanceByClass, 0, 5),
            'totalExams' => (int) ($summary['totalExams'] ?? 0),
            'completedExams' => (int) ($summary['completedExams'] ?? 0),
            'totalGrades' => (int) ($summary['totalGrades'] ?? 0),
            'academicYear' => $academicYear,
        ];
    }

    private function getChartData(?string $academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();

        $stats = $this->getExamStatistics($academicYear);
        $performanceTrendData = $this->db->table('grades g')
            ->select("DATE_FORMAT(e.exam_date, '%m/%Y') as exam_date, AVG(g.marks_obtained) as average_score")
            ->join('exams e', 'e.id = g.exam_id')
            ->where('e.academic_year', $academicYear)
            ->groupBy('YEAR(e.exam_date), MONTH(e.exam_date)')
            ->orderBy('YEAR(e.exam_date)', 'ASC')
            ->orderBy('MONTH(e.exam_date)', 'ASC')
            ->limit(12)
            ->get()
            ->getResultArray();

        $averageScoresChart = [
            'labels' => array_column($stats['averageScores']['bySubject'] ?? [], 'name'),
            'data' => array_map('floatval', array_column($stats['averageScores']['bySubject'] ?? [], 'average_score'))
        ];
        
        $passRatesChart = [
            'labels' => array_column($stats['topClasses'] ?? [], 'class_name'),
            'data' => array_map('floatval', array_column($stats['topClasses'] ?? [], 'pass_rate'))
        ];
        
        $performanceTrendChart = [
            'labels' => array_column($performanceTrendData, 'exam_date'),
            'averages' => array_map('floatval', array_column($performanceTrendData, 'average_score')),
            'passRates' => [] // À calculer si nécessaire
        ];

        $genderChart = [
            'labels' => array_map(static function ($gender) {
                return ($gender === 'M') ? 'Garçons' : (($gender === 'F') ? 'Filles' : ($gender ?: 'N/A'));
            }, array_column($stats['performanceByGender'] ?? [], 'gender')),
            'data' => array_map('floatval', array_column($stats['performanceByGender'] ?? [], 'average_score'))
        ];

        $topClassesChart = [
            'labels' => array_column($stats['performanceByClass'] ?? [], 'class_name'),
            'data' => array_map('floatval', array_column($stats['performanceByClass'] ?? [], 'average_score'))
        ];
        
        return [
            'averageScoresChart' => $averageScoresChart,
            'passRatesChart' => $passRatesChart,
            'performanceTrendChart' => $performanceTrendChart,
            'genderChart' => $genderChart,
            'topClassesChart' => $topClassesChart
        ];
    }

    private function getClasses()
    {
        $classModel = new \App\Models\ClassModel();
        return $classModel->where('is_active', 1)->findAll();
    }

    private function getClassById($id)
    {
        $classModel = new \App\Models\ClassModel();
        return $classModel->find($id);
    }

    public function viewExam($id)
    {
        $exam = $this->examModel->getExamWithDetails($id);
        
        if (!$exam) {
            return redirect()->to('admin/examens/exams')->with('error', 'Examen non trouvé')->setStatusCode(404);
        }

        // Récupérer les vraies données des élèves de cette classe
        $students = $this->studentModel->getStudentsByClass($exam['class_id']);
        
        // Récupérer toutes les notes pour les statistiques
        $allGrades = $this->gradeModel->getGradesByExam($id);
        
        // Pagination simple
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = max(1, min(100, (int) ($this->request->getGet('limit') ?? 20)));
        $offset = ($page - 1) * $perPage;
        
        // Pagination manuelle des notes
        $grades = array_slice($allGrades, $offset, $perPage);
        $totalGrades = count($allGrades);
        
        // Calculer les statistiques
        $totalMarks = array_sum(array_column($allGrades, 'marks_obtained'));
        $average = count($allGrades) > 0 ? round($totalMarks / count($allGrades), 2) : 0;
        $passMark = ((float) ($exam['total_marks'] ?? 20)) / 2;
        $passed = count(array_filter($allGrades, function($grade) use ($passMark) {
            return (float) $grade['marks_obtained'] >= $passMark;
        }));
        $gradedStudents = count(array_unique(array_map(static function ($grade) {
            return (int) $grade['student_id'];
        }, $allGrades)));
        $passRate = count($allGrades) > 0 ? round(($passed / count($allGrades)) * 100, 1) : 0;

        // Traduire le statut de l'examen
        $exam['status_translated'] = $this->translateStatus($exam['status']);
        $exam['exam_type_translated'] = $this->translateExamType($exam['exam_type']);

        $data = [
            'title' => 'Détails de l\'Examen',
            'exam' => $exam,
            'students' => $students,
            'grades' => $grades,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalGrades,
                'total_pages' => ceil($totalGrades / $perPage)
            ],
            'stats' => [
                'total_grades' => count($allGrades),
                'graded_students' => $gradedStudents,
                'average' => $average,
                'passed' => $passed,
                'pass_rate' => $passRate
            ],
            'pass_mark' => round($passMark, 2),
        ];

        return view('admin/examens/view_exam', $data);
    }

    private function getSubjects()
    {
        $subjectModel = new \App\Models\SubjectModel();
        return $subjectModel->where('is_active', 1)->findAll();
    }

    private function getAcademicPeriods($academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        $periodModel = new AcademicPeriodModel();
        $periods = $periodModel->getActivePeriods($academicYear);

        if (empty($periods) && !$periodModel->academicYearExists($academicYear)) {
            $periodModel->createDefaultPeriods($academicYear);
            $periods = $periodModel->getActivePeriods($academicYear);
        }

        $mapped = [];
        foreach ($periods as $period) {
            $mapped[$period['period_type']] = $period['name'];
        }

        if (empty($mapped)) {
            $mapped = [
                '1ER_TRIMESTRE' => '1er Trimestre',
                '2EME_TRIMESTRE' => '2ème Trimestre',
                '3EME_TRIMESTRE' => '3ème Trimestre',
            ];
        }

        return $mapped;
    }

    private function getCurrentAcademicPeriod()
    {
        $periodModel = new AcademicPeriodModel();
        $current = $periodModel->getCurrentPeriod($this->getCurrentAcademicYear());
        if (!empty($current['period_type'])) {
            return $current['period_type'];
        }

        $periods = array_keys($this->getAcademicPeriods($this->getCurrentAcademicYear()));
        return $periods[0] ?? '1ER_TRIMESTRE';
    }

    // Méthodes de traduction pour l'affichage en français
    public function translateExamType($type)
    {
        $translations = [
            'CONTINUOUS' => 'Continu',
            'MIDTERM' => 'Mi-parcours',
            'FINAL' => 'Final',
            'COMPETITIVE' => 'Compétitif'
        ];
        
        return $translations[$type] ?? $type;
    }

    public function translateStatus($status)
    {
        $translations = [
            'SCHEDULED' => 'Programmé',
            'IN_PROGRESS' => 'En cours',
            'COMPLETED' => 'Terminé',
            'CANCELLED' => 'Annulé',
            'PROGRAMMÉ' => 'Programmé',
            'EN_COURS' => 'En cours',
            'TERMINÉ' => 'Terminé',
            'ANNULE' => 'Annulé'
        ];
        
        return $translations[$status] ?? $status;
    }
}




