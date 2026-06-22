<?php

/**
 * Core BaseController
 * Kompatibel: PHP 7.3+ — Query String routing mode
 */
abstract class BaseController
{
    // ─── View Renderer ───────────────────────────────────────

    protected function render($view, $data = [], $layout = 'main')
    {
        extract($data, EXTR_SKIP);

        $viewFile = VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("View not found: {$viewFile}");
        }

        if ($layout === 'none') {
            require $viewFile;
            return;
        }

        $layoutFile = VIEW_PATH . '/layouts/' . $layout . '.php';

        if (!file_exists($layoutFile)) {
            die("Layout not found: {$layoutFile}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }

    // ─── Redirect ────────────────────────────────────────────

    /**
     * Redirect ke route.
     * Contoh: $this->redirect('dashboard')
     *      => Location: index.php?url=dashboard
     */
    protected function redirect($path = '')
    {
        if ($path === '') {
            $url = APP_URL;
        } else {
            $url = APP_URL . '?url=' . ltrim($path, '/');
        }
        header("Location: {$url}");
        exit;
    }

    // ─── Flash Messages ──────────────────────────────────────

    protected function setFlash($type, $message)
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash()
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    // ─── Auth Helpers ─────────────────────────────────────────

    protected function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('login');
        }
    }

    protected function requireRole($roles)
    {
        $this->requireLogin();
        $roles = (array)$roles;
        if (!in_array($_SESSION['user']['role'], $roles, true)) {
            http_response_code(403);
            $this->render('errors/403', [], 'main');
            exit;
        }
    }

    protected function currentUser()
    {
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    // ─── Input Helpers ────────────────────────────────────────

    protected function get($key, $default = null)
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    protected function post($key, $default = null)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    // ─── URL Helper ───────────────────────────────────────────

    /**
     * Buat URL lengkap dari path route.
     * Contoh: url('products/create') => index.php?url=products/create
     */
    public static function url($path = '')
    {
        if ($path === '') return APP_URL;
        return APP_URL . '?url=' . ltrim($path, '/');
    }
}
