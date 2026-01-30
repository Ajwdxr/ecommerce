<?php

namespace App\Controllers;

/**
 * Base Controller
 * All controllers extend this class
 */
class Controller
{

    /**
     * Render a view with data
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function view(string $view, array $data = []): void
    {
        // Extract data to variables
        extract($data);

        // Build view path
        $viewPath = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            if (APP_DEBUG) {
                die("View not found: $viewPath");
            }
            http_response_code(500);
            require_once APP_PATH . '/Views/errors/500.php';
            exit;
        }

        // Include layout if exists
        $layoutPath = APP_PATH . '/Views/layouts/main.php';

        if (file_exists($layoutPath)) {
            // Capture view content
            ob_start();
            require_once $viewPath;
            $content = ob_get_clean();

            // Render with layout
            require_once $layoutPath;
        } else {
            require_once $viewPath;
        }
    }

    /**
     * Render admin view
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function adminView(string $view, array $data = []): void
    {
        // Check admin access
        if (!$this->isAdmin()) {
            flash('error', 'Unauthorized access');
            redirect('login');
        }

        extract($data);

        $viewPath = APP_PATH . '/Views/admin/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            if (APP_DEBUG) {
                die("View not found: $viewPath");
            }
            http_response_code(500);
            require_once APP_PATH . '/Views/errors/500.php';
            exit;
        }

        // Use admin layout
        $layoutPath = APP_PATH . '/Views/layouts/admin.php';

        if (file_exists($layoutPath)) {
            ob_start();
            require_once $viewPath;
            $content = ob_get_clean();
            require_once $layoutPath;
        } else {
            require_once $viewPath;
        }
    }

    /**
     * Return JSON response
     * @param mixed $data
     * @param int $status
     * @return void
     */
    protected function json($data, int $status = 200): void
    {
        json($data, $status);
    }

    /**
     * Get POST data
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    protected function input(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }

    /**
     * Get GET data
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    protected function query(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if user is admin
     * @return bool
     */
    protected function isAdmin(): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    /**
     * Get current user ID
     * @return int|null
     */
    protected function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Require authentication
     * @return void
     */
    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['intended_url'] = currentUrl();
            flash('error', 'Please login to continue');
            redirect('login');
        }
    }

    /**
     * Require admin role
     * @return void
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            flash('error', 'Unauthorized access');
            redirect('');
        }
    }

    /**
     * Validate CSRF token
     * @return bool
     */
    protected function validateCsrf(): bool
    {
        $token = $this->input('_token') ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!verifyCsrf($token)) {
            if (isAjax()) {
                $this->json(['error' => 'Invalid CSRF token'], 403);
            }
            flash('error', 'Invalid request. Please try again.');
            redirect($_SERVER['HTTP_REFERER'] ?? '');
        }
        return true;
    }

    /**
     * Handle file upload
     * @param string $field
     * @param string $destination
     * @return string|null
     */
    protected function uploadFile(string $field, string $destination): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $file = $_FILES[$field];

        // Validate file type
        if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
            flash('error', 'Invalid file type');
            return null;
        }

        // Validate file size
        if ($file['size'] > MAX_FILE_SIZE) {
            flash('error', 'File too large. Maximum size is 5MB');
            return null;
        }

        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $ext;

        // Create directory if not exists
        $uploadDir = UPLOAD_PATH . '/' . $destination;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move file
        $filepath = $uploadDir . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $destination . '/' . $filename;
        }

        return null;
    }
}
