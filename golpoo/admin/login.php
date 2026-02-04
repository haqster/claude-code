<?php
/**
 * Golpoo Admin - Login Page
 */

require_once __DIR__ . '/../config/database.php';

// Redirect if already logged in as admin
if (isAdmin()) {
    redirect(SITE_URL . '/admin/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'ইমেইল ও পাসওয়ার্ড দিন';
    } else {
        $stmt = db()->prepare("SELECT * FROM users WHERE email = ? AND is_admin = 1 AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['is_admin'] = 1;

            setFlash('success', 'স্বাগতম, ' . $user['name']);
            redirect(SITE_URL . '/admin/');
        } else {
            $error = 'ইমেইল বা পাসওয়ার্ড ভুল';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন লগইন - <?php echo SITE_NAME; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">

    <style>
        body {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            padding: 2.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            width: 100%;
            max-width: 400px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo .logo-icon {
            font-size: 3rem;
            color: var(--primary);
        }

        .login-logo h1 {
            font-size: 1.5rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <div class="logo-icon"><i class="fas fa-spa"></i></div>
            <h1><?php echo SITE_NAME; ?></h1>
            <p style="color: var(--gray-600);">অ্যাডমিন প্যানেল</p>
        </div>

        <?php if ($error): ?>
        <div class="flash-message flash-error" style="margin-bottom: 1.5rem; padding: 0.75rem; border-radius: var(--radius-md);">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>ইমেইল</label>
                <input type="email" name="email" class="form-control" required
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       placeholder="admin@example.com">
            </div>

            <div class="form-group">
                <label>পাসওয়ার্ড</label>
                <input type="password" name="password" class="form-control" required
                       placeholder="আপনার পাসওয়ার্ড">
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                <i class="fas fa-sign-in-alt"></i> লগইন করুন
            </button>
        </form>

        <p style="text-align: center; margin-top: 1.5rem;">
            <a href="<?php echo SITE_URL; ?>" style="color: var(--gray-600);">
                <i class="fas fa-arrow-left"></i> সাইটে ফিরে যান
            </a>
        </p>
    </div>
</body>
</html>
