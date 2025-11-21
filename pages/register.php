<?php
session_start();
if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit;
}
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Bitte füllen Sie alle Felder aus.';
    } elseif ($password !== $confirm_password) {
        $error = 'Die Passwörter stimmen nicht überein.';
    } else {
        $users_file = '../config/database/users.json';
        $users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];

        if ($users === null) {
            $users = [];
        }

        $user_exists = false;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $user_exists = true;
                break;
            }
        }

        if ($user_exists) {
            $error = 'Ein Benutzer mit dieser E-Mail-Adresse existiert bereits.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $new_user = [
                'email' => $email,
                'password' => $hashed_password,
            ];
            $users[] = $new_user;
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT));
            header('Location: sign-in.php?registered=true');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialInsight - Registrieren</title>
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
                    <h2 class="login-title">Registrieren</h2>
                    <p class="login-sub">Erstelle deinen Account und starte durch!</p>
                    <?php if ($error): ?>
                        <div class="error-message" style="display: block; color: #ff4d4f; margin-bottom: 15px; text-align:center; background:rgba(255,0,0,0.08); border-radius:6px; padding:8px 0; font-weight:500;">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    <form id="register-form" method="POST" action="sign-up.php" class="login-form-modern">
                        <div class="login-field">
                            <label for="email">E-Mail-Adresse</label>
                            <div class="login-input-wrap">
                                <i class="fas fa-envelope"></i>
                                <input id="email" name="email" type="email" autocomplete="email" placeholder="max@beispiel.de" required>
                            </div>
                        </div>
                        <div class="login-field">
                            <label for="password">Passwort</label>
                            <div class="login-input-wrap">
                                <i class="fas fa-lock"></i>
                                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="login-field">
                            <label for="confirm_password">Passwort bestätigen</label>
                            <div class="login-input-wrap">
                                <i class="fas fa-lock"></i>
                                <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="login-btn">Account erstellen</button>
                    </form>
                    <div class="login-divider"><span>Oder</span></div>
                    <div class="login-social">
                        <button type="button" class="login-social-btn google"><i class="fab fa-google"></i> Google</button>
                        <button type="button" class="login-social-btn apple"><i class="fab fa-apple"></i> Apple</button>
                    </div>
                    <div class="login-register">
                        <span>Du hast bereits ein Konto?</span> <a href="sign-in.php">Anmelden</a>
                    </div>
                </div>
            </div>
        </div>
        <script src="../assets/js/script.js"></script>
</body>
</html>
