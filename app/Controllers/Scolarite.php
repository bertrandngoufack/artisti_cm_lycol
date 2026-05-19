<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\AbsenceModel;
use App\Models\DisciplineModel;
use App\Traits\AcademicYearTrait;
use App\Services\ConfigurationService;
use App\Services\DatabaseService;
use \PDO;
use \PDOException;

class Scolarite extends BaseController
{
    protected $studentModel;
    protected $absenceModel;
    protected $disciplineModel;
    protected $configService;
    protected $pdo;

    use AcademicYearTrait;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->absenceModel = new AbsenceModel();
        $this->disciplineModel = new DisciplineModel();
        $this->configService = new ConfigurationService();
        $this->pdo = DatabaseService::getInstance()->getConnection();
        $this->initAcademicYear();
    }

    public function index()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        
        // Statistiques avec filtrage par année académique
        $stats = $this->getScolariteStats($academicYear);
        
        // Derniers élèves inscrits
        $recentStudents = $this->getRecentStudents($academicYear);
        
        // Dernières absences
        $recentAbsences = $this->getRecentAbsences($academicYear);
        
        // Derniers incidents disciplinaires
        $recentIncidents = $this->getRecentIncidents($academicYear);
        

        
        $data = [
            'title' => 'Module Scolarité',
            'stats' => $stats,
            'recentStudents' => $recentStudents,
            'recentAbsences' => $recentAbsences,
            'recentIncidents' => $recentIncidents,
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($academicYear)
        ];

        return view('admin/scolarite/index', $data);
    }

    public function students()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $classId = $this->request->getGet('class_id');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $perPage = (int) ($this->request->getGet('per_page') ?: 10);

        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        
        $studentsResult = $this->getStudentsWithFilters($academicYear, $classId, $status, $search, $page, $perPage);
        
        // Statistiques des élèves
        $studentStats = $this->getStudentStats($academicYear, $classId, $status);
        
        // Classes disponibles
        $classes = $this->getActiveClasses($academicYear);
        
        $data = $this->prepareViewData([
            'title' => 'Gestion des Élèves',
            'students' => $studentsResult['items'],
            'studentStats' => $studentStats,
            'classes' => $classes,
            'pagination' => $studentsResult['pagination'],
            'filters' => [
                'academic_year' => $academicYear,
                'class_id' => $classId,
                'status' => $status,
                'search' => $search,
                'per_page' => $perPage,
            ]
        ]);

        return view('admin/scolarite/students', $data);
    }

    public function createStudent()
    {
        $academicYear = $this->getCurrentAcademicYear();
        $classes = $this->getActiveClasses($academicYear);
        $selectedAcademicYear = $this->getPreferredAcademicYearForClasses($classes, $academicYear);

        $data = $this->prepareViewData([
            'title' => 'Nouvel Élève',
            'classes' => $classes,
            'selected_academic_year' => $selectedAcademicYear,
        ]);

        return view('admin/scolarite/create_student', $data);
    }

    public function storeStudent()
    {
        $rules = [
            'matricule' => 'permit_empty|min_length[5]|max_length[20]',
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'birth_date' => 'required|valid_date',
            'gender' => 'required|in_list[M,F,MALE,FEMALE]',
            'nationality' => 'required|max_length[50]',
            'current_class_id' => 'required|integer',
            'enrollment_date' => 'required|valid_date',
            'parent_name' => 'required|max_length[100]',
            'parent_phone' => 'required|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'parent_email' => 'permit_empty|valid_email|max_length[100]',
            'academic_year' => 'required|max_length[9]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $matricule = strtoupper(trim((string) $this->request->getPost('matricule')));
        if ($matricule !== '' && $this->studentModel->matriculeExists($matricule)) {
            return redirect()->back()->withInput()->with('errors', [
                'matricule' => 'Ce matricule existe déjà.',
            ]);
        }

        $studentData = [
            'matricule' => $matricule,
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'last_name' => trim((string) $this->request->getPost('last_name')),
            'date_of_birth' => $this->request->getPost('birth_date'),
            'gender' => $this->normalizeStudentGender($this->request->getPost('gender')),
            'nationality' => trim((string) $this->request->getPost('nationality')),
            'address' => $this->request->getPost('address'),
            'phone' => trim((string) $this->request->getPost('phone')),
            'email' => $this->request->getPost('email'),
            'current_class_id' => $this->request->getPost('current_class_id'),
            'admission_date' => $this->request->getPost('enrollment_date'),
            'parent_name' => trim((string) $this->request->getPost('parent_name')),
            'parent_phone' => trim((string) $this->request->getPost('parent_phone')),
            'parent_email' => $this->request->getPost('parent_email'),
            'emergency_contact' => trim((string) $this->request->getPost('emergency_contact')),
            'medical_info' => $this->request->getPost('medical_info'),
            'academic_year' => $this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear(),
            'status' => 'ACTIVE'
        ];

        $classValidation = $this->validateClassAssignment(
            (int) $studentData['current_class_id'],
            (string) $studentData['academic_year']
        );
        if (!$classValidation['valid']) {
            return redirect()->back()->withInput()->with('errors', [
                'current_class_id' => $classValidation['message'],
            ]);
        }

        if ($this->studentModel->createStudent($studentData)) {
            return redirect()->to('admin/scolarite/students')->with('success', 'Élève enregistré avec succès');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->studentModel->errors())->with('error', 'Erreur lors de l\'enregistrement');
        }
    }

    public function editStudent($id)
    {
        $student = $this->studentModel->getStudentWithClass($id);
        
        if (!$student) {
            return redirect()->to('admin/scolarite/students')->with('error', 'Élève non trouvé');
        }

        $academicYear = (string) ($student['academic_year'] ?? $this->getCurrentAcademicYear());
        $classes = $this->getActiveClasses($academicYear);

        $data = $this->prepareViewData([
            'title' => 'Modifier l\'Élève',
            'student' => $student,
            'classes' => $classes,
            'selected_academic_year' => $academicYear,
        ]);

        return view('admin/scolarite/edit_student', $data);
    }

    public function updateStudent($id)
    {
        $rules = [
            'matricule' => 'required|min_length[5]|max_length[20]',
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'birth_date' => 'required|valid_date',
            'gender' => 'required|in_list[M,F,MALE,FEMALE]',
            'nationality' => 'required|max_length[50]',
            'current_class_id' => 'required|integer',
            'parent_name' => 'required|max_length[100]',
            'parent_phone' => 'required|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'parent_email' => 'permit_empty|valid_email|max_length[100]',
            'academic_year' => 'required|max_length[9]',
            'status' => 'required|in_list[ACTIVE,INACTIVE,GRADUATED,TRANSFERRED,SUSPENDED]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $matricule = strtoupper(trim((string) $this->request->getPost('matricule')));
        if ($this->studentModel->matriculeExists($matricule, (int) $id)) {
            return redirect()->back()->withInput()->with('errors', [
                'matricule' => 'Ce matricule existe déjà pour un autre élève.',
            ]);
        }

        $studentData = [
            'matricule' => $matricule,
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'last_name' => trim((string) $this->request->getPost('last_name')),
            'date_of_birth' => $this->request->getPost('birth_date'),
            'gender' => $this->normalizeStudentGender($this->request->getPost('gender')),
            'nationality' => trim((string) $this->request->getPost('nationality')),
            'address' => $this->request->getPost('address'),
            'phone' => trim((string) $this->request->getPost('phone')),
            'email' => $this->request->getPost('email'),
            'current_class_id' => $this->request->getPost('current_class_id'),
            'admission_date' => $this->request->getPost('admission_date'),
            'parent_name' => trim((string) $this->request->getPost('parent_name')),
            'parent_phone' => trim((string) $this->request->getPost('parent_phone')),
            'parent_email' => $this->request->getPost('parent_email'),
            'emergency_contact' => trim((string) $this->request->getPost('emergency_contact')),
            'medical_info' => $this->request->getPost('medical_info'),
            'academic_year' => $this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear(),
            'status' => $this->request->getPost('status') ?: 'ACTIVE',
        ];

        $classValidation = $this->validateClassAssignment(
            (int) $studentData['current_class_id'],
            (string) $studentData['academic_year']
        );
        if (!$classValidation['valid']) {
            return redirect()->back()->withInput()->with('errors', [
                'current_class_id' => $classValidation['message'],
            ]);
        }

        if ($this->studentModel->updateStudent($id, $studentData)) {
            return redirect()->to('admin/scolarite/students')->with('success', 'Élève mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->studentModel->errors())->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function deleteStudent($id)
    {
        if (!$this->request->is('post')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $student = $this->studentModel->find($id);
        if (!$student) {
            return redirect()->to('admin/scolarite/students')->with('error', 'Élève non trouvé');
        }

        $absencesCount = $this->absenceModel->where('student_id', $id)->countAllResults();
        $incidentsCount = $this->disciplineModel->where('student_id', $id)->countAllResults();
        if ($absencesCount > 0 || $incidentsCount > 0) {
            return redirect()->to('admin/scolarite/students')->with(
                'error',
                'Suppression impossible: cet élève possède ' . $absencesCount . ' absence(s) et ' . $incidentsCount . ' incident(s) disciplinaire(s).'
            );
        }

        if ($this->studentModel->deleteStudent($id)) {
            return redirect()->to('admin/scolarite/students')->with('success', 'Élève supprimé avec succès');
        }
        return redirect()->to('admin/scolarite/students')->with('error', 'Erreur lors de la suppression');
    }

    public function viewStudent($id)
    {
        $student = $this->studentModel->getStudentWithClass($id);
        
        if (!$student) {
            return redirect()->to('admin/scolarite/students')->with('error', 'Élève non trouvé');
        }

        $data = [
            'title' => 'Profil de l\'Élève',
            'student' => $student,
            'absences' => $this->absenceModel->getAbsencesByStudent($id),
            'discipline' => $this->disciplineModel->getDisciplineByStudent($id),
            'current_academic_year' => $this->getCurrentAcademicYear(),
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/view_student', $data);
    }

    public function absences()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $studentId = $this->request->getGet('student_id');
        $classId = $this->request->getGet('class_id');
        $justified = $this->request->getGet('justified');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $perPage = (int) ($this->request->getGet('per_page') ?: 10);

        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        
        // Récupération des absences avec filtres
        $absencesResult = $this->getAbsencesWithFilters($academicYear, $studentId, $classId, $justified, $dateFrom, $dateTo, $page, $perPage);
        
        // Statistiques des absences
        $absenceStats = $this->getAbsenceStats($academicYear, $studentId, $classId, $justified, $dateFrom, $dateTo);
        
        // Élèves et classes disponibles
        $students = $this->getActiveStudents($academicYear);
        $classes = $this->getActiveClasses($academicYear);
        
        $data = [
            'title' => 'Gestion des Absences',
            'absences' => $absencesResult['items'],
            'absenceStats' => $absenceStats,
            'students' => $students,
            'classes' => $classes,
            'pagination' => $absencesResult['pagination'],
            'filters' => [
                'academic_year' => $academicYear,
                'student_id' => $studentId,
                'class_id' => $classId,
                'justified' => $justified,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'per_page' => $perPage,
            ],
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/absences', $data);
    }

    public function createAbsence()
    {
        $academicYear = $this->getCurrentAcademicYear();
        $data = [
            'title' => 'Nouvelle Absence',
            'students' => $this->getActiveStudents($academicYear),
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($academicYear)
        ];

        return view('admin/scolarite/create_absence', $data);
    }

    public function storeAbsence()
    {
        $rules = [
            'student_id' => 'required|integer',
            'date' => 'required|valid_date',
            'reason' => 'required|max_length[500]',
            'period' => 'required|in_list[MORNING,AFTERNOON,FULL_DAY]',
            'justified' => 'permit_empty|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $student = $this->studentModel->find($this->request->getPost('student_id'));

        if (!$student) {
            return redirect()->back()->withInput()->with('error', 'Élève introuvable pour cette absence');
        }

        $absenceData = [
            'student_id' => $this->request->getPost('student_id'),
            'class_id' => $student['current_class_id'] ?? null,
            'date' => $this->request->getPost('date'),
            'period' => $this->request->getPost('period'),
            'reason' => $this->request->getPost('reason'),
            'justified' => $this->request->getPost('justified') ? 1 : 0,
            'created_by' => session()->get('user_id') ?: 1,
        ];

        if ($this->absenceModel->createAbsence($absenceData)) {
            return redirect()->to('admin/scolarite/absences')->with('success', 'Absence enregistrée avec succès');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->absenceModel->errors())->with('error', 'Erreur lors de l\'enregistrement');
        }
    }

    public function editAbsence($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.first_name, s.last_name, s.matricule, c.name as class_name
            FROM absences a
            JOIN students s ON a.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        $absence = $stmt->fetch(\PDO::FETCH_OBJ);

        if (!$absence) {
            return redirect()->to('admin/scolarite/absences')->with('error', 'Absence non trouvée');
        }

        $academicYear = $this->getCurrentAcademicYear();
        $data = [
            'title' => 'Modifier l\'Absence',
            'absence' => $absence,
            'students' => $this->getActiveStudents($academicYear),
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($academicYear)
        ];

        return view('admin/scolarite/edit_absence', $data);
    }

    public function updateAbsence($id)
    {
        $rules = [
            'student_id' => 'required|integer',
            'date' => 'required|valid_date',
            'reason' => 'required|max_length[500]',
            'period' => 'required|in_list[MORNING,AFTERNOON,FULL_DAY]',
            'justified' => 'permit_empty|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $student = $this->studentModel->find($this->request->getPost('student_id'));

        if (!$student) {
            return redirect()->back()->withInput()->with('error', 'Élève introuvable pour cette absence');
        }

        $absenceData = [
            'student_id' => $this->request->getPost('student_id'),
            'class_id' => $student['current_class_id'] ?? null,
            'date' => $this->request->getPost('date'),
            'period' => $this->request->getPost('period'),
            'reason' => $this->request->getPost('reason'),
            'justified' => $this->request->getPost('justified') ? 1 : 0,
        ];

        if ($this->absenceModel->updateAbsence($id, $absenceData)) {
            return redirect()->to('admin/scolarite/absences')->with('success', 'Absence modifiée avec succès');
        }

        return redirect()->back()->withInput()->with('errors', $this->absenceModel->errors())->with('error', 'Erreur lors de la modification');
    }

    public function deleteAbsence($id)
    {
        if (!$this->request->is('post')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->absenceModel->deleteAbsence($id)) {
            return redirect()->to('admin/scolarite/absences')->with('success', 'Absence supprimée avec succès');
        }

        return redirect()->to('admin/scolarite/absences')->with('error', 'Erreur lors de la suppression');
    }

    public function viewAbsence($id)
    {
        // Récupérer l'absence avec les informations de l'élève
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.first_name, s.last_name, s.matricule, c.name as class_name
            FROM absences a
            JOIN students s ON a.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        $absence = $stmt->fetch(\PDO::FETCH_OBJ);
        
        if (!$absence) {
            return redirect()->to('admin/scolarite/absences')->with('error', 'Absence non trouvée');
        }

        // Statistiques absences pour cet élève
        $stmtStats = $this->pdo->prepare("
            SELECT COUNT(*) as total_absences,
                   SUM(CASE WHEN justified=1 THEN 1 ELSE 0 END) as justified_count,
                   SUM(CASE WHEN justified=0 THEN 1 ELSE 0 END) as unjustified_count,
                   SUM(CASE WHEN period='FULL_DAY' THEN 2 WHEN period IN ('MORNING','AFTERNOON') THEN 1 ELSE 1 END) as total_half_days
            FROM absences WHERE student_id = ?
        ");
        $stmtStats->execute([$absence->student_id]);
        $studentAbsenceStats = $stmtStats->fetch(\PDO::FETCH_OBJ);

        $data = [
            'title' => 'Détails de l\'Absence',
            'absence' => $absence,
            'studentAbsenceStats' => $studentAbsenceStats,
            'current_academic_year' => $this->getCurrentAcademicYear(),
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/view_absence', $data);
    }

    public function viewIncident($id)
    {
        // Récupérer l'incident avec les informations de l'élève + classe
        $stmt = $this->pdo->prepare("
            SELECT d.*, s.first_name, s.last_name, s.matricule, s.date_of_birth,
                   c.name as class_name, c.id as class_id, s.id as s_id
            FROM discipline_incidents d
            JOIN students s ON d.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        $incident = $stmt->fetch(\PDO::FETCH_OBJ);
        
        if (!$incident) {
            return redirect()->to('admin/scolarite/discipline')->with('error', 'Incident non trouvé');
        }

        // Statistiques de l'élève : total absences, total incidents
        $stmtAbs = $this->pdo->prepare("SELECT COUNT(*) as total FROM absences WHERE student_id = ?");
        $stmtAbs->execute([$incident->student_id]);
        $absRow = $stmtAbs->fetch(\PDO::FETCH_OBJ);
        $totalAbsences = $absRow ? (int)$absRow->total : 0;

        $stmtInc = $this->pdo->prepare("SELECT COUNT(*) as total FROM discipline_incidents WHERE student_id = ?");
        $stmtInc->execute([$incident->student_id]);
        $incRow = $stmtInc->fetch(\PDO::FETCH_OBJ);
        $totalIncidents = $incRow ? (int)$incRow->total : 0;

        // Historique des autres incidents de l'élève
        $stmtHist = $this->pdo->prepare("
            SELECT id, incident_type, incident_date, location, sanction
            FROM discipline_incidents
            WHERE student_id = ? AND id != ?
            ORDER BY incident_date DESC
            LIMIT 5
        ");
        $stmtHist->execute([$incident->student_id, $id]);
        $incidentHistory = $stmtHist->fetchAll(\PDO::FETCH_OBJ);

        $data = [
            'title' => 'Détails de l\'Incident Disciplinaire',
            'incident' => $incident,
            'totalAbsences' => $totalAbsences,
            'totalIncidents' => $totalIncidents,
            'incidentHistory' => $incidentHistory,
            'current_academic_year' => $this->getCurrentAcademicYear(),
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/view_incident', $data);
    }

    // =====================================================
    // MÉTHODES CRUD POUR LES INCIDENTS DISCIPLINAIRES
    // =====================================================

    public function createIncident()
    {
        $academicYear = $this->getCurrentAcademicYear();
        $students = $this->getActiveStudents($academicYear);
        
        $data = [
            'title' => 'Nouvel Incident Disciplinaire',
            'students' => $students,
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/create_incident', $data);
    }

    public function storeIncident()
    {
        $rules = [
            'student_id' => 'required|integer',
            'incident_type' => 'required|in_list[MINOR,MAJOR,CRITICAL]',
            'description' => 'required|max_length[1000]',
            'sanction' => 'required|max_length[500]',
            'incident_date' => 'required|valid_date',
            'location' => 'permit_empty|max_length[100]',
            'witnesses' => 'permit_empty|max_length[500]',
            'sanction_duration' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $incidentData = [
            'student_id' => $this->request->getPost('student_id'),
            'incident_type' => $this->request->getPost('incident_type'),
            'description' => $this->request->getPost('description'),
            'sanction' => $this->request->getPost('sanction'),
            'incident_date' => $this->request->getPost('incident_date'),
            'incident_time' => $this->request->getPost('incident_time') ?: null,
            'location' => $this->request->getPost('location'),
            'witnesses' => $this->request->getPost('witnesses'),
            'sanction_duration' => $this->request->getPost('sanction_duration'),
            'parent_notified' => $this->request->getPost('parent_notified') ? 1 : 0,
            'notification_sent' => 0,
            'recorded_by' => session()->get('user_id'),
            'academic_year' => $this->getCurrentAcademicYear()
        ];

        $stmt = $this->pdo->prepare("
            INSERT INTO discipline_incidents (
                student_id, incident_type, description, sanction, incident_date, incident_time,
                location, witnesses, sanction_duration, parent_notified, notification_sent,
                recorded_by, academic_year
            ) VALUES (
                :student_id, :incident_type, :description, :sanction, :incident_date, :incident_time,
                :location, :witnesses, :sanction_duration, :parent_notified, :notification_sent,
                :recorded_by, :academic_year
            )
        ");

        if ($stmt->execute($incidentData)) {
            return redirect()->to('admin/scolarite/discipline')->with('success', 'Incident disciplinaire enregistré avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'enregistrement');
        }
    }

    public function editIncident($id)
    {
        // Récupérer l'incident avec les informations de l'élève + classe
        $stmt = $this->pdo->prepare("
            SELECT d.*, s.first_name, s.last_name, s.matricule, s.date_of_birth,
                   c.name as class_name, c.id as class_id
            FROM discipline_incidents d
            JOIN students s ON d.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        $incident = $stmt->fetch(\PDO::FETCH_OBJ);
        
        if (!$incident) {
            return redirect()->to('admin/scolarite/discipline')->with('error', 'Incident non trouvé');
        }

        $academicYear = $this->getCurrentAcademicYear();
        $students = $this->getActiveStudents($academicYear);
        
        $data = [
            'title' => 'Modifier l\'Incident Disciplinaire',
            'incident' => $incident,
            'students' => $students,
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/edit_incident', $data);
    }

    public function updateIncident($id)
    {
        $rules = [
            'student_id' => 'required|integer',
            'incident_type' => 'required|in_list[MINOR,MAJOR,CRITICAL]',
            'description' => 'required|max_length[1000]',
            'sanction' => 'required|max_length[500]',
            'incident_date' => 'required|valid_date',
            'location' => 'permit_empty|max_length[100]',
            'witnesses' => 'permit_empty|max_length[500]',
            'sanction_duration' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $incidentData = [
            'student_id' => $this->request->getPost('student_id'),
            'incident_type' => $this->request->getPost('incident_type'),
            'description' => $this->request->getPost('description'),
            'sanction' => $this->request->getPost('sanction'),
            'incident_date' => $this->request->getPost('incident_date'),
            'incident_time' => $this->request->getPost('incident_time') ?: null,
            'location' => $this->request->getPost('location'),
            'witnesses' => $this->request->getPost('witnesses'),
            'sanction_duration' => $this->request->getPost('sanction_duration'),
            'parent_notified' => $this->request->getPost('parent_notified') ? 1 : 0,
            'id' => $id
        ];

        $stmt = $this->pdo->prepare("
            UPDATE discipline_incidents SET
                student_id = :student_id,
                incident_type = :incident_type,
                description = :description,
                sanction = :sanction,
                incident_date = :incident_date,
                incident_time = :incident_time,
                location = :location,
                witnesses = :witnesses,
                sanction_duration = :sanction_duration,
                parent_notified = :parent_notified,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");

        if ($stmt->execute($incidentData)) {
            return redirect()->to('admin/scolarite/discipline')->with('success', 'Incident disciplinaire modifié avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification');
        }
    }

    public function deleteIncident($id)
    {
        if (!$this->request->is('post')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Vérifier que l'incident existe
        $stmt = $this->pdo->prepare("SELECT id FROM discipline_incidents WHERE id = ?");
        $stmt->execute([$id]);
        
        if (!$stmt->fetch()) {
            return redirect()->to('admin/scolarite/discipline')->with('error', 'Incident non trouvé');
        }

        // Supprimer l'incident
        $stmt = $this->pdo->prepare("DELETE FROM discipline_incidents WHERE id = ?");
        
        if ($stmt->execute([$id])) {
            return redirect()->to('admin/scolarite/discipline')->with('success', 'Incident disciplinaire supprimé avec succès');
        } else {
            return redirect()->to('admin/scolarite/discipline')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function discipline()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $studentId = $this->request->getGet('student_id');
        $classId = $this->request->getGet('class_id');
        $incidentType = $this->request->getGet('incident_type');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $perPage = (int) ($this->request->getGet('per_page') ?: 10);

        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        
        // Récupération des incidents avec filtres
        $incidentsResult = $this->getIncidentsWithFilters($academicYear, $studentId, $classId, $incidentType, $dateFrom, $dateTo, $page, $perPage);
        
        // Statistiques des incidents
        $incidentStats = $this->getIncidentStats($academicYear, $studentId, $classId, $incidentType, $dateFrom, $dateTo);
        
        // Élèves et classes disponibles
        $students = $this->getActiveStudents($academicYear);
        $classes = $this->getActiveClasses($academicYear);
        
        $data = [
            'title' => 'Gestion de la Discipline',
            'incidents' => $incidentsResult['items'],
            'incidentStats' => $incidentStats,
            'students' => $students,
            'classes' => $classes,
            'pagination' => $incidentsResult['pagination'],
            'filters' => [
                'academic_year' => $academicYear,
                'student_id' => $studentId,
                'class_id' => $classId,
                'incident_type' => $incidentType,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'per_page' => $perPage,
            ],
            'current_academic_year' => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates' => $this->academicYearConfig->getAcademicYearDates($this->getCurrentAcademicYear())
        ];

        return view('admin/scolarite/discipline', $data);
    }

    public function reports()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();

        $studentStats    = $this->getStudentStats($academicYear);
        $absenceStats    = $this->getAbsenceStats($academicYear);
        $disciplineStats = $this->getDisciplineStats($academicYear);

        // Genre répartition
        $stmtGender = $this->pdo->prepare("
            SELECT
                SUM(gender IN ('M','MALE','MASCULIN')) as masculin,
                SUM(gender IN ('F','FEMALE','FEMININ','FÉMININ')) as feminin
            FROM students WHERE academic_year = ?
        ");
        $stmtGender->execute([$academicYear]);
        $genderStats = $stmtGender->fetch(\PDO::FETCH_ASSOC) ?: ['masculin' => 0, 'feminin' => 0];

        // Absences aujourd'hui
        $stmtToday = $this->pdo->prepare("
            SELECT COUNT(*) as today FROM absences a
            JOIN students s ON a.student_id = s.id
            WHERE s.academic_year = ? AND a.date = CURDATE()
        ");
        $stmtToday->execute([$academicYear]);
        $todayRow = $stmtToday->fetch(\PDO::FETCH_OBJ);
        $todayAbsences = $todayRow ? (int)$todayRow->today : 0;

        // Top 5 classes par absences
        $stmtTopClasses = $this->pdo->prepare("
            SELECT c.name as classe, COUNT(a.id) as nb_absences
            FROM absences a
            JOIN students s ON a.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE s.academic_year = ?
            GROUP BY c.id ORDER BY nb_absences DESC LIMIT 5
        ");
        $stmtTopClasses->execute([$academicYear]);
        $topClassesByAbsences = $stmtTopClasses->fetchAll(\PDO::FETCH_OBJ);

        // Top 5 élèves par incidents
        $stmtTopStudents = $this->pdo->prepare("
            SELECT CONCAT(s.last_name,' ',s.first_name) as eleve, s.matricule,
                   c.name as classe, COUNT(d.id) as nb_incidents
            FROM discipline_incidents d
            JOIN students s ON d.student_id = s.id
            LEFT JOIN classes c ON s.current_class_id = c.id
            WHERE s.academic_year = ?
            GROUP BY s.id ORDER BY nb_incidents DESC LIMIT 5
        ");
        $stmtTopStudents->execute([$academicYear]);
        $topStudentsByIncidents = $stmtTopStudents->fetchAll(\PDO::FETCH_OBJ);

        // Tendance absences 6 derniers mois
        $stmtTrend = $this->pdo->prepare("
            SELECT DATE_FORMAT(a.date,'%Y-%m') as mois, COUNT(*) as nb
            FROM absences a
            JOIN students s ON a.student_id = s.id
            WHERE s.academic_year = ? AND a.date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY mois ORDER BY mois
        ");
        $stmtTrend->execute([$academicYear]);
        $absenceTrend = $stmtTrend->fetchAll(\PDO::FETCH_OBJ);

        // Parents notifiés discipline
        $stmtParents = $this->pdo->prepare("
            SELECT SUM(parent_notified=1) as notifies, SUM(notification_sent=1) as notifications_envoyees
            FROM discipline_incidents d JOIN students s ON d.student_id=s.id
            WHERE s.academic_year = ?
        ");
        $stmtParents->execute([$academicYear]);
        $parentNotifStats = $stmtParents->fetch(\PDO::FETCH_ASSOC) ?: ['notifies' => 0, 'notifications_envoyees' => 0];

        $data = [
            'title'                  => 'Rapports Scolarité',
            'studentStats'           => $studentStats,
            'absenceStats'           => $absenceStats,
            'disciplineStats'        => $disciplineStats,
            'genderStats'            => $genderStats,
            'todayAbsences'          => $todayAbsences,
            'topClassesByAbsences'   => $topClassesByAbsences,
            'topStudentsByIncidents' => $topStudentsByIncidents,
            'absenceTrend'           => $absenceTrend,
            'parentNotifStats'       => $parentNotifStats,
            'current_academic_year'  => $academicYear,
            'available_academic_years' => $this->academicYearConfig->getAvailableAcademicYears(),
            'academic_year_dates'    => $this->academicYearConfig->getAcademicYearDates($academicYear)
        ];

        return view('admin/scolarite/reports', $data);
    }

    // =====================================================
    // MÉTHODES POUR LES NOTIFICATIONS DISCIPLINAIRES
    // =====================================================

    public function sendDisciplineNotification($incident_id = null)
    {
        if ($incident_id) {
            // Notification pour un incident spécifique
            $incident = $this->getIncidentWithStudent($incident_id);
            if (!$incident) {
                return redirect()->back()->with('error', 'Incident non trouvé');
            }
            
            $this->sendMultiChannelDisciplineNotification($incident);
            return redirect()->back()->with('success', 'Notification disciplinaire envoyée avec succès');
        } else {
            // Notifications en masse pour les incidents non notifiés
            $incidents = $this->getUnnotifiedIncidents();
            $sentCount = 0;
            
            foreach ($incidents as $incident) {
                if ($this->sendMultiChannelDisciplineNotification($incident)) {
                    $sentCount++;
                }
            }
            
            return redirect()->back()->with('success', $sentCount . ' notifications disciplinaires envoyées avec succès');
        }
    }

    public function disciplineNotifications()
    {
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $channel = $this->request->getGet('channel');
        
        $notifications = $this->getDisciplineNotifications($academicYear, $dateFrom, $dateTo);
        $notificationStats = $this->getNotificationStats($academicYear, $dateFrom, $dateTo);
        
        $data = $this->prepareViewData([
            'title' => 'Historique des Notifications Disciplinaires',
            'notifications' => $notifications,
            'notificationStats' => $notificationStats,
            'filters' => [
                'academic_year' => $academicYear,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'channel' => $channel
            ]
        ]);

        return view('admin/scolarite/discipline_notifications', $data);
    }

    // =====================================================
    // MÉTHODES PRIVÉES POUR LES DONNÉES
    // =====================================================

    private function getScolariteStats($academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            // Statistiques des élèves
            $studentStats = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total_students,
                    COUNT(CASE WHEN status = 'ACTIVE' THEN 1 END) as active_students,
                    COUNT(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) THEN 1 END) as new_this_month
                FROM students 
                WHERE academic_year = ?
            ");
            $studentStats->execute([$academicYear]);
            $studentData = $studentStats->fetch(\PDO::FETCH_ASSOC);

            // Statistiques des absences
            $absenceStats = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total_absences,
                    COUNT(CASE WHEN justified = 1 THEN 1 END) as justified_absences,
                    COUNT(CASE WHEN justified = 0 THEN 1 END) as unjustified_absences,
                    COUNT(CASE WHEN a.date = CURRENT_DATE() THEN 1 END) as today_absences
                FROM absences a
                JOIN students s ON a.student_id = s.id
                WHERE s.academic_year = ?
            ");
            $absenceStats->execute([$academicYear]);
            $absenceData = $absenceStats->fetch(\PDO::FETCH_ASSOC);

            // Statistiques des incidents disciplinaires
            $incidentStats = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total_incidents,
                    COUNT(CASE WHEN incident_type = 'MINOR' THEN 1 END) as minor_incidents,
                    COUNT(CASE WHEN incident_type = 'MAJOR' THEN 1 END) as major_incidents,
                    COUNT(CASE WHEN incident_type = 'CRITICAL' THEN 1 END) as critical_incidents,
                    COUNT(CASE WHEN incident_date = CURRENT_DATE() THEN 1 END) as today_incidents
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                WHERE s.academic_year = ?
            ");
            $incidentStats->execute([$academicYear]);
            $incidentData = $incidentStats->fetch(\PDO::FETCH_ASSOC);

            return [
                'total_students' => $studentData['total_students'] ?? 0,
                'active_students' => $studentData['active_students'] ?? 0,
                'new_this_month' => $studentData['new_this_month'] ?? 0,
                'total_absences' => $absenceData['total_absences'] ?? 0,
                'justified_absences' => $absenceData['justified_absences'] ?? 0,
                'unjustified_absences' => $absenceData['unjustified_absences'] ?? 0,
                'today_absences' => $absenceData['today_absences'] ?? 0,
                'total_incidents' => $incidentData['total_incidents'] ?? 0,
                'minor_incidents' => $incidentData['minor_incidents'] ?? 0,
                'major_incidents' => $incidentData['major_incidents'] ?? 0,
                'critical_incidents' => $incidentData['critical_incidents'] ?? 0,
                'today_incidents' => $incidentData['today_incidents'] ?? 0,
                'attendance_rate' => $this->calculateAttendanceRate($academicYear)
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des statistiques de scolarité: ' . $e->getMessage());
            return [
                'total_students' => 0,
                'active_students' => 0,
                'new_this_month' => 0,
                'total_absences' => 0,
                'justified_absences' => 0,
                'unjustified_absences' => 0,
                'today_absences' => 0,
                'total_incidents' => 0,
                'minor_incidents' => 0,
                'major_incidents' => 0,
                'critical_incidents' => 0,
                'today_incidents' => 0,
                'attendance_rate' => 0
            ];
        }
    }

    private function getRecentStudents($academicYear = null, $limit = 10)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT s.*, c.name as class_name
                FROM students s
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
                ORDER BY s.created_at DESC
                LIMIT " . (int)$limit
            );
            $stmt->execute([$academicYear]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des élèves récents: ' . $e->getMessage());
            return [];
        }
    }

    private function getRecentAbsences($academicYear = null, $limit = 10)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT a.*, s.first_name, s.last_name, s.matricule, c.name as class_name
                FROM absences a
                JOIN students s ON a.student_id = s.id
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
                ORDER BY a.date DESC, a.created_at DESC
                LIMIT " . (int)$limit
            );
            $stmt->execute([$academicYear]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des absences récentes: ' . $e->getMessage());
            return [];
        }
    }

    private function getRecentIncidents($academicYear = null, $limit = 10)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*, s.first_name, s.last_name, s.matricule, c.name as class_name
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
                ORDER BY d.incident_date DESC, d.created_at DESC
                LIMIT " . (int)$limit
            );
            $stmt->execute([$academicYear]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des incidents récents: ' . $e->getMessage());
            return [];
        }
    }

    private function getStudentsWithFilters($academicYear, $classId = null, $status = null, $search = null, $page = 1, $perPage = 10)
    {
        try {
            $baseSql = "
                FROM students s
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($classId) {
                $baseSql .= " AND s.current_class_id = ?";
                $params[] = $classId;
            }

            if ($status) {
                $baseSql .= " AND s.status = ?";
                $params[] = $status;
            }

            if ($search) {
                $baseSql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.matricule LIKE ?)";
                $searchTerm = "%$search%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            $countStmt = $this->pdo->prepare("SELECT COUNT(*) as total " . $baseSql);
            $countStmt->execute($params);
            $total = (int) ($countStmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0);

            $totalPages = max(1, (int) ceil($total / $perPage));
            $page = min(max(1, (int) $page), $totalPages);
            $offset = ($page - 1) * $perPage;

            $sql = "SELECT s.*, s.date_of_birth as birth_date, c.name as class_name " . $baseSql . " ORDER BY s.last_name, s.first_name LIMIT " . (int) $perPage . " OFFSET " . (int) $offset;

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return [
                'items' => $stmt->fetchAll(\PDO::FETCH_OBJ),
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => $totalPages,
                ],
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des élèves avec filtres: ' . $e->getMessage());
            return [
                'items' => [],
                'pagination' => [
                    'page' => 1,
                    'per_page' => $perPage,
                    'total' => 0,
                    'total_pages' => 1,
                ],
            ];
        }
    }

    private function getAbsencesWithFilters($academicYear, $studentId = null, $classId = null, $justified = null, $dateFrom = null, $dateTo = null, $page = 1, $perPage = 10)
    {
        try {
            $baseSql = "
                SELECT a.*, s.first_name, s.last_name, s.matricule, c.name as class_name
                FROM absences a
                JOIN students s ON a.student_id = s.id
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($studentId) {
                $baseSql .= " AND a.student_id = ?";
                $params[] = $studentId;
            }

            if ($classId) {
                $baseSql .= " AND s.current_class_id = ?";
                $params[] = $classId;
            }

            if ($justified !== null) {
                $baseSql .= " AND a.justified = ?";
                $params[] = $justified;
            }

            if ($dateFrom) {
                $baseSql .= " AND a.date >= ?";
                $params[] = $dateFrom;
            }

            if ($dateTo) {
                $baseSql .= " AND a.date <= ?";
                $params[] = $dateTo;
            }

            $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM (" . $baseSql . ") as absence_count");
            $countStmt->execute($params);
            $total = (int) $countStmt->fetchColumn();

            $totalPages = max(1, (int) ceil($total / $perPage));
            $page = min(max(1, (int) $page), $totalPages);
            $offset = ($page - 1) * $perPage;

            $sql = $baseSql . " ORDER BY a.date DESC, a.created_at DESC LIMIT ? OFFSET ?";
            $queryParams = array_merge($params, [$perPage, $offset]);

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($queryParams);

            return [
                'items' => $stmt->fetchAll(\PDO::FETCH_OBJ),
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => $totalPages,
                ],
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des absences avec filtres: ' . $e->getMessage());
            return [
                'items' => [],
                'pagination' => [
                    'page' => 1,
                    'per_page' => $perPage,
                    'total' => 0,
                    'total_pages' => 1,
                ],
            ];
        }
    }

    private function getIncidentsWithFilters($academicYear, $studentId = null, $classId = null, $incidentType = null, $dateFrom = null, $dateTo = null, $page = 1, $perPage = 10)
    {
        try {
            $baseSql = "
                SELECT d.*, s.first_name, s.last_name, s.matricule, c.name as class_name
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($studentId) {
                $baseSql .= " AND d.student_id = ?";
                $params[] = $studentId;
            }

            if ($classId) {
                $baseSql .= " AND s.current_class_id = ?";
                $params[] = $classId;
            }

            if ($incidentType) {
                $baseSql .= " AND d.incident_type = ?";
                $params[] = $incidentType;
            }

            if ($dateFrom) {
                $baseSql .= " AND d.incident_date >= ?";
                $params[] = $dateFrom;
            }

            if ($dateTo) {
                $baseSql .= " AND d.incident_date <= ?";
                $params[] = $dateTo;
            }

            $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM (" . $baseSql . ") as incident_count");
            $countStmt->execute($params);
            $total = (int) $countStmt->fetchColumn();

            $totalPages = max(1, (int) ceil($total / $perPage));
            $page = min(max(1, (int) $page), $totalPages);
            $offset = ($page - 1) * $perPage;

            $sql = $baseSql . " ORDER BY d.incident_date DESC, d.created_at DESC LIMIT ? OFFSET ?";
            $queryParams = array_merge($params, [$perPage, $offset]);

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($queryParams);

            return [
                'items' => $stmt->fetchAll(\PDO::FETCH_OBJ),
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => $totalPages,
                ],
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des incidents avec filtres: ' . $e->getMessage());
            return [
                'items' => [],
                'pagination' => [
                    'page' => 1,
                    'per_page' => $perPage,
                    'total' => 0,
                    'total_pages' => 1,
                ],
            ];
        }
    }

    private function getActiveStudents($academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, matricule, first_name, last_name, current_class_id
                FROM students
                WHERE academic_year = ? AND status = 'ACTIVE'
                ORDER BY last_name, first_name
            ");
            $stmt->execute([$academicYear]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des élèves actifs: ' . $e->getMessage());
            return [];
        }
    }

    private function getActiveClasses($academicYear = null)
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();
        
        try {
            // Priorité stricte: classes de l'année académique demandée.
            $stmt = $this->pdo->prepare("
                SELECT id, name, code, level, academic_year
                FROM classes
                WHERE is_active = 1
                  AND academic_year = ?
                ORDER BY level,
                    name
            ");
            $stmt->execute([$academicYear]);
            $classes = $stmt->fetchAll(\PDO::FETCH_OBJ);

            if (!empty($classes)) {
                return $classes;
            }

            // Fallback: si l'année courante n'a pas encore de classes, reprendre la dernière année disponible.
            $fallbackYearStmt = $this->pdo->query("
                SELECT academic_year
                FROM classes
                WHERE is_active = 1
                  AND academic_year IS NOT NULL
                  AND academic_year <> ''
                GROUP BY academic_year
                ORDER BY academic_year DESC
                LIMIT 1
            ");
            $fallbackYear = (string) ($fallbackYearStmt->fetchColumn() ?: '');

            if ($fallbackYear !== '') {
                $fallbackStmt = $this->pdo->prepare("
                    SELECT id, name, code, level, academic_year
                    FROM classes
                    WHERE is_active = 1
                      AND academic_year = ?
                    ORDER BY level,
                        name
                ");
                $fallbackStmt->execute([$fallbackYear]);
                $fallbackClasses = $fallbackStmt->fetchAll(\PDO::FETCH_OBJ);

                if (!empty($fallbackClasses)) {
                    return $fallbackClasses;
                }
            }

            // Fallback secondaire: classes actives sans année renseignée.
            $noYearStmt = $this->pdo->query("
                SELECT id, name, code, level, academic_year
                FROM classes
                WHERE is_active = 1
                  AND (academic_year = '' OR academic_year IS NULL)
                ORDER BY level, name
            ");
            $noYearClasses = $noYearStmt->fetchAll(\PDO::FETCH_OBJ);
            if (!empty($noYearClasses)) {
                return $noYearClasses;
            }

            // Dernier fallback: toutes les classes actives.
            $allStmt = $this->pdo->query("
                SELECT id, name, code, level, academic_year
                FROM classes
                WHERE is_active = 1
                ORDER BY level, name
            ");
            return $allStmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des classes actives: ' . $e->getMessage());
            return [];
        }
    }

    private function getPreferredAcademicYearForClasses(array $classes, string $defaultAcademicYear): string
    {
        foreach ($classes as $class) {
            $classYear = trim((string) ($class->academic_year ?? ''));
            if ($classYear !== '') {
                return $classYear;
            }
        }

        return $defaultAcademicYear;
    }

    private function validateClassAssignment(int $classId, string $academicYear): array
    {
        if ($classId <= 0) {
            return [
                'valid' => false,
                'message' => 'Veuillez sélectionner une classe valide.',
            ];
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT id, name, academic_year, is_active
                FROM classes
                WHERE id = ?
                LIMIT 1
            ");
            $stmt->execute([$classId]);
            $class = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$class) {
                return [
                    'valid' => false,
                    'message' => 'La classe sélectionnée est introuvable.',
                ];
            }

            if ((int) ($class['is_active'] ?? 0) !== 1) {
                return [
                    'valid' => false,
                    'message' => 'La classe sélectionnée est inactive.',
                ];
            }

            $classYear = trim((string) ($class['academic_year'] ?? ''));
            if ($classYear !== '' && $academicYear !== '' && $classYear !== $academicYear) {
                return [
                    'valid' => false,
                    'message' => 'La classe sélectionnée appartient à l\'année académique ' . $classYear . '. Veuillez ajuster la classe ou l\'année.',
                ];
            }

            return ['valid' => true, 'message' => ''];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur de validation de la classe d\'affectation: ' . $e->getMessage());
            return [
                'valid' => false,
                'message' => 'Impossible de valider la classe sélectionnée pour le moment.',
            ];
        }
    }

    private function calculateAttendanceRate($academicYear)
    {
        try {
            // Calcul du taux de présence basé sur les absences du mois en cours
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(DISTINCT s.id) as total_students,
                    COUNT(a.id) as total_absences
                FROM students s
                LEFT JOIN absences a ON s.id = a.student_id 
                    AND MONTH(a.date) = MONTH(CURRENT_DATE())
                    AND YEAR(a.date) = YEAR(CURRENT_DATE())
                WHERE s.academic_year = ? AND s.status = 'ACTIVE'
            ");
            $stmt->execute([$academicYear]);
            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($data['total_students'] > 0) {
                // Calcul basé sur les jours de présence vs absences du mois
                $daysInMonth = date('t'); // Nombre de jours dans le mois
                $totalPossibleDays = $data['total_students'] * $daysInMonth;
                $totalAbsenceDays = $data['total_absences'];
                
                if ($totalPossibleDays > 0) {
                    $attendanceRate = (($totalPossibleDays - $totalAbsenceDays) / $totalPossibleDays) * 100;
                    return round($attendanceRate, 1);
                }
            }
            return 95.0; // Taux par défaut si pas de données
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors du calcul du taux de présence: ' . $e->getMessage());
            return 95.0;
        }
    }

    // =====================================================
    // MÉTHODES POUR LES NOTIFICATIONS DISCIPLINAIRES
    // =====================================================

    private function sendMultiChannelDisciplineNotification($incident)
    {
        $studentName = $incident->first_name . ' ' . $incident->last_name;
        $parentName = $incident->parent_name;
        $parentPhone = $incident->parent_phone;
        $parentEmail = $incident->parent_email;
        
        // Construction du message
        $message = $this->buildDisciplineMessage($incident);
        
        // Envoi via différents canaux
        $smsSent = $this->sendSMS($parentPhone, $message);
        $emailSent = $this->sendEmail($parentEmail, $parentName, $message, $studentName, $incident->incident_type, $incident->sanction);
        $whatsappSent = $this->sendWhatsApp($parentPhone, $message);
        
        // Log de la notification
        $this->logDisciplineNotification($incident->id, $incident->student_id, $parentPhone, $parentEmail, $message, $smsSent, $emailSent, $whatsappSent);
        
        // Mise à jour du statut de notification
        $this->updateIncidentNotificationStatus($incident->id);
        
        return $smsSent || $emailSent || $whatsappSent;
    }

    private function buildDisciplineMessage($incident)
    {
        $studentName = $incident->first_name . ' ' . $incident->last_name;
        $incidentType = $this->getIncidentTypeLabel($incident->incident_type);
        
        $message = "KISSAI SCHOOL - NOTIFICATION DISCIPLINAIRE\n\n";
        $message .= "Cher(e) parent/tuteur,\n\n";
        $message .= "Nous vous informons qu'un incident disciplinaire a été enregistré concernant votre enfant :\n\n";
        $message .= "👤 Élève : " . $studentName . "\n";
        $message .= "📅 Date : " . date('d/m/Y', strtotime($incident->incident_date)) . "\n";
        $message .= "⚠️ Type : " . $incidentType . "\n";
        $message .= "📍 Lieu : " . ($incident->location ?: 'Non spécifié') . "\n";
        $message .= "📝 Description : " . $incident->description . "\n";
        $message .= "⚖️ Sanction : " . $incident->sanction . "\n\n";
        $message .= "Nous vous invitons à prendre contact avec l'établissement pour discuter de cette situation et assurer le bien-être de votre enfant.\n\n";
        $message .= "Merci de votre compréhension.\n\n";
        $message .= "Cordialement,\nL'équipe de KISSAI SCHOOL";
        
        return $message;
    }

    private function getIncidentTypeLabel($type)
    {
        $labels = [
            'MINOR' => 'Mineur',
            'MAJOR' => 'Majeur',
            'CRITICAL' => 'Critique'
        ];
        return $labels[$type] ?? $type;
    }

    private function sendSMS($phone, $message)
    {
        try {
            $smsConfig = $this->configService->getSMSConfigForSending();
            if (!$smsConfig || empty($smsConfig['api_key'])) {
                log_message('warning', 'Configuration SMS non disponible');
                return false;
            }

            // Simulation d'envoi SMS (à remplacer par l'API réelle)
            log_message('info', 'SMS envoyé à ' . $phone . ': ' . substr($message, 0, 100) . '...');
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Erreur lors de l\'envoi SMS: ' . $e->getMessage());
            return false;
        }
    }

    private function sendEmail($email, $parentName, $message, $studentName, $incidentType, $sanction)
    {
        try {
            $emailConfig = $this->configService->getEmailConfigForCodeIgniter();
            if (!$emailConfig) {
                log_message('warning', 'Configuration email non disponible');
                return false;
            }

            $emailService = \Config\Services::email();
            $emailService->setFrom($emailConfig['fromEmail'], $emailConfig['fromName']);
            $emailService->setTo($email);
            $emailService->setSubject('KISSAI SCHOOL - Notification Disciplinaire - ' . $studentName);
            $emailService->setMessage($message);
            
            if ($emailService->send()) {
                log_message('info', 'Email disciplinaire envoyé à ' . $email);
                return true;
            } else {
                log_message('error', 'Erreur lors de l\'envoi email: ' . $emailService->printDebugger());
                return false;
            }
        } catch (\Exception $e) {
            log_message('error', 'Erreur lors de l\'envoi email: ' . $e->getMessage());
            return false;
        }
    }

    private function sendWhatsApp($phone, $message)
    {
        try {
            $whatsappConfig = $this->configService->getWhatsAppConfigForSending();
            if (!$whatsappConfig || empty($whatsappConfig['api_key'])) {
                log_message('warning', 'Configuration WhatsApp non disponible');
                return false;
            }

            // Simulation d'envoi WhatsApp (à remplacer par l'API réelle)
            log_message('info', 'WhatsApp envoyé à ' . $phone . ': ' . substr($message, 0, 100) . '...');
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Erreur lors de l\'envoi WhatsApp: ' . $e->getMessage());
            return false;
        }
    }

    private function logDisciplineNotification($incidentId, $studentId, $parentPhone, $parentEmail, $message, $smsSent, $emailSent, $whatsappSent)
    {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO discipline_notifications 
                (incident_id, student_id, parent_phone, parent_email, message, sms_sent, email_sent, whatsapp_sent, sent_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$incidentId, $studentId, $parentPhone, $parentEmail, $message, $smsSent, $emailSent, $whatsappSent]);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de l\'enregistrement de la notification disciplinaire: ' . $e->getMessage());
        }
    }

    private function updateIncidentNotificationStatus($incidentId)
    {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE discipline_incidents 
                SET parent_notified = 1, notification_sent = 1, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$incidentId]);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la mise à jour du statut de notification: ' . $e->getMessage());
        }
    }

    private function getIncidentWithStudent($incidentId)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*, s.first_name, s.last_name, s.parent_name, s.parent_phone, s.parent_email
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                WHERE d.id = ?
            ");
            $stmt->execute([$incidentId]);
            return $stmt->fetch(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération de l\'incident: ' . $e->getMessage());
            return null;
        }
    }

    private function getUnnotifiedIncidents()
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*, s.first_name, s.last_name, s.parent_name, s.parent_phone, s.parent_email
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                WHERE d.parent_notified = 0 AND d.notification_sent = 0
                ORDER BY d.incident_date DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des incidents non notifiés: ' . $e->getMessage());
            return [];
        }
    }

    private function getDisciplineNotifications($academicYear, $dateFrom = null, $dateTo = null)
    {
        try {
            // Vérifier d'abord s'il y a des notifications
            $checkSql = "SELECT COUNT(*) as count FROM discipline_notifications dn 
                        JOIN students s ON dn.student_id = s.id 
                        WHERE s.academic_year = ?";
            $checkStmt = $this->pdo->prepare($checkSql);
            $checkStmt->execute([$academicYear]);
            $count = $checkStmt->fetch(\PDO::FETCH_ASSOC)['count'];
            
            if ($count == 0) {
                return [];
            }
            
            $sql = "
                SELECT dn.*, d.incident_type, d.incident_date, d.description, d.sanction,
                       s.first_name, s.last_name, s.matricule, c.name as class_name
                FROM discipline_notifications dn
                JOIN discipline_incidents d ON dn.incident_id = d.id
                JOIN students s ON dn.student_id = s.id
                LEFT JOIN classes c ON s.current_class_id = c.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($dateFrom) {
                $sql .= " AND dn.sent_at >= ?";
                $params[] = $dateFrom . ' 00:00:00';
            }

            if ($dateTo) {
                $sql .= " AND dn.sent_at <= ?";
                $params[] = $dateTo . ' 23:59:59';
            }

            $sql .= " ORDER BY dn.sent_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des notifications disciplinaires: ' . $e->getMessage());
            return [];
        }
    }

    private function getNotificationStats($academicYear, $dateFrom = null, $dateTo = null)
    {
        try {
            // Vérifier d'abord s'il y a des notifications
            $checkSql = "SELECT COUNT(*) as count FROM discipline_notifications dn 
                        JOIN students s ON dn.student_id = s.id 
                        WHERE s.academic_year = ?";
            $checkStmt = $this->pdo->prepare($checkSql);
            $checkStmt->execute([$academicYear]);
            $count = $checkStmt->fetch(\PDO::FETCH_ASSOC)['count'];
            
            if ($count == 0) {
                return [
                    'total_notifications' => 0,
                    'sms_sent' => 0,
                    'email_sent' => 0,
                    'whatsapp_sent' => 0
                ];
            }
            
            $sql = "
                SELECT 
                    COUNT(*) as total_notifications,
                    COUNT(CASE WHEN sms_sent = 1 THEN 1 END) as sms_sent,
                    COUNT(CASE WHEN email_sent = 1 THEN 1 END) as email_sent,
                    COUNT(CASE WHEN whatsapp_sent = 1 THEN 1 END) as whatsapp_sent
                FROM discipline_notifications dn
                JOIN students s ON dn.student_id = s.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($dateFrom) {
                $sql .= " AND dn.sent_at >= ?";
                $params[] = $dateFrom . ' 00:00:00';
            }

            if ($dateTo) {
                $sql .= " AND dn.sent_at <= ?";
                $params[] = $dateTo . ' 23:59:59';
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $result ?: [
                'total_notifications' => 0,
                'sms_sent' => 0,
                'email_sent' => 0,
                'whatsapp_sent' => 0
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des statistiques de notifications: ' . $e->getMessage());
            return [
                'total_notifications' => 0,
                'sms_sent' => 0,
                'email_sent' => 0,
                'whatsapp_sent' => 0
            ];
        }
    }

    // Méthodes de statistiques pour les filtres
    private function getStudentStats($academicYear, $classId = null, $status = null)
    {
        try {
            $sql = "
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'ACTIVE' THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN status = 'INACTIVE' THEN 1 ELSE 0 END) as inactive,
                    SUM(CASE WHEN admission_date >= DATE_FORMAT(CURRENT_DATE(), '%Y-%m-01') THEN 1 ELSE 0 END) as new_this_month
                FROM students
                WHERE academic_year = ?
            ";
            $params = [$academicYear];

            if ($classId) {
                $sql .= " AND current_class_id = ?";
                $params[] = $classId;
            }

            if ($status) {
                $sql .= " AND status = ?";
                $params[] = $status;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'new_this_month' => 0,
            ];
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des statistiques élèves: ' . $e->getMessage());
            return [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'new_this_month' => 0,
            ];
        }
    }

    private function normalizeStudentGender(?string $gender): ?string
    {
        if ($gender === null) {
            return null;
        }

        $normalized = strtoupper(trim($gender));

        return match ($normalized) {
            'MALE', 'MASCULIN' => 'M',
            'FEMALE', 'FEMININ', 'FÉMININ' => 'F',
            default => $normalized,
        };
    }

    private function getAbsenceStats($academicYear, $studentId = null, $classId = null, $justified = null, $dateFrom = null, $dateTo = null)
    {
        try {
            $sql = "
                SELECT 
                    COUNT(*) as total_absences,
                    COUNT(CASE WHEN a.justified = 1 THEN 1 END) as justified_absences,
                    COUNT(CASE WHEN a.justified = 0 THEN 1 END) as unjustified_absences
                FROM absences a
                JOIN students s ON a.student_id = s.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($studentId) {
                $sql .= " AND a.student_id = ?";
                $params[] = $studentId;
            }

            if ($classId) {
                $sql .= " AND s.current_class_id = ?";
                $params[] = $classId;
            }

            if ($justified !== null) {
                $sql .= " AND a.justified = ?";
                $params[] = $justified;
            }

            if ($dateFrom) {
                $sql .= " AND a.date >= ?";
                $params[] = $dateFrom;
            }

            if ($dateTo) {
                $sql .= " AND a.date <= ?";
                $params[] = $dateTo;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des statistiques d\'absences: ' . $e->getMessage());
            return [
                'total_absences' => 0,
                'justified_absences' => 0,
                'unjustified_absences' => 0
            ];
        }
    }

    private function getIncidentStats($academicYear, $studentId = null, $classId = null, $incidentType = null, $dateFrom = null, $dateTo = null)
    {
        try {
            $sql = "
                SELECT 
                    COUNT(*) as total_incidents,
                    COUNT(CASE WHEN d.incident_type = 'MINOR' THEN 1 END) as minor_incidents,
                    COUNT(CASE WHEN d.incident_type = 'MAJOR' THEN 1 END) as major_incidents,
                    COUNT(CASE WHEN d.incident_type = 'CRITICAL' THEN 1 END) as critical_incidents
                FROM discipline_incidents d
                JOIN students s ON d.student_id = s.id
                WHERE s.academic_year = ?
            ";
            $params = [$academicYear];

            if ($studentId) {
                $sql .= " AND d.student_id = ?";
                $params[] = $studentId;
            }

            if ($classId) {
                $sql .= " AND s.current_class_id = ?";
                $params[] = $classId;
            }

            if ($incidentType) {
                $sql .= " AND d.incident_type = ?";
                $params[] = $incidentType;
            }

            if ($dateFrom) {
                $sql .= " AND d.incident_date >= ?";
                $params[] = $dateFrom;
            }

            if ($dateTo) {
                $sql .= " AND d.incident_date <= ?";
                $params[] = $dateTo;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            log_message('error', 'Erreur lors de la récupération des statistiques d\'incidents: ' . $e->getMessage());
            return [
                'total_incidents' => 0,
                'minor_incidents' => 0,
                'major_incidents' => 0,
                'critical_incidents' => 0
            ];
        }
    }

    private function getDisciplineStats($academicYear, $studentId = null, $classId = null, $incidentType = null, $dateFrom = null, $dateTo = null)
    {
        return $this->getIncidentStats($academicYear, $studentId, $classId, $incidentType, $dateFrom, $dateTo);
    }

    /**
     * Exporter les données en CSV
     */
    public function exportToCSV()
    {
        $reportType = $this->request->getGet('report_type') ?: 'students';
        $academicYear = $this->request->getGet('academic_year') ?: $this->getCurrentAcademicYear();
        
        $filename = 'rapport_scolarite_' . $reportType . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        switch ($reportType) {
            case 'students':
                // En-têtes pour les élèves
                fputcsv($output, ['Matricule', 'Nom', 'Prénom', 'Genre', 'Date de Naissance', 'Classe', 'Statut', 'Date d\'Admission']);
                
                // Récupérer les élèves
                $students = $this->pdo->prepare("
                    SELECT s.*, c.name as class_name 
                    FROM students s 
                    LEFT JOIN classes c ON s.current_class_id = c.id 
                    WHERE s.academic_year = ? 
                    ORDER BY s.last_name, s.first_name
                ");
                $students->execute([$academicYear]);
                
                while ($student = $students->fetch(\PDO::FETCH_ASSOC)) {
                    fputcsv($output, [
                        $student['matricule'],
                        $student['last_name'],
                        $student['first_name'],
                        $student['gender'],
                        date('d/m/Y', strtotime($student['date_of_birth'])),
                        $student['class_name'] ?? 'N/A',
                        $student['status'],
                        $student['admission_date'] ? date('d/m/Y', strtotime($student['admission_date'])) : 'N/A'
                    ]);
                }
                break;
                
            case 'absences':
                // En-têtes pour les absences
                fputcsv($output, ['Élève', 'Date', 'Motif', 'Justifiée', 'Durée']);
                
                // Récupérer les absences
                $absences = $this->pdo->prepare("
                    SELECT a.*, s.first_name, s.last_name 
                    FROM absences a 
                    JOIN students s ON a.student_id = s.id 
                    WHERE s.academic_year = ? 
                    ORDER BY a.date DESC
                ");
                $absences->execute([$academicYear]);
                
                while ($absence = $absences->fetch(\PDO::FETCH_ASSOC)) {
                    fputcsv($output, [
                        $absence['first_name'] . ' ' . $absence['last_name'],
                        date('d/m/Y', strtotime($absence['date'])),
                        $absence['reason'] ?? 'N/A',
                        $absence['justified'] ? 'Oui' : 'Non',
                        $absence['duration'] ?? 'N/A'
                    ]);
                }
                break;
                
            case 'discipline':
                // En-têtes pour la discipline
                fputcsv($output, ['Élève', 'Date', 'Type', 'Description', 'Sanction', 'Statut']);
                
                // Récupérer les incidents
                $incidents = $this->pdo->prepare("
                    SELECT d.*, s.first_name, s.last_name 
                    FROM discipline_incidents d 
                    JOIN students s ON d.student_id = s.id 
                    WHERE s.academic_year = ? 
                    ORDER BY d.incident_date DESC
                ");
                $incidents->execute([$academicYear]);
                
                while ($incident = $incidents->fetch(\PDO::FETCH_ASSOC)) {
                    fputcsv($output, [
                        $incident['first_name'] . ' ' . $incident['last_name'],
                        date('d/m/Y', strtotime($incident['incident_date'])),
                        $incident['incident_type'],
                        $incident['description'] ?? 'N/A',
                        $incident['sanction'] ?? 'N/A',
                        $incident['status'] ?? 'N/A'
                    ]);
                }
                break;
        }
        
        fclose($output);
        exit;
    }
}



