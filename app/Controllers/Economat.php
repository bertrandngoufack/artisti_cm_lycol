<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\PaymentModel;
use App\Models\FeeModel;
use App\Traits\AcademicYearTrait;
use App\Services\ConfigurationService;
use App\Services\DatabaseService;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Contrôleur Economat pour LyCol
 */
class Economat extends BaseController
{
    use AcademicYearTrait;

    protected $studentModel;
    protected $paymentModel;
    protected $feeModel;
    protected $configService;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->paymentModel = new PaymentModel();
        $this->feeModel = new FeeModel();
        $this->configService = new ConfigurationService();
        $this->initAcademicYear();
    }

    /**
     * Page principale du module Economat
     */
    public function index()
    {
        // Récupérer l'année scolaire demandée puis appliquer la même résolution que les autres écrans Economat.
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];
        $selectedAcademicYearDates = $this->academicYearConfig->getAcademicYearDates($academicYear);
        
        // Connexion à la base de données via le service
        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            
            // Récupérer les statistiques filtrées par année scolaire
            $stmt = $pdo->prepare("
                SELECT SUM(amount_paid) as total 
                FROM payments 
                WHERE academic_year = ?
            ");
            $stmt->execute([$academicYear]);
            $total_revenue = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
            
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM payments 
                WHERE academic_year = ?
            ");
            $stmt->execute([$academicYear]);
            $paid_payments = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;
            
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM payments 
                WHERE academic_year = ? AND payment_date < CURDATE()
            ");
            $stmt->execute([$academicYear]);
            $pending_payments = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;
            $overdue_payments = $pending_payments; // Même logique pour l'exemple
            
            // Récupérer les derniers paiements de l'année scolaire
            $stmt = $pdo->prepare("
                SELECT 
                    p.id,
                    p.student_id,
                    p.fee_type_id,
                    p.amount_paid,
                    p.payment_date,
                    p.payment_method,
                    p.reference_number,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    ft.name as fee_type_name
                FROM payments p
                LEFT JOIN students s ON p.student_id = s.id
                LEFT JOIN fee_types ft ON p.fee_type_id = ft.id
                WHERE p.academic_year = ?
                ORDER BY p.payment_date DESC
                LIMIT 5
            ");
            $stmt->execute([$academicYear]);
            $recent_payments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
        } catch (\PDOException $e) {
            // En cas d'erreur, utiliser des valeurs par défaut
            $total_revenue = 0;
            $paid_payments = 0;
            $pending_payments = 0;
            $overdue_payments = 0;
            $recent_payments = [];
        }
        
        // Préparer les données avec l'année scolaire
        $data = $this->prepareViewData([
            'title' => 'Module Économat',
            'total_revenue' => $total_revenue,
            'paid_payments' => $paid_payments,
            'pending_payments' => $pending_payments,
            'overdue_payments' => $overdue_payments,
            'recent_payments' => $recent_payments,
            'selected_academic_year' => $academicYear,
            'selected_academic_year_dates' => $selectedAcademicYearDates,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
        ]);

        return view('admin/economat/index', $data);
    }

    /**
     * Gestion des paiements
     */
    public function payments()
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        $filters = [
            'academic_year' => $academicYear,
            'student_id' => (string) ($this->request->getGet('student_id') ?? ''),
            'fee_type_id' => (string) ($this->request->getGet('fee_type_id') ?? ''),
            'status' => (string) ($this->request->getGet('status') ?? ''),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'per_page' => $perPage,
        ];

        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            [$baseWhereConditions, $baseParams] = $this->buildPaymentFilterConditions($academicYear, $filters, false);
            [$whereConditions, $params] = $this->buildPaymentFilterConditions($academicYear, $filters, true);
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
            $baseWhereClause = 'WHERE ' . implode(' AND ', $baseWhereConditions);

            $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM payments p $whereClause");
            $countStmt->execute($params);
            $totalPayments = (int) ($countStmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0);
            $totalPages = max(1, (int) ceil($totalPayments / $perPage));
            $page = min($page, $totalPages);
            $offset = ($page - 1) * $perPage;

            $sql = "
                SELECT 
                    p.id,
                    p.student_id,
                    p.fee_type_id,
                    p.amount_paid,
                    p.payment_date,
                    p.payment_method,
                    p.reference_number,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    ft.name as fee_type_name
                FROM payments p
                LEFT JOIN students s ON p.student_id = s.id
                LEFT JOIN fee_types ft ON p.fee_type_id = ft.id
                $whereClause
                ORDER BY p.payment_date DESC, p.id DESC
                LIMIT ? OFFSET ?
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_merge($params, [$perPage, $offset]));
            $payments = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("
                SELECT SUM(amount_paid) as total 
                FROM payments p
                $baseWhereClause
            ");
            $stmt->execute($baseParams);
            $total_revenue = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM payments p
                $baseWhereClause
            ");
            $stmt->execute($baseParams);
            $paid_payments = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;

            $pendingWhereConditions = $baseWhereConditions;
            $pendingWhereConditions[] = 'p.payment_date > CURDATE()';
            $pendingWhereClause = 'WHERE ' . implode(' AND ', $pendingWhereConditions);
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM payments p
                $pendingWhereClause
            ");
            $stmt->execute($baseParams);
            $pending_payments = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;

            $overdueWhereConditions = $baseWhereConditions;
            $overdueWhereConditions[] = 'p.payment_date < CURDATE()';
            $overdueWhereClause = 'WHERE ' . implode(' AND ', $overdueWhereConditions);
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM payments p
                $overdueWhereClause
            ");
            $stmt->execute($baseParams);
            $overdue_payments = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;
        } catch (\PDOException $e) {
            $payments = [];
            $total_revenue = 0;
            $paid_payments = 0;
            $pending_payments = 0;
            $overdue_payments = 0;
            $totalPayments = 0;
            $totalPages = 1;
        }

        $selectedAcademicYearDates = $this->academicYearConfig->getAcademicYearDates($academicYear);

        $data = $this->prepareViewData([
            'title' => 'Gestion des Paiements',
            'payments' => $payments,
            'students' => $this->getEconomatStudents($academicYear),
            'feeTypes' => $this->feeModel->orderBy('name', 'ASC')->findAll(),
            'total_revenue' => $total_revenue,
            'paid_payments' => $paid_payments,
            'pending_payments' => $pending_payments,
            'overdue_payments' => $overdue_payments,
            'selected_academic_year' => $academicYear,
            'selected_academic_year_dates' => $selectedAcademicYearDates,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
            'filters' => $filters,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $totalPayments ?? 0,
                'total_pages' => $totalPages ?? 1,
            ],
        ]);

        return view('admin/economat/payments', $data);
    }

    /**
     * Créer un nouveau paiement
     */
    public function createPayment()
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];

        $selectedAcademicYearDates = $this->academicYearConfig->getAcademicYearDates($academicYear);

        $data = $this->prepareViewData([
            'title' => 'Nouveau Paiement',
            'students' => $this->getEconomatStudents($academicYear),
            'feeTypes' => $this->feeModel->orderBy('name', 'ASC')->findAll(),
            'selected_academic_year' => $academicYear,
            'selected_academic_year_dates' => $selectedAcademicYearDates,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
        ]);

        return view('admin/economat/create_payment', $data);
    }

    /**
     * Enregistrer un paiement
     */
    public function storePayment()
    {
        $rules = [
            'student_id' => 'required|integer',
            'fee_type_id' => 'required|integer',
            'amount_paid' => 'required|numeric|greater_than[0]',
            'payment_date' => 'required|valid_date',
            'payment_method' => 'required|in_list[CASH,CHECK,BANK_TRANSFER,MOBILE_MONEY]',
            'reference_number' => 'permit_empty|max_length[50]',
            'notes' => 'permit_empty|max_length[500]',
            'academic_year' => 'required|regex_match[/^\d{4}-\d{4}$/]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());
        $paymentDate = (string) $this->request->getPost('payment_date');
        if (!$this->validateAcademicYearDate($paymentDate, $academicYear)) {
            return redirect()->back()->withInput()->with('error', 'La date de paiement doit appartenir à l\'année académique sélectionnée.');
        }

        $studentId = (int) $this->request->getPost('student_id');
        if (!$this->validateStudentAcademicYear($studentId, $academicYear)) {
            return redirect()->back()->withInput()->with('error', 'L\'élève sélectionné n\'est pas rattaché à l\'année académique choisie.');
        }

        $paymentData = [
            'student_id' => $this->request->getPost('student_id'),
            'fee_type_id' => $this->request->getPost('fee_type_id'),
            'amount_paid' => $this->request->getPost('amount_paid'),
            'payment_date' => $this->request->getPost('payment_date'),
            'payment_method' => $this->request->getPost('payment_method'),
            'reference_number' => $this->request->getPost('reference_number'),
            'notes' => $this->request->getPost('notes'),
            'academic_year' => $academicYear
        ];

        if ($this->paymentModel->insert($paymentData)) {
            return redirect()->to($this->paymentsListUrl($academicYear))->with('success', 'Paiement enregistré avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'enregistrement du paiement');
        }
    }

    /**
     * Voir un paiement
     */
    public function viewPayment($id)
    {
        $payment = $this->paymentModel->find($id);
        
        if (!$payment) {
            return redirect()->to('admin/economat/payments')->with('error', 'Paiement non trouvé');
        }

        $data = $this->prepareViewData([
            'title' => 'Détails du Paiement',
            'payment' => $payment,
            'student' => $this->studentModel->find($payment['student_id']),
            'feeType' => $this->feeModel->find($payment['fee_type_id']),
            'selected_academic_year' => $payment['academic_year'] ?? $this->getCurrentAcademicYear(),
        ]);

        return view('admin/economat/view_payment', $data);
    }

    /**
     * Imprimer le reçu de paiement
     */
    public function printReceipt($id)
    {
        $payment = $this->paymentModel->find($id);
        
        if (!$payment) {
            return redirect()->to('admin/economat/payments')->with('error', 'Paiement non trouvé');
        }

        // Calculer les montants
        $totalAmount = $payment['amount_paid']; // Montant total du type de frais
        $paidAmount = $payment['amount_paid']; // Montant payé
        $remainingAmount = 0; // Reste à payer (0 si paiement complet)
        
        // Si c'est un paiement partiel, calculer le reste
        if (isset($payment['fee_type_id'])) {
            $feeType = $this->feeModel->find($payment['fee_type_id']);
            if ($feeType) {
                $totalAmount = $feeType['amount'];
                $remainingAmount = $totalAmount - $paidAmount;
            }
        }

        // Récupérer l'historique des paiements de l'élève
        $paymentHistory = $this->paymentModel->where('student_id', $payment['student_id'])
                                            ->orderBy('payment_date', 'DESC')
                                            ->limit(5)
                                            ->findAll();

        // Récupérer les types de frais pour l'historique
        $feeTypes = [];
        foreach ($paymentHistory as $histPayment) {
            if (isset($histPayment['fee_type_id'])) {
                $feeTypes[$histPayment['fee_type_id']] = $this->feeModel->find($histPayment['fee_type_id']);
            }
        }

        $data = [
            'title' => 'Reçu de Paiement',
            'payment' => $payment,
            'student' => $this->studentModel->find($payment['student_id']),
            'feeType' => $this->feeModel->find($payment['fee_type_id']),
            'totalAmount' => $totalAmount,
            'paidAmount' => $paidAmount,
            'remainingAmount' => $remainingAmount,
            'paymentHistory' => $paymentHistory,
            'feeTypes' => $feeTypes,
            'isPrint' => true
        ];

        return view('admin/economat/receipt', $data);
    }

    /**
     * Exporter le reçu en PDF
     */
    public function exportReceiptPDF($id)
    {
        $payment = $this->paymentModel->find($id);
        
        if (!$payment) {
            return redirect()->to('admin/economat/payments')->with('error', 'Paiement non trouvé');
        }

        // Retourner une réponse simple pour éviter les timeouts
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Export PDF du reçu en cours de développement',
            'data' => [
                'payment_id' => $id,
                'reference' => $payment['reference_number'] ?? 'PAY-' . str_pad($payment['id'], 6, '0', STR_PAD_LEFT),
                'amount' => $payment['amount_paid'],
                'date' => $payment['payment_date']
            ]
        ]);
    }

    /**
     * Exporter les données en CSV
     */
    public function exportToCSV()
    {
        $academicYear = $this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear();
        $filters = [
            'academic_year' => $academicYear,
            'student_id' => (string) ($this->request->getGet('student_id') ?? ''),
            'fee_type_id' => (string) ($this->request->getGet('fee_type_id') ?? ''),
            'status' => (string) ($this->request->getGet('status') ?? ''),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'per_page' => (int) ($this->request->getGet('per_page') ?? 10),
        ];

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            [$whereConditions, $params] = $this->buildPaymentFilterConditions($academicYear, $filters, true);
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);

            $stmt = $pdo->prepare("\n                SELECT\n                    p.id,\n                    COALESCE(p.reference_number, CONCAT('PAY-', LPAD(p.id, 6, '0'))) as reference_number,\n                    CONCAT(s.first_name, ' ', s.last_name) as student_name,\n                    ft.name as fee_type_name,\n                    p.amount_paid,\n                    p.payment_date,\n                    p.payment_method,\n                    p.academic_year,\n                    p.notes\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                $whereClause\n                ORDER BY p.payment_date DESC, p.id DESC\n            ");
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/reports?academic_year=' . urlencode($academicYear))
                ->with('error', 'Erreur lors de l\'export CSV: ' . $e->getMessage());
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Reference', 'Eleve', 'Type de frais', 'Montant', 'Date paiement', 'Methode', 'Annee academique', 'Notes'], ';');

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['reference_number'] ?? '',
                $row['student_name'] ?? '',
                $row['fee_type_name'] ?? '',
                $row['amount_paid'] ?? '0.00',
                $row['payment_date'] ?? '',
                $row['payment_method'] ?? '',
                $row['academic_year'] ?? '',
                preg_replace('/\s+/', ' ', (string) ($row['notes'] ?? '')),
            ], ';');
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="economat-report-' . date('Ymd-His') . '.csv"')
            ->setBody("\xEF\xBB\xBF" . $csvContent);
    }

    /**
     * Éditer un paiement
     */
    public function editPayment($id)
    {
        $payment = $this->paymentModel->find($id);
        
        if (!$payment) {
            return redirect()->to('admin/economat/payments')->with('error', 'Paiement non trouvé');
        }

        $data = $this->prepareViewData([
            'title' => 'Modifier le Paiement',
            'payment' => $payment,
            'students' => $this->getEconomatStudents((string) ($payment['academic_year'] ?? $this->getCurrentAcademicYear()), (int) ($payment['student_id'] ?? 0)),
            'feeTypes' => $this->feeModel->orderBy('name', 'ASC')->findAll(),
            'selected_academic_year' => $payment['academic_year'] ?? $this->getCurrentAcademicYear(),
        ]);

        return view('admin/economat/edit_payment', $data);
    }

    /**
     * Mettre à jour un paiement
     */
    public function updatePayment($id)
    {
        $rules = [
            'student_id' => 'required|integer',
            'fee_type_id' => 'required|integer',
            'amount_paid' => 'required|numeric|greater_than[0]',
            'payment_date' => 'required|valid_date',
            'payment_method' => 'required|in_list[CASH,CHECK,BANK_TRANSFER,MOBILE_MONEY]',
            'reference_number' => 'permit_empty|max_length[50]',
            'notes' => 'permit_empty|max_length[500]',
            'academic_year' => 'required|regex_match[/^\d{4}-\d{4}$/]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());
        $paymentDate = (string) $this->request->getPost('payment_date');
        if (!$this->validateAcademicYearDate($paymentDate, $academicYear)) {
            return redirect()->back()->withInput()->with('error', 'La date de paiement doit appartenir à l\'année académique sélectionnée.');
        }

        $studentId = (int) $this->request->getPost('student_id');
        if (!$this->validateStudentAcademicYear($studentId, $academicYear)) {
            return redirect()->back()->withInput()->with('error', 'L\'élève sélectionné n\'est pas rattaché à l\'année académique choisie.');
        }

        $paymentData = [
            'student_id' => $this->request->getPost('student_id'),
            'fee_type_id' => $this->request->getPost('fee_type_id'),
            'amount_paid' => $this->request->getPost('amount_paid'),
            'payment_date' => $this->request->getPost('payment_date'),
            'payment_method' => $this->request->getPost('payment_method'),
            'reference_number' => $this->request->getPost('reference_number'),
            'notes' => $this->request->getPost('notes'),
            'academic_year' => $academicYear,
        ];

        if ($this->paymentModel->updatePayment($id, $paymentData)) {
            return redirect()->to($this->paymentsListUrl($academicYear))->with('success', 'Paiement mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour du paiement');
        }
    }

    /**
     * Supprimer un paiement
     */
    public function deletePayment($id)
    {
        if (! $this->request->is('post')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());

        if ($this->paymentModel->deletePayment($id)) {
            return redirect()->to($this->paymentsListUrl($academicYear))->with('success', 'Paiement supprimé avec succès');
        } else {
            return redirect()->to($this->paymentsListUrl($academicYear))->with('error', 'Erreur lors de la suppression du paiement');
        }
    }

    private function paymentsListUrl(?string $academicYear = null): string
    {
        $year = $academicYear ?: $this->getCurrentAcademicYear();
        return 'admin/economat/payments?academic_year=' . urlencode($year);
    }

    /**
     * Envoyer un rappel de paiement multi-canal
     */
    public function sendReminder($payment_id = null)
    {
        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            if ($payment_id) {
                // Charger le paiement cible pour preparation / envoi d'un rappel
                $stmt = $pdo->prepare("
                    SELECT 
                        p.id,
                        p.amount_paid,
                        p.payment_date,
                        p.academic_year,
                        p.reference_number,
                        CONCAT(s.first_name, ' ', s.last_name) as student_name,
                        s.parent_phone,
                        s.parent_email,
                        s.parent_name,
                        ft.name as fee_type_name,
                        ft.amount as fee_amount
                    FROM payments p
                    LEFT JOIN students s ON p.student_id = s.id
                    LEFT JOIN fee_types ft ON p.fee_type_id = ft.id
                    WHERE p.id = ?
                ");
                $stmt->execute([$payment_id]);
                $payment = $stmt->fetch(\PDO::FETCH_ASSOC);

                if (!$payment) {
                    return redirect()->to('/admin/economat/payments')->with('error', 'Paiement introuvable pour l\'envoi du rappel.');
                }

                $paymentAcademicYear = (string) ($payment['academic_year'] ?? $this->getCurrentAcademicYear());

                $isOverdue = strtotime((string) $payment['payment_date']) < strtotime(date('Y-m-d'));
                $defaultMessage = $this->buildReminderMessage($payment);

                if ($this->request->is('post')) {
                    if (!$isOverdue) {
                        return redirect()->to($this->paymentsListUrl($paymentAcademicYear))->with('error', 'Seuls les paiements en retard peuvent etre relances.');
                    }

                    $customMessage = trim((string) $this->request->getPost('message'));
                    $channels = [
                        'sms' => (bool) $this->request->getPost('notify_sms'),
                        'email' => (bool) $this->request->getPost('notify_email'),
                        'whatsapp' => (bool) $this->request->getPost('notify_whatsapp'),
                    ];

                    if (!$channels['sms'] && !$channels['email'] && !$channels['whatsapp']) {
                        return redirect()->back()->withInput()->with('error', 'Selectionnez au moins un canal de notification.');
                    }

                    $message = $customMessage !== '' ? $customMessage : $defaultMessage;
                    $sent = $this->sendMultiChannelReminder($payment, $message, $channels);

                    if ($sent) {
                        return redirect()->to($this->paymentsListUrl($paymentAcademicYear))->with('success', 'Rappel envoye avec succes a ' . ($payment['parent_name'] ?? 'le parent')); 
                    }

                    return redirect()->to('/admin/economat/reminders')->with('warning', 'Rappel enregistre avec des echecs partiels d\'envoi. Verifiez les configurations SMS/Email/WhatsApp.');
                }

                $data = $this->prepareViewData([
                    'title' => 'Preparer un rappel de paiement',
                    'payment' => $payment,
                    'is_overdue' => $isOverdue,
                    'default_message' => $defaultMessage,
                    'selected_academic_year' => $paymentAcademicYear,
                ]);

                return view('admin/economat/send_reminder', $data);
            } else {
                // Envoyer des rappels en masse pour tous les paiements en retard
                $stmt = $pdo->query("
                    SELECT 
                        p.id,
                        pr.payment_id,
                        p.amount_paid,
                        p.payment_date,
                        p.reference_number,
                        CONCAT(s.first_name, ' ', s.last_name) as student_name,
                        s.parent_phone,
                        s.parent_email,
                        s.parent_name,
                        ft.name as fee_type_name,
                        ft.amount as fee_amount
                    FROM payments p
                    LEFT JOIN students s ON p.student_id = s.id
                    LEFT JOIN fee_types ft ON p.fee_type_id = ft.id
                    WHERE p.payment_date < CURDATE()
                    GROUP BY s.parent_phone, s.parent_email
                ");
                
                $overduePayments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                $sentCount = 0;

                foreach ($overduePayments as $payment) {
                    if ($this->sendMultiChannelReminder($payment)) {
                        $sentCount++;
                    }
                }

                return redirect()->to('/admin/economat/payments')->with('success', "$sentCount rappels envoyés avec succès");
            }

        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/payments')->with('error', 'Erreur lors de l\'envoi des rappels: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer un rappel multi-canal (SMS, Email, WhatsApp)
     */
    private function sendMultiChannelReminder($payment, ?string $customMessage = null, ?array $channels = null)
    {
        $studentName = $payment['student_name'];
        $parentName = $payment['parent_name'];
        $feeType = $payment['fee_type_name'];
        $amount = number_format($payment['fee_amount'], 0, ',', ' ');
        $reference = $payment['reference_number'];
        $parentPhone = $payment['parent_phone'];
        $parentEmail = $payment['parent_email'];

        $message = trim((string) $customMessage) !== '' ? trim((string) $customMessage) : $this->buildReminderMessage($payment);
        $sendSms = $channels['sms'] ?? true;
        $sendEmail = $channels['email'] ?? true;
        $sendWhatsApp = $channels['whatsapp'] ?? true;

        $success = true;
        $smsSent = false;
        $emailSent = false;
        $whatsappSent = false;

        // 1. Envoi SMS
        if ($sendSms && $parentPhone) {
            $smsSent = $this->sendSMS($parentPhone, $message);
            if (!$smsSent) {
                $success = false;
            }
        } elseif ($sendSms) {
            $success = false;
        }

        // 2. Envoi Email
        if ($sendEmail && $parentEmail) {
            $emailSent = $this->sendEmail($parentEmail, $parentName, $message, $studentName, $feeType, $amount);
            if (!$emailSent) {
                $success = false;
            }
        } elseif ($sendEmail) {
            $success = false;
        }

        // 3. Envoi WhatsApp
        if ($sendWhatsApp && $parentPhone) {
            $whatsappSent = $this->sendWhatsApp($parentPhone, $message);
            if (!$whatsappSent) {
                $success = false;
            }
        } elseif ($sendWhatsApp) {
            $success = false;
        }

        // Enregistrer le rappel dans la base de données avec les statuts d'envoi
        $this->logReminder($payment['id'], $parentPhone, $parentEmail, $message, $smsSent, $emailSent, $whatsappSent);

        return $success;
    }

    private function buildReminderMessage(array $payment): string
    {
        $studentName = $payment['student_name'] ?? 'l\'eleve';
        $parentName = $payment['parent_name'] ?? 'Parent';
        $feeType = $payment['fee_type_name'] ?? 'frais scolaires';
        $reference = $payment['reference_number'] ?: ('PAY-' . str_pad((string) ($payment['id'] ?? 0), 6, '0', STR_PAD_LEFT));
        $amount = number_format((float) ($payment['fee_amount'] ?? 0), 0, ',', ' ');

        $message = "Bonjour $parentName,\n\n";
        $message .= "Nous vous rappelons que le paiement des frais de $feeType pour votre enfant $studentName ";
        $message .= "d'un montant de $amount FCFA (Ref: $reference) est en retard.\n\n";
        $message .= "Pour le bien-etre et la continuite de la scolarite de votre enfant, ";
        $message .= "nous vous prions de regulariser ce paiement dans les plus brefs delais.\n\n";
        $message .= "Merci de votre comprehension.\n";
        $message .= "KISSAI SCHOOL\n";
        $message .= "Tel: +237 XXX XXX XXX";

        return $message;
    }

    /**
     * Envoyer un SMS
     */
    private function sendSMS($phone, $message)
    {
        // Récupérer la configuration SMS depuis la base de données
        $smsConfig = $this->configService->getSMSConfigForSending();
        
        if (!$smsConfig) {
            error_log("Configuration SMS non trouvée en base de données");
            return false;
        }
        
        // Utiliser la configuration depuis la base de données
        $apiKey = $smsConfig['api_key'] ?? '';
        $apiUrl = $smsConfig['api_url'] ?? 'https://api.textlocal.in/send/';
        
        $data = [
            'apikey' => $apiKey,
            'numbers' => $phone,
            'message' => $message,
            'sender' => 'KISSAI'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Log de la réponse
        error_log("SMS Response: " . $response);
        
        return $httpCode == 200;
    }

    /**
     * Envoyer un Email
     */
    private function sendEmail($email, $parentName, $message, $studentName, $feeType, $amount)
    {
        // Configuration Email avec Gmail SMTP
        $subject = "Rappel de paiement - KISSAI SCHOOL";
        
        $htmlMessage = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Rappel de paiement</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #667eea; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { background: #333; color: white; padding: 15px; text-align: center; font-size: 12px; }
                .highlight { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 15px 0; }
                .amount { font-size: 18px; font-weight: bold; color: #dc3545; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎓 KISSAI SCHOOL</h1>
                    <p>Rappel de paiement</p>
                </div>
                
                <div class='content'>
                    <p>Bonjour <strong>$parentName</strong>,</p>
                    
                    <div class='highlight'>
                        <p>Nous vous rappelons que le paiement des <strong>$feeType</strong> pour votre enfant <strong>$studentName</strong> 
                        d'un montant de <span class='amount'>$amount FCFA</span> est en retard.</p>
                    </div>
                    
                    <p>Pour le bien-être et la continuité de la scolarité de votre enfant, 
                    nous vous prions de régulariser ce paiement dans les plus brefs délais.</p>
                    
                    <p><strong>Détails du paiement :</strong></p>
                    <ul>
                        <li>Élève : $studentName</li>
                        <li>Type de frais : $feeType</li>
                        <li>Montant : $amount FCFA</li>
                        <li>Statut : En retard</li>
                    </ul>
                    
                    <p>Merci de votre compréhension.</p>
                    
                    <p>Cordialement,<br>
                    <strong>L'équipe KISSAI SCHOOL</strong></p>
                </div>
                
                <div class='footer'>
                    <p>KISSAI SCHOOL - Excellence éducative</p>
                    <p>Tél: +237 XXX XXX XXX | Email: contact@kissai-school.cm</p>
                </div>
            </div>
        </body>
        </html>";

        // Récupérer la configuration email depuis la base de données
        $emailConfig = $this->configService->getEmailConfigForCodeIgniter();
        
        // Créer une instance de configuration email dynamique
        $config = new \Config\Email();
        $config->fromEmail = $emailConfig['fromEmail'];
        $config->fromName = $emailConfig['fromName'];
        $config->protocol = $emailConfig['protocol'];
        $config->SMTPHost = $emailConfig['SMTPHost'];
        $config->SMTPPort = $emailConfig['SMTPPort'];
        $config->SMTPUser = $emailConfig['SMTPUser'];
        $config->SMTPPass = $emailConfig['SMTPPass'];
        $config->SMTPCrypto = $emailConfig['SMTPCrypto'];
        $config->SMTPAuth = $emailConfig['SMTPAuth'];
        $config->mailType = $emailConfig['mailType'];
        $config->charset = $emailConfig['charset'];
        
        $emailService = \Config\Services::email($config);
        $emailService->setFrom($config->fromEmail, $config->fromName);
        $emailService->setTo($email);
        $emailService->setSubject($subject);
        $emailService->setMessage($htmlMessage);
        
        $result = $emailService->send();
        
        if (!$result) {
            error_log("Email Error: " . $emailService->printDebugger(['headers']));
        }
        
        return $result;
    }

    /**
     * Envoyer un message WhatsApp
     */
    private function sendWhatsApp($phone, $message)
    {
        // Récupérer la configuration WhatsApp depuis la base de données
        $whatsappConfig = $this->configService->getWhatsAppConfigForSending();
        
        if (!$whatsappConfig) {
            error_log("Configuration WhatsApp non trouvée en base de données");
            return false;
        }
        
        // Utiliser la configuration depuis la base de données
        $accountSid = $whatsappConfig['account_sid'] ?? '';
        $authToken = $whatsappConfig['auth_token'] ?? '';
        $fromNumber = $whatsappConfig['phone_number'] ?? '';
        
        $apiUrl = "https://api.twilio.com/2010-04-01/Accounts/$accountSid/Messages.json";
        
        $data = [
            'From' => $fromNumber,
            'To' => "whatsapp:$phone",
            'Body' => $message
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERPWD, "$accountSid:$authToken");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Log de la réponse
        error_log("WhatsApp Response: " . $response);
        
        return $httpCode == 201; // Twilio retourne 201 pour succès
    }

    /**
     * Enregistrer le rappel dans la base de données
     */
    private function logReminder($paymentId, $phone, $email, $message, $smsSent = false, $emailSent = false, $whatsappSent = false)
    {
        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            $stmt = $pdo->prepare("
                INSERT INTO payment_reminders (payment_id, sent_to_phone, sent_to_email, message, sms_sent, email_sent, whatsapp_sent, sent_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$paymentId, $phone, $email, $message, $smsSent ? 1 : 0, $emailSent ? 1 : 0, $whatsappSent ? 1 : 0]);

        } catch (\PDOException $e) {
            // Log l'erreur mais ne pas faire échouer l'envoi
            error_log("Erreur lors de l'enregistrement du rappel: " . $e->getMessage());
        }
    }

    /**
     * Afficher l'historique des rappels
     */
    public function reminders()
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];

        // Connexion à la base de données via le service
        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            // Récupérer l'historique des rappels
            $stmt = $pdo->prepare(" 
                SELECT 
                    pr.id,
                    pr.sent_to_phone,
                    pr.sent_to_email,
                    pr.message,
                    pr.sms_sent,
                    pr.email_sent,
                    pr.whatsapp_sent,
                    pr.sent_at,
                    pr.payment_id,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    ft.name as fee_type_name,
                    p.amount_paid,
                    p.reference_number,
                    p.academic_year
                FROM payment_reminders pr
                LEFT JOIN payments p ON pr.payment_id = p.id
                LEFT JOIN students s ON p.student_id = s.id
                LEFT JOIN fee_types ft ON p.fee_type_id = ft.id
                WHERE p.academic_year = ?
                ORDER BY pr.sent_at DESC
                LIMIT 100
            ");
            $stmt->execute([$academicYear]);

            $reminders = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // Statistiques des rappels
            $totalReminders = count($reminders);
            $todayReminders = (int) count(array_filter($reminders, static function (array $reminder): bool {
                $sentAt = (string) ($reminder['sent_at'] ?? '');
                return $sentAt !== '' && substr($sentAt, 0, 10) === date('Y-m-d');
            }));

            $channelStats = [
                'sms' => (int) count(array_filter($reminders, static fn(array $reminder): bool => !empty($reminder['sms_sent']))),
                'email' => (int) count(array_filter($reminders, static fn(array $reminder): bool => !empty($reminder['email_sent']))),
                'whatsapp' => (int) count(array_filter($reminders, static fn(array $reminder): bool => !empty($reminder['whatsapp_sent']))),
            ];

            $selectedAcademicYearDates = $this->academicYearConfig->getAcademicYearDates($academicYear);

            $data = $this->prepareViewData([
                'title' => 'Historique des Rappels',
                'reminders' => $reminders,
                'total_reminders' => $totalReminders,
                'today_reminders' => $todayReminders,
                'channel_stats' => $channelStats,
                'latest_reminder_at' => $reminders[0]['sent_at'] ?? null,
                'selected_academic_year' => $academicYear,
                'selected_academic_year_dates' => $selectedAcademicYearDates,
                'requested_academic_year' => $requestedAcademicYear,
                'economat_year_fallback' => $yearContext['is_fallback'],
                'economat_fallback_message' => $yearContext['message'],
            ]);

            return view('admin/economat/reminders', $data);

        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/payments')->with('error', 'Erreur lors de la récupération des rappels: ' . $e->getMessage());
        }
    }

    /**
     * Gestion des frais
     */
    public function fees()
    {
        $data = [
            'title' => 'Gestion des Frais',
            'fees' => $this->feeModel->findAll()
        ];

        return view('admin/economat/fees', $data);
    }

    /**
     * Rapports économat
     */
    public function reports()
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];
        $filters = [
            'academic_year' => $academicYear,
            'student_id' => (string) ($this->request->getGet('student_id') ?? ''),
            'fee_type_id' => (string) ($this->request->getGet('fee_type_id') ?? ''),
            'status' => (string) ($this->request->getGet('status') ?? ''),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'per_page' => (int) ($this->request->getGet('per_page') ?? 10),
        ];

        $reportSummary = [
            'total_revenue' => 0.0,
            'payment_count' => 0,
            'average_payment' => 0.0,
            'covered_students' => 0,
            'overdue_count' => 0,
            'overdue_amount' => 0.0,
        ];
        $paymentMethodStats = [];
        $feeTypeStats = [];
        $monthlyTrend = [];
        $outstandingPayments = [];

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            [$whereConditions, $params] = $this->buildPaymentFilterConditions($academicYear, $filters, true);
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);

            $summaryStmt = $pdo->prepare("\n                SELECT\n                    COALESCE(SUM(p.amount_paid), 0) as total_revenue,\n                    COUNT(*) as payment_count,\n                    COALESCE(AVG(p.amount_paid), 0) as average_payment,\n                    COUNT(DISTINCT p.student_id) as covered_students\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                $whereClause\n            ");
            $summaryStmt->execute($params);
            $reportSummary = array_merge($reportSummary, $summaryStmt->fetch(\PDO::FETCH_ASSOC) ?: []);

            $overdueConditions = $whereConditions;
            $overdueConditions[] = 'p.payment_date < CURDATE()';
            $overdueStmt = $pdo->prepare("\n                SELECT COUNT(*) as overdue_count, COALESCE(SUM(p.amount_paid), 0) as overdue_amount\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                WHERE " . implode(' AND ', $overdueConditions));
            $overdueStmt->execute($params);
            $reportSummary = array_merge($reportSummary, $overdueStmt->fetch(\PDO::FETCH_ASSOC) ?: []);

            $methodStmt = $pdo->prepare("\n                SELECT p.payment_method, COUNT(*) as payment_count, COALESCE(SUM(p.amount_paid), 0) as total_amount\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                $whereClause\n                GROUP BY p.payment_method\n                ORDER BY total_amount DESC\n            ");
            $methodStmt->execute($params);
            $paymentMethodStats = $methodStmt->fetchAll(\PDO::FETCH_ASSOC);

            $feeStmt = $pdo->prepare("\n                SELECT ft.name, COUNT(*) as payment_count, COALESCE(SUM(p.amount_paid), 0) as total_amount\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                $whereClause\n                GROUP BY ft.id, ft.name\n                ORDER BY total_amount DESC\n            ");
            $feeStmt->execute($params);
            $feeTypeStats = $feeStmt->fetchAll(\PDO::FETCH_ASSOC);

            $trendStmt = $pdo->prepare("\n                SELECT DATE_FORMAT(p.payment_date, '%m/%Y') as period_label, COUNT(*) as payment_count, COALESCE(SUM(p.amount_paid), 0) as total_amount\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                $whereClause\n                GROUP BY YEAR(p.payment_date), MONTH(p.payment_date)\n                ORDER BY YEAR(p.payment_date) ASC, MONTH(p.payment_date) ASC\n                LIMIT 12\n            ");
            $trendStmt->execute($params);
            $monthlyTrend = $trendStmt->fetchAll(\PDO::FETCH_ASSOC);

            $outstandingStmt = $pdo->prepare("\n                SELECT\n                    p.id,\n                    COALESCE(p.reference_number, CONCAT('PAY-', LPAD(p.id, 6, '0'))) as reference_number,\n                    CONCAT(s.first_name, ' ', s.last_name) as student_name,\n                    ft.name as fee_type_name,\n                    p.amount_paid,\n                    p.payment_date,\n                    p.payment_method\n                FROM payments p\n                LEFT JOIN students s ON s.id = p.student_id\n                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id\n                WHERE " . implode(' AND ', $overdueConditions) . "\n                ORDER BY p.payment_date ASC, p.id ASC\n                LIMIT 10\n            ");
            $outstandingStmt->execute($params);
            $outstandingPayments = $outstandingStmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->session->setFlashdata('error', 'Erreur lors de la génération des rapports économat: ' . $e->getMessage());
        }

        $selectedAcademicYearDates = $this->academicYearConfig->getAcademicYearDates($academicYear);

        $data = $this->prepareViewData([
            'title' => 'Rapports Économat',
            'selected_academic_year' => $academicYear,
            'selected_academic_year_dates' => $selectedAcademicYearDates,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
            'filters' => $filters,
            'reportSummary' => $reportSummary,
            'paymentMethodStats' => $paymentMethodStats,
            'feeTypeStats' => $feeTypeStats,
            'monthlyTrend' => $monthlyTrend,
            'outstandingPayments' => $outstandingPayments,
            'students' => $this->getEconomatStudents($academicYear),
            'feeTypes' => $this->feeModel->orderBy('name', 'ASC')->findAll(),
        ]);

        return view('admin/economat/reports', $data);
    }

    /**
     * Obtenir les statistiques économat
     */
    private function getEconomatStats()
    {
        return [
            'totalRevenue' => $this->paymentModel->getTotalRevenue(),
            'monthlyRevenue' => $this->paymentModel->getMonthlyRevenue(),
            'pendingPayments' => $this->paymentModel->getPendingPaymentsCount(),
            'overduePayments' => $this->paymentModel->getOverduePaymentsCount(),
            'paymentMethods' => $this->paymentModel->getPaymentMethodDistribution()
        ];
    }

    /**
     * Obtenir les statistiques de revenus
     */
    private function getRevenueStats($period)
    {
        return $this->paymentModel->getRevenueStats($period);
    }

    /**
     * Obtenir les statistiques par méthode de paiement
     */
    private function getPaymentMethodStats($period)
    {
        return $this->paymentModel->getPaymentMethodStats($period);
    }

    /**
     * Obtenir les statistiques par type de frais
     */
    private function getFeeTypeStats($period)
    {
        return $this->paymentModel->getFeeTypeStats($period);
    }

    /**
     * Obtenir les paiements en attente
     */
    private function getOutstandingPayments()
    {
        return $this->paymentModel->getOutstandingPayments();
    }

    /**
     * Gestion des notifications
     */
    public function notifications()
    {
        $data = [
            'title' => 'Gestion des Notifications',
            'notifications' => [
                [
                    'id' => 1,
                    'type' => 'payment_reminder',
                    'recipients' => 'all',
                    'message' => 'Rappel de paiement des frais de scolarité',
                    'status' => 'sent',
                    'created_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 2,
                    'type' => 'payment_confirmation',
                    'recipients' => 'specific',
                    'message' => 'Confirmation de paiement reçue',
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ]
        ];

        return view('admin/economat/notifications', $data);
    }

    /**
     * Envoyer une notification
     */
    public function sendNotification()
    {
        if ($this->request->getMethod() === 'post') {
            $type = $this->request->getPost('type');
            $recipients = $this->request->getPost('recipients');
            $message = $this->request->getPost('message');

            // Logique d'envoi de notification
            $success = true; // Simulation

            if ($success) {
                return redirect()->to('/admin/economat/notifications')->with('success', 'Notification envoyée avec succès');
            } else {
                return redirect()->to('/admin/economat/notifications')->with('error', 'Erreur lors de l\'envoi de la notification');
            }
        }

        return view('admin/economat/send_notification', [
            'title' => 'Envoyer une Notification',
            'defaults' => [
                'type' => (string) ($this->request->getGet('type') ?? ''),
                'recipients' => (string) ($this->request->getGet('recipients') ?? ''),
                'subject' => (string) ($this->request->getGet('subject') ?? ''),
                'message' => (string) ($this->request->getGet('message') ?? ''),
            ],
        ]);
    }

    /**
     * Historique des notifications
     */
    public function notificationHistory()
    {
        $filters = [
            'type' => (string) ($this->request->getGet('type') ?? ''),
            'status' => (string) ($this->request->getGet('status') ?? ''),
            'start_date' => (string) ($this->request->getGet('start_date') ?? ''),
            'end_date' => (string) ($this->request->getGet('end_date') ?? ''),
        ];

        $notifications = [
            [
                'id' => 1,
                'type' => 'payment_reminder',
                'recipients' => 'all',
                'message' => 'Rappel de paiement des frais de scolarité',
                'status' => 'sent',
                'sent_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'recipients_count' => 150,
            ],
            [
                'id' => 2,
                'type' => 'payment_confirmation',
                'recipients' => 'specific',
                'message' => 'Confirmation de paiement reçue',
                'status' => 'sent',
                'sent_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'recipients_count' => 25,
            ],
        ];

        $notifications = array_values(array_filter($notifications, function (array $notification) use ($filters): bool {
            if ($filters['type'] !== '' && $notification['type'] !== $filters['type']) {
                return false;
            }

            if ($filters['status'] !== '' && $notification['status'] !== $filters['status']) {
                return false;
            }

            if ($filters['start_date'] !== '' && substr($notification['sent_at'], 0, 10) < $filters['start_date']) {
                return false;
            }

            if ($filters['end_date'] !== '' && substr($notification['sent_at'], 0, 10) > $filters['end_date']) {
                return false;
            }

            return true;
        }));

        $data = [
            'title' => 'Historique des Notifications',
            'notifications' => $notifications,
            'filters' => $filters,
        ];

        return view('admin/economat/notification_history', $data);
    }

    /**
     * Créer un rappel
     */
    public function createReminder()
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());
        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = $yearContext['effective_year'];

        $data = [
            'title' => 'Créer un Rappel',
            'paymentOptions' => $this->getReminderPaymentOptions($academicYear),
            'selected_academic_year' => $academicYear,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
        ];

        $data = $this->prepareViewData($data);

        return view('admin/economat/create_reminder', $data);
    }

    /**
     * Stocker un rappel
     */
    public function storeReminder()
    {
        $paymentId = (int) $this->request->getPost('payment_id');
        $message = trim((string) $this->request->getPost('message'));
        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());

        if ($paymentId <= 0 || $message === '') {
            return redirect()->to('/admin/economat/reminders/create?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Le paiement et le message sont obligatoires.');
        }

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            $payment = $this->getReminderPaymentDetails($paymentId, $pdo);

            if (!$payment) {
                return redirect()->to('/admin/economat/reminders/create?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Paiement introuvable pour ce rappel.');
            }

            $stmt = $pdo->prepare("
                INSERT INTO payment_reminders (payment_id, sent_to_phone, sent_to_email, message, sms_sent, email_sent, whatsapp_sent, sent_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $success = $stmt->execute([
                $paymentId,
                $payment['parent_phone'] ?? null,
                $payment['parent_email'] ?? null,
                $message,
                $this->request->getPost('notify_sms') ? 1 : 0,
                $this->request->getPost('notify_email') ? 1 : 0,
                $this->request->getPost('notify_whatsapp') ? 1 : 0,
            ]);

            if ($success) {
                return redirect()->to('/admin/economat/reminders?academic_year=' . urlencode($academicYear))->with('success', 'Rappel créé avec succès');
            }
        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/reminders/create?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Erreur lors de la création du rappel: ' . $e->getMessage());
        }

        return redirect()->to('/admin/economat/reminders/create?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Erreur lors de la création du rappel');
    }

    /**
     * Éditer un rappel
     */
    public function editReminder($id)
    {
        $requestedAcademicYear = (string) ($this->request->getGet('academic_year') ?? $this->getCurrentAcademicYear());

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            $stmt = $pdo->prepare("
                SELECT 
                    pr.*,
                    p.student_id,
                    p.fee_type_id,
                    p.academic_year,
                    p.reference_number,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    ft.name as fee_type_name
                FROM payment_reminders pr
                LEFT JOIN payments p ON p.id = pr.payment_id
                LEFT JOIN students s ON s.id = p.student_id
                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id
                WHERE pr.id = ?
                LIMIT 1
            ");
            $stmt->execute([$id]);
            $reminder = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$reminder) {
                return redirect()->to('/admin/economat/reminders')->with('error', 'Rappel introuvable');
            }
        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/reminders')->with('error', 'Erreur lors du chargement du rappel: ' . $e->getMessage());
        }

        $yearContext = $this->resolveEconomatAcademicYear($requestedAcademicYear);
        $academicYear = (string) ($reminder['academic_year'] ?? $yearContext['effective_year']);

        $data = [
            'title' => 'Éditer un Rappel',
            'reminder' => $reminder,
            'paymentOptions' => $this->getReminderPaymentOptions($academicYear, (int) ($reminder['payment_id'] ?? 0)),
            'selected_academic_year' => $academicYear,
            'requested_academic_year' => $requestedAcademicYear,
            'economat_year_fallback' => $yearContext['is_fallback'],
            'economat_fallback_message' => $yearContext['message'],
        ];

        $data = $this->prepareViewData($data);

        return view('admin/economat/edit_reminder', $data);
    }

    /**
     * Mettre à jour un rappel
     */
    public function updateReminder($id)
    {
        $paymentId = (int) $this->request->getPost('payment_id');
        $message = trim((string) $this->request->getPost('message'));
        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());

        if ($paymentId <= 0 || $message === '') {
            return redirect()->to('/admin/economat/reminders/' . $id . '/edit?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Le paiement et le message sont obligatoires.');
        }

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            $payment = $this->getReminderPaymentDetails($paymentId, $pdo);

            if (!$payment) {
                return redirect()->to('/admin/economat/reminders/' . $id . '/edit?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Paiement introuvable pour ce rappel.');
            }

            $stmt = $pdo->prepare("
                UPDATE payment_reminders
                SET payment_id = ?, sent_to_phone = ?, sent_to_email = ?, message = ?, sms_sent = ?, email_sent = ?, whatsapp_sent = ?, sent_at = NOW()
                WHERE id = ?
            ");

            $success = $stmt->execute([
                $paymentId,
                $payment['parent_phone'] ?? null,
                $payment['parent_email'] ?? null,
                $message,
                $this->request->getPost('notify_sms') ? 1 : 0,
                $this->request->getPost('notify_email') ? 1 : 0,
                $this->request->getPost('notify_whatsapp') ? 1 : 0,
                $id,
            ]);

            if ($success) {
                return redirect()->to('/admin/economat/reminders?academic_year=' . urlencode($academicYear))->with('success', 'Rappel mis à jour avec succès');
            }
        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/reminders/' . $id . '/edit?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Erreur lors de la mise à jour du rappel: ' . $e->getMessage());
        }

        return redirect()->to('/admin/economat/reminders/' . $id . '/edit?academic_year=' . urlencode($academicYear))->withInput()->with('error', 'Erreur lors de la mise à jour du rappel');
    }

    /**
     * Supprimer un rappel
     */
    public function deleteReminder($id)
    {
        if (! $this->request->is('post')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $academicYear = (string) ($this->request->getPost('academic_year') ?: $this->getCurrentAcademicYear());

        try {
            $pdo = DatabaseService::getInstance()->getConnection();
            $stmt = $pdo->prepare('DELETE FROM payment_reminders WHERE id = ?');
            $stmt->execute([$id]);

            return redirect()->to('/admin/economat/reminders?academic_year=' . urlencode($academicYear))->with('success', 'Rappel supprimé avec succès');
        } catch (\PDOException $e) {
            return redirect()->to('/admin/economat/reminders?academic_year=' . urlencode($academicYear))->with('error', 'Erreur lors de la suppression du rappel: ' . $e->getMessage());
        }
    }

    private function getReminderPaymentOptions(?string $academicYear = null, ?int $includePaymentId = null): array
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();

        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            $params = [$academicYear];
            $whereClause = 'WHERE p.academic_year = ?';
            if (($includePaymentId ?? 0) > 0) {
                $whereClause = 'WHERE (p.academic_year = ? OR p.id = ?)';
                $params[] = (int) $includePaymentId;
            }

            $stmt = $pdo->prepare(" 
                SELECT 
                    p.id,
                    p.reference_number,
                    p.amount_paid,
                    p.payment_date,
                    p.academic_year,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    ft.name as fee_type_name
                FROM payments p
                LEFT JOIN students s ON s.id = p.student_id
                LEFT JOIN fee_types ft ON ft.id = p.fee_type_id
                $whereClause
                ORDER BY p.payment_date DESC, p.id DESC
                LIMIT 200
            ");
            $stmt->execute($params);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    private function getReminderPaymentDetails(int $paymentId, ?\PDO $pdo = null): ?array
    {
        $pdo = $pdo ?? DatabaseService::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT p.id, s.parent_phone, s.parent_email
            FROM payments p
            LEFT JOIN students s ON s.id = p.student_id
            WHERE p.id = ?
            LIMIT 1
        ");
        $stmt->execute([$paymentId]);

        $payment = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $payment ?: null;
    }

    /**
     * Exporter en PDF
     */
    public function exportToPDF()
    {
        // Récupérer les données pour le PDF
        $data = [
            'title' => 'Rapport Économat - PDF',
            'period' => $this->request->getGet('period') ?? 'current_month',
            'revenueStats' => [
                'total' => 38898767,
                'monthly' => 11098767,
                'growth' => 12.5
            ],
            'paymentMethods' => [
                'CASH' => 45,
                'CARD' => 25,
                'TRANSFER' => 20,
                'CHECK' => 10
            ],
            'feeTypeStats' => [
                'scolarite' => 55.5,
                'inscription' => 18.5,
                'cantine' => 15.4,
                'autres' => 10.6
            ],
            'outstandingPayments' => [
                'count' => 120,
                'amount' => 1920000
            ]
        ];

        // Retourner une réponse simple pour éviter les timeouts
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Export PDF en cours de développement',
            'data' => $data
        ]);
    }

    private function buildPaymentFilterConditions(string $academicYear, array $filters, bool $includeStatus = true): array
    {
        $whereConditions = ['p.academic_year = ?'];
        $params = [$academicYear];

        if ($filters['student_id'] !== '') {
            $whereConditions[] = 'p.student_id = ?';
            $params[] = $filters['student_id'];
        }

        if ($filters['fee_type_id'] !== '') {
            $whereConditions[] = 'p.fee_type_id = ?';
            $params[] = $filters['fee_type_id'];
        }

        if ($filters['search'] !== '') {
            $whereConditions[] = '(p.reference_number LIKE ? OR CONCAT(s.first_name, " ", s.last_name) LIKE ? OR ft.name LIKE ?)';
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($includeStatus && $filters['status'] !== '') {
            switch ($filters['status']) {
                case 'paid':
                    $whereConditions[] = 'p.payment_date <= CURDATE()';
                    break;
                case 'pending':
                    $whereConditions[] = 'p.payment_date > CURDATE()';
                    break;
                case 'overdue':
                    $whereConditions[] = 'p.payment_date < CURDATE()';
                    break;
            }
        }

        return [$whereConditions, $params];
    }

    private function getEconomatStudents(?string $academicYear = null, ?int $includeStudentId = null): array
    {
        $academicYear = $academicYear ?: $this->getCurrentAcademicYear();

        $students = $this->studentModel
            ->where('status', 'ACTIVE')
            ->where('academic_year', $academicYear)
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC')
            ->findAll();

        if (($includeStudentId ?? 0) > 0) {
            $exists = false;
            foreach ($students as $student) {
                if ((int) ($student['id'] ?? 0) === (int) $includeStudentId) {
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                $linkedStudent = $this->studentModel->find((int) $includeStudentId);
                if (!empty($linkedStudent)) {
                    $students[] = $linkedStudent;

                    usort($students, static function (array $a, array $b): int {
                        $lastNameCompare = strcmp((string) ($a['last_name'] ?? ''), (string) ($b['last_name'] ?? ''));
                        if ($lastNameCompare !== 0) {
                            return $lastNameCompare;
                        }

                        return strcmp((string) ($a['first_name'] ?? ''), (string) ($b['first_name'] ?? ''));
                    });
                }
            }
        }

        return $students;
    }

    private function validateStudentAcademicYear(int $studentId, string $academicYear): bool
    {
        if ($studentId <= 0 || $academicYear === '') {
            return false;
        }

        $student = $this->studentModel->find($studentId);
        if (!$student) {
            return false;
        }

        return (string) ($student['academic_year'] ?? '') === $academicYear;
    }

    private function resolveEconomatAcademicYear(string $requestedAcademicYear): array
    {
        $availableYears = $this->academicYearConfig->getAvailableAcademicYears();
        $year = in_array($requestedAcademicYear, $availableYears, true) ? $requestedAcademicYear : $this->getCurrentAcademicYear();

        if ($this->hasEconomatDataForYear($year)) {
            return [
                'effective_year' => $year,
                'is_fallback' => false,
                'message' => '',
            ];
        }

        $fallbackYear = $this->getLatestEconomatDataYear();
        if ($fallbackYear !== '') {
            return [
                'effective_year' => $fallbackYear,
                'is_fallback' => true,
                'message' => 'Aucune donnée économat exploitable pour ' . $year . '. Affichage basculé sur ' . $fallbackYear . ' pour garantir la continuité opérationnelle.',
            ];
        }

        return [
            'effective_year' => $year,
            'is_fallback' => false,
            'message' => '',
        ];
    }

    private function hasEconomatDataForYear(string $academicYear): bool
    {
        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            $paymentsStmt = $pdo->prepare('SELECT COUNT(*) FROM payments WHERE academic_year = ?');
            $paymentsStmt->execute([$academicYear]);
            $paymentsCount = (int) $paymentsStmt->fetchColumn();

            $studentsStmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE status = 'ACTIVE' AND academic_year = ?");
            $studentsStmt->execute([$academicYear]);
            $studentsCount = (int) $studentsStmt->fetchColumn();

            return $paymentsCount > 0 || $studentsCount > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function getLatestEconomatDataYear(): string
    {
        try {
            $pdo = DatabaseService::getInstance()->getConnection();

            $stmt = $pdo->query("\n                SELECT academic_year\n                FROM (\n                    SELECT academic_year FROM payments WHERE academic_year IS NOT NULL AND academic_year <> ''\n                    UNION ALL\n                    SELECT academic_year FROM students WHERE academic_year IS NOT NULL AND academic_year <> '' AND status = 'ACTIVE'\n                ) years\n                GROUP BY academic_year\n                ORDER BY academic_year DESC\n                LIMIT 1\n            ");

            return (string) ($stmt->fetchColumn() ?: '');
        } catch (\Throwable $e) {
            return '';
        }
    }
}


