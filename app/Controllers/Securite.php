<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\AuditLogModel;

class Securite extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $auditLogModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->auditLogModel = new AuditLogModel();
    }

    public function index()
    {
        $totalUsers = $this->userModel->countAllResults();
        $activeUsers = $this->userModel->where('is_active', 1)->countAllResults();
        $inactiveUsers = max($totalUsers - $activeUsers, 0);
        $activeSessions = $this->getEstimatedActiveSessions();
        $failedAttempts = $this->getFailedAttemptCount();
        $todayAuditCount = $this->getTodayAuditCount();
        $criticalActions = $this->getCriticalActionsCount();

        $data = [
            'title' => 'Module Sécurité',
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'inactive_users' => $inactiveUsers,
            'active_sessions' => $activeSessions,
            'failed_attempts' => $failedAttempts,
            'audit_today' => $todayAuditCount,
            'critical_actions' => $criticalActions,
            'total_roles' => $this->roleModel->countAllResults(),
            'recent_users' => $this->userModel->getRecentUsers(),
            'roles' => $this->roleModel->getRolesWithUserCount(),
            'recent_activities' => $this->getRecentActivities(),
            'security_risk_score' => $this->calculateRiskScore($failedAttempts, $criticalActions, $activeUsers)
        ];

        return view('admin/securite/index', $data);
    }

    private function getEstimatedActiveSessions(): int
    {
        try {
            // Approximation robuste: utilisateurs actifs avec last_login < 2h.
            return (int) $this->userModel
                ->where('is_active', 1)
                ->where('last_login IS NOT NULL')
                ->where('last_login >=', date('Y-m-d H:i:s', strtotime('-2 hours')))
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function getFailedAttemptCount(): int
    {
        try {
            $db = \Config\Database::connect();
            return (int) $db->table('audit_logs')
                ->groupStart()
                    ->like('action', 'FAILED')
                    ->orLike('action', 'LOGIN_FAIL')
                    ->orLike('action', 'AUTH_FAIL')
                    ->orLike('action', 'DENIED')
                ->groupEnd()
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-24 hours')))
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function getTodayAuditCount(): int
    {
        try {
            return (int) $this->auditLogModel
                ->where('created_at >=', date('Y-m-d 00:00:00'))
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function getCriticalActionsCount(): int
    {
        try {
            $db = \Config\Database::connect();
            return (int) $db->table('audit_logs')
                ->whereIn('action', ['DELETE', 'UPDATE', 'ASSIGN', 'REMOVE'])
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function calculateRiskScore(int $failedAttempts, int $criticalActions, int $activeUsers): int
    {
        $userFactor = max($activeUsers, 1);
        $score = (int) round((($failedAttempts * 6) + ($criticalActions * 2)) / $userFactor * 10);
        return max(0, min($score, 100));
    }

    public function users()
    {
        $page = $this->request->getGet('page') ?? 1;
        $search = $this->request->getGet('search');
        $role_id = $this->request->getGet('role_id');
        $status = $this->request->getGet('status');
        
        $data = [
            'title' => 'Gestion des Utilisateurs',
            'users' => $this->userModel->getUsersPaginated($page, 20, $search, $role_id, $status),
            'pager' => $this->userModel->getUsersPager(),
            'roles' => $this->roleModel->getActiveRoles(),
            'total_users' => $this->userModel->countAllResults(),
            'active_users' => $this->userModel->where('is_active', 1)->countAllResults(),
            'inactive_users' => $this->userModel->where('is_active', 0)->countAllResults(),
            'today_logins' => $this->getTodayLogins(),
            'search' => $search,
            'role_id' => $role_id,
            'status' => $status
        ];

        return view('admin/securite/users', $data);
    }

    public function createUser()
    {
        $data = [
            'title' => 'Nouvel Utilisateur',
            'roles' => $this->roleModel->getActiveRoles()
        ];

        return view('admin/securite/create_user', $data);
    }

    public function storeUser()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'role_id' => 'required|integer',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'role_id' => $this->request->getPost('role_id'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active' => $this->request->getPost('is_active') === '0' ? 0 : 1
        ];

        $userId = $this->userModel->insert($userData);

        if ($userId) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'CREATE',
                'users',
                $userId,
                null,
                $userData
            );

            return redirect()->to('admin/securite/users')->with('success', 'Utilisateur créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création');
        }
    }

    public function editUser($id)
    {
        $user = $this->userModel->getUserWithRole($id);
        
        if (!$user) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        $data = [
            'title' => 'Modifier l\'Utilisateur',
            'user' => $user,
            'roles' => $this->roleModel->getActiveRoles()
        ];

        return view('admin/securite/edit_user', $data);
    }

    public function updateUser($id)
    {
        $existingUser = $this->userModel->find($id);
        if (!$existingUser) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'email' => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'role_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'role_id' => $this->request->getPost('role_id'),
            'is_active' => $this->request->getPost('is_active') === '0' ? 0 : 1
        ];

        // Si un nouveau mot de passe est fourni
        if ($this->request->getPost('password')) {
            $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($this->userModel->skipValidation(true)->update($id, $userData)) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'UPDATE',
                'users',
                (int) $id,
                $existingUser,
                $userData
            );

            return redirect()->to('admin/securite/users')->with('success', 'Utilisateur mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function deleteUser($id)
    {
        $existingUser = $this->userModel->find($id);
        if (!$existingUser) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        if ($this->userModel->delete($id)) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'DELETE',
                'users',
                (int) $id,
                $existingUser,
                null
            );

            return redirect()->to('admin/securite/users')->with('success', 'Utilisateur supprimé avec succès');
        } else {
            return redirect()->to('admin/securite/users')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function roles()
    {
        $page = $this->request->getGet('page') ?? 1;
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $db = \Config\Database::connect();

        $permissionsCatalog = 0;
        $roleChangesWeek = 0;
        $inactiveAssignedRoles = 0;

        try {
            if ($db->tableExists('permissions')) {
                $permissionsCatalog = (int) $db->table('permissions')->where('is_active', 1)->countAllResults();
            }

            if ($db->tableExists('audit_logs')) {
                $roleChangesWeek = (int) $db->table('audit_logs')
                    ->whereIn('table_name', ['roles', 'roles_permissions'])
                    ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                    ->countAllResults();
            }

            $inactiveAssignedRoles = (int) $db->table('roles r')
                ->join('users u', 'u.role_id = r.id', 'inner')
                ->where('r.is_active', 0)
                ->countAllResults();
        } catch (\Throwable $e) {
            $permissionsCatalog = 0;
            $roleChangesWeek = 0;
            $inactiveAssignedRoles = 0;
        }
        
        $data = [
            'title' => 'Gestion des Rôles',
            'roles' => $this->roleModel->getRolesPaginated($page, 20, $search, $status),
            'pager' => $this->roleModel->getRolesPager(),
            'total_roles' => $this->roleModel->countAllResults(),
            'active_roles' => $this->roleModel->where('is_active', 1)->countAllResults(),
            'inactive_roles' => $this->roleModel->where('is_active', 0)->countAllResults(),
            'assigned_users' => $this->getAssignedUsersCount(),
            'permissions_catalog' => $permissionsCatalog,
            'role_changes_week' => $roleChangesWeek,
            'inactive_assigned_roles' => $inactiveAssignedRoles,
            'search' => $search,
            'status' => $status
        ];

        return view('admin/securite/roles', $data);
    }

    public function createRole()
    {
        $data = [
            'title' => 'Nouveau Rôle',
            'availablePermissions' => $this->getAvailablePermissions(),
        ];

        return view('admin/securite/create_role', $data);
    }

    public function storeRole()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[50]|is_unique[roles.name]',
            'description' => 'required|max_length[200]',
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissions = $this->sanitizePermissionInput($this->request->getPost('permissions') ?? []);
        if ($permissions === []) {
            return redirect()->back()->withInput()->with('error', 'Veuillez sélectionner des permissions valides');
        }

        $roleData = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'permissions' => json_encode($permissions),
            'is_active' => 1
        ];

        $roleId = $this->roleModel->insert($roleData);

        if ($roleId) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'CREATE',
                'roles',
                $roleId,
                null,
                $roleData
            );

            return redirect()->to('admin/securite/roles')->with('success', 'Rôle créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création');
        }
    }

    public function editRole($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $data = [
            'title' => 'Modifier le Rôle',
            'role' => $role,
            'availablePermissions' => $this->getAvailablePermissions(),
        ];

        return view('admin/securite/edit_role', $data);
    }

    public function updateRole($id)
    {
        $existingRole = $this->roleModel->find($id);
        if (!$existingRole) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[50]|is_unique[roles.name,id,' . $id . ']',
            'description' => 'required|max_length[200]',
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissions = $this->sanitizePermissionInput($this->request->getPost('permissions') ?? []);
        if ($permissions === []) {
            return redirect()->back()->withInput()->with('error', 'Veuillez sélectionner des permissions valides');
        }

        $roleData = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'permissions' => json_encode($permissions)
        ];

        if ($this->roleModel->update($id, $roleData)) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'UPDATE',
                'roles',
                (int) $id,
                $existingRole,
                $roleData
            );

            return redirect()->to('admin/securite/roles')->with('success', 'Rôle mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function deleteRole($id)
    {
        $existingRole = $this->roleModel->find($id);
        if (!$existingRole) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $usersUsingRole = $this->userModel->where('role_id', $id)->countAllResults();
        if ($usersUsingRole > 0) {
            return redirect()->to('admin/securite/roles')->with('error', 'Impossible de supprimer ce rôle car il est encore assigné à des utilisateurs');
        }

        if ($this->roleModel->delete($id)) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'DELETE',
                'roles',
                (int) $id,
                $existingRole,
                null
            );

            return redirect()->to('admin/securite/roles')->with('success', 'Rôle supprimé avec succès');
        } else {
            return redirect()->to('admin/securite/roles')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function logs()
    {
        $data = [
            'title' => 'Journaux d\'Audit',
            'logs' => $this->getAuditLogs()
        ];

        return view('admin/securite/logs', $data);
    }

    private function getSecurityStats()
    {
        return [
            'totalUsers' => $this->userModel->countAllResults(),
            'activeUsers' => $this->userModel->where('is_active', 1)->countAllResults(),
            'totalRoles' => $this->roleModel->countAllResults(),
            'recentLogins' => $this->getRecentLogins()
        ];
    }

    private function getAuditLogs()
    {
        // Simulation des journaux d'audit
        return [
            ['action' => 'Connexion', 'user' => 'admin', 'timestamp' => date('Y-m-d H:i:s')],
            ['action' => 'Modification utilisateur', 'user' => 'admin', 'timestamp' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
            ['action' => 'Création rôle', 'user' => 'admin', 'timestamp' => date('Y-m-d H:i:s', strtotime('-2 hours'))]
        ];
    }

    private function getRecentLogins()
    {
        // Simulation des connexions récentes
        return [
            ['user' => 'admin', 'timestamp' => date('Y-m-d H:i:s')],
            ['user' => 'directeur', 'timestamp' => date('Y-m-d H:i:s', strtotime('-30 minutes'))],
            ['user' => 'secretaire', 'timestamp' => date('Y-m-d H:i:s', strtotime('-1 hour'))]
        ];
    }
    
    private function getRecentActivities()
    {
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('audit_logs al')
                ->select('al.action, al.table_name, al.created_at, al.ip_address, u.username')
                ->join('users u', 'u.id = al.user_id', 'left')
                ->orderBy('al.created_at', 'DESC')
                ->limit(10)
                ->get()
                ->getResultArray();

            return array_map(static function (array $row): array {
                return [
                    'username' => $row['username'] ?? 'Système',
                    'action' => $row['action'] ?? 'N/A',
                    'module' => $row['table_name'] ?? 'system',
                    'created_at' => $row['created_at'] ?? date('Y-m-d H:i:s'),
                    'ip_address' => $row['ip_address'] ?? 'N/A',
                ];
            }, $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }
    
    private function getTodayLogins()
    {
        // Compter les connexions d'aujourd'hui
        try {
            return $this->userModel->where('DATE(last_login)', date('Y-m-d'))->countAllResults();
        } catch (Exception $e) {
            return 0;
        }
    }
    
    private function getAssignedUsersCount()
    {
        // Compter le total d'utilisateurs assignés à des rôles
        try {
            return $this->userModel->where('role_id IS NOT NULL')->countAllResults();
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public function permissions()
    {
        $data = [
            'title' => 'Gestion des Permissions',
            'permissions' => $this->getAvailablePermissions(),
            'roles' => $this->roleModel->getActiveRoles()
        ];
        
        return view('admin/securite/permissions', $data);
    }
    
    public function audit()
    {
        $page = $this->request->getGet('page') ?? 1;
        $module = $this->request->getGet('module');
        $action = $this->request->getGet('action');
        $user_id = $this->request->getGet('user_id');

        $logs = $this->auditLogModel->getLogsPaginated($page, 50, $module, $action, $user_id);
        
        $data = [
            'title' => 'Audit de Sécurité',
            'logs' => $logs,
            'pager' => $this->auditLogModel->getLogsPager(),
            'module' => $module,
            'action' => $action,
            'user_id' => $user_id,
            'modules' => $this->getAvailableModules(),
            'actions' => $this->getAvailableActions(),
            'users' => $this->userModel->getAllUsersWithRoles(),
            'total_logs' => $this->auditLogModel->countAllResults(),
            'today_logs' => $this->auditLogModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults(),
            'week_logs' => $this->auditLogModel->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))->countAllResults(),
            'active_users' => $this->userModel->where('is_active', 1)->countAllResults()
        ];
        
        return view('admin/securite/audit', $data);
    }

    public function exportAudit()
    {
        $logs = $this->auditLogModel->getLogsWithUser(1000);

        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['id', 'date', 'utilisateur', 'action', 'table', 'record_id', 'ip']);

        foreach ($logs as $log) {
            fputcsv($csv, [
                $log['id'] ?? '',
                $log['created_at'] ?? '',
                $log['username'] ?? '',
                $log['action'] ?? '',
                $log['table_name'] ?? '',
                $log['record_id'] ?? '',
                $log['ip_address'] ?? ''
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return $this->response->download('audit_logs_' . date('Ymd_His') . '.csv', $content);
    }

    public function clearOldAudit()
    {
        $this->auditLogModel->cleanOldLogs(30);
        return redirect()->to('admin/securite/audit')->with('success', 'Logs de plus de 30 jours supprimés');
    }

    public function clearAllAudit()
    {
        $db = \Config\Database::connect();
        $db->table('audit_logs')->where('id >', 0)->delete();
        return redirect()->to('admin/securite/audit')->with('success', 'Tous les logs ont été supprimés');
    }
    
    private function getAvailablePermissions()
    {
        return [
            'economat' => [
                'economat.view' => 'Voir le module économat',
                'economat.create' => 'Créer des éléments économat',
                'economat.edit' => 'Modifier des éléments économat',
                'economat.delete' => 'Supprimer des éléments économat',
                'economat.export' => 'Exporter les données économat'
            ],
            'scolarite' => [
                'scolarite.view' => 'Voir le module scolarité',
                'scolarite.create' => 'Créer des éléments scolarité',
                'scolarite.edit' => 'Modifier des éléments scolarité',
                'scolarite.delete' => 'Supprimer des éléments scolarité',
                'scolarite.export' => 'Exporter les données scolarité'
            ],
            'etudes' => [
                'etudes.view' => 'Voir le module études',
                'etudes.create' => 'Créer des éléments études',
                'etudes.edit' => 'Modifier des éléments études',
                'etudes.delete' => 'Supprimer des éléments études',
                'etudes.export' => 'Exporter les données études'
            ],
            'examens' => [
                'examens.view' => 'Voir le module examens',
                'examens.create' => 'Créer des éléments examens',
                'examens.edit' => 'Modifier des éléments examens',
                'examens.delete' => 'Supprimer des éléments examens',
                'examens.export' => 'Exporter les données examens'
            ],
            'enseignants' => [
                'enseignants.view' => 'Voir le module enseignants',
                'enseignants.create' => 'Créer des éléments enseignants',
                'enseignants.edit' => 'Modifier des éléments enseignants',
                'enseignants.delete' => 'Supprimer des éléments enseignants',
                'enseignants.export' => 'Exporter les données enseignants'
            ],
            'bibliotheque' => [
                'bibliotheque.view' => 'Voir le module bibliothèque',
                'bibliotheque.create' => 'Créer des éléments bibliothèque',
                'bibliotheque.edit' => 'Modifier des éléments bibliothèque',
                'bibliotheque.delete' => 'Supprimer des éléments bibliothèque',
                'bibliotheque.export' => 'Exporter les données bibliothèque'
            ],
            'statistiques' => [
                'statistiques.view' => 'Voir les statistiques',
                'statistiques.export' => 'Exporter les statistiques',
                'statistiques.admin' => 'Accès administrateur aux statistiques'
            ],
            'messagerie' => [
                'messagerie.view' => 'Voir le module messagerie',
                'messagerie.send' => 'Envoyer des messages',
                'messagerie.templates' => 'Gérer les templates',
                'messagerie.settings' => 'Configurer la messagerie'
            ],
            'securite' => [
                'securite.view' => 'Voir le module sécurité',
                'securite.users' => 'Gérer les utilisateurs',
                'securite.roles' => 'Gérer les rôles',
                'securite.permissions' => 'Gérer les permissions',
                'securite.audit' => 'Voir les logs d\'audit'
            ],
            'configuration' => [
                'configuration.view' => 'Voir le module configuration',
                'configuration.edit' => 'Modifier la configuration système',
                'configuration.backup' => 'Gérer les sauvegardes',
                'configuration.logs' => 'Consulter les journaux système'
            ]
        ];
    }
    
    private function getAvailableModules()
    {
        return [
            'economat' => 'Économat',
            'scolarite' => 'Scolarité',
            'etudes' => 'Études',
            'examens' => 'Examens',
            'enseignants' => 'Enseignants',
            'statistiques' => 'Statistiques',
            'messagerie' => 'Messagerie',
            'securite' => 'Sécurité'
        ];
    }
    
    private function getAvailableActions()
    {
        return [
            'CREATE' => 'Création',
            'READ' => 'Lecture',
            'UPDATE' => 'Modification',
            'DELETE' => 'Suppression',
            'LOGIN' => 'Connexion',
            'LOGOUT' => 'Déconnexion',
            'EXPORT' => 'Export',
            'IMPORT' => 'Import'
        ];
    }
    
    private function getAuditLogsPaginated($page = 1, $perPage = 50, $module = null, $action = null, $user_id = null)
    {
        try {
            $auditLogModel = new \App\Models\AuditLogModel();
            return $auditLogModel->getLogsPaginated($page, $perPage, $module, $action, $user_id);
        } catch (Exception $e) {
            return [];
        }
    }

    // Méthodes pour les actions spécifiques d'utilisateur
    public function viewUser($id)
    {
        $user = $this->userModel->getUserWithRole($id);
        
        if (!$user) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        $data = [
            'title' => 'Détails de l\'Utilisateur',
            'user' => $user
        ];

        return view('admin/securite/view_user', $data);
    }

    public function userPermissions($id)
    {
        $user = $this->userModel->getUserWithRole($id);
        
        if (!$user) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        $data = [
            'title' => 'Permissions de l\'Utilisateur',
            'user' => $user,
            'availablePermissions' => $this->getAvailablePermissions()
        ];

        return view('admin/securite/user_permissions', $data);
    }

    public function updateUserPermissions($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('admin/securite/users')->with('error', 'Utilisateur non trouvé');
        }

        $permissions = $this->request->getPost('permissions') ?? [];
        
        // Mettre à jour les permissions de l'utilisateur
        $userData = [
            'permissions' => json_encode($permissions),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            $this->userModel->skipValidation(true)->update($id, $userData);

            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'UPDATE',
                'users_permissions',
                (int) $id,
                ['permissions' => $user['permissions'] ?? null],
                $userData
            );

            return redirect()->to('admin/securite/users')->with('success', 'Permissions mises à jour avec succès');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour des permissions: ' . $e->getMessage());
        }
    }

    // Méthodes pour les actions spécifiques de rôle
    public function viewRole($id)
    {
        $role = $this->roleModel->getRoleWithPermissions($id);
        
        if (!$role) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $data = [
            'title' => 'Détails du Rôle',
            'role' => $role
        ];

        return view('admin/securite/view_role', $data);
    }

    public function rolePermissions($id)
    {
        $role = $this->roleModel->getRoleWithPermissions($id);
        
        if (!$role) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $data = [
            'title' => 'Permissions du Rôle',
            'role' => $role,
            'availablePermissions' => $this->getAvailablePermissions()
        ];

        return view('admin/securite/role_permissions', $data);
    }

    public function updateRolePermissions($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            return redirect()->to('admin/securite/roles')->with('error', 'Rôle non trouvé');
        }

        $permissions = $this->sanitizePermissionInput($this->request->getPost('permissions') ?? []);
        if ($permissions === []) {
            return redirect()->back()->with('error', 'Veuillez sélectionner des permissions valides');
        }
        
        // Mettre à jour les permissions du rôle
        $roleData = [
            'permissions' => json_encode($permissions)
        ];

        if ($this->roleModel->update($id, $roleData)) {
            $this->auditLogModel->logAction(
                session()->get('user_id') ?? 1,
                'UPDATE',
                'roles_permissions',
                (int) $id,
                ['permissions' => $role['permissions'] ?? null],
                $roleData
            );

            return redirect()->back()->with('success', 'Permissions mises à jour avec succès');
        } else {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour des permissions');
        }
    }

    private function sanitizePermissionInput($rawPermissions): array
    {
        $permissions = is_array($rawPermissions) ? $rawPermissions : [];
        $allowed = $this->getAllowedPermissionKeys();

        $normalized = [];
        foreach ($permissions as $permission) {
            $key = $this->canonicalizePermissionKey((string) $permission);
            if ($key !== '' && isset($allowed[$key])) {
                $normalized[] = $key;
            }
        }

        $normalized = array_values(array_unique($normalized));
        sort($normalized);

        return $normalized;
    }

    private function getAllowedPermissionKeys(): array
    {
        static $allowed = null;
        if ($allowed !== null) {
            return $allowed;
        }

        $allowed = [];
        foreach ($this->getAvailablePermissions() as $modulePermissions) {
            foreach (array_keys($modulePermissions) as $key) {
                $canonical = $this->canonicalizePermissionKey((string) $key);
                if ($canonical !== '') {
                    $allowed[$canonical] = true;
                }
            }
        }

        return $allowed;
    }

    private function canonicalizePermissionKey(string $permission): string
    {
        $permission = strtolower(trim($permission));
        if ($permission === '') {
            return '';
        }

        if (!str_contains($permission, '.') && preg_match('/^([a-z0-9]+)_([a-z0-9_]+)$/', $permission, $matches)) {
            return $matches[1] . '.' . $matches[2];
        }

        return $permission;
    }
    
    /**
     * Obtenir la classe CSS pour l'affichage des actions
     */
    public function getActionClass($action)
    {
        $actionClasses = [
            'CREATE' => 'is-success',
            'READ' => 'is-info',
            'UPDATE' => 'is-warning',
            'DELETE' => 'is-danger',
            'LOGIN' => 'is-primary',
            'LOGOUT' => 'is-light',
            'EXPORT' => 'is-link',
            'IMPORT' => 'is-info',
            'CREATE' => 'is-success',
            'READ' => 'is-info',
            'UPDATE' => 'is-warning',
            'DELETE' => 'is-danger'
        ];
        
        return $actionClasses[strtoupper($action)] ?? 'is-light';
    }

}




