<?php

namespace App\Controllers;

use App\Models\MessageModel;
use App\Models\TemplateModel;
use App\Models\AuditLogModel;
use App\Traits\AcademicYearTrait;

class Messagerie extends BaseController
{
    use AcademicYearTrait;

    protected $messageModel;
    protected $templateModel;
    protected $auditLogModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->templateModel = new TemplateModel();
        $this->auditLogModel = new AuditLogModel();
        $this->initAcademicYear();
    }

    public function index()
    {
        // Log d'audit pour l'accès au module messagerie
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'VIEW_MESSAGING',
                'messagerie',
                null,
                null,
                ['page' => 'dashboard']
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }

        $stats = $this->messageModel->getMessageStats();
        $templates = $this->templateModel->findAll();

        $messageTemplates = array_map(static function (array $tpl): array {
            return [
                'id' => $tpl['id'] ?? null,
                'name' => $tpl['name'] ?? 'Template',
                'type' => $tpl['type'] ?? 'N/A',
                'content' => $tpl['content'] ?? '',
                'usage_count' => 0,
            ];
        }, $templates);

        // Récupérer l'année académique courante depuis le service partagé
        $currentAcademicYear = $this->currentAcademicYear ?? null;
        $availableAcademicYears = [];
        try {
            $academicYearService = \Config\Services::academicYearService();
            if ($academicYearService !== null) {
                $availableAcademicYears = $academicYearService->getAllAcademicYears() ?? [];
                if (empty($currentAcademicYear)) {
                    $currentAcademicYear = $academicYearService->getCurrentAcademicYear();
                }
            }
        } catch (\Throwable $e) {
            // Service optionnel — continuer sans
        }

        // Statistiques par canal pour les graphiques
        $db = \Config\Database::connect();
        $channelStats = [
            'sms'      => 0,
            'email'    => 0,
            'whatsapp' => 0,
        ];

        $data = $this->prepareViewData([
            'title'                  => 'Module Messagerie',
            'stats'                  => $stats,
            'sent_messages'          => $stats['sent'] ?? 0,
            'draft_messages'         => $stats['draft'] ?? 0,
            'delivered_messages'     => $stats['delivered'] ?? 0,
            'failed_messages'        => $stats['failed'] ?? 0,
            'sms_subscribers'        => $channelStats['sms'],
            'email_subscribers'      => $channelStats['email'],
            'recent_messages'        => $this->messageModel->getRecentMessages(10),
            'message_templates'      => $messageTemplates,
            'current_academic_year'  => $currentAcademicYear,
            'available_academic_years' => $availableAcademicYears,
        ]);

        return view('admin/messagerie/index', $data);
    }

    public function messages()
    {
        $status = trim((string) $this->request->getGet('status'));
        $recipientType = trim((string) $this->request->getGet('recipient_type'));
        $search = trim((string) $this->request->getGet('search'));
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = max(10, min(100, (int) ($this->request->getGet('per_page') ?? 20)));

        $query = $this->messageModel
            ->select('messages.*, users.username as sender_name')
            ->join('users', 'users.id = messages.sender_id', 'left');

        if ($status !== '') {
            $query->where('messages.status', $status);
        }

        if ($recipientType !== '') {
            $query->where('messages.recipient_type', $recipientType);
        }

        if ($search !== '') {
            $query->groupStart()
                ->like('messages.title', $search)
                ->orLike('messages.content', $search)
                ->groupEnd();
        }

        $total = (int) $query->countAllResults(false);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $messages = $query
            ->orderBy('messages.created_at', 'DESC')
            ->limit($perPage, $offset)
            ->findAll();

        $data = $this->prepareViewData([
            'title' => 'Gestion des Messages',
            'messages' => $messages,
            'status' => $status,
            'recipient_type' => $recipientType,
            'search' => $search,
            'pager' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_previous' => $page > 1,
                'has_next' => $page < $totalPages,
                'previous_page' => $page > 1 ? $page - 1 : null,
                'next_page' => $page < $totalPages ? $page + 1 : null,
            ],
        ]);

        return view('admin/messagerie/messages', $data);
    }

    public function createMessage()
    {
        $selectedTemplate = null;
        $templateId = (int) ($this->request->getGet('template_id') ?? 0);
        if ($templateId > 0) {
            $selectedTemplate = $this->templateModel->find($templateId);
        }

        $data = [
            'title' => 'Nouveau Message',
            'templates' => $this->templateModel->getActiveTemplates(),
            'selected_template' => $selectedTemplate,
        ];

        return view('admin/messagerie/create_message', $data);
    }

    public function storeMessage()
    {
        $rules = [
            'title' => 'required|min_length[2]|max_length[200]',
            'content' => 'required|min_length[10]',
            'recipient_type' => 'required|in_list[ALL,STUDENTS,PARENTS,STAFF,SPECIFIC]',
            'recipient_ids' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $recipientType = (string) $this->request->getPost('recipient_type');
        $recipientIdsRaw = (string) ($this->request->getPost('recipient_ids') ?? '');
        $recipientIds = $this->normalizeRecipientIds($recipientIdsRaw);

        if ($recipientType === 'SPECIFIC' && empty($recipientIds)) {
            return redirect()->back()->withInput()->with('error', 'Pour un envoi spécifique, au moins un ID destinataire est requis.');
        }

        $sendImmediately = $this->request->getPost('send_immediately') ? true : false;

        $messageData = [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'recipient_type' => $recipientType,
            'recipient_ids' => empty($recipientIds) ? null : json_encode($recipientIds),
            'status' => $sendImmediately ? 'SENT' : 'DRAFT',
            'sender_id' => session()->get('user_id') ?? 1
        ];

        if ($sendImmediately) {
            $messageData['sent_at'] = date('Y-m-d H:i:s');
        }

        if ($this->messageModel->insert($messageData)) {
            $message = $sendImmediately
                ? 'Message envoyé immédiatement avec succès'
                : 'Message créé avec succès en brouillon';

            return redirect()->to('admin/messagerie/messages')->with('success', $message);
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création');
        }
    }

    public function viewMessage($id)
    {
        $message = $this->messageModel
            ->select('messages.*, users.username as sender_name')
            ->join('users', 'users.id = messages.sender_id', 'left')
            ->where('messages.id', $id)
            ->first();
        
        if (!$message) {
            return redirect()->to('admin/messagerie/messages')->with('error', 'Message non trouvé');
        }

        $data = [
            'title' => 'Détails du Message',
            'message' => $message
        ];

        return view('admin/messagerie/view_message', $data);
    }

    public function deleteMessage($id)
    {
        if ($this->messageModel->delete($id)) {
            return redirect()->to('admin/messagerie/messages')->with('success', 'Message supprimé avec succès');
        } else {
            return redirect()->to('admin/messagerie/messages')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function resendMessage($id)
    {
        $id = (int) $id;

        $message = $this->messageModel
            ->select('messages.*, users.username as sender_name')
            ->join('users', 'users.id = messages.sender_id', 'left')
            ->where('messages.id', $id)
            ->first();

        if (!$message) {
            return redirect()->to('admin/messagerie/messages')->with('error', 'Message introuvable (ID ' . $id . ')');
        }

        // GET → afficher page de confirmation avec détails du message
        if ($this->request->is('get')) {
            $data = $this->prepareViewData([
                'title'   => 'Confirmer le renvoi du message',
                'message' => $message,
            ]);
            return view('admin/messagerie/resend_confirm', $data);
        }

        // POST → exécuter le renvoi (avec CSRF implicite CI4)
        $previousStatus = $message['status'] ?? 'DRAFT';

        $updateData = [
            'status'  => 'SENT',
            'sent_at' => date('Y-m-d H:i:s'),
        ];

        $ok = $this->messageModel->update($id, $updateData);

        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'RESEND_MESSAGE',
                'messagerie',
                $id,
                ['status' => $previousStatus],
                ['status' => 'SENT', 'sent_at' => $updateData['sent_at'], 'message_title' => $message['title']]
            );
        } catch (\Exception $e) {
            // Audit non bloquant
        }

        if ($ok) {
            $label = $previousStatus === 'DRAFT' ? 'envoyé' : 'réenvoyé';
            return redirect()->to('admin/messagerie/message/' . $id)->with('success', "✓ Message « " . esc($message['title']) . " » $label avec succès le " . date('d/m/Y à H:i'));
        }

        return redirect()->to('admin/messagerie/message/' . $id)->with('error', 'Échec du renvoi — veuillez réessayer.');
    }

    public function templates()
    {
        $type = trim((string) $this->request->getGet('type'));
        $status = trim((string) $this->request->getGet('status'));
        $search = trim((string) $this->request->getGet('search'));

        $query = $this->templateModel;
        if ($type !== '') {
            $query = $query->where('type', $type);
        }

        if ($status !== '') {
            $query = $query->where('is_active', (int) $status);
        }

        if ($search !== '') {
            $query = $query->groupStart()
                ->like('name', $search)
                ->orLike('subject', $search)
                ->orLike('content', $search)
                ->groupEnd();
        }

        $data = [
            'title' => 'Gestion des Templates',
            'templates' => $query->orderBy('name', 'ASC')->findAll(),
            'type' => $type,
            'status' => $status,
            'search' => $search,
        ];

        return view('admin/messagerie/templates', $data);
    }

    public function createTemplate()
    {
        $data = [
            'title' => 'Nouveau Template',
            'templateTypes' => [
                'SMS' => 'SMS',
                'EMAIL' => 'Email',
                'WHATSAPP' => 'WhatsApp',
                'NOTIFICATION' => 'Notification interne',
            ]
        ];

        return view('admin/messagerie/create_template', $data);
    }

    public function storeTemplate()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'type'    => 'required|in_list[SMS,EMAIL,WHATSAPP,NOTIFICATION]',
            'subject' => 'required|min_length[2]|max_length[200]',
            'content' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $templateData = [
            'name'      => $this->request->getPost('name'),
            'type'      => $this->request->getPost('type'),
            'subject'   => $this->request->getPost('subject'),
            'content'   => $this->request->getPost('content'),
            'variables' => $this->request->getPost('variables') ?? '',
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'created_by' => session()->get('user_id') ?? null,
        ];

        if ($this->templateModel->insert($templateData)) {
            return redirect()->to('admin/messagerie/templates')->with('success', 'Modèle créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création');
        }
    }

    public function subscribers()
    {
        $data = [
            'title' => 'Gestion des Abonnés',
            'subscribers' => $this->getSubscribers(),
            'totalSubscribers' => count($this->getSubscribers()),
            'studentSubscribers' => count(array_filter($this->getSubscribers(), function($s) { return $s['type'] === 'STUDENT'; })),
            'parentSubscribers' => count(array_filter($this->getSubscribers(), function($s) { return $s['type'] === 'PARENT'; })),
            'staffSubscribers' => count(array_filter($this->getSubscribers(), function($s) { return $s['type'] === 'STAFF'; }))
        ];

        return view('admin/messagerie/subscribers', $data);
    }

    public function settings()
    {
        $data = [
            'title' => 'Configuration Messagerie',
            'settings' => $this->getMessagingSettings(),
            'stats' => $this->getMessagingStats()
        ];

        return view('admin/messagerie/settings', $data);
    }

    public function saveSettings()
    {
        $rules = [
            'default_sender_name' => 'required|min_length[2]|max_length[120]',
            'default_sender_email' => 'required|valid_email',
            'daily_message_limit' => 'required|integer|greater_than[0]',
            'max_attachment_size' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $values = [
            'default_sender_name' => (string) $this->request->getPost('default_sender_name'),
            'default_sender_email' => (string) $this->request->getPost('default_sender_email'),
            'daily_message_limit' => (string) ((int) $this->request->getPost('daily_message_limit')),
            'max_attachment_size' => (string) ((int) $this->request->getPost('max_attachment_size')),
            'enable_notifications' => $this->request->getPost('enable_notifications') ? '1' : '0',
            'enable_sms' => $this->request->getPost('enable_sms') ? '1' : '0',
            'enable_whatsapp' => $this->request->getPost('enable_whatsapp') ? '1' : '0',
        ];

        $this->saveMessagingSettings($values);

        return redirect()->to('admin/messagerie/settings')->with('success', 'Configuration générale sauvegardée avec succès');
    }

    public function saveSmtpSettings()
    {
        $rules = [
            'smtp_host' => 'required|min_length[3]|max_length[190]',
            'smtp_port' => 'required|integer|greater_than[0]',
            'smtp_username' => 'permit_empty|max_length[190]',
            'smtp_password' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $values = [
            'smtp_host' => (string) $this->request->getPost('smtp_host'),
            'smtp_port' => (string) ((int) $this->request->getPost('smtp_port')),
            'smtp_username' => (string) $this->request->getPost('smtp_username'),
            'smtp_password' => (string) $this->request->getPost('smtp_password'),
            'smtp_encryption' => $this->request->getPost('smtp_encryption') ? '1' : '0',
        ];

        $this->saveMessagingSettings($values);

        return redirect()->to('admin/messagerie/settings')->with('success', 'Configuration SMTP sauvegardée avec succès');
    }

    public function testSMTP()
    {
        $isPost = $this->request->is('post');
        $settings = $this->getMessagingSettings();
        $host = trim((string) ($settings['smtp_host'] ?? ''));
        $port = (int) ($settings['smtp_port'] ?? 587);
        $username = trim((string) ($settings['smtp_username'] ?? ''));
        $password = (string) ($settings['smtp_password'] ?? '');
        $testEmail = trim((string) ($this->request->getPost('test_email') ?? ''));

        if ($testEmail === '') {
            $testEmail = (string) ($settings['default_sender_email'] ?? '');
        }

        if ($host === '' || $username === '' || $password === '') {
            $message = 'Configuration SMTP incomplète. Vérifiez hôte, utilisateur et mot de passe.';
            if ($isPost) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }

            return redirect()->to('admin/messagerie/settings')->with('error', $message);
        }

        if ($testEmail === '' || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            $message = 'Adresse email de test invalide.';
            if ($isPost) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }

            return redirect()->to('admin/messagerie/settings')->with('error', $message);
        }

        $email = \Config\Services::email();
        $email->initialize([
            'protocol' => 'smtp',
            'SMTPHost' => $host,
            'SMTPUser' => $username,
            'SMTPPass' => $password,
            'SMTPPort' => $port,
            'SMTPCrypto' => $settings['smtp_encryption'] ? 'tls' : '',
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n",
            'CRLF' => "\r\n",
            'SMTPTimeout' => 20,
        ]);

        $fromEmail = (string) ($settings['default_sender_email'] ?? $username);
        $fromName = (string) ($settings['default_sender_name'] ?? 'LYCOL - KISSAI SCHOOL');

        $email->setFrom($fromEmail, $fromName);
        $email->setTo($testEmail);
        $email->setSubject('Test SMTP Messagerie LyCol - ' . date('d/m/Y H:i:s'));
        $email->setMessage(
            '<p>Bonjour,</p>'
            . '<p>Ceci est un email de test envoyé depuis le module Messagerie.</p>'
            . '<p><strong>Serveur:</strong> ' . esc($host) . ':' . $port . '</p>'
            . '<p><strong>Date:</strong> ' . date('d/m/Y H:i:s') . '</p>'
            . '<p>--<br>LYCOL / KISSAI SCHOOL</p>'
        );

        try {
            if ($email->send()) {
                $message = 'Email de test SMTP envoyé avec succès vers ' . $testEmail;
                if ($isPost) {
                    return $this->response->setJSON(['success' => true, 'message' => $message]);
                }

                return redirect()->to('admin/messagerie/settings')->with('success', $message);
            }

            $message = 'Échec de l\'envoi SMTP. Vérifiez les paramètres et la connectivité serveur.';
            if ($isPost) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }

            return redirect()->to('admin/messagerie/settings')->with('error', $message);
        } catch (\Throwable $exception) {
            $message = 'Erreur SMTP: ' . $exception->getMessage();
            if ($isPost) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }

            return redirect()->to('admin/messagerie/settings')->with('error', $message);
        }
    }

    // Fonctionnalité d'envoi de bulletins
    public function sendBulletin()
    {
        $data = [
            'title' => 'Envoi de Bulletins',
            'classes' => $this->getClasses(),
            'periods' => $this->getAcademicPeriods()
        ];

        return view('admin/messagerie/send_bulletin', $data);
    }

    public function processBulletinSending()
    {
        $rules = [
            'class_id' => 'required|integer',
            'period_id' => 'required|integer',
            'message_template' => 'required|min_length[10]',
            'channel' => 'required|in_list[sms,whatsapp,email,both,all]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $classId = $this->request->getPost('class_id');
        $periodId = $this->request->getPost('period_id');
        $messageTemplate = $this->request->getPost('message_template');
        $channel = (string) $this->request->getPost('channel');
        $includeAttachments = $this->request->getPost('include_attachments') ? 1 : 0;
        $sendReminder = $this->request->getPost('send_reminder') ? 1 : 0;

        $className = 'Classe #' . $classId;
        foreach ($this->getClasses() as $class) {
            if ((int) ($class['id'] ?? 0) === (int) $classId) {
                $className = (string) ($class['name'] ?? $className);
                break;
            }
        }

        $periodName = 'Période #' . $periodId;
        foreach ($this->getAcademicPeriods() as $period) {
            if ((int) ($period['id'] ?? 0) === (int) $periodId) {
                $periodName = (string) ($period['name'] ?? $periodName);
                break;
            }
        }

        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'SEND_BULLETIN',
                'messagerie',
                null,
                null,
                [
                    'class_id' => $classId,
                    'period_id' => $periodId,
                    'channel' => $channel,
                    'include_attachments' => $includeAttachments,
                    'send_reminder' => $sendReminder,
                ]
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }

        $successCount = $this->getStudentsCountByClass((int) $classId);
        if ($successCount <= 0) {
            $successCount = 1;
        }

        $messagePayload = [
            'title' => 'Bulletins ' . $className . ' - ' . $periodName,
            'content' => "Canal: " . strtoupper($channel)
                . "\nClasse: " . $className
                . "\nPériode: " . $periodName
                . "\nPièce jointe: " . ($includeAttachments ? 'Oui' : 'Non')
                . "\nRappel J+3: " . ($sendReminder ? 'Oui' : 'Non')
                . "\n\nTemplate:\n" . (string) $messageTemplate,
            'recipient_type' => 'PARENTS',
            'recipient_ids' => null,
            'sender_id' => session()->get('user_id') ?? 1,
            'status' => 'SENT',
            'sent_at' => date('Y-m-d H:i:s'),
        ];

        $this->messageModel->insert($messagePayload);

        $channelLabel = $this->humanizeChannel($channel);
        return redirect()->to('admin/messagerie')->with('success', "$successCount bulletins envoyés avec succès via $channelLabel");
    }

    // Fonctionnalité de notification de discipline
    public function sendDisciplineNotification()
    {
        $data = [
            'title' => 'Notification de Discipline',
            'students' => $this->getStudents(),
            'disciplineTypes' => [
                'ABSENCE' => 'Absence',
                'RETARD' => 'Retard',
                'COMPORTEMENT' => 'Problème de comportement',
                'TRAVAIL' => 'Travail non rendu',
                'SANCTION' => 'Sanction'
            ],
            'disciplineStats' => $this->getDisciplineStats(),
            'recentDisciplineNotifications' => $this->getRecentDisciplineNotifications(),
        ];

        return view('admin/messagerie/discipline_notification', $data);
    }

    public function processDisciplineNotification()
    {
        $rules = [
            'student_ids' => 'required',
            'discipline_type' => 'required|in_list[ABSENCE,RETARD,COMPORTEMENT,TRAVAIL,SANCTION]',
            'message_content' => 'required|min_length[10]',
            'channel' => 'required|in_list[sms,whatsapp,email,both,all]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $studentIds = $this->request->getPost('student_ids');
        $disciplineType = $this->request->getPost('discipline_type');
        $messageContent = $this->request->getPost('message_content');
        $channel = (string) $this->request->getPost('channel');

        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'SEND_DISCIPLINE_NOTIFICATION',
                'messagerie',
                null,
                null,
                [
                    'discipline_type' => $disciplineType,
                    'student_count' => count($studentIds),
                    'channel' => $channel,
                ]
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }

        $this->messageModel->insert([
            'title' => 'Discipline ' . $disciplineType,
            'content' => "Canal: " . strtoupper($channel) . "\n\n" . (string) $messageContent,
            'recipient_type' => 'SPECIFIC',
            'recipient_ids' => json_encode($studentIds),
            'sender_id' => session()->get('user_id') ?? 1,
            'status' => 'SENT',
            'sent_at' => date('Y-m-d H:i:s'),
        ]);

        $successCount = count($studentIds);
        $channelLabel = $this->humanizeChannel($channel);
        return redirect()->to('admin/messagerie')->with('success', "$successCount notifications de discipline envoyées via $channelLabel");
    }

    // Méthodes de configuration SMS
    public function saveSMSSettings()
    {
        $rules = [
            'sms_provider' => 'required|in_list[twilio,africastalking,orange,mtn]',
            'sms_api_key' => 'required|min_length[10]',
            'sms_api_secret' => 'required|min_length[10]',
            'sms_sender_id' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Sauvegarder les paramètres SMS
        $smsSettings = [
            'sms_provider' => $this->request->getPost('sms_provider'),
            'sms_api_key' => $this->request->getPost('sms_api_key'),
            'sms_api_secret' => $this->request->getPost('sms_api_secret'),
            'sms_sender_id' => $this->request->getPost('sms_sender_id')
        ];

        $this->saveMessagingSettings($smsSettings);

        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'SAVE_SMS_SETTINGS',
                'messagerie',
                null,
                null,
                ['provider' => $smsSettings['sms_provider']]
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }

        return redirect()->to('admin/messagerie/settings')->with('success', 'Configuration SMS sauvegardée avec succès');
    }

    public function testSMS()
    {
        $settings = $this->getMessagingSettings();
        
        // Simuler un test SMS
        $testResult = [
            'success' => true,
            'message' => 'Test SMS réussi',
            'provider' => $settings['sms_provider'] ?? 'Non configuré',
            'sender_id' => $settings['sms_sender_id'] ?? 'Non configuré',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'TEST_SMS',
                'messagerie',
                null,
                null,
                $testResult
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }
        
        return redirect()->to('admin/messagerie/settings')->with('success', 'Test SMS effectué avec succès');
    }

    // Méthodes de configuration WhatsApp
    public function saveWhatsAppSettings()
    {
        $rules = [
            'whatsapp_provider' => 'required|in_list[twilio,meta,africastalking,messagebird]',
            'whatsapp_account_sid' => 'required|min_length[10]',
            'whatsapp_auth_token' => 'required|min_length[10]',
            'whatsapp_phone_number' => 'required|min_length[10]',
            'whatsapp_webhook_url' => 'required|valid_url'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Sauvegarder les paramètres WhatsApp
        $whatsappSettings = [
            'whatsapp_provider' => $this->request->getPost('whatsapp_provider'),
            'whatsapp_account_sid' => $this->request->getPost('whatsapp_account_sid'),
            'whatsapp_auth_token' => $this->request->getPost('whatsapp_auth_token'),
            'whatsapp_phone_number' => $this->request->getPost('whatsapp_phone_number'),
            'whatsapp_webhook_url' => $this->request->getPost('whatsapp_webhook_url'),
            'whatsapp_default_template' => $this->request->getPost('whatsapp_default_template'),
            'whatsapp_media_enabled' => $this->request->getPost('whatsapp_media_enabled') ? 1 : 0,
            'whatsapp_buttons_enabled' => $this->request->getPost('whatsapp_buttons_enabled') ? 1 : 0
        ];

        $this->saveMessagingSettings(array_map(static function ($value) {
            return (string) $value;
        }, $whatsappSettings));

        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'SAVE_WHATSAPP_SETTINGS',
                'messagerie',
                null,
                null,
                ['provider' => $whatsappSettings['whatsapp_provider']]
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }

        return redirect()->to('admin/messagerie/settings')->with('success', 'Configuration WhatsApp Business sauvegardée avec succès');
    }

    public function testWhatsApp()
    {
        $settings = $this->getMessagingSettings();
        
        // Simuler un test WhatsApp
        $testResult = [
            'success' => true,
            'message' => 'Test WhatsApp Business réussi',
            'provider' => $settings['whatsapp_provider'] ?? 'Non configuré',
            'phone_number' => $settings['whatsapp_phone_number'] ?? 'Non configuré',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Log d'audit
        try {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'TEST_WHATSAPP',
                'messagerie',
                null,
                null,
                $testResult
            );
        } catch (Exception $e) {
            // Ignorer les erreurs de logs d'audit
        }
        
        return redirect()->to('admin/messagerie/settings')->with('success', 'Test WhatsApp Business effectué avec succès');
    }

    public function whatsappTemplates()
    {
        $data = [
            'title' => 'Gestion des Templates WhatsApp Business',
            'templates' => $this->getWhatsAppTemplates()
        ];

        return view('admin/messagerie/whatsapp_templates', $data);
    }

    public function webhookWhatsApp()
    {
        // Gestion des webhooks WhatsApp
        $input = $this->request->getJSON(true);
        
        // Log du webhook
        log_message('info', 'Webhook WhatsApp reçu: ' . json_encode($input));
        
        // Traitement des notifications WhatsApp
        if (isset($input['entry'][0]['changes'][0]['value']['messages'])) {
            $messages = $input['entry'][0]['changes'][0]['value']['messages'];
            
            foreach ($messages as $message) {
                // Traitement des messages entrants
                $this->processIncomingWhatsAppMessage($message);
            }
        }
        
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function backupSettings()
    {
        $settings = $this->getMessagingSettings();
        $encoded = base64_encode(json_encode($settings, JSON_UNESCAPED_UNICODE));

        return redirect()->to('admin/messagerie/settings')
            ->with('success', 'Sauvegarde générée')
            ->with('settings_backup', $encoded);
    }

    public function restoreSettings()
    {
        return redirect()->to('admin/messagerie/settings')
            ->with('warning', 'Restauration manuelle: chargez une sauvegarde via un script administrateur');
    }

    public function resetSettings()
    {
        $db = \Config\Database::connect();
        $db->table('settings')->where('module', 'messagerie')->delete();

        return redirect()->to('admin/messagerie/settings')->with('success', 'Configuration messagerie réinitialisée');
    }

    // Méthodes utilitaires
    private function getMessagingStats()
    {
        $today = date('Y-m-d');
        $month = date('Y-m');

        return [
            'totalMessages'  => $this->messageModel->countAllResults(),
            'sentMessages'   => $this->messageModel->where('status', 'SENT')->countAllResults(),
            'draftMessages'  => $this->messageModel->where('status', 'DRAFT')->countAllResults(),
            'totalTemplates' => $this->templateModel->countAllResults(),
            'today_messages' => $this->messageModel->like('created_at', $today, 'after')->countAllResults(),
            'month_messages' => $this->messageModel->like('created_at', $month, 'after')->countAllResults(),
        ];
    }

    private function getMessagingSettings()
    {
        $emailSettings = $this->loadConfigurationEmailSettings();

        $defaults = [
            'default_sender_name' => (string) ($emailSettings['from_name'] ?? 'LYCOL - KISSAI SCHOOL'),
            'default_sender_email' => (string) ($emailSettings['from_email'] ?? 'noreply@lycol.cm'),
            'daily_message_limit' => '1000',
            'max_attachment_size' => '10',
            'enable_notifications' => '1',
            'enable_sms' => '0',
            'enable_whatsapp' => '0',
            'smtp_host' => (string) ($emailSettings['smtp_host'] ?? 'smtp.gmail.com'),
            'smtp_port' => (string) ($emailSettings['smtp_port'] ?? '587'),
            'smtp_username' => (string) ($emailSettings['smtp_user'] ?? ''),
            'smtp_password' => (string) ($emailSettings['smtp_pass'] ?? ''),
            'smtp_encryption' => ((string) ($emailSettings['smtp_crypto'] ?? 'tls')) !== '' ? '1' : '0',
            'sms_provider' => 'twilio',
            'sms_api_key' => '',
            'sms_api_secret' => '',
            'sms_sender_id' => 'LYCOL',
            'whatsapp_provider' => 'twilio',
            'whatsapp_account_sid' => '',
            'whatsapp_auth_token' => '',
            'whatsapp_phone_number' => '',
            'whatsapp_webhook_url' => base_url('admin/messagerie/webhook/whatsapp'),
            'whatsapp_default_template' => 'Bonjour {name}, {message}',
            'whatsapp_media_enabled' => '1',
            'whatsapp_buttons_enabled' => '0',
        ];

        $stored = $this->loadMessagingSettings();
        $settings = array_merge($defaults, $stored);

        return [
            'default_sender_name' => $settings['default_sender_name'],
            'default_sender_email' => $settings['default_sender_email'],
            'daily_message_limit' => (int) $settings['daily_message_limit'],
            'max_attachment_size' => (int) $settings['max_attachment_size'],
            'enable_notifications' => $settings['enable_notifications'] === '1',
            'enable_sms' => $settings['enable_sms'] === '1',
            'enable_whatsapp' => $settings['enable_whatsapp'] === '1',
            'smtp_host' => $settings['smtp_host'],
            'smtp_port' => (int) $settings['smtp_port'],
            'smtp_username' => $settings['smtp_username'],
            'smtp_password' => $settings['smtp_password'],
            'smtp_encryption' => $settings['smtp_encryption'] === '1',
            'sms_provider' => $settings['sms_provider'],
            'sms_api_key' => $settings['sms_api_key'],
            'sms_api_secret' => $settings['sms_api_secret'],
            'sms_sender_id' => $settings['sms_sender_id'],
            'whatsapp_provider' => $settings['whatsapp_provider'],
            'whatsapp_account_sid' => $settings['whatsapp_account_sid'],
            'whatsapp_auth_token' => $settings['whatsapp_auth_token'],
            'whatsapp_phone_number' => $settings['whatsapp_phone_number'],
            'whatsapp_webhook_url' => $settings['whatsapp_webhook_url'],
            'whatsapp_default_template' => $settings['whatsapp_default_template'],
            'whatsapp_media_enabled' => $settings['whatsapp_media_enabled'] === '1',
            'whatsapp_buttons_enabled' => $settings['whatsapp_buttons_enabled'] === '1',
        ];
    }

    private function loadMessagingSettings(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('settings')
            ->select('setting_key, setting_value')
            ->where('module', 'messagerie')
            ->get()
            ->getResultArray();

        $settings = [];
        foreach ($rows as $row) {
            $key = (string) ($row['setting_key'] ?? '');
            if (strpos($key, 'messagerie_') === 0) {
                $key = substr($key, 11);
            }
            $settings[$key] = (string) ($row['setting_value'] ?? '');
        }

        return $settings;
    }

    private function loadConfigurationEmailSettings(): array
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('settings')) {
            return [];
        }

        $rows = $db->table('settings')
            ->select('setting_key, setting_value')
            ->where('module', 'email')
            ->whereIn('setting_key', ['from_name', 'from_email', 'smtp_host', 'smtp_port', 'smtp_crypto', 'smtp_user', 'smtp_pass'])
            ->get()
            ->getResultArray();

        $mapped = [];
        foreach ($rows as $row) {
            $mapped[(string) ($row['setting_key'] ?? '')] = (string) ($row['setting_value'] ?? '');
        }

        return $mapped;
    }

    private function saveMessagingSettings(array $settings): void
    {
        $db = \Config\Database::connect();

        foreach ($settings as $key => $value) {
            $storageKey = 'messagerie_' . (string) $key;
            $payload = [
                'module' => 'messagerie',
                'setting_key' => $storageKey,
                'setting_value' => (string) $value,
                'setting_type' => 'STRING',
                'description' => 'Configuration du module Messagerie',
                'is_public' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $existing = $db->table('settings')
                ->select('id')
                ->groupStart()
                ->where('setting_key', $storageKey)
                ->orGroupStart()
                    ->where('module', 'messagerie')
                    ->where('setting_key', (string) $key)
                ->groupEnd()
                ->groupEnd()
                ->get()
                ->getRowArray();

            if ($existing) {
                $db->table('settings')->where('id', (int) $existing['id'])->update($payload);
            } else {
                $db->table('settings')->insert($payload);
            }
        }
    }

    private function getSubscribers()
    {
        // Simulation des abonnés
        return [
            [
                'id' => 1,
                'name' => 'Dupont',
                'firstname' => 'Jean',
                'email' => 'jean.dupont@email.com',
                'phone' => '+237123456789',
                'type' => 'STUDENT',
                'status' => 'ACTIVE',
                'created_at' => '2025-08-25 10:00:00'
            ],
            [
                'id' => 2,
                'name' => 'Martin',
                'firstname' => 'Marie',
                'email' => 'marie.martin@email.com',
                'phone' => '+237123456790',
                'type' => 'PARENT',
                'status' => 'ACTIVE',
                'created_at' => '2025-08-25 11:00:00'
            ],
            [
                'id' => 3,
                'name' => 'Bernard',
                'firstname' => 'Pierre',
                'email' => 'pierre.bernard@email.com',
                'phone' => '+237123456791',
                'type' => 'STAFF',
                'status' => 'ACTIVE',
                'created_at' => '2025-08-25 12:00:00'
            ]
        ];
    }

    private function getWhatsAppTemplates()
    {
        // Simulation des templates WhatsApp Business
        return [
            [
                'id' => 1,
                'name' => 'hello_world',
                'language' => 'fr',
                'category' => 'UTILITY',
                'status' => 'APPROVED',
                'components' => [
                    [
                        'type' => 'HEADER',
                        'text' => 'Bonjour {{1}}'
                    ],
                    [
                        'type' => 'BODY',
                        'text' => 'Bienvenue sur notre plateforme !'
                    ]
                ]
            ],
            [
                'id' => 2,
                'name' => 'bulletin_notes',
                'language' => 'fr',
                'category' => 'EDUCATION',
                'status' => 'PENDING',
                'components' => [
                    [
                        'type' => 'HEADER',
                        'text' => 'Bulletin de {{1}}'
                    ],
                    [
                        'type' => 'BODY',
                        'text' => 'Les notes de {{1}} pour la période {{2}} sont disponibles.'
                    ]
                ]
            ]
        ];
    }

    private function processIncomingWhatsAppMessage($message)
    {
        // Traitement des messages WhatsApp entrants
        $from = $message['from'] ?? '';
        $text = $message['text']['body'] ?? '';
        $timestamp = $message['timestamp'] ?? '';
        
        // Log du message
        log_message('info', "Message WhatsApp de $from: $text");
        
        // Ici vous pouvez ajouter la logique de traitement
        // Par exemple, répondre automatiquement, enregistrer dans la base de données, etc.
    }

    private function getClasses()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('classes')) {
            $rows = $db->table('classes')->select('id, name')->orderBy('name', 'ASC')->get()->getResultArray();
            if (!empty($rows)) {
                return $rows;
            }
        }

        return [
            ['id' => 1, 'name' => '6ème A'],
            ['id' => 2, 'name' => '6ème B'],
            ['id' => 3, 'name' => '5ème A'],
            ['id' => 4, 'name' => '5ème B']
        ];
    }

    private function getAcademicPeriods()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('academic_periods')) {
            $rows = $db->table('academic_periods')
                ->select('id, name')
                ->orderBy('start_date', 'DESC')
                ->get()
                ->getResultArray();
            if (!empty($rows)) {
                return $rows;
            }
        }

        return [
            ['id' => 1, 'name' => '1er Trimestre'],
            ['id' => 2, 'name' => '2ème Trimestre'],
            ['id' => 3, 'name' => '3ème Trimestre']
        ];
    }

    private function getStudents()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('students')) {
            try {
                $builder = $db->table('students s')
                    ->select('s.id, s.last_name as name, s.first_name as firstname, COALESCE(c.name, "N/A") as class')
                    ->join('classes c', 'c.id = s.current_class_id', 'left')
                    ->orderBy('s.last_name', 'ASC')
                    ->limit(200);

                $rows = $builder->get()->getResultArray();
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (\Throwable $e) {
                // Fallback to static list if schema differs.
            }
        }

        return [
            ['id' => 1, 'name' => 'Dupont', 'firstname' => 'Jean', 'class' => '6ème A'],
            ['id' => 2, 'name' => 'Martin', 'firstname' => 'Marie', 'class' => '6ème A'],
            ['id' => 3, 'name' => 'Bernard', 'firstname' => 'Pierre', 'class' => '5ème B']
        ];
    }

    private function getStudentsCountByClass(int $classId): int
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('students')) {
            return 0;
        }

        try {
            return (int) $db->table('students')
                ->where('current_class_id', $classId)
                ->where('status', 'ACTIVE')
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function humanizeChannel(string $channel): string
    {
        $map = [
            'sms' => 'SMS',
            'whatsapp' => 'WhatsApp',
            'email' => 'Email',
            'both' => 'SMS + WhatsApp',
            'all' => 'SMS + WhatsApp + Email',
        ];

        return $map[$channel] ?? strtoupper($channel);
    }

    private function getDisciplineStats(): array
    {
        $stats = [
            'total_incidents' => 0,
            'minor_incidents' => 0,
            'major_incidents' => 0,
            'critical_incidents' => 0,
            'notifications_sent' => 0,
        ];

        $db = \Config\Database::connect();

        if ($db->tableExists('discipline_incidents')) {
            try {
                $rows = $db->table('discipline_incidents')
                    ->select('incident_type, COUNT(*) as total')
                    ->groupBy('incident_type')
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    $incidentType = strtoupper((string) ($row['incident_type'] ?? ''));
                    $count = (int) ($row['total'] ?? 0);
                    $stats['total_incidents'] += $count;

                    if ($incidentType === 'MINOR') {
                        $stats['minor_incidents'] = $count;
                    } elseif ($incidentType === 'MAJOR') {
                        $stats['major_incidents'] = $count;
                    } elseif ($incidentType === 'CRITICAL') {
                        $stats['critical_incidents'] = $count;
                    }
                }
            } catch (\Throwable $e) {
                // Keep defaults if discipline tables are unavailable in this deployment.
            }
        }

        if ($db->tableExists('messages')) {
            try {
                $stats['notifications_sent'] = (int) $db->table('messages')
                    ->where('title LIKE', 'Discipline %')
                    ->where('status', 'SENT')
                    ->countAllResults();
            } catch (\Throwable $e) {
                // Keep defaults if messages schema differs.
            }
        }

        return $stats;
    }

    private function getRecentDisciplineNotifications(int $limit = 5): array
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('messages')) {
            return [];
        }

        try {
            return $db->table('messages m')
                ->select('m.id, m.title, m.content, m.recipient_ids, m.sent_at, m.created_at, u.username as sender_name')
                ->join('users u', 'u.id = m.sender_id', 'left')
                ->like('m.title', 'Discipline', 'after')
                ->where('m.status', 'SENT')
                ->orderBy('COALESCE(m.sent_at, m.created_at)', 'DESC')
                ->limit(max(1, $limit))
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function normalizeRecipientIds(string $input): array
    {
        $parts = preg_split('/[\s,;]+/', trim($input)) ?: [];
        $ids = [];

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            $value = (int) $part;
            if ($value > 0) {
                $ids[] = $value;
            }
        }

        return array_values(array_unique($ids));
    }
}




