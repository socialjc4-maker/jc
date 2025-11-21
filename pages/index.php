<?php
session_start();
if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J-C-Social Media Analyse & Tracking Tool</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="../favicon/favicon-32x32.png" alt="Logo">
                <span>J-C-Social Media Analyse</span>
            </div>
            <nav class="main-nav">
                <ul class="nav-list">
                    <li class="nav-item"><a href="#features">Features</a></li>
                    <li class="nav-item"><a href="#pricing">Preise</a></li>
                    <li class="nav-item"><a href="#testimonials">Kunden</a></li>
                    <li class="nav-item"><a href="#contact">Kontakt</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="sign-in.php" class="btn btn-primary">Login</a>
                <a href="sign-up.php" class="btn btn-secondary">Registrieren</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Willkommen bei J-C-Social Media Analyse</h1>
            <p>Optimieren Sie Ihre Social-Media-Strategie mit unseren leistungsstarken Analyse-Tools.</p>
            <div class="hero-buttons">
                <a href="#demo" class="btn btn-primary">Kostenlose Demo</a>
                <a href="#video" class="btn btn-secondary">Mehr erfahren</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h2>Unsere Funktionen</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <h3>Analyse</h3>
                    <p>Detaillierte Einblicke in Ihre Social-Media-Performance.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <h3>Engagement</h3>
                    <p>Verstehen Sie, wie Ihre Zielgruppe interagiert.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-comments"></i>
                    <h3>Sentiment</h3>
                    <p>Analysieren Sie die Stimmung Ihrer Community.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2>Kundenstimmen</h2>
            <div class="testimonials-grid">
                <div class="testimonial-item">
                    <p>"Ein großartiges Tool, das uns geholfen hat, unsere Reichweite zu steigern!"</p>
                    <span>- Julia M.</span>
                </div>
                <div class="testimonial-item">
                    <p>"Die Sentiment-Analyse ist unglaublich präzise und hilfreich."</p>
                    <span>- Markus W.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 J-C-Social Media Analyse. Alle Rechte vorbehalten.</p>
        </div>
    </footer>
</body>
</html>
