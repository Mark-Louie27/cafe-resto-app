<?php
class Auth
{
    private $db;
    private $session;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->session = new Session();
    }

    public function login($email, $password)
    {
        // Get user with roles
        $sql = "SELECT u.*, GROUP_CONCAT(r.role_name) as roles 
                FROM users u 
                LEFT JOIN user_roles ur ON u.user_id = ur.user_id 
                LEFT JOIN roles r ON ur.role_id = r.role_id 
                WHERE u.email = ? AND u.is_active = 1 
                GROUP BY u.user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Set session data
            $this->session->set('user', [
                'id' => $user['user_id'],
                'email' => $user['email'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'phone' => $user['phone'],
                'roles' => explode(',', $user['roles']),
                'is_verified' => $user['email_verified'],
                'last_login' => date('Y-m-d H:i:s')
            ]);

            // Update last login time
            $this->updateLastLogin($user['user_id']);

            // Log security event
            $this->logSecurityEvent($user['user_id'], 'login_success');

            return true;
        }

        $this->logSecurityEvent(null, 'login_failed', ['email' => $email]);
        return false;
    }

    public function register($data)
    {
        // Validate data first
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        if (strlen($data['password']) < 8) {
            throw new Exception("Password must be at least 8 characters");
        }

        // Check if email exists
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Email already registered");
        }

        try {
            $this->db->beginTransaction();

            // Insert user
            $sql = "INSERT INTO users (username, password_hash, email, first_name, last_name, phone) 
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['email'],
                $data['first_name'],
                $data['last_name'],
                $data['phone']
            ]);

            $userId = $this->db->lastInsertId();

            // Create customer record
            $sql = "INSERT INTO customers (user_id) VALUES (?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId]);

            $this->db->commit();

            // Log registration
            $this->logSecurityEvent($userId, 'registration_success');

            return $userId;
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->logSecurityEvent(null, 'registration_failed', ['email' => $data['email']]);
            throw $e;
        }
    }

    public function logout()
    {
        if ($this->isLoggedIn()) {
            $this->logSecurityEvent($this->session->get('user')['id'], 'logout');
        }
        $this->session->destroy();
    }

    public function isLoggedIn()
    {
        return $this->session->has('user');
    }

    public function getUser()
    {
        return $this->session->get('user');
    }

    public function hasRole($role)
    {
        $user = $this->getUser();
        return $user && in_array($role, $user['roles']);
    }

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }
    public function isManager()
    {
        return $this->hasRole('manager');
    }
    public function isStaff()
    {
        return $this->hasRole('staff');
    }
    public function isCustomer()
    {
        return $this->hasRole('customer');
    }

    public function requireAuth($role = null)
    {
        if (!$this->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        if ($role && !$this->hasRole($role)) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
    }

    private function updateLastLogin($userId)
    {
        $sql = "UPDATE users SET updated_at = NOW() WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
    }

    private function logSecurityEvent($userId, $eventType, $details = [])
    {
        $sql = "INSERT INTO security_logs (user_id, event_type, ip_address, user_agent, created_at) 
                VALUES (?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $userId,
            $eventType,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    }
}
