<?php

class AuthController {

    // -----------------------------------------------------------------------
    // Login
    // -----------------------------------------------------------------------

    public function showLogin(): void {
        if (isLoggedIn()) {
            redirect('/');
        }
        $this->render('auth/login', ['title' => 'Login']);
    }

    public function login(): void {
        if (!csrf_verify()) {
            flash('error', 'Invalid request. Please try again.');
            redirect('/login');
        }

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            flash('error', 'Please enter your email and password.');
            redirect('/login');
        }

        // Rate limiting via session (simple approach)
        $attempts  = $_SESSION['login_attempts']       ?? 0;
        $lastAttempt = $_SESSION['login_last_attempt'] ?? 0;

        if ($attempts >= 5 && (time() - $lastAttempt) < 900) {
            flash('error', 'Too many failed attempts. Please wait 15 minutes and try again.');
            redirect('/login');
        }

        $user = User::findByEmail($email);

        if (!$user || !User::verifyPassword($password, $user['password_hash'])) {
            $_SESSION['login_attempts']    = $attempts + 1;
            $_SESSION['login_last_attempt'] = time();
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }

        if (!$user['is_active']) {
            flash('error', 'Your account has been deactivated. Please contact support.');
            redirect('/login');
        }

        // Successful login
        unset($_SESSION['login_attempts'], $_SESSION['login_last_attempt']);
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'         => $user['id'],
            'email'      => $user['email'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
        ];

        User::updateLastLogin((int) $user['id']);

        redirect('/');
    }

    // -----------------------------------------------------------------------
    // Register
    // -----------------------------------------------------------------------

    public function showRegister(): void {
        if (isLoggedIn()) {
            redirect('/');
        }
        $this->render('auth/register', ['title' => 'Create Account']);
    }

    public function register(): void {
        if (!csrf_verify()) {
            flash('error', 'Invalid request. Please try again.');
            redirect('/register');
        }

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name']  ?? '');
        $email     = trim($_POST['email']      ?? '');
        $company   = trim($_POST['company']    ?? '');
        $phone     = trim($_POST['phone']      ?? '');
        $password  = $_POST['password']        ?? '';
        $confirm   = $_POST['password_confirm'] ?? '';

        $errors = $this->validateRegistration($firstName, $lastName, $email, $password, $confirm);

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            flash('old_email',      $email);
            flash('old_first_name', $firstName);
            flash('old_last_name',  $lastName);
            flash('old_company',    $company);
            flash('old_phone',      $phone);
            redirect('/register');
        }

        if (User::findByEmail($email)) {
            flash('error', 'An account with this email already exists.');
            redirect('/register');
        }

        $userId = User::create([
            'email'      => $email,
            'password'   => $password,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'company'    => $company,
            'phone'      => $phone,
        ]);

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'         => $userId,
            'email'      => $email,
            'first_name' => $firstName,
            'last_name'  => $lastName,
        ];

        flash('success', 'Welcome to Lane Guide! Your account has been created.');
        redirect('/');
    }

    private function validateRegistration(
        string $firstName, string $lastName,
        string $email, string $password, string $confirm
    ): array {
        $errors = [];

        if (empty($firstName)) $errors[] = 'First name is required.';
        if (empty($lastName))  $errors[] = 'Last name is required.';

        if (empty($email)) {
            $errors[] = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        return $errors;
    }

    // -----------------------------------------------------------------------
    // Forgot Password
    // -----------------------------------------------------------------------

    public function showForgotPassword(): void {
        $this->render('auth/forgot-password', ['title' => 'Reset Password']);
    }

    public function forgotPassword(): void {
        if (!csrf_verify()) {
            flash('error', 'Invalid request. Please try again.');
            redirect('/forgot-password');
        }

        $email = trim($_POST['email'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/forgot-password');
        }

        // Always show success to prevent email enumeration
        flash('success', 'If an account exists for that email, a reset link has been sent.');

        $user = User::findByEmail($email);
        if ($user) {
            $token     = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
            User::setResetToken((int) $user['id'], $token, $expiresAt);

            // In production, send email here via PHPMailer
            // For now, log the token for development
            error_log("Password reset token for {$email}: {$token}");
        }

        redirect('/forgot-password');
    }

    // -----------------------------------------------------------------------
    // Logout
    // -----------------------------------------------------------------------

    public function logout(): void {
        session_unset();
        session_destroy();
        redirect('/login');
    }

    // -----------------------------------------------------------------------
    // View helper
    // -----------------------------------------------------------------------

    private function render(string $view, array $data = []): void {
        extract($data);
        $viewFile = BASE_PATH . '/app/Views/' . $view . '.php';
        $layout   = BASE_PATH . '/app/Views/layouts/main.php';

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layout;
    }
}
