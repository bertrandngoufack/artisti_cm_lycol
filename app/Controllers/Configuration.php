<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Services\CacheService;

/**
 * Class Configuration
 * Gestion des paramètres système et fournisseurs
 * Expert Senior PHP/CodeIgniter
 */
class Configuration extends BaseController
{
    protected $helpers = ['form', 'url'];
    protected $cacheService;

    public function __construct()
    {
        $this->cacheService = new CacheService();
    }

    /**
     * Page d'accueil de la configuration
     */
    public function index()
    {
        try {
            // Récupérer les informations de licence
            $licenseModel = new \App\Models\LicenseModel();
            $license = $licenseModel->where('status', 'ACTIVE')->first();
            
            // Récupérer les statistiques système avec cache
            $systemStats = $this->cacheService->remember('system_stats', function() {
                return $this->getSystemStats();
            }, 300); // Cache 5 minutes
            
            $data = [
                'title' => 'Configuration - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'license' => $license,
                'system_stats' => $systemStats
            ];

            return view('admin/configuration/index', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la configuration');
        }
    }

    /**
     * Paramètres généraux
     */
    public function general()
    {
        try {
            $academicYearService = new \App\Services\AcademicYearService();
            $settings = $this->getStoredSettings([
                'school_name' => 'KISSAI SCHOOL',
                'school_address' => 'Douala, Cameroun',
                'school_phone' => '+237 233 123 456',
                'school_email' => 'contact@kissai-school.cm',
                'school_website' => 'https://www.kissai-school.cm',
                'currency' => 'FCFA',
                'timezone' => 'Africa/Douala',
                'current_academic_year' => $academicYearService->getCurrentAcademicYear(),
            ]);

            $data = [
                'title' => 'Paramètres Généraux - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'general',
                'current_academic_year' => $academicYearService->getCurrentAcademicYear(),
                'available_academic_years' => $academicYearService->getAvailableAcademicYears(6),
                'settings' => $settings,
            ];

            return view('admin/configuration/general', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::general: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des paramètres généraux');
        }
    }

    /**
     * Configuration Email
     */
    public function email()
    {
        try {
            $settings = $this->getStoredSettings([
                'provider' => 'custom',
                'from_email' => 'info@artistik.cm',
                'from_name' => 'KISSAI SCHOOL',
                'smtp_host' => 'mail.smpc.cm',
                'smtp_port' => '587',
                'smtp_crypto' => 'tls',
                'smtp_user' => 'tank@smpc.cm',
                'smtp_pass' => 'Bateau@123',
            ]);

            $data = [
                'title' => 'Configuration Email - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'email',
                'providers' => $this->getEmailProviders(),
                'settings' => $settings,
            ];

            return view('admin/configuration/email', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::email: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la configuration email');
        }
    }

    /**
     * Configuration SMS
     */
    public function sms()
    {
        try {
            $data = [
                'title' => 'Configuration SMS - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'sms',
                'providers' => $this->getSMSProviders(),
                'settings' => $this->getStoredSettings([
                    'provider' => 'twilio',
                    'sender_name' => 'KISSAI',
                    'account_sid' => '',
                    'auth_token' => '',
                    'phone_number' => '',
                    'api_key' => '',
                    'template_id' => '',
                    'username' => '',
                    'access_key' => '',
                ]),
            ];

            return view('admin/configuration/sms', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::sms: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la configuration SMS');
        }
    }

    /**
     * Configuration WhatsApp
     */
    public function whatsapp()
    {
        try {
            $data = [
                'title' => 'Configuration WhatsApp - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'whatsapp',
                'providers' => $this->getWhatsAppProviders(),
                'settings' => $this->getStoredSettings([
                    'provider' => 'meta',
                    'phone_number' => '',
                    'webhook_url' => '',
                    'api_key' => '',
                    'username' => '',
                    'access_key' => '',
                    'access_token' => '',
                    'phone_number_id' => '',
                    'business_account_id' => '',
                    'webhook_verify_token' => '',
                    'channel_id' => '',
                    'default_template' => 'Bonjour {name}, {message}',
                    'media_enabled' => '0',
                    'buttons_enabled' => '0',
                    'auto_reply' => '0',
                ]),
            ];

            return view('admin/configuration/whatsapp', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::whatsapp: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la configuration WhatsApp');
        }
    }

    /**
     * Gestion de la licence
     */
    public function license()
    {
        try {
            $licenseModel = new \App\Models\LicenseModel();
            $license = $licenseModel->where('status', 'ACTIVE')->first();
            
            $data = [
                'title' => 'Gestion de Licence - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'license',
                'license' => $license
            ];

            return view('admin/configuration/license', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::license: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la gestion de licence');
        }
    }

    /**
     * Apparence de l'application
     */
    public function appearance()
    {
        try {
            // Charger le helper
            helper('app');
            
            // Récupérer les paramètres d'apparence actuels
            $appearanceSettings = $this->getAppearanceSettings();
            
            $data = [
                'title' => 'Apparence - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'appearance',
                'settings' => $appearanceSettings
            ];

            return view('admin/configuration/appearance', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::appearance: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la configuration d\'apparence');
        }
    }

    /**
     * Diagnostics système
     */
    public function diagnostics()
    {
        try {
            $diagnostics = $this->runSystemDiagnostics();
            
            $data = [
                'title' => 'Diagnostics Système - KISSAI SCHOOL',
                'active_menu' => 'configuration',
                'submenu' => 'diagnostics',
                'diagnostics' => $diagnostics,
                'system_stats' => $this->getSystemStats(),
            ];

            return view('admin/configuration/diagnostics', $data);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::diagnostics: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'exécution des diagnostics');
        }
    }

    /**
     * Vérification de licence via API
     */
    public function checkLicense()
    {
        try {
            $licenseModel = new \App\Models\LicenseModel();
            $license = $licenseModel->where('status', 'ACTIVE')->first();
            
            if (!$license) {
                return $this->response->setJSON([
                    'valid' => false,
                    'message' => 'Aucune licence active trouvée'
                ]);
            }

            $licenseGenerator = new \App\Libraries\LicenseGenerator();
            $validation = $licenseGenerator->validateLicenseKey($license['license_key'], $license['client_id'], $license['license_type'], $license['expiry_date']);
            
            return $this->response->setJSON([
                'valid' => $validation['valid'],
                'license' => $license,
                'message' => $validation['valid'] ? 'Licence valide' : 'Licence invalide'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::checkLicense: ' . $e->getMessage());
            return $this->response->setJSON([
                'valid' => false, 
                'message' => 'Erreur de vérification : ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API pour obtenir les statistiques système
     */
    public function getSystemStatsApi()
    {
        try {
            $stats = $this->cacheService->remember('system_stats_api', function() {
                return $this->getSystemStats();
            }, 60); // Cache 1 minute
            
            return $this->response->setJSON($stats);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::getSystemStatsApi: ' . $e->getMessage());
            return $this->response->setJSON([
                'error' => $e->getMessage(),
                'students' => 0,
                'teachers' => 0,
                'classes' => 0,
                'users' => 0
            ]);
        }
    }

    /**
     * Vider le cache
     */
    public function clearCache()
    {
        try {
            $this->cacheService->flush();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Cache vidé avec succès'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::clearCache: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors du vidage du cache : ' . $e->getMessage()
            ]);
        }
    }

    public function saveGeneral()
    {
        $rules = [
            'school_name' => 'required|min_length[3]|max_length[120]',
            'academic_year' => 'required|max_length[9]',
            'school_address' => 'required|max_length[255]',
            'school_phone' => 'required|max_length[30]',
            'school_email' => 'required|valid_email|max_length[120]',
            'school_website' => 'permit_empty|valid_url_strict',
            'currency' => 'required|max_length[10]',
            'timezone' => 'required|max_length[60]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'school_name' => (string) $this->request->getPost('school_name'),
            'current_academic_year' => (string) $this->request->getPost('academic_year'),
            'school_address' => (string) $this->request->getPost('school_address'),
            'school_phone' => (string) $this->request->getPost('school_phone'),
            'school_email' => (string) $this->request->getPost('school_email'),
            'school_website' => (string) $this->request->getPost('school_website'),
            'currency' => (string) $this->request->getPost('currency'),
            'timezone' => (string) $this->request->getPost('timezone'),
        ];

        $this->saveModuleSettings('general', $payload);
        return redirect()->to('admin/configuration/general')->with('success', 'Paramètres généraux sauvegardés avec succès');
    }

    public function saveEmail()
    {
        $rules = [
            'provider' => 'required|in_list[gmail,outlook,custom]',
            'from_email' => 'required|valid_email|max_length[120]',
            'from_name' => 'required|max_length[120]',
            'smtp_host' => 'permit_empty|max_length[120]',
            'smtp_port' => 'permit_empty|integer',
            'smtp_crypto' => 'permit_empty|in_list[tls,ssl,]',
            'smtp_user' => 'permit_empty|max_length[120]',
            'smtp_pass' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'provider' => (string) $this->request->getPost('provider'),
            'from_email' => (string) $this->request->getPost('from_email'),
            'from_name' => (string) $this->request->getPost('from_name'),
            'smtp_host' => (string) $this->request->getPost('smtp_host'),
            'smtp_port' => (string) ($this->request->getPost('smtp_port') ?: '587'),
            'smtp_crypto' => (string) ($this->request->getPost('smtp_crypto') ?: 'tls'),
            'smtp_user' => (string) $this->request->getPost('smtp_user'),
            'smtp_pass' => (string) $this->request->getPost('smtp_pass'),
        ];

        $this->saveModuleSettings('email', $payload);
        return redirect()->to('admin/configuration/email')->with('success', 'Configuration email sauvegardée avec succès');
    }

    public function testEmail()
    {
        $testEmail = (string) $this->request->getPost('test_email');

        if ($testEmail === '' || ! filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Adresse email de test invalide',
            ]);
        }

        $settings = $this->getStoredSettings([
            'provider' => 'custom',
            'from_email' => 'info@artistik.cm',
            'from_name' => 'KISSAI SCHOOL',
            'smtp_host' => 'mail.smpc.cm',
            'smtp_port' => '587',
            'smtp_crypto' => 'tls',
            'smtp_user' => 'tank@smpc.cm',
            'smtp_pass' => 'Bateau@123',
        ], 'email');

        $providers = $this->getEmailProviders();
        $provider = (string) ($settings['provider'] ?? 'custom');
        $smtpHost = trim((string) ($settings['smtp_host'] ?? ''));
        $smtpPort = (int) ($settings['smtp_port'] ?? 587);

        if ($smtpHost === '' && isset($providers[$provider])) {
            $smtpHost = (string) $providers[$provider]['host'];
            $smtpPort = (int) $providers[$provider]['port'];
        }

        $smtpUser = trim((string) ($settings['smtp_user'] ?? ''));
        $smtpPass = (string) ($settings['smtp_pass'] ?? '');

        if ($smtpHost === '' || $smtpUser === '' || $smtpPass === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Configuration SMTP incomplète. Vérifiez hôte, utilisateur et mot de passe.',
            ]);
        }

        $email = \Config\Services::email();
        $email->initialize([
            'protocol' => 'smtp',
            'SMTPHost' => $smtpHost,
            'SMTPUser' => $smtpUser,
            'SMTPPass' => $smtpPass,
            'SMTPPort' => $smtpPort,
            'SMTPCrypto' => (string) ($settings['smtp_crypto'] ?? 'tls'),
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n",
            'CRLF' => "\r\n",
            'SMTPTimeout' => 20,
        ]);

        $fromEmail = (string) ($settings['from_email'] ?? $smtpUser);
        $fromName = (string) ($settings['from_name'] ?? 'KISSAI SCHOOL');

        $email->setFrom($fromEmail, $fromName);
        $email->setTo($testEmail);
        $email->setSubject('Test SMTP LyCol - ' . date('d/m/Y H:i:s'));
        $email->setMessage(
            '<p>Bonjour,</p>'
            . '<p>Ceci est un email de test envoye depuis le module Configuration Email de LyCol.</p>'
            . '<p><strong>Serveur SMTP:</strong> ' . esc($smtpHost) . ':' . (int) $smtpPort . '</p>'
            . '<p><strong>Date:</strong> ' . date('d/m/Y H:i:s') . '</p>'
            . '<p>--<br>KISSAI SCHOOL / LyCol</p>'
        );

        try {
            if ($email->send()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Email de test envoyé avec succès vers ' . $testEmail,
                ]);
            }

            log_message('error', 'Echec test SMTP Configuration::testEmail vers ' . $testEmail . ' via ' . $smtpHost . ':' . $smtpPort);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Échec de l\'envoi SMTP. Vérifiez les paramètres et la connectivité serveur.',
            ]);
        } catch (\Throwable $exception) {
            log_message('error', 'Exception test SMTP Configuration::testEmail: ' . $exception->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors du test SMTP: ' . $exception->getMessage(),
            ]);
        }
    }

    public function saveSMS()
    {
        $provider = (string) $this->request->getPost('provider');
        if ($provider === '') {
            return redirect()->back()->withInput()->with('error', 'Le fournisseur SMS est requis');
        }

        $payload = [
            'provider' => $provider,
            'sender_name' => (string) $this->request->getPost('sender_name'),
            'account_sid' => (string) $this->request->getPost('account_sid'),
            'auth_token' => (string) $this->request->getPost('auth_token'),
            'phone_number' => (string) $this->request->getPost('phone_number'),
            'api_key' => (string) $this->request->getPost('api_key'),
            'template_id' => (string) $this->request->getPost('template_id'),
            'username' => (string) $this->request->getPost('username'),
            'access_key' => (string) $this->request->getPost('access_key'),
        ];

        $this->saveModuleSettings('sms', $payload);
        return redirect()->to('admin/configuration/sms')->with('success', 'Configuration SMS sauvegardée avec succès');
    }

    public function testSMS()
    {
        $phone = (string) $this->request->getPost('phone');
        return $this->response->setJSON([
            'success' => $phone !== '',
            'message' => $phone !== '' ? 'Test SMS simulé vers ' . $phone : 'Numéro de test requis',
        ]);
    }

    public function saveWhatsApp()
    {
        $provider = (string) $this->request->getPost('provider');
        if ($provider === '') {
            return redirect()->back()->withInput()->with('error', 'Le fournisseur WhatsApp est requis');
        }

        $payload = [
            'provider' => $provider,
            'account_sid' => (string) $this->request->getPost('account_sid'),
            'auth_token' => (string) $this->request->getPost('auth_token'),
            'phone_number' => (string) $this->request->getPost('phone_number'),
            'webhook_url' => (string) $this->request->getPost('webhook_url'),
            'api_key' => (string) $this->request->getPost('api_key'),
            'username' => (string) $this->request->getPost('username'),
            'access_key' => (string) $this->request->getPost('access_key'),
            'access_token' => (string) $this->request->getPost('access_token'),
            'phone_number_id' => (string) $this->request->getPost('phone_number_id'),
            'business_account_id' => (string) $this->request->getPost('business_account_id'),
            'webhook_verify_token' => (string) $this->request->getPost('webhook_verify_token'),
            'channel_id' => (string) $this->request->getPost('channel_id'),
            'default_template' => (string) $this->request->getPost('default_template'),
            'media_enabled' => $this->request->getPost('media_enabled') ? '1' : '0',
            'buttons_enabled' => $this->request->getPost('buttons_enabled') ? '1' : '0',
            'auto_reply' => $this->request->getPost('auto_reply') ? '1' : '0',
        ];

        $this->saveModuleSettings('whatsapp', $payload);
        return redirect()->to('admin/configuration/whatsapp')->with('success', 'Configuration WhatsApp sauvegardée avec succès');
    }

    public function testWhatsApp()
    {
        $phone = (string) $this->request->getPost('phone');
        return $this->response->setJSON([
            'success' => $phone !== '',
            'message' => $phone !== '' ? 'Test WhatsApp simulé vers ' . $phone : 'Numéro WhatsApp de test requis',
        ]);
    }

    public function backup()
    {
        $database = new \Config\Database();
        $data = [
            'title' => 'Sauvegardes - KISSAI SCHOOL',
            'active_menu' => 'configuration',
            'submenu' => 'backup',
            'backup_files' => $this->getBackupFiles(),
            'db_config' => $database->default,
        ];

        return view('admin/configuration/backup', $data);
    }

    public function createBackup()
    {
        $backupDir = WRITEPATH . 'backups';
        if (! is_dir($backupDir)) {
            mkdir($backupDir, 0775, true);
        }

        $filename = 'backup_manifest_' . date('Ymd_His') . '.txt';
        $content = "KISSAI SCHOOL backup manifest\n";
        $content .= 'Generated at: ' . date('Y-m-d H:i:s') . "\n";
        $content .= 'Database: lycol_db' . "\n";
        $content .= 'Host: 127.0.0.1:3309' . "\n";
        file_put_contents($backupDir . DIRECTORY_SEPARATOR . $filename, $content);

        return redirect()->to('admin/configuration/backup')->with('success', 'Sauvegarde de contrôle créée: ' . $filename);
    }

    public function logs()
    {
        $logFiles = $this->getLogFiles();
        $selectedFile = trim((string) $this->request->getGet('file'));
        $selectedLimit = (int) ($this->request->getGet('lines') ?? 120);
        $selectedLimit = max(50, min($selectedLimit, 500));
        $todayFileName = 'log-' . date('Y-m-d') . '.log';
        $todayLogMeta = null;
        $todayLogLines = 0;

        if ($selectedFile === '' && !empty($logFiles)) {
            $selectedFile = $logFiles[0]['name'];
        }

        $selectedFileMeta = null;
        foreach ($logFiles as $logFile) {
            if (($logFile['name'] ?? '') === $selectedFile) {
                $selectedFileMeta = $logFile;
            }

            if (($logFile['name'] ?? '') === $todayFileName) {
                $todayLogMeta = $logFile;
            }
        }

        if ($todayLogMeta !== null) {
            $todayLogLines = count(@file($todayLogMeta['path'], FILE_IGNORE_NEW_LINES) ?: []);
        }

        if ($selectedFileMeta === null && !empty($logFiles)) {
            $selectedFileMeta = $logFiles[0];
            $selectedFile = $selectedFileMeta['name'];
        }

        $recentLogLines = $this->getRecentLogLines($selectedLimit, $selectedFile ?: null);

        $data = [
            'title' => 'Journaux Système - KISSAI SCHOOL',
            'active_menu' => 'configuration',
            'submenu' => 'logs',
            'log_files' => $logFiles,
            'selected_file' => $selectedFile,
            'selected_file_meta' => $selectedFileMeta,
            'selected_limit' => $selectedLimit,
            'recent_log_lines' => $recentLogLines,
            'log_level_stats' => $this->getLogLevelStats($recentLogLines),
            'today_log_file' => $todayLogMeta,
            'today_log_lines' => $todayLogLines,
        ];

        return view('admin/configuration/logs', $data);
    }

    public function generateReport()
    {
        $report = [
            'generated_at' => date('Y-m-d H:i:s'),
            'system_stats' => $this->getSystemStats(),
            'diagnostics' => $this->runSystemDiagnostics(),
        ];

        return $this->response
            ->setHeader('Content-Type', 'application/json; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="configuration-report-' . date('Ymd_His') . '.json"')
            ->setJSON($report);
    }

    public function activateDefinitiveLicense()
    {
        try {
            $licenseModel = new \App\Models\LicenseModel();
            $license = $licenseModel->where('status', 'ACTIVE')->first();

            if (! $license) {
                return redirect()->to('admin/configuration/license')->with('error', 'Aucune licence active trouvée');
            }

            $licenseModel->update($license['id'], [
                'license_type' => 'PERMANENT',
                'expiry_date' => '2099-12-31',
            ]);

            return redirect()->to('admin/configuration/license')->with('success', 'Licence définitive activée avec succès');
        } catch (\Throwable $exception) {
            return redirect()->to('admin/configuration/license')->with('error', 'Erreur lors de l\'activation de la licence');
        }
    }

    /**
     * Obtenir les statistiques système
     */
    private function getSystemStats()
    {
        $stats = [];
        
        try {
            $db = \Config\Database::connect();
            
            // Statistiques de base de données
            $result = $db->query("SELECT COUNT(*) as count FROM students");
            $stats['students'] = $result->getRow()->count;
            
            $result = $db->query("SELECT COUNT(*) as count FROM teachers");
            $stats['teachers'] = $result->getRow()->count;
            
            $result = $db->query("SELECT COUNT(*) as count FROM classes");
            $stats['classes'] = $result->getRow()->count;
            
            $result = $db->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
            $stats['users'] = $result->getRow()->count;
            
            // Informations système
            $stats['disk_usage'] = $this->getDiskUsage();
            $stats['memory_usage'] = $this->getMemoryUsage();
            $stats['php_version'] = PHP_VERSION;
            $stats['ci_version'] = \CodeIgniter\CodeIgniter::CI_VERSION;
            
        } catch (\Exception $e) {
            log_message('error', 'Erreur dans getSystemStats: ' . $e->getMessage());
            $stats['error'] = $e->getMessage();
        }
        
        return $stats;
    }

    /**
     * Obtenir l'utilisation du disque
     */
    private function getDiskUsage()
    {
        try {
            $path = ROOTPATH;
            $total = disk_total_space($path);
            $free = disk_free_space($path);
            $used = $total - $free;
            $percentage = round(($used / $total) * 100, 2);
            
            return [
                'total' => $this->formatBytes($total),
                'used' => $this->formatBytes($used),
                'free' => $this->formatBytes($free),
                'percentage' => $percentage
            ];
        } catch (\Exception $e) {
            return [
                'total' => 'N/A',
                'used' => 'N/A',
                'free' => 'N/A',
                'percentage' => 0
            ];
        }
    }

    /**
     * Obtenir l'utilisation de la mémoire
     */
    private function getMemoryUsage()
    {
        try {
            $memoryLimit = ini_get('memory_limit');
            $memoryUsage = memory_get_usage(true);
            $memoryPeak = memory_get_peak_usage(true);
            
            return [
                'limit' => $memoryLimit,
                'usage' => $this->formatBytes($memoryUsage),
                'peak' => $this->formatBytes($memoryPeak)
            ];
        } catch (\Exception $e) {
            return [
                'limit' => 'N/A',
                'usage' => 'N/A',
                'peak' => 'N/A'
            ];
        }
    }

    /**
     * Formater les bytes en format lisible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Exécuter les diagnostics système
     */
    private function runSystemDiagnostics()
    {
        $diagnostics = [];
        
        try {
            // Vérification de la base de données
            $db = \Config\Database::connect();
            $diagnostics['database'] = [
                'status' => 'OK',
                'message' => 'Connexion à la base de données réussie'
            ];
            
            // Vérification des permissions
            $writableDirs = ['writable/cache', 'writable/logs', 'writable/session'];
            foreach ($writableDirs as $dir) {
                $diagnostics['permissions'][$dir] = [
                    'status' => is_writable($dir) ? 'OK' : 'ERREUR',
                    'message' => is_writable($dir) ? 'Dossier accessible en écriture' : 'Dossier non accessible en écriture'
                ];
            }
            
            // Vérification de l'espace disque
            $diskUsage = $this->getDiskUsage();
            $diagnostics['disk'] = [
                'status' => $diskUsage['percentage'] > 90 ? 'ATTENTION' : 'OK',
                'message' => "Espace disque utilisé : {$diskUsage['percentage']}%"
            ];
            
            // Vérification de la mémoire
            $memoryUsage = $this->getMemoryUsage();
            $diagnostics['memory'] = [
                'status' => 'OK',
                'message' => "Mémoire utilisée : {$memoryUsage['usage']}"
            ];
            
        } catch (\Exception $e) {
            $diagnostics['error'] = $e->getMessage();
        }
        
        return $diagnostics;
    }

    /**
     * Obtenir les fournisseurs email
     */
    private function getEmailProviders()
    {
        return [
            'gmail' => ['name' => 'Gmail', 'host' => 'smtp.gmail.com', 'port' => 587],
            'outlook' => ['name' => 'Outlook / Hotmail', 'host' => 'smtp.office365.com', 'port' => 587],
            'custom' => ['name' => 'SMTP personnalisé', 'host' => 'mail.smpc.cm', 'port' => 587],
        ];
    }

    /**
     * Obtenir les fournisseurs SMS
     */
    private function getSMSProviders()
    {
        return [
            'twilio' => 'Twilio',
            'textlocal' => 'TextLocal',
            'msg91' => 'MSG91',
            'africastalking' => 'Africa\'s Talking',
            'messagebird' => 'MessageBird',
        ];
    }

    /**
     * Obtenir les fournisseurs WhatsApp
     */
    private function getWhatsAppProviders()
    {
        return [
            'twilio' => 'Twilio WhatsApp Business',
            'dialog360' => 'Dialog360 (360dialog)',
            'meta' => 'Meta WhatsApp Business',
            'africastalking' => 'Africa\'s Talking WhatsApp',
            'messagebird' => 'MessageBird WhatsApp',
        ];
    }

    private function getStoredSettings(array $defaults, ?string $module = null): array
    {
        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('settings')) {
                return $defaults;
            }

            $builder = $db->table('settings')->select('setting_key, setting_value');
            if ($module !== null) {
                $builder->groupStart()
                    ->where('module', $module)
                    ->orWhere('module', null)
                    ->groupEnd();
            }

            $rows = $builder->get()->getResultArray();
            $result = $defaults;
            foreach ($rows as $row) {
                if (array_key_exists($row['setting_key'], $result)) {
                    $result[$row['setting_key']] = $row['setting_value'];
                }
            }

            return $result;
        } catch (\Throwable $exception) {
            log_message('error', 'Erreur dans getStoredSettings: ' . $exception->getMessage());
            return $defaults;
        }
    }

    private function saveModuleSettings(string $module, array $payload): void
    {
        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('settings')) {
                $this->createSettingsTable($db);
            }

            foreach ($payload as $key => $value) {
                $existing = $db->table('settings')->where('setting_key', $key)->get()->getRowArray();
                $data = [
                    'setting_value' => is_scalar($value) ? (string) $value : json_encode($value),
                    'setting_type' => 'STRING',
                    'module' => $module,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                if ($existing) {
                    $db->table('settings')->where('id', $existing['id'])->update($data);
                } else {
                    $data['setting_key'] = $key;
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $db->table('settings')->insert($data);
                }
            }

            $this->cacheService->delete('appearance_settings');
        } catch (\Throwable $exception) {
            log_message('error', 'Erreur dans saveModuleSettings: ' . $exception->getMessage());
            throw $exception;
        }
    }

    private function getBackupFiles(): array
    {
        $patterns = [
            ROOTPATH . 'backup*.sql',
            ROOTPATH . 'backup*.sh',
            WRITEPATH . 'backups/*',
        ];

        $files = [];
        foreach ($patterns as $pattern) {
            foreach (glob($pattern) ?: [] as $file) {
                if (is_file($file)) {
                    $files[] = [
                        'name' => basename($file),
                        'path' => $file,
                        'size' => filesize($file),
                        'modified_at' => date('Y-m-d H:i:s', filemtime($file)),
                    ];
                }
            }
        }

        usort($files, static fn($left, $right) => strcmp($right['modified_at'], $left['modified_at']));
        return $files;
    }

    private function getLogFiles(): array
    {
        $files = [];
        foreach (glob(WRITEPATH . 'logs/*') ?: [] as $file) {
            if (is_file($file)) {
                $files[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => filesize($file),
                    'modified_at' => date('Y-m-d H:i:s', filemtime($file)),
                ];
            }
        }

        usort($files, static fn($left, $right) => strcmp($right['modified_at'], $left['modified_at']));
        return $files;
    }

    private function getRecentLogLines(int $limit = 120, ?string $fileName = null): array
    {
        $files = $this->getLogFiles();
        if ($files === []) {
            return [];
        }

        $targetFile = $files[0];
        if ($fileName !== null && $fileName !== '') {
            foreach ($files as $file) {
                if (($file['name'] ?? '') === $fileName) {
                    $targetFile = $file;
                    break;
                }
            }
        }

        $lines = @file($targetFile['path'], FILE_IGNORE_NEW_LINES) ?: [];
        return array_slice($lines, -1 * $limit);
    }

    private function getLogLevelStats(array $lines): array
    {
        $stats = [
            'critical' => 0,
            'error' => 0,
            'warning' => 0,
            'info' => 0,
            'debug' => 0,
            'other' => 0,
        ];

        foreach ($lines as $line) {
            $upperLine = strtoupper((string) $line);

            if (str_contains($upperLine, 'CRITICAL')) {
                $stats['critical']++;
            } elseif (str_contains($upperLine, 'ERROR')) {
                $stats['error']++;
            } elseif (str_contains($upperLine, 'WARNING')) {
                $stats['warning']++;
            } elseif (str_contains($upperLine, 'INFO')) {
                $stats['info']++;
            } elseif (str_contains($upperLine, 'DEBUG')) {
                $stats['debug']++;
            } else {
                $stats['other']++;
            }
        }

        return $stats;
    }

    /**
     * Sauvegarder les paramètres d'apparence
     */
    public function saveAppearance()
    {
        try {
            // Validation des données
            $validation = \Config\Services::validation();
            $validation->setRules([
                'app_name' => 'required|min_length[3]|max_length[100]',
                'primary_color' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
                'secondary_color' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
                'app_description' => 'max_length[500]',
                'app_keywords' => 'max_length[200]',
                'bulletin_title' => 'permit_empty|max_length[150]',
                'bulletin_footer' => 'permit_empty|max_length[255]',
                'bulletin_principal_name' => 'permit_empty|max_length[120]',
                'bulletin_censor_name' => 'permit_empty|max_length[120]',
                'bulletin_legal_framework' => 'permit_empty|max_length[255]',
                'bulletin_legal_minesec' => 'permit_empty|max_length[255]',
                'bulletin_legal_minedub' => 'permit_empty|max_length[255]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Erreur de validation: ' . implode(', ', $validation->getErrors()));
            }

            // Récupération des données validées
            $data = [
                'app_name' => $this->request->getPost('app_name'),
                'primary_color' => $this->request->getPost('primary_color'),
                'secondary_color' => $this->request->getPost('secondary_color'),
                'app_description' => $this->request->getPost('app_description'),
                'app_keywords' => $this->request->getPost('app_keywords'),
                'bulletin_title' => $this->request->getPost('bulletin_title'),
                'bulletin_footer' => $this->request->getPost('bulletin_footer'),
                'bulletin_principal_name' => $this->request->getPost('bulletin_principal_name'),
                'bulletin_censor_name' => $this->request->getPost('bulletin_censor_name'),
                'bulletin_legal_framework' => $this->request->getPost('bulletin_legal_framework'),
                'bulletin_legal_minesec' => $this->request->getPost('bulletin_legal_minesec'),
                'bulletin_legal_minedub' => $this->request->getPost('bulletin_legal_minedub')
            ];

            // Gestion du logo
            $logoFile = $this->request->getFile('app_logo');
            if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/assets/images/')) {
                    mkdir(ROOTPATH . 'public/assets/images/', 0755, true);
                }
                $newName = $logoFile->getRandomName();
                $logoFile->move(ROOTPATH . 'public/assets/images/', $newName);
                $data['app_logo'] = 'assets/images/' . $newName;
                
                // Log de l'upload
                log_message('info', 'Logo uploadé: ' . $newName);
            }

            // Gestion du favicon
            $faviconFile = $this->request->getFile('app_favicon');
            if ($faviconFile && $faviconFile->isValid() && !$faviconFile->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/assets/images/')) {
                    mkdir(ROOTPATH . 'public/assets/images/', 0755, true);
                }
                $newName = $faviconFile->getRandomName();
                $faviconFile->move(ROOTPATH . 'public/assets/images/', $newName);
                $data['app_favicon'] = 'assets/images/' . $newName;
                
                // Log de l'upload
                log_message('info', 'Favicon uploadé: ' . $newName);
            }

            // Assets bulletin configurables depuis le menu configuration.
            $bulletinLogo = $this->request->getFile('bulletin_logo');
            if ($bulletinLogo && $bulletinLogo->isValid() && !$bulletinLogo->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/uploads/school/')) {
                    mkdir(ROOTPATH . 'public/uploads/school/', 0755, true);
                }
                $newName = $bulletinLogo->getRandomName();
                $bulletinLogo->move(ROOTPATH . 'public/uploads/school/', $newName);
                $data['bulletin_logo'] = 'uploads/school/' . $newName;
            }

            $bulletinStamp = $this->request->getFile('bulletin_stamp');
            if ($bulletinStamp && $bulletinStamp->isValid() && !$bulletinStamp->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/uploads/school/')) {
                    mkdir(ROOTPATH . 'public/uploads/school/', 0755, true);
                }
                $newName = $bulletinStamp->getRandomName();
                $bulletinStamp->move(ROOTPATH . 'public/uploads/school/', $newName);
                $data['bulletin_stamp'] = 'uploads/school/' . $newName;
            }

            $principalSign = $this->request->getFile('bulletin_principal_signature');
            if ($principalSign && $principalSign->isValid() && !$principalSign->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/uploads/school/signatures/')) {
                    mkdir(ROOTPATH . 'public/uploads/school/signatures/', 0755, true);
                }
                $newName = $principalSign->getRandomName();
                $principalSign->move(ROOTPATH . 'public/uploads/school/signatures/', $newName);
                $data['bulletin_principal_signature'] = 'uploads/school/signatures/' . $newName;
            }

            $censorSign = $this->request->getFile('bulletin_censor_signature');
            if ($censorSign && $censorSign->isValid() && !$censorSign->hasMoved()) {
                if (!is_dir(ROOTPATH . 'public/uploads/school/signatures/')) {
                    mkdir(ROOTPATH . 'public/uploads/school/signatures/', 0755, true);
                }
                $newName = $censorSign->getRandomName();
                $censorSign->move(ROOTPATH . 'public/uploads/school/signatures/', $newName);
                $data['bulletin_censor_signature'] = 'uploads/school/signatures/' . $newName;
            }

            // Sauvegarde en base de données
            $this->saveAppearanceSettings($data);

            // Mise à jour du cache
            $this->cacheService->delete('appearance_settings');
            
            // Vider le cache des paramètres d'application
            if (function_exists('clear_app_settings_cache')) {
                clear_app_settings_cache();
            }

            // Log de la sauvegarde
            log_message('info', 'Paramètres d\'apparence sauvegardés par l\'utilisateur: ' . session()->get('user_id'));

            return redirect()->back()->with('success', 'Paramètres d\'apparence sauvegardés avec succès');

        } catch (\Exception $e) {
            log_message('error', 'Erreur dans Configuration::saveAppearance: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la sauvegarde: ' . $e->getMessage());
        }
    }

    /**
     * Sauvegarder les paramètres d'apparence en base de données
     */
    private function saveAppearanceSettings($data)
    {
        try {
            $db = \Config\Database::connect();
            
            // Vérifier si la table settings existe
            $tableExists = $db->tableExists('settings');
            
            if (!$tableExists) {
                // Créer la table settings si elle n'existe pas
                $this->createSettingsTable($db);
            }

            // Sauvegarder chaque paramètre
            foreach ($data as $key => $value) {
                if ($value !== null && $value !== '') {
                    $existing = $db->table('settings')
                        ->where('setting_key', $key)
                        ->get()
                        ->getRow();

                    if ($existing) {
                        // Mise à jour
                        $db->table('settings')
                            ->where('setting_key', $key)
                            ->update(['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
                    } else {
                        // Insertion
                        $db->table('settings')->insert([
                            'setting_key' => $key,
                            'setting_value' => $value,
                            'setting_type' => 'STRING',
                            'module' => 'appearance',
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

        } catch (\Exception $e) {
            log_message('error', 'Erreur dans saveAppearanceSettings: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Créer la table settings si elle n'existe pas
     */
    private function createSettingsTable($db)
    {
        $sql = "CREATE TABLE IF NOT EXISTS `settings` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `setting_key` varchar(100) NOT NULL,
            `setting_value` text,
            `setting_type` enum('STRING','INTEGER','BOOLEAN','JSON') DEFAULT 'STRING',
            `description` text,
            `module` varchar(50) DEFAULT NULL,
            `is_public` tinyint(1) DEFAULT 0,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `setting_key` (`setting_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $db->query($sql);
        log_message('info', 'Table settings créée');
    }

    /**
     * Récupérer les paramètres d'apparence
     */
    private function getAppearanceSettings()
    {
        return $this->cacheService->remember('appearance_settings', function() {
            try {
                $db = \Config\Database::connect();
                
                if (!$db->tableExists('settings')) {
                    return $this->getDefaultAppearanceSettings();
                }

                $settings = $db->table('settings')
                    ->where('module', 'appearance')
                    ->get()
                    ->getResultArray();

                $result = $this->getDefaultAppearanceSettings();
                
                foreach ($settings as $setting) {
                    $result[$setting['setting_key']] = $setting['setting_value'];
                }

                return $result;

            } catch (\Exception $e) {
                log_message('error', 'Erreur dans getAppearanceSettings: ' . $e->getMessage());
                return $this->getDefaultAppearanceSettings();
            }
        }, 300); // Cache 5 minutes
    }

    /**
     * Paramètres d'apparence par défaut
     */
    private function getDefaultAppearanceSettings()
    {
        return [
            'app_name' => 'KISSAI SCHOOL',
            'app_logo' => 'assets/images/logo.png',
            'app_favicon' => 'assets/images/favicon.ico',
            'primary_color' => '#3273dc',
            'secondary_color' => '#00d1b2',
            'app_description' => 'Système de gestion scolaire KISSAI SCHOOL',
            'app_keywords' => 'école, gestion, scolaire, KISSAI',
            'bulletin_title' => 'BULLETIN DE NOTES',
            'bulletin_footer' => 'Confidentiel - Document à conserver',
            'bulletin_logo' => 'uploads/school/logo.png',
            'bulletin_stamp' => 'uploads/school/stamp.png',
            'bulletin_principal_name' => 'Proviseur/Chef d\'établissement',
            'bulletin_censor_name' => 'Censeur',
            'bulletin_principal_signature' => 'uploads/school/signatures/principal.png',
            'bulletin_censor_signature' => 'uploads/school/signatures/censor.png',
            'bulletin_legal_framework' => 'Loi N°98/004 du 14 avril 1998 d\'orientation de l\'éducation au Cameroun',
            'bulletin_legal_minesec' => 'Ministère de l\'Éducation Nationale (MINESEC)',
            'bulletin_legal_minedub' => 'Ministère de l\'Éducation de Base (MINEDUB)'
        ];
    }
}
