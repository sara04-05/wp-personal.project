# Medical Clinic WordPress Theme

A comprehensive, production-ready WordPress theme designed specifically for medical clinics and healthcare facilities. Built with accessibility, security, and user experience in mind.

## Features

### Core Functionality
- **Custom Post Types**: Doctors, Medical Services, Health Articles, Appointments
- **Patient Portal**: Secure patient dashboard with appointment management and medical records
- **Appointment Booking**: Integrated booking system with availability checking
- **Medical Tools**: Symptom checker, BMI calculator, online consultation, FAQ system
- **Security**: HIPAA-compliant security measures, input sanitization, encryption
- **Accessibility**: WCAG 2.1 compliant with ARIA labels, keyboard navigation, high contrast mode

### Technical Features
- **Responsive Design**: Mobile-first approach with Bootstrap 5 integration
- **Performance Optimized**: Lazy loading, caching, minification, database cleanup
- **SEO Ready**: Schema markup, meta tags, Open Graph, Twitter Cards
- **Custom Gutenberg Blocks**: Doctor cards, service displays, appointment CTAs
- **REST API Integration**: AJAX-powered forms and dynamic content
- **Multi-language Ready**: Translation-ready with .pot files

## Installation

1. **Download and Upload**
   - Download the theme zip file
   - Go to WordPress Admin > Appearance > Themes
   - Click "Add New" > "Upload Theme"
   - Choose the zip file and click "Install Now"

2. **Activate the Theme**
   - After installation, click "Activate"

3. **Install Required Plugins**
   - Contact Form 7 (for contact forms)
   - Advanced Custom Fields PRO (recommended for enhanced meta boxes)
   - WP Mail SMTP (for email functionality)

## Setup and Configuration

### 1. Theme Setup
After activation, the theme will automatically:
- Create custom post types and taxonomies
- Set up user roles (Patient, Doctor, Staff)
- Configure theme supports and features

### 2. Create Essential Pages
Create the following pages and assign the corresponding templates:

- **Patient Portal** (Template: Patient Portal)
- **Book Appointment** (Template: Book Appointment)
- **Contact** (Template: Contact)
- **Services** (Template: Services)
- **Doctors** (Template: Doctors)

### 3. Configure Theme Options
Go to **Appearance > Customize** to configure:
- Clinic information (address, phone, hours)
- Color scheme and branding
- Homepage sections
- Social media links

### 4. Set Up User Roles
The theme creates custom user roles:
- **Patient**: Access to patient portal
- **Doctor**: Access to doctor-specific features
- **Staff**: Administrative access

## Custom Post Types

### Doctors
- Add doctor profiles with specialties, experience, education
- Upload photos and credentials
- Link to available services

### Medical Services
- Create service listings with pricing and duration
- Categorize services by type
- Display on services page

### Health Articles
- Publish educational content
- SEO-optimized with schema markup
- Social sharing integration

### Appointments
- Managed through patient portal
- Email notifications
- Calendar integration

## Shortcodes

### [medical_clinic_appointment_form]
Displays the appointment booking form.

### [medical_clinic_doctor_list]
Shows a list of doctors with filtering options.

### [medical_clinic_services_grid]
Displays services in a grid layout.

### [medical_clinic_symptom_checker]
Interactive symptom checker tool.

### [medical_clinic_bmi_calculator]
BMI calculation tool.

### [medical_clinic_faq]
Collapsible FAQ section.

## Customization

### Theme Customizer
Access via **Appearance > Customize**:
- **Site Identity**: Logo, site title, tagline
- **Colors**: Primary, secondary, accent colors
- **Homepage Settings**: Hero section, featured content
- **Clinic Info**: Address, phone, hours, emergency contact

### Child Theme
For extensive customizations, create a child theme:

```php
<?php
// child-theme/functions.php
function child_theme_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'child_theme_enqueue_styles');
```

## Security Features

- **Input Sanitization**: All form inputs are sanitized
- **Nonces**: CSRF protection on all forms
- **Encryption**: Sensitive data encryption
- **Rate Limiting**: Prevents brute force attacks
- **Security Headers**: XSS and clickjacking protection

## Accessibility

- **WCAG 2.1 AA Compliant**
- **Keyboard Navigation**: Full keyboard accessibility
- **Screen Reader Support**: ARIA labels and semantic HTML
- **High Contrast Mode**: Improved visibility for visually impaired
- **Focus Management**: Clear focus indicators

## Performance

- **Lazy Loading**: Images and content loaded on demand
- **Caching**: Database query caching
- **Minification**: CSS and JS minification
- **CDN Ready**: Optimized for content delivery networks

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE11 (limited support)

## Development

### File Structure
```
medical-clinic-theme/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── inc/
│   ├── custom-post-types.php
│   ├── meta-boxes.php
│   ├── appointments.php
│   ├── patient-portal.php
│   ├── medical-tools.php
│   ├── security.php
│   ├── admin.php
│   ├── blocks.php
│   ├── schema.php
│   ├── accessibility.php
│   ├── performance.php
│   ├── seo.php
│   └── utilities.php
├── page-templates/
├── template-parts/
├── functions.php
├── index.php
├── style.css
├── screenshot.png
└── README.md
```

### Hooks and Filters

The theme provides numerous hooks for customization:

```php
// Custom appointment validation
add_filter('medical_clinic_validate_appointment', 'custom_validation');

// Custom patient data display
add_action('medical_clinic_patient_dashboard', 'custom_dashboard_content');

// Custom email templates
add_filter('medical_clinic_email_template', 'custom_email_template');
```

## Support

For support and documentation:
- Check the [Wiki](https://github.com/your-repo/medical-clinic-theme/wiki)
- Open issues on [GitHub](https://github.com/your-repo/medical-clinic-theme/issues)
- Contact: support@medicalclinic.com

## Changelog

### Version 1.0.0
- Initial release
- Core functionality implemented
- Security and accessibility features
- Custom post types and taxonomies
- Patient portal and appointment system

## License

This theme is licensed under the GPL v2 or later.

## Credits

- Bootstrap 5 for responsive framework
- Font Awesome for icons
- Google Fonts for typography
- WordPress Coding Standards followed

---

**Disclaimer**: This theme is designed for medical clinics but is not medical software. Always consult healthcare professionals for medical advice and treatment.