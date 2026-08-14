<?php
session_start();

// Initialize dark mode if not set
if (!isset($_SESSION['dark_mode'])) {
    $_SESSION['dark_mode'] = 'light';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['patient_info_filled'] = true;
    echo json_encode(['success' => true]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?php echo $_SESSION['dark_mode']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations Patient | Questionnaire BDI-13</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/forms.css">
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
            <div class="patient-info-page">
                <!-- Page Header -->
                <div class="page-header">
                    <h2 class="page-title">Informations Patient</h2>
                    <p class="page-subtitle">Veuillez fournir vos informations avant de commencer le questionnaire</p>
                </div>

                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="step active">
                        <div class="step-circle">1</div>
                        <span class="step-label">Informations</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
                        <div class="step-circle">2</div>
                        <span class="step-label">Questionnaire</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <span class="step-label">Révision</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <span class="step-label">Terminé</span>
                    </div>
                </div>

                <!-- Patient Information Card -->
                <div class="card card-elevated animate-fade-in-up">
                    <div class="card-header">
                        <h3 class="card-title">Détails Personnels</h3>
                        <p class="card-subtitle">Tous les champs marqués d'un * sont obligatoires</p>
                    </div>
                    <div class="card-body">
                        <form id="patientForm" class="form" novalidate>
                            <!-- Full Name -->
                            <div class="form-group">
                                <label for="fullName" class="required">Nom Complet</label>
                                <input 
                                    type="text" 
                                    id="fullName" 
                                    name="fullName" 
                                    required 
                                    placeholder="Entrez votre nom complet"
                                    autocomplete="name"
                                >
                            </div>

                            <!-- Age and Gender -->
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="age" class="required">Âge</label>
                                    <input 
                                        type="number" 
                                        id="age" 
                                        name="age" 
                                        required 
                                        min="0" 
                                        max="120"
                                        placeholder="Entrez votre âge"
                                        autocomplete="off"
                                    >
                                </div>
                                <div class="form-group">
                                    <label for="gender" class="required">Genre</label>
                                    <select id="gender" name="gender" required>
                                        <option value="">Sélectionner le genre</option>
                                        <option value="male">Homme</option>
                                        <option value="female">Femme</option>
                                        <option value="other">Autre</option>
                                        <option value="prefer_not_to_say">Préfère ne pas dire</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="form-group">
                                <label for="phone" class="required">Numéro de Téléphone</label>
                                <div class="input-with-icon">
                                    <span class="input-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                        </svg>
                                    </span>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        required 
                                        placeholder="Entrez votre numéro de téléphone"
                                        autocomplete="tel"
                                    >
                                </div>
                            </div>

                            <!-- Email (Optional) -->
                            <div class="form-group">
                                <label for="email">Adresse Email (Optionnel)</label>
                                <div class="input-with-icon">
                                    <span class="input-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                            <polyline points="22,6 12,13 2,6"/>
                                        </svg>
                                    </span>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        placeholder="Entrez votre adresse email"
                                        autocomplete="email"
                                    >
                                </div>
                                <span class="hint-message">Nous l'utiliserons uniquement pour vous envoyer une copie de vos résultats</span>
                            </div>

                            <!-- Medical Record Number (Optional) -->
                            <div class="form-group">
                                <label for="medicalRecordNumber">Numéro de Dossier Médical (Optionnel)</label>
                                <div class="input-with-icon">
                                    <span class="input-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <polyline points="14 2 14 8 20 8"/>
                                            <line x1="16" y1="13" x2="8" y2="13"/>
                                            <line x1="16" y1="17" x2="8" y2="17"/>
                                            <polyline points="10 9 9 9 8 9"/>
                                        </svg>
                                    </span>
                                    <input 
                                        type="text" 
                                        id="medicalRecordNumber" 
                                        name="medicalRecordNumber" 
                                        placeholder="Entrez votre numéro de dossier médical"
                                        autocomplete="off"
                                    >
                                </div>
                                <span class="hint-message">Si vous en avez un de votre professionnel de santé</span>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-actions">
                                <a href="index.php" class="btn btn-outline">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M10 4l-6 6 6 6M4 10h12"/>
                                    </svg>
                                    Retour à l'accueil
                                </a>
                                <button type="submit" class="btn btn-primary btn-large">
                                    Continuer vers le questionnaire
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 10h12M10 4l6 6-6 6"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Privacy Notice -->
                <div class="alert alert-info animate-fade-in" style="margin-top: var(--spacing-xl);">
                    <div class="alert-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4M12 8h.01"/>
                        </svg>
                    </div>
                    <div class="alert-content">
                        <h4 class="alert-title">Notice de Confidentialité</h4>
                        <p class="alert-message">Vos informations sont collectées uniquement dans le but de ce dépistage de dépression et seront traitées conformément aux normes de confidentialité médicale. Vos réponses sont confidentielles.</p>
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
