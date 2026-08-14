/**
 * BDI-13 Patient Interface - Main JavaScript
 * Handles dark mode, language, form validation, questionnaire navigation, and UI interactions
 */

// ============================================
// Global State
// ============================================
const AppState = {
    currentQuestion: 1,
    totalQuestions: 13,
    answers: {},
    patientInfo: {},
    darkMode: false,
    startTime: null,
    timerInterval: null
};

// ============================================
// BDI-13 Questions Data
// ============================================
const BDI13Questions = [
    {
        id: 1,
        text: "Comment vous sentez-vous par rapport à vous-même ?",
        options: [
            { value: 0, text: "Je ne me sens pas comme un échec" },
            { value: 1, text: "Je sens que j'ai échoué plus que la moyenne des gens" },
            { value: 2, text: "En regardant ma vie, je ne vois que beaucoup d'échecs" },
            { value: 3, text: "Je sens que je suis un échec complet en tant que personne" }
        ]
    },
    {
        id: 2,
        text: "À quelle fréquence vous sentez-vous coupable ?",
        options: [
            { value: 0, text: "Je ne me sens pas particulièrement coupable" },
            { value: 1, text: "Je me sens coupable une bonne partie du temps" },
            { value: 2, text: "Je me sens assez coupable la plupart du temps" },
            { value: 3, text: "Je me sens coupable tout le temps" }
        ]
    },
    {
        id: 3,
        text: "Comment vous sentez-vous par rapport au fait d'être puni ?",
        options: [
            { value: 0, text: "Je ne sens pas que je suis puni" },
            { value: 1, text: "Je sens que je pourrais être puni" },
            { value: 2, text: "Je m'attends à être puni" },
            { value: 3, text: "Je sens que je suis puni" }
        ]
    },
    {
        id: 4,
        text: "Comment vous sentez-vous par rapport à vous-même ?",
        options: [
            { value: 0, text: "Je ne me sens pas déçu de moi-même" },
            { value: 1, text: "Je suis déçu de moi-même" },
            { value: 2, text: "Je suis dégoûté de moi-même" },
            { value: 3, text: "Je me déteste" }
        ]
    },
    {
        id: 5,
        text: "Avez-vous des pensées de vous faire du mal ?",
        options: [
            { value: 0, text: "Je n'ai aucune pensée de me faire du mal" },
            { value: 1, text: "J'ai des pensées de me faire du mal mais je ne passerais pas à l'acte" },
            { value: 2, text: "Je sens que je serais mieux mort" },
            { value: 3, text: "Je me tuerais si je le pouvais" }
        ]
    },
    {
        id: 6,
        text: "Comment vous sentez-vous par rapport aux pleurs ?",
        options: [
            { value: 0, text: "Je ne pleure pas plus que d'habitude" },
            { value: 1, text: "Je pleure plus que d'habitude" },
            { value: 2, text: "Je pleure tout le temps maintenant" },
            { value: 3, text: "J'avais l'habitude de pouvoir pleurer mais maintenant je ne peux pas pleurer même si je le veux" }
        ]
    },
    {
        id: 7,
        text: "Comment vous sentez-vous par rapport à votre irritabilité ?",
        options: [
            { value: 0, text: "Je ne suis pas plus irritable que d'habitude" },
            { value: 1, text: "Je suis plus irritable que d'habitude" },
            { value: 2, text: "Je suis irritable tout le temps" },
            { value: 3, text: "Je suis irritable même quand les gens essaient de m'aider" }
        ]
    },
    {
        id: 8,
        text: "Comment votre intérêt pour les autres a-t-il changé ?",
        options: [
            { value: 0, text: "Je n'ai pas perdu d'intérêt pour les autres" },
            { value: 1, text: "Je suis moins intéressé par les autres qu'avant" },
            { value: 2, text: "J'ai perdu la plupart de mon intérêt pour les autres" },
            { value: 3, text: "J'ai perdu tout intérêt pour les autres" }
        ]
    },
    {
        id: 9,
        text: "Comment vous sentez-vous par rapport à la prise de décisions ?",
        options: [
            { value: 0, text: "Je prends des décisions aussi bien qu'avant" },
            { value: 1, text: "Je remets plus qu'avant la prise de décisions" },
            { value: 2, text: "J'ai plus de difficulté à prendre des décisions qu'avant" },
            { value: 3, text: "Je ne peux plus du tout prendre de décisions" }
        ]
    },
    {
        id: 10,
        text: "Comment vous sentez-vous par rapport à votre apparence ?",
        options: [
            { value: 0, text: "Je ne sens pas que j'ai l'air pire qu'avant" },
            { value: 1, text: "Je m'inquiète de paraître peu attirant" },
            { value: 2, text: "Je sens qu'il y a des changements permanents dans mon apparence qui me font paraître peu attirant" },
            { value: 3, text: "Je crois que j'ai l'air laid" }
        ]
    },
    {
        id: 11,
        text: "Comment s'est passée votre capacité de travail ?",
        options: [
            { value: 0, text: "Je peux travailler aussi bien qu'avant" },
            { value: 1, text: "Cela demande un effort supplémentaire pour commencer à faire quelque chose" },
            { value: 2, text: "Je dois me pousser très fort pour faire quoi que ce soit" },
            { value: 3, text: "Je ne peux pas du tout travailler" }
        ]
    },
    {
        id: 12,
        text: "Comment avez-vous dormi ?",
        options: [
            { value: 0, text: "Je peux dormir aussi bien que d'habitude" },
            { value: 1, text: "Je ne dors pas aussi bien qu'avant" },
            { value: 2, text: "Je me réveille 1-2 heures plus tôt que d'habitude et j'ai du mal à me rendormir" },
            { value: 3, text: "Je me réveille plusieurs heures plus tôt qu'avant et je ne peux pas me rendormir" }
        ]
    },
    {
        id: 13,
        text: "Comment s'est passée votre appétit ?",
        options: [
            { value: 0, text: "Mon appétit n'est pas pire que d'habitude" },
            { value: 1, text: "Mon appétit n'est pas aussi bon qu'avant" },
            { value: 2, text: "Mon appétit est bien pire maintenant" },
            { value: 3, text: "Je n'ai plus d'appétit du tout" }
        ]
    }
];

// ============================================
// Utility Functions
// ============================================
function $(selector) {
    return document.querySelector(selector);
}

function $$(selector) {
    return document.querySelectorAll(selector);
}

function setCookie(name, value, days = 7) {
    const expires = new Date(Date.now() + days * 864e5).toUTCString();
    document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires + '; path=/';
}

function getCookie(name) {
    return document.cookie.split('; ').reduce((r, v) => {
        const parts = v.split('=');
        return parts[0] === name ? decodeURIComponent(parts[1]) : r;
    }, '');
}

function saveToLocalStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.warn('Local storage not available');
    }
}

function getFromLocalStorage(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.warn('Local storage not available');
        return null;
    }
}

function removeFromLocalStorage(key) {
    try {
        localStorage.removeItem(key);
    } catch (e) {
        console.warn('Local storage not available');
    }
}

// ============================================
// Dark Mode
// ============================================
function initDarkMode() {
    const savedMode = getCookie('dark_mode') || 'light';
    AppState.darkMode = savedMode === 'dark';
    applyDarkMode();
}

function toggleDarkMode() {
    AppState.darkMode = !AppState.darkMode;
    applyDarkMode();
    setCookie('dark_mode', AppState.darkMode ? 'dark' : 'light');
}

function applyDarkMode() {
    document.documentElement.setAttribute('data-theme', AppState.darkMode ? 'dark' : 'light');
    const toggleBtn = $('#darkModeToggle');
    if (toggleBtn) {
        toggleBtn.setAttribute('aria-label', AppState.darkMode ? 'Passer en mode clair' : 'Passer en mode sombre');
    }
}


// ============================================
// Toast Notifications
// ============================================
function showToast(message, type = 'info', duration = 3000) {
    const container = $('.toast-container') || createToastContainer();
    const toast = createToast(message, type);
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s forwards';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
    return container;
}

function createToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>',
        error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>',
        warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>'
    };

    toast.innerHTML = `
        <div class="toast-icon">${icons[type] || icons.info}</div>
        <div class="toast-content">
            <div class="toast-title">${type.charAt(0).toUpperCase() + type.slice(1)}</div>
            <div class="toast-message">${message}</div>
        </div>
        <button class="toast-close" aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    `;

    toast.querySelector('.toast-close').addEventListener('click', () => {
        toast.style.animation = 'slideOutRight 0.3s forwards';
        setTimeout(() => toast.remove(), 300);
    });

    return toast;
}

// ============================================
// Modal
// ============================================
function showModal(title, content, actions = []) {
    const backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop';
    
    const modal = document.createElement('div');
    modal.className = 'modal';
    
    modal.innerHTML = `
        <div class="modal-header">
            <h3 class="modal-title">${title}</h3>
            <button class="modal-close" aria-label="Close">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">${content}</div>
        <div class="modal-footer"></div>
    `;

    const footer = modal.querySelector('.modal-footer');
    actions.forEach(action => {
        const btn = document.createElement('button');
        btn.className = `btn btn-${action.type || 'primary'}`;
        btn.textContent = action.label;
        btn.onclick = () => {
            if (action.callback) action.callback();
            closeModal(backdrop);
        };
        footer.appendChild(btn);
    });

    backdrop.appendChild(modal);
    document.body.appendChild(backdrop);

    backdrop.querySelector('.modal-close').addEventListener('click', () => closeModal(backdrop));
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal(backdrop);
    });

    return backdrop;
}

function closeModal(backdrop) {
    backdrop.style.animation = 'fadeOut 0.3s forwards';
    setTimeout(() => backdrop.remove(), 300);
}

// ============================================
// Form Validation
// ============================================
function validateField(field) {
    const value = field.value.trim();
    const isRequired = field.hasAttribute('required');
    const fieldType = field.type;
    const fieldName = field.name || field.id;

    let isValid = true;
    let errorMessage = '';

    if (isRequired && !value) {
        isValid = false;
        errorMessage = 'Ce champ est obligatoire';
    }

    if (value) {
        if (fieldType === 'email') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Veuillez entrer une adresse email valide';
            }
        }

        if (fieldType === 'tel') {
            const phoneRegex = /^[\d\s\-\+\(\)]+$/;
            if (!phoneRegex.test(value)) {
                isValid = false;
                errorMessage = 'Veuillez entrer un numéro de téléphone valide';
            }
        }

        if (fieldName === 'age') {
            const age = parseInt(value);
            if (isNaN(age) || age < 0 || age > 120) {
                isValid = false;
                errorMessage = 'Veuillez entrer un âge valide (0-120)';
            }
        }
    }

    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

function updateFieldValidation(field, isValid, errorMessage) {
    const formGroup = field.closest('.form-group');
    let errorElement = formGroup.querySelector('.error-message');
    let successElement = formGroup.querySelector('.success-message');

    if (!isValid) {
        field.classList.add('input-error');
        field.classList.remove('input-success');
        
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'error-message';
            errorElement.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v4M12 16h.01"/>
                </svg>
                <span></span>
            `;
            formGroup.appendChild(errorElement);
        }
        errorElement.querySelector('span').textContent = errorMessage;
        errorElement.style.display = 'flex';

        if (successElement) {
            successElement.style.display = 'none';
        }
    } else {
        field.classList.remove('input-error');
        field.classList.add('input-success');
        
        if (errorElement) {
            errorElement.style.display = 'none';
        }

        if (!successElement && field.value.trim()) {
            successElement = document.createElement('div');
            successElement.className = 'success-message';
            successElement.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
                <span>Valide</span>
            `;
            formGroup.appendChild(successElement);
        }
        if (successElement) {
            successElement.style.display = 'flex';
        }
    }
}

function validateForm(form) {
    const fields = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });

    return isValid;
}

// ============================================
// Questionnaire Functions
// ============================================
function loadQuestion(questionNumber) {
    const question = BDI13Questions[questionNumber - 1];
    if (!question) return;

    AppState.currentQuestion = questionNumber;
    updateProgress();
    renderQuestion(question);
    updateStepper();
    saveProgress();
}

function renderQuestion(question) {
    const questionCard = $('.question-card');
    if (!questionCard) return;

    const savedAnswer = AppState.answers[question.id];

    questionCard.innerHTML = `
        <div class="question-card-header">
            <div class="question-number-badge">${question.id}</div>
            <div class="question-progress-text">Question ${question.id} sur ${AppState.totalQuestions}</div>
        </div>
        <h2 class="question-text">${question.text}</h2>
        <div class="answer-options">
            ${question.options.map((option, index) => `
                <div class="answer-option ${savedAnswer === option.value ? 'selected' : ''}" data-value="${option.value}">
                    <input type="radio" name="question_${question.id}" id="option_${question.id}_${index}" value="${option.value}" ${savedAnswer === option.value ? 'checked' : ''}>
                    <label for="option_${question.id}_${index}">${option.text}</label>
                </div>
            `).join('')}
        </div>
        <div class="question-navigation">
            <button class="btn btn-outline" id="prevBtn" ${question.id === 1 ? 'disabled' : ''}>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 4l-6 6 6 6M4 10h12"/>
                </svg>
                Précédent
            </button>
            <button class="btn btn-primary" id="nextBtn" ${!savedAnswer ? 'disabled' : ''}>
                ${question.id === AppState.totalQuestions ? 'Réviser les réponses' : 'Question suivante'}
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 10h12M10 4l6 6-6 6"/>
                </svg>
            </button>
        </div>
        <div class="keyboard-hint">
            <span class="keyboard-key">1-4</span> pour sélectionner une réponse
            <span class="keyboard-key">Entrée</span> pour continuer
        </div>
    `;

    attachQuestionListeners(question);
}

function attachQuestionListeners(question) {
    const options = $$('.answer-option');
    const nextBtn = $('#nextBtn');
    const prevBtn = $('#prevBtn');

    options.forEach(option => {
        option.addEventListener('click', () => {
            const value = parseInt(option.dataset.value);
            selectAnswer(question.id, value);
        });

        const radio = option.querySelector('input[type="radio"]');
        radio.addEventListener('change', () => {
            const value = parseInt(radio.value);
            selectAnswer(question.id, value);
        });
    });

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            if (question.id === AppState.totalQuestions) {
                window.location.href = 'review.php';
            } else {
                loadQuestion(question.id + 1);
            }
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (question.id > 1) {
                loadQuestion(question.id - 1);
            }
        });
    }

    // Keyboard navigation
    document.addEventListener('keydown', handleKeyboardNavigation);
}

function handleKeyboardNavigation(e) {
    const question = BDI13Questions[AppState.currentQuestion - 1];
    if (!question) return;

    // Number keys 1-4 for answers
    if (e.key >= '1' && e.key <= '4') {
        const optionIndex = parseInt(e.key) - 1;
        if (optionIndex < question.options.length) {
            selectAnswer(question.id, question.options[optionIndex].value);
        }
    }

    // Enter to go to next question
    if (e.key === 'Enter' && AppState.answers[question.id]) {
        if (question.id === AppState.totalQuestions) {
            window.location.href = 'review.php';
        } else {
            loadQuestion(question.id + 1);
        }
    }

    // Arrow keys for navigation
    if (e.key === 'ArrowRight' && AppState.answers[question.id]) {
        if (question.id < AppState.totalQuestions) {
            loadQuestion(question.id + 1);
        }
    }

    if (e.key === 'ArrowLeft' && question.id > 1) {
        loadQuestion(question.id - 1);
    }
}

function selectAnswer(questionId, value) {
    AppState.answers[questionId] = value;
    
    // Update UI
    const options = $$('.answer-option');
    options.forEach(option => {
        if (parseInt(option.dataset.value) === value) {
            option.classList.add('selected');
            option.querySelector('input[type="radio"]').checked = true;
        } else {
            option.classList.remove('selected');
        }
    });

    // Enable next button
    const nextBtn = $('#nextBtn');
    if (nextBtn) {
        nextBtn.disabled = false;
    }

    saveProgress();
}

function updateProgress() {
    const progressBar = $('.progress-bar');
    const progressPercentage = $('.progress-percentage');
    
    if (progressBar) {
        const percentage = (AppState.currentQuestion / AppState.totalQuestions) * 100;
        progressBar.style.width = percentage + '%';
    }

    if (progressPercentage) {
        const percentage = Math.round((AppState.currentQuestion / AppState.totalQuestions) * 100);
        progressPercentage.textContent = percentage + '%';
    }
}

function updateStepper() {
    const dots = $$('.stepper-dot');
    dots.forEach((dot, index) => {
        dot.classList.remove('active', 'completed');
        if (index + 1 === AppState.currentQuestion) {
            dot.classList.add('active');
        } else if (index + 1 < AppState.currentQuestion) {
            dot.classList.add('completed');
        }
    });
}

function saveProgress() {
    saveToLocalStorage('bdi13_answers', AppState.answers);
    saveToLocalStorage('bdi13_current_question', AppState.currentQuestion);
}

function loadProgress() {
    const savedAnswers = getFromLocalStorage('bdi13_answers');
    const savedQuestion = getFromLocalStorage('bdi13_current_question');

    if (savedAnswers) {
        AppState.answers = savedAnswers;
    }

    if (savedQuestion) {
        AppState.currentQuestion = savedQuestion;
    }
}

function clearProgress() {
    removeFromLocalStorage('bdi13_answers');
    removeFromLocalStorage('bdi13_current_question');
    AppState.answers = {};
    AppState.currentQuestion = 1;
}

// ============================================
// Patient Information Form
// ============================================
function initPatientForm() {
    const form = $('#patientForm');
    if (!form) return;

    const fields = form.querySelectorAll('input, select');
    fields.forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            if (field.classList.contains('input-error')) {
                validateField(field);
            }
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (validateForm(form)) {
            const formData = new FormData(form);
            const patientInfo = {};
            
            formData.forEach((value, key) => {
                patientInfo[key] = value;
            });

            AppState.patientInfo = patientInfo;
            saveToLocalStorage('bdi13_patient_info', patientInfo);

            // Submit to PHP backend
            try {
                const response = await fetch('patient-information.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showToast('Informations patient enregistrées avec succès', 'success');
                    
                    setTimeout(() => {
                        window.location.href = 'questionnaire.php';
                    }, 1000);
                } else {
                    showToast('Erreur lors de l\'enregistrement. Veuillez réessayer.', 'error');
                }
            } catch (error) {
                console.error('Erreur de soumission:', error);
                showToast('Erreur lors de l\'enregistrement. Veuillez réessayer.', 'error');
            }
        } else {
            showToast('Veuillez remplir correctement tous les champs obligatoires', 'error');
        }
    });
}

// ============================================
// Confirmation Dialog
// ============================================
function showConfirmDialog(message, onConfirm) {
    showModal(
        'Confirmer l\'action',
        `<p>${message}</p>`,
        [
            { label: 'Annuler', type: 'ghost', callback: () => {} },
            { label: 'Confirmer', type: 'primary', callback: onConfirm }
        ]
    );
}

// ============================================
// Initialize Application
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    // Initialize dark mode
    initDarkMode();
    const darkModeToggle = $('#darkModeToggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', toggleDarkMode);
    }

    // Page-specific initialization
    const currentPage = window.location.pathname.split('/').pop();

    switch (currentPage) {
        case 'patient-information.php':
            initPatientForm();
            break;
        case 'questionnaire.php':
            loadProgress();
            loadQuestion(AppState.currentQuestion);
            break;
        case 'review.php':
            initReviewPage();
            break;
        case 'success.php':
            clearProgress();
            break;
    }
});

// ============================================
// Review Page Functions
// ============================================
function initReviewPage() {
    loadProgress();
    renderReviewItems();
    updateReviewProgress();
}

function renderReviewItems() {
    const container = $('.review-container');
    if (!container) return;

    let html = '<div class="review-summary">';
    html += '<h2 class="review-summary-title">Réviser vos réponses</h2>';
    html += '<p class="review-summary-subtitle">Veuillez réviser vos réponses avant de les soumettre</p>';
    html += '</div>';

    BDI13Questions.forEach(question => {
        const answer = AppState.answers[question.id];
        const answerText = answer !== undefined ? question.options.find(o => o.value === answer)?.text : 'Non répondu';

        html += `
            <div class="review-item" data-question-id="${question.id}">
                <div class="review-item-header">
                    <div class="review-question-number">${question.id}</div>
                    <div class="review-question-text">${question.text}</div>
                    <button class="review-edit-btn" onclick="editQuestion(${question.id})" aria-label="Modifier la question ${question.id}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                </div>
                <div class="review-answer">
                    <span class="review-answer-highlight">${answerText}</span>
                </div>
            </div>
        `;
    });

    html += `
        <div class="form-actions">
            <button class="btn btn-outline" onclick="window.location.href='questionnaire.php'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 4l-6 6 6 6M4 10h12"/>
                </svg>
                Retour au questionnaire
            </button>
            <button class="btn btn-primary" onclick="submitAnswers()">
                Soumettre les réponses
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 10h12M10 4l6 6-6 6"/>
                </svg>
            </button>
        </div>
    `;

    container.innerHTML = html;
}

function editQuestion(questionId) {
    saveToLocalStorage('bdi13_edit_mode', 'true');
    window.location.href = `questionnaire.php?question=${questionId}`;
}

function updateReviewProgress() {
    const answeredCount = Object.keys(AppState.answers).length;
    const progress = (answeredCount / AppState.totalQuestions) * 100;

    const progressElement = $('.review-progress');
    if (progressElement) {
        progressElement.textContent = `${answeredCount} sur ${AppState.totalQuestions} questions répondues`;
    }
}

function submitAnswers() {
    const answeredCount = Object.keys(AppState.answers).length;
    
    if (answeredCount < AppState.totalQuestions) {
        showConfirmDialog(
            `Vous n'avez répondu qu'à ${answeredCount} questions sur ${AppState.totalQuestions}. Voulez-vous quand même soumettre ?`,
            () => {
                finalizeSubmission();
            }
        );
    } else {
        showConfirmDialog(
            'Êtes-vous sûr de vouloir soumettre vos réponses ? Vous ne pourrez plus les modifier après la soumission.',
            () => {
                finalizeSubmission();
            }
        );
    }
}

function finalizeSubmission() {
    // Calculate score
    const totalScore = Object.values(AppState.answers).reduce((sum, value) => sum + value, 0);
    
    // Save submission data
    const submissionData = {
        patientInfo: AppState.patientInfo,
        answers: AppState.answers,
        totalScore: totalScore,
        submittedAt: new Date().toISOString()
    };
    
    saveToLocalStorage('bdi13_submission', submissionData);
    
    showToast('Réponses soumises avec succès', 'success');
    
    setTimeout(() => {
        window.location.href = 'success.php';
    }, 1000);
}
