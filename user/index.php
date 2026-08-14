<?php
session_start();

// Initialize dark mode if not set
if (!isset($_SESSION['dark_mode'])) {
    $_SESSION['dark_mode'] = 'light';
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?php echo $_SESSION['dark_mode']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionnaire Patient BDI-13 | Inventaire de Dépression de Beck</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="nav-brand">
                    <div class="hospital-logo">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="8" fill="#2563EB"/>
                            <path d="M20 8L28 20H24V32H16V20H12L20 8Z" fill="white"/>
                        </svg>
                    </div>
                    <div class="app-info">
                        <h1 class="app-name">BDI-13</h1>
                        <span class="app-subtitle">Inventaire de Dépression de Beck</span>
                    </div>
                </div>
                <div class="nav-controls">
                    <button id="darkModeToggle" class="icon-button" aria-label="Basculer le mode sombre" title="Basculer le mode sombre">
                        <svg class="sun-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"/>
                            <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                        </svg>
                        <svg class="moon-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="home-page">
                <div class="hero-section">
                    <div class="hero-content">
                        <div class="welcome-badge">
                            <span>Portail Patient</span>
                        </div>
                        <h2 class="welcome-title">Bienvenue dans le Questionnaire BDI-13</h2>
                        <p class="welcome-description">
                            L'Inventaire de Dépression de Beck (BDI-13) est un questionnaire d'auto-évaluation conçu pour mesurer la gravité de la dépression. Cet outil aide les professionnels de santé à comprendre votre état émotionnel et à fournir des soins appropriés.
                        </p>
                        
                        <!-- Medical Illustration -->
                        <div class="medical-illustration">
                            <svg width="400" height="300" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background Circle -->
                                <circle cx="200" cy="150" r="120" fill="#E0E7FF" opacity="0.5"/>
                                <circle cx="200" cy="150" r="90" fill="#C7D2FE" opacity="0.5"/>
                                
                                <!-- Doctor Figure -->
                                <rect x="160" y="80" width="80" height="100" rx="10" fill="#2563EB"/>
                                <rect x="170" y="90" width="60" height="40" rx="5" fill="white"/>
                                <circle cx="200" cy="110" r="15" fill="#3B82F6"/>
                                
                                <!-- Stethoscope -->
                                <path d="M185 130 Q175 150 185 170" stroke="#16A34A" stroke-width="3" fill="none"/>
                                <circle cx="185" cy="170" r="8" fill="#16A34A"/>
                                
                                <!-- Clipboard -->
                                <rect x="220" y="100" width="50" height="70" rx="5" fill="white" stroke="#2563EB" stroke-width="2"/>
                                <rect x="225" y="105" width="40" height="5" rx="2" fill="#2563EB"/>
                                <rect x="225" y="115" width="35" height="3" rx="1" fill="#94A3B8"/>
                                <rect x="225" y="122" width="35" height="3" rx="1" fill="#94A3B8"/>
                                <rect x="225" y="129" width="30" height="3" rx="1" fill="#94A3B8"/>
                                
                                <!-- Heart Rate Line -->
                                <path d="M50 200 L100 200 L110 180 L120 220 L130 200 L180 200" stroke="#DC2626" stroke-width="2" fill="none"/>
                                <path d="M220 200 L270 200 L280 180 L290 220 L300 200 L350 200" stroke="#DC2626" stroke-width="2" fill="none"/>
                            </svg>
                        </div>

                        <!-- Official Warning -->
                        <div class="warning-card">
                            <div class="warning-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="warning-content">
                                <h3>Avertissement Médical Important</h3>
                                <p>Ce questionnaire est un outil de dépistage uniquement et ne remplace pas un diagnostic médical professionnel. Les résultats doivent être examinés par un professionnel de santé qualifié. Si vous présentez des symptômes graves ou êtes en crise, veuillez contacter les services d'urgence immédiatement.</p>
                            </div>
                        </div>

                        <!-- Start Button -->
                        <div class="cta-section">
                            <a href="patient-information.php" class="btn btn-primary btn-large">
                                <span>Commencer le Questionnaire</span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 10h12M10 4l6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <span class="footer-name">Portail Patient BDI-13</span>
                    <span class="footer-copyright">© 2026 Tous droits réservés</span>
                </div>
                <div class="footer-links">
                    <a href="#" class="footer-link">Politique de confidentialité</a>
                    <a href="#" class="footer-link">Conditions d'utilisation</a>
                    <a href="#" class="footer-link">Contacter le support</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
