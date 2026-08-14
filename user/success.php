<?php
session_start();

// Initialize dark mode if not set
if (!isset($_SESSION['dark_mode'])) {
    $_SESSION['dark_mode'] = 'light';
}

// Clear session data after successful submission
unset($_SESSION['patient_info_filled']);
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?php echo $_SESSION['dark_mode']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumission Complétée | Portail Patient BDI-13</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/forms.css">
    <link rel="stylesheet" href="assets/css/questionnaire.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="nav-brand">
                    <a href="index.php" class="hospital-logo" style="text-decoration: none;">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="8" fill="#2563EB"/>
                            <path d="M20 8L28 20H24V32H16V20H12L20 8Z" fill="white"/>
                        </svg>
                    </a>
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
            <div class="success-page">
                <!-- Success Animation -->
                <div class="success-animation">
                    <svg viewBox="0 0 120 120">
                        <circle class="success-circle" cx="60" cy="60" r="45"/>
                        <path class="success-check" d="M35 60 L55 80 L85 40"/>
                    </svg>
                </div>

                <!-- Success Message -->
                <h2 class="success-title">Soumission Réussie !</h2>
                <p class="success-message">Vos réponses ont été soumises avec succès. Merci d'avoir complété le questionnaire BDI-13. Votre professionnel de santé examinera vos réponses et vous contactera avec les résultats.</p>

                <!-- Success Details -->
                <div class="success-details">
                    <div class="success-detail-item">
                        <span class="success-detail-label">Date de Soumission</span>
                        <span class="success-detail-value" id="submissionDate"><?php echo date('F j, Y'); ?></span>
                    </div>
                    <div class="success-detail-item">
                        <span class="success-detail-label">Heure de Soumission</span>
                        <span class="success-detail-value" id="submissionTime"><?php echo date('g:i A'); ?></span>
                    </div>
                    <div class="success-detail-item">
                        <span class="success-detail-label">Numéro de Référence</span>
                        <span class="success-detail-value" id="referenceNumber"><?php echo 'BDI-' . strtoupper(substr(md5(uniqid()), 0, 8)); ?></span>
                    </div>
                    <div class="success-detail-item">
                        <span class="success-detail-label">Statut</span>
                        <span class="badge badge-success">Soumis</span>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="alert alert-info" style="margin-top: var(--spacing-xl);">
                    <div class="alert-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4M12 8h.01"/>
                        </svg>
                    </div>
                    <div class="alert-content">
                        <h4 class="alert-title">Que se passe-t-il ensuite ?</h4>
                        <p class="alert-message">Vos réponses seront examinées par un professionnel de santé qualifié. Ils évalueront vos résultats et détermineront les étapes appropriées. Si vous avez des préoccupations, n'hésitez pas à contacter directement votre professionnel de santé.</p>
                    </div>
                </div>

                <!-- Emergency Notice -->
                <div class="alert alert-danger" style="margin-top: var(--spacing-lg);">
                    <div class="alert-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                    </div>
                    <div class="alert-content">
                        <h4 class="alert-title">Ressources d'Urgence</h4>
                        <p class="alert-message">Si vous présentez des symptômes graves ou êtes en crise, veuillez contacter les services d'urgence immédiatement ou appeler une ligne d'assistance crise dans votre région. Votre sécurité est la priorité.</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions-center" style="margin-top: var(--spacing-xl);">
                    <a href="index.php" class="btn btn-primary btn-large">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Retour à l'accueil
                    </a>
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
    <script>
        // Clear any remaining timer
        document.addEventListener('DOMContentLoaded', function() {
            if (window.timerInterval) {
                clearInterval(window.timerInterval);
            }
        });
    </script>
</body>
</html>
