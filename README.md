# Psalm 873 Charities Inc. — Web Platform

> **A modern, responsive, and accessible charity website built for impact.**

```
📦 Version: 1.12.0
🎨 Theme: CleenHearts (Customized)
🌐 Domain: psalm873charities.org
📅 Last Updated: 2024
```

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Technology Stack](#-technology-stack)
- [Project Architecture](#-project-architecture)
- [Getting Started](#-getting-started)
- [Configuration](#-configuration)
- [Branding & Theming](#-branding--theming)
- [Component Documentation](#-component-documentation)
- [Development Guidelines](#-development-guidelines)
- [Performance & Optimization](#-performance--optimization)
- [Security Considerations](#-security-considerations)
- [Deployment](#-deployment)
- [Maintenance & Monitoring](#-maintenance--monitoring)
- [Troubleshooting](#-troubleshooting)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🎯 Overview

### Mission
Psalm 873 Charities Inc. is a non-profit organization dedicated to community empowerment, discipleship, relief services, and leadership development. This web platform serves as the primary digital touchpoint for donors, volunteers, beneficiaries, and partners.

### Key Features
- ✅ **Responsive Design**: Mobile-first, fully responsive across all breakpoints
- ✅ **Accessibility**: WCAG 2.1 AA compliant navigation and forms
- ✅ **Performance Optimized**: Critical CSS inlined, lazy-loaded assets, minimal CLS
- ✅ **SEO Ready**: Semantic HTML, structured data, optimized meta tags
- ✅ **Form Handling**: PHPMailer integration with spam protection and validation
- ✅ **Brand Consistency**: Centralized CSS variables for theming and maintenance
- ✅ **Modular Architecture**: Component-based CSS for scalability

### Target Audiences
| Audience | Primary Goals | Key Pages |
|----------|--------------|-----------|
| Donors | Donate, view impact, tax receipts | `/donate`, `/programs`, `/stories` |
| Volunteers | Apply, view opportunities, track hours | `/volunteer`, `/apply`, `/dashboard` |
| Beneficiaries | Access services, find resources | `/services`, `/resources`, `/contact` |
| Partners | Collaborate, view reports | `/partners`, `/reports`, `/about` |

---

## 💻 Technology Stack

### Frontend
```yaml
Core:
  - HTML5 (Semantic)
  - CSS3 (Custom Properties, Flexbox, Grid)
  - Vanilla JavaScript (ES6+)

Styling:
  - CSS Custom Properties (CSS Variables)
  - BEM-inspired naming convention
  - Mobile-first responsive design
  - CSS animations & transitions

Build Tools:
  - No build step (static CSS/JS for simplicity)
  - Optional: Sass/PostCSS for future enhancement

Libraries:
  - PHPMailer 6.x (form handling)
  - TinySlider / Owl Carousel (carousels)
  - Font Awesome 5 (icons)
  - Google Fonts (Quicksand, DM Sans, Castoro)
```

### Backend (Optional/Integrated)
```yaml
Server:
  - PHP 7.4+ (for form handling)
  - Apache/Nginx with mod_rewrite

Email:
  - SMTP via PHPMailer
  - Supports: Gmail, SendGrid, AWS SES, custom SMTP

Security:
  - CSRF tokens for forms
  - Input sanitization & validation
  - Rate limiting on submissions
```

### DevOps & Tooling
```yaml
Version Control: Git (GitHub/GitLab)
CI/CD: GitHub Actions / GitLab CI (optional)
Testing: Manual QA + Lighthouse CI
Monitoring: Google Analytics, UptimeRobot
```

---

## 🏗 Project Architecture

### Directory Structure
```
/psalm873-charities/
├── index.php                 # Homepage entry point
├── about.php                 # About Us page
├── contact.php               # Contact form page
├── volunteer.php             # Volunteer application
├── donate.php                # Donation processing
├── programs.php              # Programs listing
├── stories.php               # Impact stories
│
├── assets/
│   ├── css/
│   │   ├── cleenhearts.css   # Base theme (DO NOT EDIT)
│   │   └── psalm873-brand.css # Brand overrides (EDIT HERE)
│   │
│   ├── js/
│   │   ├── main.js           # Core interactions
│   │   ├── form-handler.js   # AJAX form submissions
│   │   └── mobile-nav.js     # Mobile menu logic
│   │
│   ├── images/
│   │   ├── logo/
│   │   ├── heroes/
│   │   ├── programs/
│   │   └── icons/
│   │
│   └── fonts/
│
├── includes/
│   ├── header.php            # Global header template
│   ├── footer.php            # Global footer template
│   ├── config.php            # Environment config
│   └── functions.php         # Helper functions
│
├── vendor/                   # Composer dependencies
│   └── phpmailer/
│
├── mail-handler.php          # Centralized form processor
├── .htaccess                 # Apache rewrites & security
├── robots.txt                # SEO crawling rules
├── sitemap.xml               # XML sitemap
└── README.md                 # This file
```

### CSS Architecture
```css
/* psalm873-brand.css — Brand Override Strategy */

/* 1. CSS Custom Properties (Single Source of Truth) */
:root {
  --p873-navy: #0C2244;        /* Primary brand color */
  --p873-gold: #B8960C;        /* Accent color */
  --p873-cream: #FFE9A0;       /* Background accent */
  /* ... 20+ brand variables ... */
}

/* 2. Section-Specific Overrides (Modular) */
.story-one { /* Our Story section */ }
.join-one {  /* CTA section */ }
.contact-one__form { /* Contact form */ }

/* 3. Responsive Utilities */
@media (max-width: 1199px) { /* Tablet */ }
@media (max-width: 767px) {  /* Mobile */ }
@media (max-width: 480px) {  /* Small Mobile */ }

/* 4. !important Usage Policy */
/* Only use !important when:
   - Overriding third-party theme defaults
   - Ensuring critical UX states (focus, active)
   - Document the reason in comments */
```

---

## 🚀 Getting Started

### Prerequisites
```bash
# Server Requirements
- PHP 7.4+ with OpenSSL, mbstring, and curl extensions
- MySQL 5.7+ (if using dynamic content)
- Apache with mod_rewrite OR Nginx with rewrite rules
- Composer (for PHPMailer dependency management)

# Local Development
- Node.js 16+ (optional, for tooling)
- Git
- Code editor (VS Code recommended with ESLint/Prettier)
```

### Installation

#### Option A: Production Deployment
```bash
# 1. Clone repository
git clone https://github.com/psalm873/charities-web.git
cd charities-web

# 2. Install PHP dependencies
composer install --no-dev --optimize-autoloader

# 3. Configure environment
cp includes/config.example.php includes/config.php
# Edit includes/config.php with your SMTP, database, and API keys

# 4. Set permissions
chmod 755 assets/uploads/
chmod 644 includes/config.php

# 5. Import database (if applicable)
mysql -u username -p database_name < sql/psalm873_schema.sql
```

#### Option B: Local Development
```bash
# 1. Clone and install dev dependencies
git clone https://github.com/psalm873/charities-web.git
cd charities-web
composer install

# 2. Start local server (PHP built-in)
php -S localhost:8000

# 3. Or use Docker (recommended)
docker-compose up -d
# Access at http://localhost:8080
```

### Verification Checklist
```bash
✅ Homepage loads without console errors
✅ Mobile navigation toggles correctly
✅ Contact form submits and shows success state
✅ All brand colors render correctly (navy, gold, cream)
✅ Lighthouse score > 90 for Performance, Accessibility, SEO
✅ Forms validate client-side and server-side
✅ No 404s in browser console or server logs
```

---

## ⚙️ Configuration

### Environment Configuration (`includes/config.php`)
```php
<?php
// Psalm 873 Charities — Environment Configuration
// NEVER commit real credentials to version control

return [
    'app' => [
        'name' => 'Psalm 873 Charities',
        'url' => getenv('APP_URL') ?: 'https://psalm873charities.org',
        'env' => getenv('APP_ENV') ?: 'production', // development, staging, production
    ],
    
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME'),
        'user' => getenv('DB_USER'),
        'pass' => getenv('DB_PASS'),
        'port' => getenv('DB_PORT') ?: 3306,
    ],
    
    'mail' => [
        'driver' => getenv('MAIL_DRIVER') ?: 'smtp',
        'host' => getenv('MAIL_HOST'),
        'port' => (int) getenv('MAIL_PORT') ?: 587,
        'username' => getenv('MAIL_USERNAME'),
        'password' => getenv('MAIL_PASSWORD'),
        'encryption' => getenv('MAIL_ENCRYPTION') ?: 'tls',
        'from_address' => getenv('MAIL_FROM_ADDRESS') ?: 'noreply@psalm873charities.org',
        'from_name' => getenv('MAIL_FROM_NAME') ?: 'Psalm 873 Charities',
    ],
    
    'security' => [
        'csrf_token' => $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)),
        'rate_limit' => [
            'window' => 3600, // 1 hour
            'max_requests' => 10, // per IP per window
        ],
    ],
];
```

### `.env` File Example (for Docker/CI)
```env
# Application
APP_ENV=production
APP_URL=https://psalm873charities.org
APP_DEBUG=false

# Database
DB_HOST=mysql
DB_NAME=psalm873_prod
DB_USER=app_user
DB_PASS=secure_password_here

# Mail (SendGrid Example)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.xxxxxxxxxxxxxx
MAIL_FROM_ADDRESS=noreply@psalm873charities.org
MAIL_FROM_NAME=Psalm 873 Charities

# Security
APP_KEY=base64:your_app_key_here
```

---

## 🎨 Branding & Theming

### Color System
```css
/* Primary Palette — Defined in :root */
:root {
  /* Core Brand Colors */
  --p873-navy: #0C2244;        /* Primary text, headers, accents */
  --p873-navy-rgb: 12, 34, 68; /* For rgba() usage */
  
  --p873-gold: #B8960C;        /* Primary accent, highlights */
  --p873-gold-rgb: 184, 150, 12;
  
  --p873-gold-bright: #D4A830; /* Hover states, CTAs */
  
  /* Neutral & Background Colors */
  --p873-cream: #FFE9A0;       /* Light backgrounds */
  --p873-steel: #4A6A9A;       /* Secondary text */
  --p873-white: #ffffff;
  
  /* Semantic Colors */
  --p873-success: #28a745;
  --p873-warning: #ffc107;
  --p873-error: #dc3545;
}
```

### Typography Scale
```css
:root {
  /* Font Families */
  --font-heading: "Quicksand", sans-serif;    /* Headings, buttons */
  --font-body: "DM Sans", sans-serif;         /* Body copy */
  --font-serif: "Castoro", serif;             /* Quotes, testimonials */
  
  /* Type Scale (modular) */
  --text-xs: 0.75rem;   /* 12px */
  --text-sm: 0.875rem;  /* 14px */
  --text-base: 1rem;    /* 16px */
  --text-lg: 1.125rem;  /* 18px */
  --text-xl: 1.25rem;   /* 20px */
  --text-2xl: 1.5rem;   /* 24px */
  --text-3xl: 1.875rem; /* 30px */
  --text-4xl: 2.25rem;  /* 36px */
  --text-5xl: 3rem;     /* 48px */
  
  /* Line Heights */
  --leading-none: 1;
  --leading-tight: 1.25;
  --leading-normal: 1.5;
  --leading-relaxed: 1.75;
}
```

### Adding New Brand Components
```css
/* 1. Define variables in :root (psalm873-brand.css) */
:root {
  --p873-new-accent: #NewHexCode;
  --p873-new-accent-rgb: R, G, B;
}

/* 2. Create component class with BEM naming */
.new-feature {
  background-color: var(--p873-new-accent);
  color: var(--p873-navy);
}

.new-feature__title {
  font-family: var(--font-heading);
  font-size: var(--text-2xl);
}

/* 3. Add responsive variants if needed */
@media (max-width: 767px) {
  .new-feature {
    padding: var(--space-sm);
  }
}

/* 4. Document usage in this README */
```

---

## 🧩 Component Documentation

### Navigation System
```html
<!-- Desktop Navigation (main-header) -->
<header class="main-header">
  <nav class="main-menu">
    <ul class="main-menu__list">
      <li class="dropdown">
        <a href="/programs">Programs</a>
        <ul>
          <li><a href="/programs/leadership">Leadership</a></li>
          <!-- ... -->
        </ul>
      </li>
    </ul>
  </nav>
</header>

<!-- Mobile Navigation (hamburger) -->
<button class="mobile-nav__btn" aria-label="Toggle menu">
  <span></span><span></span><span></span>
</button>
<div class="mobile-nav__wrapper">
  <!-- Cloned nav content -->
</div>
```

**JS Integration**:
```javascript
// assets/js/mobile-nav.js
class MobileNav {
  constructor() {
    this.btn = document.querySelector('.mobile-nav__btn');
    this.wrapper = document.querySelector('.mobile-nav__wrapper');
    this.body = document.body;
    this.init();
  }
  
  init() {
    this.btn?.addEventListener('click', () => this.toggle());
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') this.close();
    });
  }
  
  toggle() {
    const isOpen = this.wrapper.classList.toggle('active');
    this.btn.classList.toggle('active');
    this.body.classList.toggle('nav-open', isOpen);
    this.body.style.overflow = isOpen ? 'hidden' : '';
  }
  
  close() {
    this.wrapper.classList.remove('active');
    this.btn.classList.remove('active');
    this.body.classList.remove('nav-open');
    this.body.style.overflow = '';
  }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => new MobileNav());
```

### Form Handling Pattern
```php
// mail-handler.php — Centralized Form Processor
<?php
require_once 'vendor/autoload.php';
require_once 'includes/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class FormHandler {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
        $this->validateRequest();
    }
    
    private function validateRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        
        // CSRF Protection
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Invalid request');
        }
        
        // Rate Limiting
        $this->checkRateLimit();
    }
    
    public function process(array $data, string $formType): array {
        $mail = new PHPMailer(true);
        
        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = $this->config['mail']['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->config['mail']['username'];
            $mail->Password = $this->config['mail']['password'];
            $mail->SMTPSecure = $this->config['mail']['encryption'];
            $mail->Port = $this->config['mail']['port'];
            
            // Email Composition
            $mail->setFrom($this->config['mail']['from_address'], $this->config['mail']['from_name']);
            $mail->addAddress('info@psalm873charities.org');
            $mail->addReplyTo($data['email'], $data['name']);
            
            $mail->isHTML(true);
            $mail->Subject = "[$formType] New Submission";
            $mail->Body = $this->renderEmailTemplate($data, $formType);
            $mail->AltBody = strip_tags($mail->Body);
            
            $mail->send();
            return ['success' => true, 'message' => 'Submission received.'];
            
        } catch (Exception $e) {
            error_log("PHPMailer Error: {$mail->ErrorInfo}");
            return ['success' => false, 'message' => 'Service unavailable.'];
        }
    }
    
    // ... additional methods for validation, templating, logging
}
```

### Card Components (Reusable UI)
```html
<!-- Program Card Component -->
<article class="program-card" data-program-id="leadership">
  <div class="program-card__image">
    <img src="assets/images/programs/leadership.jpg" 
         alt="Leadership Development Program"
         loading="lazy"
         width="400" height="300">
  </div>
  
  <div class="program-card__content">
    <h3 class="program-card__title">
      <a href="/programs/leadership">Leadership & Development</a>
    </h3>
    
    <p class="program-card__excerpt">
      Empowering next-generation leaders through mentorship, training, and real-world experience.
    </p>
    
    <div class="program-card__meta">
      <span class="program-card__duration">12 Weeks</span>
      <span class="program-card__level">Intermediate</span>
    </div>
    
    <a href="/programs/leadership/apply" 
       class="program-card__btn cleenhearts-btn-two">
      Apply Now
    </a>
  </div>
</article>
```

```css
/* Program Card Styles (psalm873-brand.css) */
.program-card {
  display: grid;
  grid-template-rows: auto 1fr;
  border-radius: 20px;
  overflow: hidden;
  background: var(--p873-white);
  box-shadow: 0 4px 20px rgba(var(--p873-navy-rgb), 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.program-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 30px rgba(var(--p873-navy-rgb), 0.15);
}

.program-card__image {
  position: relative;
  overflow: hidden;
}

.program-card__image img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.program-card:hover .program-card__image img {
  transform: scale(1.05);
}

.program-card__content {
  padding: 24px;
}

.program-card__title {
  font-family: var(--font-heading);
  font-size: var(--text-xl);
  margin-bottom: 12px;
}

.program-card__title a {
  color: var(--p873-navy);
  text-decoration: none;
  background: linear-gradient(to right, currentColor 0%, currentColor 100%) 0 95%/0 1px no-repeat;
  transition: background-size 0.3s ease;
}

.program-card__title a:hover {
  background-size: 100% 1px;
}

.program-card__excerpt {
  color: var(--cleenhearts-text);
  margin-bottom: 20px;
  line-height: var(--leading-relaxed);
}

.program-card__meta {
  display: flex;
  gap: 16px;
  margin-bottom: 24px;
  font-size: var(--text-sm);
  color: var(--p873-steel);
}

.program-card__btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 100%;
}
```

---

## 📐 Development Guidelines

### CSS Best Practices
```css
/* ✅ DO: Use CSS variables for theming */
.button {
  background-color: var(--p873-gold);
  color: var(--p873-navy);
}

/* ❌ DON'T: Hardcode brand colors */
.button {
  background-color: #B8960C; /* Avoid */
}

/* ✅ DO: Use semantic class names */
.story-section__content--highlighted { }

/* ❌ DON'T: Use presentational or utility-only names */
.blue-text-big { }

/* ✅ DO: Mobile-first media queries */
.component {
  padding: 1rem;
}
@media (min-width: 768px) {
  .component {
    padding: 2rem;
  }
}

/* ❌ DON'T: Desktop-first overrides */
.component {
  padding: 2rem;
}
@media (max-width: 767px) {
  .component {
    padding: 1rem;
  }
}
```

### JavaScript Standards
```javascript
// ✅ Use modern ES6+ syntax
const FormValidator = {
  required: (field) => field.value.trim() !== '',
  email: (field) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value),
  
  validate(form) {
    const errors = [];
    
    // ... validation logic
    
    return {
      isValid: errors.length === 0,
      errors
    };
  }
};

// ✅ Use event delegation for dynamic content
document.addEventListener('click', (e) => {
  if (e.target.matches('.program-card__btn')) {
    // Handle program application
  }
});

// ❌ Avoid inline event handlers
// <button onclick="submitForm()"> ❌

// ✅ Use data attributes for behavior hooks
// <button data-action="submit-form"> ✅
```

### PHP Code Standards
```php
<?php
// ✅ Use strict types and return type declarations
declare(strict_types=1);

function sanitizeInput(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// ✅ Use prepared statements for database queries
$stmt = $pdo->prepare('SELECT * FROM volunteers WHERE email = :email');
$stmt->execute(['email' => $email]);

// ❌ Avoid direct variable interpolation in queries
// $sql = "SELECT * FROM volunteers WHERE email = '$email'"; // SQL Injection risk

// ✅ Log errors appropriately
error_log("Form submission error: " . $error->getMessage());

// ❌ Avoid exposing errors to users
// echo "Error: " . $error->getMessage(); // Information disclosure
```

### Git Workflow
```bash
# Branch Naming Convention
feature/add-volunteer-dashboard
fix/mobile-nav-scroll-bug
hotfix/email-validation-bypass
release/v1.12.0

# Commit Message Format (Conventional Commits)
feat(forms): add volunteer application multi-step wizard
fix(nav): resolve mobile menu z-index overlap on iOS
docs(readme): update deployment instructions for Docker
chore(deps): bump phpmailer to v6.8.0

# Pre-Push Checklist
[ ] All tests pass (if applicable)
[ ] Lighthouse audit > 90 on key pages
[ ] No console errors in browser dev tools
[ ] CSS changes validated against brand guidelines
[ ] PHP code reviewed for security vulnerabilities
```

---

## ⚡ Performance & Optimization

### Critical Rendering Path
```html
<!-- Inline Critical CSS for Above-the-Fold -->
<style>
  /* Critical CSS extracted via Puppeteer/Critical */
  .hero, .main-header, .topbar-one { ... }
</style>

<!-- Defer Non-Critical CSS -->
<link rel="preload" href="assets/css/psalm873-brand.css" as="style" onload="this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="assets/css/psalm873-brand.css"></noscript>

<!-- Optimize Images -->
<img src="hero.jpg" 
     srcset="hero-400w.jpg 400w, hero-800w.jpg 800w, hero-1200w.jpg 1200w"
     sizes="(max-width: 768px) 100vw, 800px"
     alt="Volunteers serving community"
     loading="lazy"
     width="1200" height="630">
```

### JavaScript Loading Strategy
```javascript
// assets/js/main.js — Entry Point
(function() {
  'use strict';
  
  // Load non-critical JS after page load
  window.addEventListener('load', () => {
    // Initialize carousels, animations, etc.
    initCarousels();
    initAnimations();
  });
  
  // Use Intersection Observer for lazy initialization
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        initComponent(entry.target);
        observer.unobserve(entry.target);
      }
    });
  });
  
  document.querySelectorAll('[data-lazy-init]').forEach(el => {
    observer.observe(el);
  });
})();
```

### Performance Budgets
| Metric | Target | Tool |
|--------|--------|------|
| First Contentful Paint | < 1.8s | Lighthouse |
| Largest Contentful Paint | < 2.5s | Lighthouse |
| Time to Interactive | < 3.8s | Lighthouse |
| Total Blocking Time | < 200ms | Lighthouse |
| Cumulative Layout Shift | < 0.1 | Lighthouse |
| Total Page Weight | < 2MB | WebPageTest |
| Critical CSS Size | < 14KB | Critical CSS extractor |

### Monitoring Setup
```yaml
# .lighthouserc.yml (for CI)
ci:
  collect:
    url:
      - https://psalm873charities.org/
      - https://psalm873charities.org/donate
      - https://psalm873charities.org/volunteer
    settings:
      preset: desktop
      chromeFlags: "--no-sandbox"
  
  assert:
    assertions:
      categories:performance: ["warn", {"minScore": 0.9}]
      categories:accessibility: ["error", {"minScore": 0.95}]
      categories:seo: ["error", {"minScore": 0.9}]
  
  upload:
    target: temporary-public-storage
```

---

## 🔒 Security Considerations

### Form Security
```php
// mail-handler.php — Security Layers
class FormSecurity {
    // 1. CSRF Protection
    public static function generateToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateToken(string $token): bool {
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
    
    // 2. Rate Limiting (Redis/Memcached recommended for production)
    public static function checkRateLimit(string $ip, int $limit = 10, int $window = 3600): bool {
        $key = "rate_limit:{$ip}";
        $count = (int) apcu_fetch($key);
        
        if ($count >= $limit) {
            return false;
        }
        
        apcu_store($key, $count + 1, $window);
        return true;
    }
    
    // 3. Input Sanitization
    public static function sanitize(array $input): array {
        return array_map(function($value) {
            if (is_array($value)) {
                return self::sanitize($value);
            }
            return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }, $input);
    }
    
    // 4. File Upload Validation (if applicable)
    public static function validateUpload(array $file, array $allowed = ['jpg', 'png', 'pdf'], int $maxSize = 5242880): bool {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        return in_array($ext, $allowed, true) && $file['size'] <= $maxSize;
    }
}
```

### HTTP Security Headers (.htaccess)
```apache
# Security Headers
<IfModule mod_headers.c>
    # Prevent MIME type sniffing
    Header set X-Content-Type-Options "nosniff"
    
    # Enable XSS filter
    Header set X-XSS-Protection "1; mode=block"
    
    # Prevent clickjacking
    Header always append X-Frame-Options "SAMEORIGIN"
    
    # Strict Transport Security (HSTS)
    Header set Strict-Transport-Security "max-age=31536000; includeSubDomains" env=HTTPS
    
    # Content Security Policy (CSP) - Start with report-only
    Header set Content-Security-Policy-Report-Only "default-src 'self'; script-src 'self' 'unsafe-inline' https://www.google-analytics.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self' https://psalm873charities.org;"
    
    # Referrer Policy
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Permissions Policy
    Header set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</IfModule>

# Block Sensitive Files
<FilesMatch "\.(env|config\.php|composer\.json|composer\.lock)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable Directory Listing
Options -Indexes
```

### Dependency Management
```bash
# Regularly audit dependencies
composer audit
npm audit --production

# Update dependencies with caution
composer update phpmailer/phpmailer --with-dependencies
npm update --save-prod

# Pin versions in composer.json
{
  "require": {
    "phpmailer/phpmailer": "^6.8",
    "ext-openssl": "*",
    "ext-mbstring": "*",
    "ext-curl": "*"
  },
  "config": {
    "audit": {
      "abandoned": "report"
    }
  }
}
```

---

## 🚢 Deployment

### Production Deployment Checklist
```bash
# Pre-Deployment
[ ] Run composer install --no-dev --optimize-autoloader
[ ] Minify CSS/JS (if build step added)
[ ] Generate and upload optimized images
[ ] Clear and warm application cache
[ ] Backup database and assets
[ ] Test in staging environment first

# Deployment Steps
# 1. Upload files (excluding dev dependencies)
rsync -avz --exclude='node_modules' --exclude='.git' \
  --exclude='vendor/*' --exclude='tests/' \
  ./ user@server:/var/www/psalm873charities/

# 2. Install production dependencies on server
ssh user@server "cd /var/www/psalm873charities && composer install --no-dev --optimize-autoloader"

# 3. Set permissions
ssh user@server "chown -R www-data:www-data /var/www/psalm873charities"
ssh user@server "find /var/www/psalm873charities -type d -exec chmod 755 {} \;"
ssh user@server "find /var/www/psalm873charities -type f -exec chmod 644 {} \;"

# 4. Clear caches
ssh user@server "rm -rf /var/www/psalm873charities/var/cache/*"

# 5. Verify deployment
curl -I https://psalm873charities.org | grep "200 OK"
```

### Docker Deployment (Recommended)
```dockerfile
# Dockerfile
FROM php:8.1-apache

# Install extensions
RUN docker-php-ext-install pdo_mysql opcache

# Enable Apache modules
RUN a2enmod rewrite headers expires

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

# Health check
HEALTHCHECK --interval=30s --timeout=3s \
  CMD curl -f http://localhost/ || exit 1

EXPOSE 80
CMD ["apache2-foreground"]
```

```yaml
# docker-compose.yml
version: '3.8'

services:
  web:
    build: .
    ports:
      - "8080:80"
    volumes:
      - ./assets/uploads:/var/www/html/assets/uploads
    environment:
      - APP_ENV=production
    depends_on:
      - mysql
    restart: unless-stopped

  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
      MYSQL_DATABASE: psalm873
      MYSQL_USER: ${DB_USER}
      MYSQL_PASSWORD: ${DB_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
      - ./sql:/docker-entrypoint-initdb.d
    restart: unless-stopped

  redis:
    image: redis:7-alpine
    restart: unless-stopped

volumes:
  mysql_data:
```

### Rollback Procedure
```bash
# 1. Identify last known good deployment
git tag --list | grep "^v" | tail -10

# 2. Checkout stable version
git checkout v1.11.5

# 3. Rebuild and redeploy
./deploy.sh --env=production --skip-tests

# 4. Verify rollback
curl -f https://psalm873charities.org/health || exit 1

# 5. Notify stakeholders
# (Integrate with Slack/PagerDuty for automated alerts)
```

---

## 🛠 Maintenance & Monitoring

### Health Check Endpoint (`/health`)
```php
<?php
// health.php — System diagnostics
header('Content-Type: application/json');

$checks = [
    'database' => checkDatabase(),
    'mail' => checkMailConnection(),
    'disk' => checkDiskSpace(),
    'memory' => checkMemoryUsage(),
];

$overall = array_reduce($checks, fn($carry, $item) => $carry && $item['ok'], true);

http_response_code($overall ? 200 : 503);

echo json_encode([
    'status' => $overall ? 'healthy' : 'degraded',
    'timestamp' => date('c'),
    'version' => '1.12.0',
    'checks' => $checks,
], JSON_PRETTY_PRINT);

function checkDatabase(): array {
    try {
        $pdo = new PDO(
            "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']}",
            $_ENV['DB_USER'],
            $_ENV['DB_PASS']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->query('SELECT 1');
        return ['ok' => true, 'latency_ms' => /* measure */];
    } catch (Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}

// ... other check functions
```

### Logging Strategy
```php
// includes/functions.php
function appLog(string $level, string $message, array $context = []): void {
    $logFile = __DIR__ . '/../var/log/app-' . date('Y-m-d') . '.log';
    
    $entry = json_encode([
        'timestamp' => date('c'),
        'level' => strtoupper($level),
        'message' => $message,
        'context' => $context,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ], JSON_UNESCAPED_SLASHES);
    
    file_put_contents($logFile, $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
    
    // Alert on critical errors
    if ($level === 'critical' && function_exists('mail')) {
        mail(
            'devops@psalm873charities.org',
            "[CRITICAL] Psalm 873 Alert",
            $message . "\n\nContext: " . json_encode($context),
            "From: noreply@psalm873charities.org\r\n"
        );
    }
}

// Usage
appLog('info', 'Form submitted', ['form' => 'volunteer', 'ip' => $_SERVER['REMOTE_ADDR']]);
appLog('error', 'Email send failed', ['error' => $e->getMessage()]);
```

### Backup Strategy
```bash
#!/bin/bash
# scripts/backup.sh — Automated daily backup

set -euo pipefail

BACKUP_DIR="/backups/psalm873/$(date +%Y-%m-%d)"
mkdir -p "$BACKUP_DIR"

# Database backup
mysqldump \
  --host="${DB_HOST}" \
  --user="${DB_USER}" \
  --password="${DB_PASS}" \
  --single-transaction \
  --quick \
  psalm873_prod | gzip > "$BACKUP_DIR/db.sql.gz"

# Assets backup
tar -czf "$BACKUP_DIR/assets.tar.gz" \
  -C /var/www/psalm873charities \
  assets/uploads assets/downloads

# Config backup (excluding secrets)
rsync -av \
  --exclude='config.php' \
  --exclude='*.key' \
  /var/www/psalm873charities/includes/ \
  "$BACKUP_DIR/config/"

# Upload to remote storage (S3 example)
aws s3 sync "$BACKUP_DIR" s3://psalm873-backups/daily/$(date +%Y-%m-%d)/ \
  --storage-class STANDARD_IA \
  --delete

# Retention: Keep 30 daily, 12 monthly, 5 yearly
find /backups/psalm873 -type d -mtime +30 -exec rm -rf {} \;

echo "Backup completed: $BACKUP_DIR"
```

### Monitoring Alerts
```yaml
# monitoring/alerts.yml (for Prometheus/Grafana)
groups:
- name: psalm873_alerts
  rules:
  - alert: HighErrorRate
    expr: rate(http_requests_total{status=~"5.."}[5m]) > 0.1
    for: 2m
    labels:
      severity: critical
    annotations:
      summary: "High HTTP 5xx error rate"
      description: "Error rate is {{ $value }} errors/sec"
      
  - alert: SlowResponseTime
    expr: histogram_quantile(0.95, rate(http_request_duration_seconds_bucket[5m])) > 2
    for: 5m
    labels:
      severity: warning
    annotations:
      summary: "Slow response times"
      description: "95th percentile latency is {{ $value }}s"
      
  - alert: DiskSpaceLow
    expr: (node_filesystem_avail_bytes / node_filesystem_size_bytes) < 0.1
    for: 10m
    labels:
      severity: warning
    annotations:
      summary: "Low disk space"
      description: "Disk usage is above 90%"
```

---

## 🔍 Troubleshooting

### Common Issues & Solutions

#### ❌ Form submissions not sending emails
```bash
# Diagnostic Steps:
1. Check mail-handler.php error logs:
   tail -f /var/log/php_errors.log | grep PHPMailer

2. Verify SMTP credentials:
   php -r "var_dump(getenv('MAIL_PASSWORD'));"

3. Test SMTP connection manually:
   openssl s_client -connect smtp.sendgrid.net:587 -starttls smtp

4. Check firewall rules:
   sudo ufw status | grep 587

# Common Fixes:
- Ensure MAIL_PASSWORD is an App Password (not account password) for Gmail
- Verify SPF/DKIM records for your domain
- Check if hosting provider blocks outbound SMTP (use SendGrid/AWS SES instead)
```

#### ❌ Mobile menu not working on iOS
```css
/* Known Issue: iOS Safari 100vh bug */
.mobile-nav__wrapper {
  height: 100vh; /* Fallback */
  height: 100dvh; /* Dynamic viewport height for iOS 15+ */
}

/* Also ensure body overflow is managed */
body.nav-open {
  position: fixed;
  width: 100%;
  overflow: hidden;
}
```

#### ❌ CSS changes not reflecting
```bash
# Clear browser cache (hard refresh):
Ctrl+Shift+R (Windows/Linux) or Cmd+Shift+R (Mac)

# Clear server cache (if using OPcache):
sudo systemctl restart php8.1-fpm

# Verify CSS file is being loaded:
# In browser dev tools → Network tab → Filter: psalm873-brand.css
# Check: Status 200, not 304 from cache

# Force cache busting in HTML:
<link rel="stylesheet" href="assets/css/psalm873-brand.css?v=<?php echo filemtime('assets/css/psalm873-brand.css'); ?>">
```

#### ❌ Slow page load on mobile
```javascript
// Audit with Lighthouse:
// Chrome DevTools → Lighthouse → Mobile preset

// Common fixes:
1. Optimize images:
   - Convert to WebP: <picture><source srcset="img.webp" type="image/webp"><img src="img.jpg"></picture>
   - Resize to display dimensions
   - Use loading="lazy" for below-fold images

2. Defer non-critical JS:
   <script src="analytics.js" defer></script>

3. Inline critical CSS:
   <!-- Use critical CSS extractor tool -->

4. Reduce third-party scripts:
   - Load analytics asynchronously
   - Remove unused widgets
```

### Debug Mode
```php
// Enable debug mode temporarily (NEVER in production)
// includes/config.php
'debug' => [
    'enabled' => filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN),
    'display_errors' => false, // Always false in production
    'log_level' => getenv('APP_DEBUG') ? 'debug' : 'error',
],

// Usage in code:
if ($config['debug']['enabled']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
```

---

## 🤝 Contributing

### Contribution Guidelines
We welcome contributions that align with our mission and technical standards.

#### Before Submitting a PR:
```bash
# 1. Create a feature branch
git checkout -b feature/your-feature-name

# 2. Make changes following our guidelines
# - CSS: Use variables, mobile-first, BEM naming
# - JS: ES6+, no global pollution, modular
# - PHP: Type declarations, prepared statements, logging

# 3. Test thoroughly
- [ ] Test on Chrome, Firefox, Safari, Edge
- [ ] Test on mobile (iOS Safari, Android Chrome)
- [ ] Run Lighthouse audit (score > 90)
- [ ] Validate forms with valid/invalid inputs
- [ ] Check accessibility with axe DevTools

# 4. Update documentation
- [ ] Update README if adding new features
- [ ] Document CSS variables in :root section
- [ ] Add JSDoc/PHPDoc for new functions

# 5. Submit PR with descriptive title and checklist
```

#### Code Review Checklist
```markdown
## PR Review Checklist

### Functionality
- [ ] Feature works as described in issue/ticket
- [ ] No regressions in existing functionality
- [ ] Edge cases handled (empty states, errors, loading)

### Code Quality
- [ ] Follows project coding standards
- [ ] No console errors or PHP warnings
- [ ] Proper error handling and logging
- [ ] Comments explain "why", not "what"

### Performance
- [ ] No unnecessary re-renders or layout thrashing
- [ ] Images optimized and lazy-loaded
- [ ] CSS/JS minified for production

### Accessibility
- [ ] Semantic HTML used appropriately
- [ ] ARIA labels for interactive elements
- [ ] Keyboard navigation works
- [ ] Color contrast meets WCAG AA

### Security
- [ ] No hardcoded secrets or credentials
- [ ] Input validated and sanitized
- [ ] CSRF tokens implemented for forms
- [ ] Output escaped to prevent XSS
```

### Reporting Issues
```markdown
## Bug Report Template

**Describe the bug**
A clear and concise description of what the bug is.

**To Reproduce**
Steps to reproduce the behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected behavior**
A clear and concise description of what you expected to happen.

**Screenshots**
If applicable, add screenshots to help explain your problem.

**Environment:**
 - Device: [e.g. iPhone 13, Desktop]
 - OS: [e.g. iOS 15.4, Windows 11]
 - Browser: [e.g. Safari 15.4, Chrome 102]
 - Version: [e.g. 1.12.0]

**Additional context**
Add any other context about the problem here.
```

---

## 📜 License

```
Psalm 873 Charities Inc. Web Platform
Copyright © 2024 Psalm 873 Charities Inc.

This software is proprietary and confidential. 
Unauthorized copying, modification, or distribution 
of this file, via any medium, is strictly prohibited.

For licensing inquiries, contact:
legal@psalm873charities.org

Third-Party Licenses:
- PHPMailer: LGPL-2.1 (https://github.com/PHPMailer/PHPMailer)
- Font Awesome: CC BY 4.0 (https://fontawesome.com/license)
- Google Fonts: SIL Open Font License
- CleenHearts Theme: [Refer to theme license]
```

---

## 📞 Support & Contact

### Internal Team
```yaml
Technical Lead: [Name] <tech-lead@psalm873charities.org>
DevOps: [Name] <devops@psalm873charities.org>
Content Manager: [Name] <content@psalm873charities.org>
```

### External Support
```yaml
Hosting Provider: [Provider Name] Support
Email: support@[provider].com
Phone: [Support Phone]

Domain Registrar: [Registrar Name]
2FA Enabled: ✅
Auto-Renewal: ✅
```

### Emergency Contacts
```yaml
Critical Bug / Downtime:
  - Primary: [Name] +1-XXX-XXX-XXXX
  - Secondary: [Name] +1-XXX-XXX-XXXX
  - Escalation: CTO <cto@psalm873charities.org>

Security Incident:
  - security@psalm873charities.org
  - PGP Key: [Link to public key]
```

---

> **✨ "Let the words of my mouth and the meditation of my heart be acceptable in your sight, O Lord, my rock and my redeemer." — Psalm 19:14**

*This platform is built to serve, empower, and glorify. May it be a light to those we serve.* 🙏