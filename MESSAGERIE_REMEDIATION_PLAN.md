# LyCol - MESSAGERIE MODULE
## Plan de Remédiation Expert - Corrections à Appliquer

**Date**: 5 Mai 2026  
**Durée Estimée**: 21-28 heures  
**Priorité**: 🔴 CRITIQUE

---

## PHASE 1: CORRECTION DES BLOCKERS (2-3 heures)

### 1.1 - FIXER ROUTES (PRIORITY #1)

**Problème:** Routes messagerie dans groupe 'messagerie' au lieu de 'admin'

**Fichier à modifier:** `app/Config/Routes.php` (ligne 260)

**CODE ACTUEL (INCORRECT):**
```php
// Ligne 260 - HORS GROUPE ADMIN
$routes->group('messagerie', function($routes) {
    $routes->get('/', 'Admin::messagerie');  // ❌ Mauvais contrôleur
    $routes->get('messages', 'Messagerie::messages');
    // ...
});
```

**CODE À REMPLACER:**
```php
// Déplacer messagerie DANS le groupe admin (après bibliotheque)

// Chercher la ligne: $routes->group('admin', ...
// Puis AVANT la fermeture de ce groupe (})}, ajouter:

    // Module Messagerie
    $routes->group('messagerie', function($routes) {
        $routes->get('/', 'Messagerie::index');  // ✅ Contrôleur correct
        $routes->get('messages', 'Messagerie::messages');
        $routes->get('messages/create', 'Messagerie::createMessage');
        $routes->get('compose', 'Messagerie::createMessage');
        $routes->post('messages/store', 'Messagerie::storeMessage');
        $routes->get('messages/(:num)/view', 'Messagerie::viewMessage/$1');
        $routes->get('messages/(:num)/edit', 'Messagerie::editMessage/$1');  // NEW
        $routes->post('messages/(:num)/update', 'Messagerie::updateMessage/$1');  // NEW
        $routes->post('messages/(:num)/delete', 'Messagerie::deleteMessage/$1');  // CHANGED: GET→POST
        $routes->get('messages/(:num)/resend', 'Messagerie::resendMessage/$1');
        
        $routes->get('templates', 'Messagerie::templates');
        $routes->get('templates/create', 'Messagerie::createTemplate');
        $routes->post('templates/store', 'Messagerie::storeTemplate');
        $routes->get('templates/(:num)/edit', 'Messagerie::editTemplate/$1');  // NEW
        $routes->post('templates/(:num)/update', 'Messagerie::updateTemplate/$1');  // NEW
        $routes->post('templates/(:num)/delete', 'Messagerie::deleteTemplate/$1');  // NEW
        
        $routes->get('subscribers', 'Messagerie::subscribers');
        $routes->get('settings', 'Messagerie::settings');
        
        $routes->get('discipline', 'Messagerie::sendDisciplineNotification');
        $routes->post('discipline/send', 'Messagerie::processDisciplineNotification');
        
        $routes->get('send-bulletin', 'Messagerie::sendBulletin');
        $routes->post('send-bulletin/process', 'Messagerie::processBulletinSending');
    });
```

**COMMANDES POUR TROUVER LES BONNES LIGNES:**
```bash
# Trouver où ferme le groupe bibliotheque:
grep -n "^    });" app/Config/Routes.php | grep -A2 -B2 "bibliotheque" | tail -1

# Trouver où est le groupe messagerie actuel:
grep -n "group.*messagerie" app/Config/Routes.php

# Vérifier structure groupe admin:
grep -n "group.*admin" app/Config/Routes.php | head -1
```

**✅ TEST APRÈS CORRECTION:**
```bash
curl -sS -I http://localhost:8080/admin/messagerie
# Doit retourner: HTTP/1.1 302 Found (redirect login) ou HTTP/1.1 200 OK (si authentifié)
# PAS 404!

curl -sS -I http://localhost:8080/admin/messagerie/messages
# Doit retourner: HTTP/1.1 302 ou 200
```

---

### 1.2 - CONSOLIDER TABLES (PRIORITY #2)

**Problème:** Deux tables redondantes: `templates` et `message_templates`

**PHASE A: Ajouter colonne 'type' à message_templates**

```sql
ALTER TABLE message_templates ADD COLUMN type ENUM('SMS','EMAIL','WHATSAPP','NOTIFICATION') 
DEFAULT 'NOTIFICATION' AFTER name;

-- Mettre à jour les templates existants:
UPDATE message_templates SET type = 'NOTIFICATION' WHERE type IS NULL;
```

**PHASE B: Migrer données de 'templates' vers 'message_templates'**

```sql
-- Copier données depuis templates vers message_templates (si pertinent):
INSERT INTO message_templates (name, type, subject, content, variables, is_active)
SELECT name, type, subject, content, variables, is_active FROM templates
WHERE type IN ('SMS', 'EMAIL', 'WHATSAPP');

-- Vérifier nombre records:
SELECT COUNT(*) FROM message_templates;  -- Doit avoir: 5 (anciens) + N (nouveaux)
```

**PHASE C: Supprimer ancienne table 'templates'**

```sql
-- APRÈS vérification que migration est OK:
DROP TABLE templates;

-- Vérifier suppression:
SHOW TABLES LIKE 'templates';  -- Ne doit retourner aucun résultat
```

**✅ TEST:**
```sql
-- Vérifier une seule table messagerie existe:
SHOW TABLES LIKE '%template%';
# Résultat: message_templates uniquement

-- Vérifier colonnes:
DESC message_templates;
# Doit voir colonne 'type'
```

---

### 1.3 - AJOUTER COLONNES MANQUANTES

**Problème:** Contrôleur utilise `retry_count` mais colonne n'existe pas

```sql
-- Table messages: Ajouter colonne manquante:
ALTER TABLE messages ADD COLUMN retry_count INT(11) DEFAULT 0 AFTER status;

-- Vérifier:
DESC messages;  -- Doit voir 'retry_count'
```

---

## PHASE 2: CORRECTION BUG FONCTIONNELS (4-5 heures)

### 2.1 - IMPLÉMENTER FILTRES AU CONTRÔLEUR

**Fichier:** `app/Controllers/Messagerie.php` (ligne 49)

**CODE ACTUEL (SANS FILTRES):**
```php
public function messages() {
    $data = [
        'title' => 'Gestion des Messages',
        'messages' => $this->messageModel->getMessagesPaginated(),
        'pager' => $this->messageModel->getMessagesPager()
    ];

    return view('admin/messagerie/messages', $data);
}
```

**CODE À REMPLACER:**
```php
public function messages() {
    // ✅ Récupérer les paramètres de filtrage depuis GET
    $status = $this->request->getGet('status');
    $recipientType = $this->request->getGet('recipient_type');
    $search = $this->request->getGet('search');
    $page = $this->request->getGet('page') ?? 1;
    $perPage = intval($this->request->getGet('per_page') ?? 20);
    
    // ✅ Réinitialiser le modèle pour appliquer les filtres
    $model = $this->messageModel->select('messages.*, users.username as sender_name')
                                ->join('users', 'users.id = messages.sender_id', 'left');
    
    // ✅ Appliquer les filtres
    if ($status && in_array($status, ['DRAFT', 'SENT', 'DELIVERED', 'FAILED'])) {
        $model->where('messages.status', $status);
    }
    if ($recipientType && in_array($recipientType, ['ALL', 'STUDENTS', 'PARENTS', 'STAFF', 'SPECIFIC'])) {
        $model->where('messages.recipient_type', $recipientType);
    }
    if ($search) {
        $model->groupStart()
              ->like('messages.title', $search)
              ->orLike('messages.content', $search)
              ->groupEnd();
    }
    
    // ✅ Paginer
    $messages = $model->orderBy('messages.created_at', 'DESC')
                      ->paginate($perPage, 'default', $page);
    
    $data = [
        'title' => 'Gestion des Messages',
        'messages' => $messages,
        'pager' => $this->messageModel->pager,
        'status' => $status,          // ✅ Retourner les filtres à la vue
        'recipient_type' => $recipientType,
        'search' => $search,
        'page' => $page,
        'per_page' => $perPage
    ];

    return view('admin/messagerie/messages', $data);
}
```

**✅ TEST:**
```bash
# Test 1: Filtrer par statut
curl "http://localhost:8080/admin/messagerie/messages?status=SENT"
# Doit retourner seulement messages avec status=SENT

# Test 2: Filtrer par type
curl "http://localhost:8080/admin/messagerie/messages?recipient_type=STUDENTS"

# Test 3: Chercher
curl "http://localhost:8080/admin/messagerie/messages?search=reunion"

# Test 4: Pagination
curl "http://localhost:8080/admin/messagerie/messages?page=2&per_page=10"

# Test 5: Combinaisons
curl "http://localhost:8080/admin/messagerie/messages?status=DRAFT&recipient_type=PARENTS&page=1"
```

---

### 2.2 - AJOUTER MÉTHODES EDIT/UPDATE MANQUANTES

**Fichier:** `app/Controllers/Messagerie.php`

**Ajouter après `deleteMessage`:**
```php
public function editMessage($id) {
    $message = $this->messageModel->find($id);
    
    if (!$message || $message['status'] !== 'DRAFT') {
        return redirect()->to('admin/messagerie/messages')
                        ->with('error', 'Message non éditable');
    }

    $data = [
        'title' => 'Éditer Message',
        'message' => $message,
        'templates' => $this->templateModel->getActiveTemplates()
    ];

    return view('admin/messagerie/edit_message', $data);
}

public function updateMessage($id) {
    $message = $this->messageModel->find($id);
    
    if (!$message || $message['status'] !== 'DRAFT') {
        return redirect()->to('admin/messagerie/messages')
                        ->with('error', 'Message non éditable');
    }

    $rules = [
        'title' => 'required|min_length[2]|max_length[200]',
        'content' => 'required|min_length[10]',
        'recipient_type' => 'required|in_list[ALL,STUDENTS,PARENTS,STAFF,SPECIFIC]',
        'recipient_ids' => 'permit_empty'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $updateData = [
        'title' => $this->request->getPost('title'),
        'content' => $this->request->getPost('content'),
        'recipient_type' => $this->request->getPost('recipient_type'),
        'recipient_ids' => $this->request->getPost('recipient_ids')
    ];

    if ($this->messageModel->update($id, $updateData)) {
        return redirect()->to('admin/messagerie/messages')
                        ->with('success', 'Message modifié avec succès');
    } else {
        return redirect()->back()->withInput()
                        ->with('error', 'Erreur lors de la modification');
    }
}
```

---

### 2.3 - CORRIGER MÉTHODE DELETE (GET → POST)

**Fichier:** `app/Views/admin/messagerie/messages.php` (ligne 185)

**CODE ACTUEL (NON SÉCURISÉ):**
```php
<a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/delete') ?>" 
   class="button is-danger"
   onclick="return confirm('Êtes-vous sûr...')">
```

**CODE À REMPLACER:**
```php
<form method="POST" 
      action="<?= base_url('admin/messagerie/messages/' . $message['id'] . '/delete') ?>" 
      style="display: inline;" 
      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
    <?= csrf_field() ?>
    <button type="submit" class="button is-danger">
        <span class="icon"><i class="fas fa-trash"></i></span>
    </button>
</form>
```

**Aussi dans index.php, remplacer:**
```php
<a href="<?= base_url('admin/messagerie/messages/' . $message['id'] . '/resend') ?>" 
   class="button is-warning">
   <!-- OK, c'est GET (action est safe, pas delete) -->
```

---

### 2.4 - CORRIGER DASHBOARD INDEX (Variables manquantes)

**Fichier:** `app/Controllers/Messagerie.php` (ligne 26)

**CODE ACTUEL:**
```php
public function index() {
    $data = [
        'title' => 'Module Messagerie',
        'stats' => $this->getMessagingStats(),
        'recent_messages' => $this->messageModel->getRecentMessages(10)
    ];
    return view('admin/messagerie/index', $data);
}
```

**CODE À REMPLACER:**
```php
public function index() {
    $stats = $this->getMessagingStats();
    
    // Compter subscribers (pour l'instant simulation, à améliorer)
    $smsSubscribers = 150;  // À récupérer depuis table message_subscribers
    $emailSubscribers = 280;
    
    $data = [
        'title' => 'Module Messagerie',
        'sent_messages' => $stats['sentMessages'] ?? 0,
        'pending_messages' => $stats['pendingMessages'] ?? 0,
        'total_templates' => $stats['totalTemplates'] ?? 0,
        'sms_subscribers' => $smsSubscribers,
        'email_subscribers' => $emailSubscribers,
        'recent_messages' => $this->messageModel->getRecentMessages(10)
    ];
    
    return view('admin/messagerie/index', $data);
}
```

---

## PHASE 3: AJOUTER DONNÉES DE TEST (1-2 heures)

### 3.1 - Diversifier messages

**Exécuter dans MySQL:**
```sql
-- Ajouter messages pour STUDENTS
INSERT INTO messages (title, content, recipient_type, sender_id, status, created_at) VALUES
('Examen de Mathématiques', 'L\'examen aura lieu demain à 8h en salle 101. Préparez vos stylos et calculatrices.', 'STUDENTS', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('Horaire de classe modifié', 'Le cours de Français de 14h à 15h est décalé à 15h à 16h.', 'STUDENTS', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('Fermeture école samedi', 'L\'école sera fermée samedi en raison d\'une conférence pédagogique.', 'STUDENTS', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 3 DAY));

-- Ajouter messages pour PARENTS
INSERT INTO messages (title, content, recipient_type, sender_id, status, created_at) VALUES
('Rappel frais de scolarité', 'Les frais de scolarité pour mars sont dus avant le 15 du mois.', 'PARENTS', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('Réunion parents-professeurs', 'Réunion prévue vendredi 18h à l\'amphithéâtre. Merci de confirmer votre présence.', 'PARENTS', 1, 'DRAFT', NOW()),
('Bulletin de notes disponible', 'Les bulletins de votre enfant sont maintenant disponibles sur le portail.', 'PARENTS', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 5 DAY));

-- Ajouter messages pour STAFF
INSERT INTO messages (title, content, recipient_type, sender_id, status, created_at) VALUES
('Réunion des enseignants', 'Réunion lundi 10h pour discuter des résultats du trimestre.', 'STAFF', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('Formation pédagogique', 'Formation sur les nouvelles méthodes d\'enseignement mercredi 14h.', 'STAFF', 1, 'DRAFT', NOW());

-- Ajouter messages pour ALL
INSERT INTO messages (title, content, recipient_type, sender_id, status, created_at) VALUES
('Fermeture exceptionnelle', 'L\'école sera fermée jeudi pour maintenance des installations.', 'ALL', 1, 'SENT', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- Vérifier le résultat:
SELECT recipient_type, COUNT(*) as count FROM messages GROUP BY recipient_type;
-- Doit afficher tous les types maintenant
```

---

### 3.2 - Ajouter discipline notifications data

```sql
-- Supposant que incidents et students existent:
INSERT INTO discipline_notifications (incident_id, student_id, parent_phone, parent_email, message, sms_sent, email_sent, whatsapp_sent, sent_at, created_at)
VALUES
(1, 5, '+237612345678', 'parent.student5@email.com', 'Incident discipline: Absence non justifiée à 3 reprises', 1, 1, 0, NOW(), NOW()),
(2, 8, '+237687654321', 'parent.student8@email.com', 'Incident discipline: Comportement inapproprié en classe', 1, 1, 1, NOW(), NOW());
```

---

## PHASE 4: AMÉLIORATIONS DESIGN (3-4 heures)

### 4.1 - Créer Helper ColorHelper

**Fichier à créer:** `app/Helpers/ColorHelper.php`

```php
<?php

namespace App\Helpers;

class ColorHelper
{
    /**
     * Retourne la couleur Bulma CSS pour un type de destinataire
     */
    public static function getRecipientTypeColor($type)
    {
        $colors = [
            'STUDENTS' => 'is-primary',      // Bleu
            'PARENTS' => 'is-info',          // Cyan
            'STAFF' => 'is-warning',         // Orange
            'ALL' => 'is-success',           // Vert
            'SPECIFIC' => 'is-dark'          // Gris
        ];
        return $colors[$type] ?? 'is-light';
    }

    /**
     * Retourne la couleur Bulma CSS pour un statut de message
     */
    public static function getStatusColor($status)
    {
        $colors = [
            'DRAFT' => 'is-warning',         // Orange
            'SENT' => 'is-success',          // Vert
            'DELIVERED' => 'is-info',        // Cyan
            'FAILED' => 'is-danger'          // Rouge
        ];
        return $colors[$status] ?? 'is-light';
    }

    /**
     * Retourne l'icône FontAwesome pour un type de destinataire
     */
    public static function getRecipientTypeIcon($type)
    {
        $icons = [
            'STUDENTS' => 'fas fa-user-graduate',
            'PARENTS' => 'fas fa-users',
            'STAFF' => 'fas fa-user-tie',
            'ALL' => 'fas fa-broadcast-tower',
            'SPECIFIC' => 'fas fa-user'
        ];
        return $icons[$type] ?? 'fas fa-envelope';
    }

    /**
     * Retourne le badge HTML complet
     */
    public static function renderRecipientTypeBadge($type)
    {
        $color = self::getRecipientTypeColor($type);
        $icon = self::getRecipientTypeIcon($type);
        
        return <<<HTML
        <span class="tag $color">
            <span class="icon"><i class="$icon"></i></span>
            <span>$type</span>
        </span>
        HTML;
    }

    public static function renderStatusBadge($status)
    {
        $color = self::getStatusColor($status);
        
        return <<<HTML
        <span class="tag $color">$status</span>
        HTML;
    }
}
?>
```

**Utilisation dans les vues:**

```php
// Ancien (complexe):
<?php
$typeIcon = 'fas fa-user-graduate';
$typeClass = 'is-primary';
switch ($message['recipient_type']) {
    case 'STUDENTS':
        $typeIcon = 'fas fa-user-graduate';
        $typeClass = 'is-primary';
        break;
    // ... 20 lignes
}
?>
<span class="tag <?= $typeClass ?>">
    <span class="icon"><i class="<?= $typeIcon ?>"></i></span>
    <span><?= esc($message['recipient_type']) ?></span>
</span>

// Nouveau (simple):
<?= ColorHelper::renderRecipientTypeBadge($message['recipient_type']) ?>
<?= ColorHelper::renderStatusBadge($message['status']) ?>
```

---

### 4.2 - Améliorer Dashboard avec graphiques

**Ajouter à view index.php après KPI cards:**

```php
<!-- Graphiques Section -->
<div class="columns is-multiline">
    <div class="column is-6">
        <div class="card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-chart-pie"></i></span>
                    Messages par Type
                </p>
            </header>
            <div class="card-content" style="height: 300px;">
                <canvas id="typeChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="column is-6">
        <div class="card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-chart-bar"></i></span>
                    Messages par Statut
                </p>
            </header>
            <div class="card-content" style="height: 300px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart Types
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Élèves', 'Parents', 'Personnel', 'Tous', 'Spécifiques'],
            datasets: [{
                label: 'Nombre de messages',
                data: [<?= json_encode($messagesByType ?? []) ?>],
                backgroundColor: ['#3273dc', '#17a2b8', '#ffc107', '#28a745', '#6c757d'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Chart Status
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: ['Brouillons', 'Envoyés', 'Livrés', 'Échoués'],
            datasets: [{
                label: 'Nombre de messages',
                data: [<?= json_encode($messagesByStatus ?? []) ?>],
                backgroundColor: ['#ffc107', '#28a745', '#17a2b8', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
</script>
```

**Ajouter au contrôleur:**
```php
public function index() {
    // ... code existant ...
    
    // Ajouter données pour graphiques:
    $data['messagesByType'] = $this->messageModel
        ->select('recipient_type, COUNT(*) as count')
        ->groupBy('recipient_type')
        ->findAll();
    
    $data['messagesByStatus'] = $this->messageModel
        ->select('status, COUNT(*) as count')
        ->groupBy('status')
        ->orderBy('status')
        ->findAll();
    
    return view('admin/messagerie/index', $data);
}
```

---

## PHASE 5: TESTS COMPLETS (2-3 heures)

### 5.1 - Checklist de vérification

```bash
# 1. Routes accessibles
curl -sS -I http://localhost:8080/admin/messagerie
# ✅ Expect: HTTP/1.1 302 ou 200 (pas 404)

curl -sS -I http://localhost:8080/admin/messagerie/messages
# ✅ Expect: HTTP/1.1 302 ou 200

# 2. Filtres fonctionnent
curl "http://localhost:8080/admin/messagerie/messages?status=SENT" | grep -c "SENT"
# ✅ Doit avoir au moins 11 messages

curl "http://localhost:8080/admin/messagerie/messages?recipient_type=STUDENTS" | grep -c "STUDENTS"
# ✅ Doit avoir 3+ messages

# 3. Pagination
curl "http://localhost:8080/admin/messagerie/messages?page=1&per_page=5" | grep -c "<tr>"
# ✅ Doit avoir ~5 rows

# 4. Recherche
curl "http://localhost:8080/admin/messagerie/messages?search=reunion" | grep -c "reunion"
# ✅ Doit trouver les messages contenant "reunion"

# 5. Base de données
mysql -h 127.0.0.1 -P 3309 -u lycol_user -p'Bateau123' lycol_db << 'SQL'
SELECT recipient_type, COUNT(*) FROM messages GROUP BY recipient_type;
# ✅ Doit afficher: ALL, PARENTS, STAFF, STUDENTS, SPECIFIC
SQL

# 6. Tables consolidées
mysql -h 127.0.0.1 -P 3309 -u lycol_user -p'Bateau123' lycol_db << 'SQL'
SHOW TABLES LIKE '%template%';
# ✅ Doit afficher: message_templates uniquement (pas 'templates')
SQL
```

---

## PHASE 6: DOCUMENTATION (1 heure)

### 6.1 - API Documentation

```markdown
# Module Messagerie - API Documentation

## Routes Disponibles

### Messages
- `GET /admin/messagerie/messages` - Lister messages avec filtres
  - Parameters: `status`, `recipient_type`, `search`, `page`, `per_page`
- `GET /admin/messagerie/messages/create` - Formulaire création
- `POST /admin/messagerie/messages/store` - Créer message
- `GET /admin/messagerie/messages/:id/view` - Détail message
- `GET /admin/messagerie/messages/:id/edit` - Éditer message (DRAFT uniquement)
- `POST /admin/messagerie/messages/:id/update` - Enregistrer modification
- `POST /admin/messagerie/messages/:id/delete` - Supprimer (requiert CSRF)
- `GET /admin/messagerie/messages/:id/resend` - Renvoyer message

### Templates
- `GET /admin/messagerie/templates` - Lister templates
- `GET /admin/messagerie/templates/create` - Créer template
- `POST /admin/messagerie/templates/store` - Sauvegarder template

### Autres
- `GET /admin/messagerie/` - Dashboard
- `GET /admin/messagerie/subscribers` - Gestion abonnés
- `GET /admin/messagerie/settings` - Configuration

## Paramètres de Filtrage

```

---

## RÉSUMÉ FINAL

| Phase | Tâche | Durée | Priorité |
|-------|-------|-------|----------|
| 1 | Routes + consolider tables | 2-3h | 🔴 CRITIQUE |
| 2 | Filtres + DELETE/UPDATE | 4-5h | 🔴 CRITIQUE |
| 3 | Données test | 1-2h | 🟠 MAJEUR |
| 4 | Design dashboard | 3-4h | 🟡 MOYEN |
| 5 | Tests complets | 2-3h | ✅ VALIDATION |
| 6 | Documentation | 1h | 📚 RÉFÉRENCE |
| **TOTAL** | | **13-18h** | |

---

**À appliquer**: Par un développeur CodeIgniter senior  
**Après application**: Relancer audit pour validation  
**Date cible**: Avant vendredi 8 mai 2026
