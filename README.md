# BDI-13 Patient Interface

A professional, hospital-grade web application for administering the Beck Depression Inventory (BDI-13) questionnaire to patients.

## Features

- **Clean Medical Design**: Premium hospital software aesthetic with calm, professional colors
- **Responsive Layout**: Works perfectly on desktop, laptop, tablet, and mobile devices
- **Dark Mode**: Built-in dark mode toggle for user comfort
- **Multi-language Support**: Language selector (English, Spanish, French)
- **Accessibility**: WCAG-friendly with keyboard navigation and high contrast
- **Smooth Animations**: Professional transitions and micro-interactions
- **Auto-save**: Progress automatically saved to local storage
- **Form Validation**: Real-time validation with animated feedback
- **Questionnaire Navigation**: One question at a time with progress tracking
- **Review System**: Allows patients to review and edit answers before submission
- **Emergency Resources**: Prominent crisis information throughout

## Technology Stack

- **PHP 8+**: Server-side logic
- **HTML5**: Semantic markup
- **CSS3**: Custom styling (no frameworks)
- **Vanilla JavaScript**: Client-side interactivity (no frameworks)
- **Poppins Font**: Modern typography

## Project Structure

```
bdi13-patient-interface/
├── assets/
│   ├── css/
│   │   ├── variables.css      # CSS variables and theme
│   │   ├── layout.css         # Layout and structure
│   │   ├── components.css     # Reusable UI components
│   │   ├── forms.css          # Form styling
│   │   ├── questionnaire.css  # Questionnaire-specific styles
│   │   ├── animations.css     # Animation definitions
│   │   └── responsive.css     # Responsive breakpoints
│   ├── js/
│   │   └── main.js            # Main JavaScript functionality
│   └── images/                # Image assets
├── includes/                  # PHP includes (if needed)
├── index.php                  # Home page
├── patient-information.php    # Patient information form
├── questionnaire.php           # Questionnaire interface
├── review.php                 # Review and edit answers
├── success.php                # Submission confirmation
└── README.md                  # This file
```

## Installation

1. **Copy the files** to your web server directory
2. **Ensure PHP 8+** is installed and configured
3. **Set proper permissions** on the directory
4. **Access the application** via your web browser

## Usage

1. **Home Page**: Patients start here and read the medical disclaimer
2. **Patient Information**: Collect basic patient details (name, age, gender, phone)
3. **Questionnaire**: 13 questions, one at a time, with 4 answer options each
4. **Review**: Patients can review and edit their answers
5. **Success**: Confirmation page with reference number

## Color Palette

- **Primary**: #2563EB (Blue)
- **Secondary**: #3B82F6 (Light Blue)
- **Background**: #F8FAFC (Light Gray)
- **Cards**: #FFFFFF (White)
- **Text**: #1E293B (Dark Gray)
- **Success**: #16A34A (Green)
- **Warning**: #F59E0B (Orange)
- **Danger**: #DC2626 (Red)

## BDI-13 Questions

The questionnaire includes 13 questions covering:
1. Self-perception of failure
2. Feelings of guilt
3. Feelings of punishment
4. Self-disappointment
5. Self-harm thoughts
6. Crying patterns
7. Irritability
8. Interest in others
9. Decision-making ability
10. Self-perception of appearance
11. Work ability
12. Sleep patterns
13. Appetite changes

## Accessibility Features

- Keyboard navigation support (1-4 keys for answers, Enter to continue, Arrow keys for navigation)
- Visible focus states
- High contrast ratios
- Large click areas for touch devices
- Screen reader friendly
- Reduced motion support

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Medical Disclaimer

This application includes a prominent medical disclaimer stating that the questionnaire is a screening tool only and does not replace professional medical diagnosis. Patients are advised to contact emergency services if experiencing severe symptoms or crisis.

## Security Notes

- Patient data is stored in local storage (client-side)
- For production use, implement proper server-side storage
- Add HTTPS for secure data transmission
- Implement proper authentication and authorization
- Add CSRF protection for form submissions

## Customization

### Changing Colors
Edit `assets/css/variables.css` to modify the color palette.

### Adding Questions
Edit the `BDI13Questions` array in `assets/js/main.js`.

### Modifying Text
Update text directly in the PHP files or implement a translation system.

## License

© 2026 All Rights Reserved

## Support

For issues or questions, please contact your development team or healthcare IT support.
