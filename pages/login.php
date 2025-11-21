<?php
session_start();
if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = 'Registrierung erfolgreich! Sie können sich jetzt anmelden.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Bitte geben Sie E-Mail und Passwort ein.';
    } else {
        $users_file = '../config/database/users.json';
        if (file_exists($users_file)) {
            $users = json_decode(file_get_contents($users_file), true);
            $user_found = false;
            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_email'] = $email;
                        $_SESSION['user_name'] = $user['name'] ?? $email;
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = 'Falsches Passwort.';
                    }
                    $user_found = true;
                    break;
                }
            }
            if (!$user_found) {
                $error = 'Benutzer mit dieser E-Mail-Adresse nicht gefunden.';
            }
        } else {
            $error = 'Keine Benutzer registriert.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialInsight - Anmeldung</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
</head>
<body>

        <div class="login-bg">
            <div class="login-center">
                <div class="login-card">
                    <div class="login-logo">
                        <img src="/favicon/favicon-32x32.png" alt="J&C Social Analysé Logo">
                        <span>J&C Social Analysé</span>
                    </div>
                    <h2 class="login-title">Anmelden</h2>
                    <p class="login-sub">Willkommen zurück! Bitte melde dich an.</p>
                    <?php if ($error): ?>
                        <div class="error-message" style="display: block; color: #ff4d4f; margin-bottom: 15px; text-align:center; background:rgba(255,0,0,0.08); border-radius:6px; padding:8px 0; font-weight:500;">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="success-message" style="display: block; color: #52c41a; margin-bottom: 15px; text-align:center; background:rgba(82,196,26,0.08); border-radius:6px; padding:8px 0; font-weight:500;">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    <form id="auth-form" method="POST" action="sign-in.php" class="login-form-modern">
                        <div class="login-field">
                            <label for="email">E-Mail-Adresse</label>
                            <div class="login-input-wrap">
                                <i class="fas fa-envelope"></i>
                                <input id="email" name="email" type="email" autocomplete="email" placeholder="name@beispiel.de" required>
                            </div>
                        </div>
                        <div class="login-field">
                            <label for="password">Passwort</label>
                            <div class="login-input-wrap">
                                <i class="fas fa-lock"></i>
                                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="••••••••" required>
                                <button type="button" id="toggle-password" class="toggle-password" aria-label="Passwort anzeigen"><i class="fas fa-eye" id="password-icon"></i></button>
                            </div>
                        </div>
                        <div class="login-options">
                            <label class="login-remember">
                                <input type="checkbox" id="remember" name="remember">
                                Angemeldet bleiben
                            </label>
                            <a href="#" class="login-forgot">Passwort vergessen?</a>
                        </div>
                        <button type="submit" class="login-btn">Anmelden</button>
                    </form>
                    <div class="login-divider"><span>Oder</span></div>
                    <div class="login-social">
                        <button type="button" class="login-social-btn google"><i class="fab fa-google"></i> Google</button>
                        <button type="button" class="login-social-btn apple"><i class="fab fa-apple"></i> Apple</button>
                    </div>
                    <div class="login-register">
                        <span>Noch kein Konto?</span> <a href="sign-up.php">Registrieren</a>
                            <span>Noch kein Konto?</span> <a href="sign-up.php">Registrieren</a>
                    </div>
                </div>
            </div>
        </div>
        <script src="../assets/js/script.js"></script>
</body>
</html>
