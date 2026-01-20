<!-- ✅ COPILOT PROMPT (USE AS-IS)

Role: You are a senior WordPress theme developer and full-stack engineer.
Goal: Build a fully custom, advanced Medical Clinic WordPress Theme from scratch (NO templates, NO page builders).
The theme must be production-ready, modular, well-commented, and follow WordPress coding standards.

🔹 THEME SCOPE & STRUCTURE

Create a custom WordPress theme that includes:

HTML5, CSS3, JavaScript (vanilla + optional AJAX)

PHP (WordPress theme development)

Responsive design

Accessibility best practices

Clean folder structure

Theme must include:

style.css

functions.php

index.php

header.php

footer.php

sidebar.php

front-page.php

page.php

single.php

single-doctor.php

single-medical_service.php

archive.php

archive-doctor.php

archive-medical_service.php

search.php

searchform.php

404.php

comments.php

/assets/css/

/assets/js/

/assets/images/

/template-parts/

🏥 CORE PAGES & FEATURES (MUST IMPLEMENT ALL)
1️⃣ Homepage (front-page.php)

Include these dynamic sections:

Hero section:

Clinic name (bloginfo)

Tagline

Background image/video

“Book Appointment” CTA

Emergency contact number

Quick Services Overview:

Loop from Medical Services Custom Post Type

Icons + descriptions

Doctor Availability Widget:

“Doctors available today”

Dynamic status (Available / Busy / On Leave)

Why Choose Us section:

Certified doctors

Modern equipment

24/7 support

Years of experience

Patient Testimonials slider (JS)

Clinic statistics:

Patients served

Doctors on staff

Years of operation

2️⃣ Services Page

Custom Post Type: Medical Services

Custom taxonomy: Service Categories

Each service page must include:

Description

Symptoms treated

Procedure overview

Cost estimate

Related doctors (WP_Query)

FAQ accordion (JS)

3️⃣ Doctors / Staff Page

Custom Post Type: Doctors

Custom taxonomy: Specialization

Doctor profile fields:

Photo

Specialization

Qualifications

Experience (years)

Available days/times

Languages spoken

Book Appointment button

Features:

Filter by specialization

Search by doctor name

Custom archive page

4️⃣ Appointment Booking System (ADVANCED)

Custom appointment form:

Patient name

Contact

Department

Doctor selection

Date & time picker

JavaScript validation

Prevent double booking

Store data securely

Email confirmation

Admin dashboard management

Logged-in patient appointment history

Doctor dashboard view

🧪 MEDICAL TOOLS & PORTALS
5️⃣ Online Consultation Page

Video call UI (mock or API-ready)

Upload medical reports

AJAX chat interface

6️⃣ Patient Portal

User roles:

Patient

Doctor

Admin

Features:

Medical history

Prescriptions

Lab results

Appointment history

7️⃣ Emergency & Alerts System

Emergency banner toggle in admin panel

Real-time notices:

Flu outbreak

COVID updates

Holiday closures

📄 INFORMATIONAL PAGES
8️⃣ About Page

Mission & vision

Timeline

Certifications & awards

Photo gallery

9️⃣ Blog / Health Articles

Custom Post Type: Health Articles

Categories by health topic

Author = doctor

Reading time indicator

Related posts

Medical disclaimer box

Pagination

Tags

Edit post links

🔟 FAQs Page

Accordion layout

Searchable

Grouped by department taxonomy

🧠 UX & SMART FEATURES

Symptom checker (logic-based JS)

AJAX smart search

Dark mode toggle

Accessibility controls (font size, contrast)

Multi-language ready

Sticky appointment button

🔐 SECURITY & PERFORMANCE

HIPAA-style privacy notice

Nonce validation on all forms

Role-based access control

Lazy loading images

Custom admin settings panel

🧩 WORDPRESS TECHNICAL REQUIREMENTS (MANDATORY)

You MUST implement ALL of the following:

add_theme_support():

post-thumbnails

title-tag

html5

custom-logo

post-formats

Custom menus (register_nav_menus)

Custom sidebars & widgets

Custom Gutenberg blocks:

Doctor cards

Appointment CTA

Medical stats

Custom page templates

body_class() usage

WordPress Loop

WP_Query (multiple examples)

Tags & categories

Search form & search results page

Pagination

bloginfo() usage

Custom archives

Custom 404 page

Custom post types

Custom taxonomies

Edit post links

Schema markup for medical SEO

Fully responsive CSS

JavaScript for UI interactions

🎯 OUTPUT EXPECTATION

Provide clean, commented PHP, CSS, and JS

Follow WordPress best practices

Modular and scalable architecture

Explain key sections briefly

Do NOT omit any feature listed above
 -->
<!-- 
 Great choice — a **Medical Clinic WordPress theme** is perfect for a custom, advanced project. Since you’re coding it yourself (not using templates), you can show real-world functionality and strong UX. Below are **well-structured ideas of what to add to the site**, organized by sections and features, from basic to advanced.

---

## 🏥 Core Pages & Sections

### 1. Homepage (High Priority)

Include these sections to make the clinic feel real and professional:

* **Hero Section**

  * Clinic name & tagline
  * “Book Appointment” CTA
  * Emergency contact number
  * Background image/video of clinic

* **Quick Services Overview**

  * Cards for major services (Cardiology, Pediatrics, Dental, etc.)
  * Icons + short descriptions

* **Doctor Availability Widget**

  * “Doctors available today”
  * Dynamic status (Available / Busy / On Leave)

* **Why Choose Us**

  * Certified doctors
  * Modern equipment
  * 24/7 support
  * Years of experience

* **Patient Testimonials**

  * Slider with patient reviews
  * Star ratings

* **Clinic Statistics**

  * Patients served
  * Doctors on staff
  * Years of operation

---

### 2. Services Page

Make this dynamic instead of static:

* Custom Post Type: **Medical Services**
* Each service page includes:

  * Description
  * Symptoms treated
  * Procedure overview
  * Cost estimate
  * Related doctors
  * FAQ accordion

**Example services:**

* General Checkups
* Pediatrics
* Dermatology
* Orthopedics
* Mental Health
* Lab Testing

---

### 3. Doctors / Staff Page

Custom Post Type: **Doctors**

Each doctor profile:

* Photo
* Specialization
* Qualifications
* Experience (years)
* Available days/times
* Languages spoken
* Book Appointment button

Bonus features:

* Filter by specialization
* Search by name

---

### 4. Appointment Booking System (Advanced)

This is a standout feature.

* Appointment form with:

  * Patient name & contact
  * Department
  * Doctor selection
  * Date & time picker
* Prevent double-booking
* Email confirmation
* Admin dashboard to manage appointments

Advanced:

* Logged-in patient appointment history
* Doctor dashboard view

---

## 🧪 Medical Tools & Features

### 5. Online Consultation Page

* Video call integration (mock UI or real API)
* Upload medical reports
* Chat system (AJAX-based)

---

### 6. Patient Portal (Very Advanced)

* User roles:

  * Patient
  * Doctor
  * Admin
* Features:

  * Medical history
  * Prescriptions
  * Lab results
  * Appointment history

---

### 7. Emergency & Alerts System

* Emergency banner toggle from admin panel
* Real-time notices:

  * Flu outbreak
  * COVID updates
  * Holiday closures

---

## 📄 Informational Pages

### 8. About the Clinic

* Mission & vision
* Timeline of clinic growth
* Certifications & awards
* Photo gallery

---

### 9. Blog / Health Articles

Custom Post Type: **Health Articles**

* Categories by health topic
* Author = doctor
* Reading time indicator
* Related articles
* Medical disclaimer box

---

### 10. FAQs Page

* Accordion-style questions
* Searchable FAQ system
* Organized by department

---

## 🧠 Smart & UX Features (Impressive)

* Symptom checker (basic logic-based)
* Smart search (AJAX)
* Dark mode toggle
* Accessibility mode (font size, contrast)
* Multi-language support
* Sticky appointment button

---

## 🔐 Security & Performance (Advanced Theme Quality)

* HIPAA-style privacy notice
* Secure forms with nonce validation
* Role-based access control
* Lazy loading for images
* Custom admin settings panel

---

## 🧩 Custom Theme Development Ideas

Since you’re coding everything:

* Custom Gutenberg blocks for:

  * Doctor cards
  * Appointment CTA
  * Medical stats
* Customizer options:

  * Clinic colors
  * Logo upload
  * Emergency banner toggle
* Schema markup for medical SEO
* Fully responsive design

---

## ⭐ Extra “Wow” Features (Optional)

* AI health chatbot (mock or real)
* Medication reminder system
* Interactive clinic map
* Online bill payment UI
* Health risk calculator

---

If you want, I can:

* Help you **structure the theme folders**
* Create **custom post types code**
* Design **database structure for appointments**
* Suggest **UI wireframe layouts**
* Help you **name your theme professionally**

Just tell me what level this project is for (college / portfolio / freelance / production). -->
