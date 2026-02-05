<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Sri Vaasan Browsing & E-Sevai Maiyam</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Base Styles & Variables - Match Previous Pages */
        :root {
            --primary: #1a5f7a;
            --primary-dark: #0d3b4d;
            --primary-light: #2a8fb5;
            --secondary: #ff7b54;
            --secondary-dark: #e86a3d;
            --accent: #57cc99;
            --accent-dark: #38a179;
            --light: #f8f9fa;
            --dark: #2d3436;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --gold: #ffd166;
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.08);
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 15px 40px rgba(0, 0, 0, 0.15);
            --transition-fast: all 0.3s ease;
            --transition: all 0.5s ease;
            --border-radius: 12px;
            --border-radius-lg: 20px;
             --whatsapp: #25D366; /* WhatsApp green */
        }
.toast-success {
    position: fixed;
    top: 100px;
    right: 30px;
    background-color: #28a745;
    color: #fff;
    padding: 18px 25px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 9999;
    animation: slideIn 0.5s ease, fadeOut 0.5s ease 4.5s forwards;
}

/* Animation */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--dark);
            overflow-x: hidden;
            background-color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 100px 0;
        }

        .section-title {
            font-size: 2.8rem;
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            font-weight: 700;
            color: var(--primary);
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 5px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--gray);
            margin-bottom: 60px;
            font-size: 1.2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .highlight {
            color: var(--secondary);
            position: relative;
            font-weight: 700;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background-color: rgba(255, 123, 84, 0.2);
            z-index: -1;
        }

        /* Navigation - Same as Other Pages */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 20px 0;
            transition: var(--transition-fast);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .navbar.scrolled {
            padding: 15px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            color: var(--primary);
            font-size: 1.8rem;
            font-weight: 800;
            text-decoration: none;
        }

        .logo i {
            margin-right: 12px;
            font-size: 2.2rem;
            color: var(--secondary);
            transition: var(--transition-fast);
        }

        .logo span {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }

        .logo .subtext {
            font-size: 0.8rem;
            color: var(--gray);
            display: block;
            margin-top: -5px;
            font-weight: 500;
        }

        .nav-menu {
            display: flex;
            list-style: none;
        }

        .nav-link {
            color: var(--primary);
            text-decoration: none;
            padding: 12px 25px;
            margin: 0 5px;
            border-radius: 50px;
            transition: var(--transition-fast);
            font-weight: 500;
            position: relative;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            border-radius: 3px;
            transition: var(--transition-fast);
        }

        .nav-link:hover {
            color: var(--secondary);
        }

        .nav-link:hover::before {
            width: 70%;
        }

        .nav-link.active {
            color: var(--secondary);
            font-weight: 600;
        }

        .nav-link.active::before {
            width: 70%;
        }

        /* Mobile Menu - Same as Other Pages */
        .hamburger {
            display: none;
            cursor: pointer;
            background: none;
            border: none;
            width: 30px;
            height: 30px;
            position: relative;
            z-index: 1001;
        }

        .hamburger span {
            display: block;
            width: 100%;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
            transition: var(--transition-fast);
            position: absolute;
            left: 0;
        }

        .hamburger span:nth-child(1) { top: 0; }
        .hamburger span:nth-child(2) { top: 50%; transform: translateY(-50%); }
        .hamburger span:nth-child(3) { bottom: 0; }

        .hamburger.active span:nth-child(1) {
            top: 50%;
            transform: translateY(-50%) rotate(45deg);
            background: var(--primary);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            bottom: 50%;
            transform: translateY(50%) rotate(-45deg);
            background: var(--primary);
        }

        @media (max-width: 768px) {
            .nav-menu {
                position: fixed;
                top: 0;
                left: -100%;
                width: 85%;
                max-width: 300px;
                height: 100vh;
                background: #ffffff;
                backdrop-filter: blur(20px);
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                transition: var(--transition);
                box-shadow: 5px 0 30px rgba(0, 0, 0, 0.15);
                z-index: 1000;
                padding: 90px 20px 40px;
                margin: 0;
                overflow-y: auto;
            }
            
            .nav-menu.active {
                left: 0;
            }
            
            .nav-menu li {
                width: 100%;
                margin-bottom: 10px;
                display: block;
            }
            
            .nav-link {
                margin: 0;
                font-size: 1.1rem;
                padding: 16px 20px;
                width: 100%;
                text-align: left;
                color: #2d3436;
                border: none;
                background: transparent;
                border-radius: 10px;
                transition: var(--transition-fast);
                display: flex;
                align-items: center;
                justify-content: flex-start;
                position: relative;
                overflow: hidden;
                font-weight: 500;
                border-left: 4px solid transparent;
            }
            
            .nav-link::before {
                display: none;
            }
            
            .nav-link:hover {
                background: #f0f7ff;
                color: var(--secondary);
                transform: translateX(5px);
                border-left-color: var(--secondary);
            }
            
            .nav-link.active {
                background: #e3f2fd;
                color: var(--secondary);
                font-weight: 600;
                transform: translateX(5px);
                border-left-color: var(--secondary);
            }
            
            .nav-link::after {
                content: '';
                position: absolute;
                right: 20px;
                width: 8px;
                height: 8px;
                border-right: 2px solid var(--primary-light);
                border-bottom: 2px solid var(--primary-light);
                transform: rotate(-45deg);
                transition: var(--transition-fast);
                opacity: 0.5;
            }
            
            .nav-link:hover::after,
            .nav-link.active::after {
                border-color: var(--secondary);
                transform: rotate(-45deg) translateX(2px);
                opacity: 1;
            }
            
            .hamburger {
                display: block;
                background: transparent;
                padding: 5px;
                border-radius: 5px;
                border: 2px solid var(--primary);
            }
            
            .hamburger span {
                background: var(--primary);
            }
            
            .hamburger.active {
                border-color: var(--secondary);
            }
            
            .hamburger.active span {
                background: var(--secondary);
            }
            
            .nav-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
            }
            
            .nav-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }

        /* Contact Hero Section */
        .contact-hero {
            padding: 180px 0 100px;
            background: linear-gradient(black,grey),url(https://i.pinimg.com/1200x/ac/8e/5c/ac8e5cb7ff21ce17f0132493231867a6.jpg);
             background-size: cover;
            background-blend-mode: multiply;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 12px 25px;
            border-radius: 50px;
            color: white;
            font-weight: 500;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-badge i {
            color: var(--gold);
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.8;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-contact-stats {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .contact-stat {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 25px 20px;
            border-radius: var(--border-radius);
            min-width: 200px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition-fast);
        }

        .contact-stat:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .contact-stat i {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 15px;
            display: block;
        }

        .contact-stat h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .contact-stat p {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Contact Main Section */
        .contact-main {
            background: var(--light);
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        /* Contact Info Side */
        .contact-info-side {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 50px;
            box-shadow: var(--shadow);
            height: fit-content;
        }

        .contact-info-side h2 {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .contact-info-side h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        .contact-details {
            margin-bottom: 40px;
        }

        .contact-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: flex-start;
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            transition: var(--transition-fast);
        }

        .contact-item:hover .contact-icon {
            background: var(--secondary);
            transform: scale(1.1);
        }

        .contact-text h4 {
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 1.3rem;
        }

        .contact-text p {
            color: var(--gray);
            margin-bottom: 5px;
        }

        .contact-text a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition-fast);
        }

        .contact-text a:hover {
            color: var(--secondary-dark);
            text-decoration: underline;
        }

        /* Working Hours */
        .working-hours {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            margin-top: 40px;
        }

        .working-hours h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hours-list {
            list-style: none;
        }

        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hours-list li:last-child {
            border-bottom: none;
        }

        .day {
            font-weight: 500;
        }

        .time {
            font-weight: 600;
        }

        .open-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(76, 217, 100, 0.2);
            color: #4cd964;
            padding: 12px 20px;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 20px;
            border: 2px solid rgba(76, 217, 100, 0.3);
        }

        /* Contact Form Side */
        .contact-form-side {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 50px;
            box-shadow: var(--shadow);
        }

        .contact-form-side h2 {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .contact-form-side h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        .contact-form-side p {
            color: var(--gray);
            margin-bottom: 30px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 500;
        }

        .required {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: var(--transition-fast);
            background: var(--light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary);
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 123, 84, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .form-submit {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .form-submit:hover {
            background: var(--secondary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 123, 84, 0.3);
        }

        .form-submit:active {
            transform: translateY(-1px);
        }

        /* Map Section */
        .map-section {
            background: white;
            padding: 0 0 100px;
        }

        .map-container {
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            height: 500px;
            position: relative;
        }

        .map-overlay {
            position: absolute;
            top: 30px;
            left: 30px;
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            max-width: 350px;
            z-index: 10;
        }

        .map-overlay h3 {
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .map-overlay p {
            color: var(--gray);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .map-overlay a {
            color: var(--secondary);
            font-weight: 500;
            text-decoration: none;
        }

        .map-overlay a:hover {
            text-decoration: underline;
        }

        .map-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* FAQ Section */
        .faq-section {
            background: var(--light);
        }

        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .faq-item.active {
            box-shadow: var(--shadow);
        }

        .faq-question {
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background: white;
            transition: var(--transition-fast);
        }

        .faq-item.active .faq-question {
            background: var(--primary);
            color: white;
        }

        .faq-question h3 {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .faq-icon {
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item.active .faq-answer {
            padding: 25px 30px;
            max-height: 500px;
        }

        /* CTA Section */
        .contact-cta {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            text-align: center;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: white;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary-dark);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 123, 84, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-5px);
        }

        /* Footer - Same as Other Pages */
        .footer {
            position: relative;
            color: white;
            padding: 80px 0 30px;
            overflow: hidden;
        }

        .footer-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            z-index: -2;
        }

        .footer-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 95, 122, 0.85);
            backdrop-filter: blur(1px);
            z-index: -1;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            z-index: 1;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 60px;
            position: relative;
            z-index: 1;
        }

        .footer-logo {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .footer-logo i {
            color: var(--secondary);
            margin-right: 12px;
        }

        .footer-logo span {
            background: linear-gradient(135deg, var(--gold), white);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .footer-about p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .footer-links h4,
        .footer-services h4,
        .footer-social h4 {
            color: white;
            margin-bottom: 25px;
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h4::after,
        .footer-services h4::after,
        .footer-social h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--secondary);
            border-radius: 3px;
        }

        .footer-links ul,
        .footer-services ul {
            list-style: none;
        }

        .footer-links li,
        .footer-services li {
            margin-bottom: 12px;
        }

        .footer-links a,
        .footer-services a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition-fast);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-links a:hover,
        .footer-services a:hover {
            color: var(--gold);
            transform: translateX(5px);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--secondary);
            transform: translateY(-5px);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-item-footer {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .contact-item-footer i {
            color: var(--gold);
            font-size: 1.2rem;
            margin-top: 5px;
        }

        .contact-item-footer h5 {
            color: white;
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .contact-item-footer p,
        .contact-item-footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .contact-item-footer a:hover {
            color: var(--gold);
        }

        .open-status-footer {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4cd964;
            font-weight: 500;
            padding: 12px 20px;
            background: rgba(76, 217, 100, 0.15);
            border-radius: var(--border-radius);
            border-left: 4px solid #4cd964;
            backdrop-filter: blur(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        .footer-bottom p:first-child {
            margin-bottom: 10px;
        }

        /* Animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-content h1 {
                font-size: 3.2rem;
            }
            
            .contact-container {
                gap: 40px;
            }
        }

        @media (max-width: 992px) {
            .section-title {
                font-size: 2.5rem;
            }
            
            .hero-content h1 {
                font-size: 2.8rem;
            }
            
            .contact-container {
                grid-template-columns: 1fr;
            }
            
            .contact-info-side,
            .contact-form-side {
                padding: 40px;
            }
            
            .cta-title {
                font-size: 2.3rem;
            }
            
            .map-overlay {
                max-width: 300px;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.3rem;
            }
            
            .hero-contact-stats {
                gap: 20px;
            }
            
            .contact-stat {
                min-width: calc(50% - 20px);
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .contact-info-side,
            .contact-form-side {
                padding: 30px;
            }
            
            .map-overlay {
                position: relative;
                top: 0;
                left: 0;
                max-width: 100%;
                margin-bottom: 20px;
            }
            
            .map-container {
                height: 400px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            section {
                padding: 80px 0;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .section-subtitle {
                font-size: 1.1rem;
                margin-bottom: 40px;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1.1rem;
            }
            
            .contact-stat {
                min-width: 100%;
            }
            
            .contact-item {
                flex-direction: column;
                text-align: center;
            }
            
            .contact-icon {
                margin: 0 auto;
            }
            
            .hours-list li {
                flex-direction: column;
                text-align: center;
                gap: 5px;
            }
        }

               /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 100px;
            right: 25px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 1.3rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 997;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(255, 123, 84, 0.4);
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 25px rgba(255, 123, 84, 0.6);
        }

         @media (max-width: 768px) {
             .back-to-top {
                bottom: 90px;
                right: 20px;
                width: 55px;
                height: 55px;
            }
              .whatsapp-float {
                width: 60px;
                height: 60px;
                font-size: 28px;
                bottom: 20px;
                right: 20px;
            }
         }

           @media (max-width: 576px) {
             .back-to-top {
                bottom: 85px;
                right: 15px;
                width: 50px;
                height: 50px;
                font-size: 1.1rem;
            }
            .whatsapp-float {
                width: 55px;
                height: 55px;
                font-size: 26px;
                bottom: 15px;
                right: 15px;
            }
           }

               /* WhatsApp Floating Button */
        .whatsapp-float {
            position: fixed;
            width: 65px;
            height: 65px;
            bottom: 25px;
            right: 25px;
            background-color: var(--whatsapp);
            color: white;
            border-radius: 50%;
            text-align: center;
            font-size: 30px;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            z-index: 998;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            animation: pulse 2s infinite;
        }

        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.6);
        }

        .whatsapp-float i {
            margin-top: 2px;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            }
            50% {
                box-shadow: 0 5px 25px rgba(37, 211, 102, 0.7);
            }
            100% {
                box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.html" class="logo">
                <i class="fas fa-globe"></i>
                <div>
                    <span>Sri Vaasan</span>
                    <div class="subtext">Browsing & E-Sevai Maiyam</div>
                </div>
            </a>
            <ul class="nav-menu">
                <li><a href="index.html" class="nav-link">Home</a></li>
                <li><a href="services.html" class="nav-link">Services</a></li>
            
                <li><a href="about.html" class="nav-link">About Us</a></li>
                <li><a href="contact.php" class="nav-link active">Contact</a></li>
            </ul>
            <button class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="nav-overlay"></div>

    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="container hero-content">
            <div class="hero-badge">
                <i class="fas fa-map-marker-alt"></i> 
                We're Here to Help You
            </div>
            
            <h1>Get in <span class="highlight">Touch</span> With Us</h1>
            <p>Have questions or need assistance? Reach out to us today. Our team is ready to help you with all your digital service needs in Kumbakonam.</p>
            
            <div class="hero-contact-stats">
                <div class="contact-stat">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Call Us Anytime</h3>
                    <p> +91 9944558484</p>
                </div>
                
                <div class="contact-stat">
                    <i class="fas fa-clock"></i>
                    <h3>Working Hours</h3>
                    <p>Mon-Sat: 8 AM - 9 PM</p>
                </div>
                
                <div class="contact-stat">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Visit Our Center</h3>
                    <p>Ramasamy Kovil East Street</p>
                </div>
                
                <div class="contact-stat">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Us</h3>
                    <p>srivaasanbrowsing@gmail.com</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Main Section -->
    <section class="contact-main">
        <div class="container">
            <div class="contact-container">
                <!-- Left Side - Contact Info -->
                <div class="contact-info-side animate-on-scroll">
                    <h2>Contact Information</h2>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Our Location</h4>
                                <p>1A, Ramasamy Kovil East Street</p>
                                <p>Kumbakonam - 612001</p>
                                <p>Tamil Nadu, India</p>
                                <a href="https://maps.google.com/?q=1A+Ramasamy+Kovil+East+Street+Kumbakonam" target="_blank">
                                    <i class="fas fa-directions"></i> Get Directions
                                </a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Phone Numbers</h4>
                                <p><strong>Primary:</strong> <a href="tel:+919876543210"> +91 9944558484</a></p>
                                <!-- <p><strong>Landline:</strong> <a href="tel:+914352123456">+91 4352 123456</a></p> -->
                                <p><strong>WhatsApp:</strong> <a href="https://wa.me/919876543210" target="_blank"> +91 9944558484</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Email Address</h4>
                                <p><strong>General Inquiries:</strong> <a href="mailto:srivaasanbrowsing@gmail.com">srivaasanbrowsing@gmail.com</a></p>
                                <!-- <p><strong>Service Support:</strong> <a href="mailto:support@srivasaan.com">support@srivasaan.com</a></p>
                                <p><strong>Document Services:</strong> <a href="mailto:docs@srivasaan.com">docs@srivasaan.com</a></p> -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="working-hours">
                        <h3><i class="fas fa-clock"></i> Working Hours</h3>
                        <ul class="hours-list">
                            <li>
                                <span class="day">Monday - Saturday</span>
                                <span class="time">8:00 AM - 9:00 PM</span>
                            </li>
                            <li>
                                <span class="day">Sunday</span>
                                <span class="time">9:00 AM - 2:00 PM</span>
                            </li>
                            <li>
                                <span class="day">Public Holidays</span>
                                <span class="time">10:00 AM - 4:00 PM</span>
                            </li>
                        </ul>
                        <div class="open-status-badge" id="current-status">
                            <i class="fas fa-circle"></i> Now Open: 8:00 AM - 9:00 PM
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Contact Form -->
                <div class="contact-form-side animate-on-scroll">
                    <h2>Send Us a Message</h2>
                    <p>Have a question or need assistance? Fill out the form below and we'll get back to you within 24 hours.</p>
                    
                    <form id="contactForm" action="save_contact.php" method="POST">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address">
                        </div>
                        
                        <div class="form-group">
                            <label for="service" class="form-label">Service Interested In</label>
                            <select id="service" name="service" class="form-control">
                                <option value="">Select a service</option>
                                <option value="aadhar">Aadhar Card Services</option>
                                <option value="pan">PAN Card Services</option>
                                <option value="printing">Printing & Scanning</option>
                                <option value="internet">Internet & Computer</option>
                                <option value="photos">Passport Photos</option>
                                <option value="tnpsc">TNPSC Applications</option>
                                <option value="ssc">SSC Applications</option>
                                <option value="voter">Voter ID Services</option>
                                <option value="other">Other Services</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject <span class="required">*</span></label>
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="What is this regarding?" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-control" placeholder="Please describe your requirement in detail..." required></textarea>
                        </div>
                        
                        <button type="submit" class="form-submit">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Find Our <span class="highlight">Location</span></h2>
            <p class="section-subtitle animate-on-scroll">Visit us at our conveniently located center in the heart of Kumbakonam</p>
            
            <div class="map-container animate-on-scroll">
                <div class="map-overlay">
                    <h3><i class="fas fa-map-marker-alt"></i> Sri Vaasan Center</h3>
                    <p><i class="fas fa-location-arrow"></i> 1A, Ramasamy Kovil East Street, Kumbakonam - 612001</p>
                    <p><i class="fas fa-phone"></i> <a href="tel:+919876543210"> +91 9944558484</a></p>
                    <p><i class="fas fa-clock"></i> Mon-Sat: 8 AM - 9 PM | Sun: 9 AM - 2 PM</p>
                    <a href="https://maps.google.com/?q=1A+Ramasamy+Kovil+East+Street+Kumbakonam" target="_blank" style="margin-top: 10px; display: inline-block;">
                        <i class="fas fa-directions"></i> Open in Google Maps
                    </a>
                </div>
                <!-- Google Map Embed -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.772297475041!2d79.37770517506816!3d10.846172058137562!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a553e6f8f6b4b1f%3A0xb48b1d2a8a3c4a4d!2sKumbakonam%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1626256789012!5m2!1sen!2sin" 
                    class="map-iframe" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Frequently Asked <span class="highlight">Questions</span></h2>
            <p class="section-subtitle animate-on-scroll">Find quick answers to common questions about our services and contact process</p>
            
            <div class="faq-container">
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>What are your working hours?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We are open Monday to Saturday from 8:00 AM to 9:00 PM, and on Sundays from 9:00 AM to 2:00 PM. We also operate on public holidays from 10:00 AM to 4:00 PM.</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>Do I need an appointment to visit your center?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>No appointment is necessary for most services. You can walk in anytime during working hours. However, for bulk printing or specialized services, it's better to call in advance.</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>What documents do I need for Aadhar card services?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>For Aadhar services, please bring your original Aadhar card (if updating), proof of identity (PAN/Passport/Driving License), proof of address, and your mobile number for OTP verification.</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>How long does it take to process PAN card applications?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>PAN card processing typically takes 10-15 working days after application submission. We provide application tracking support to monitor your PAN card status.</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>Can you help with online exam form filling?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we specialize in TNPSC, SSC, bank exam, and other competitive exam form filling. We ensure accurate data entry, proper document upload, and payment processing.</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h3>What is your response time for email inquiries?</h3>
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We respond to all email inquiries within 24 hours. For urgent matters, please call us directly at  +91 9944558484.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="contact-cta">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <h2 class="cta-title">Ready to Get Started?</h2>
                <p class="cta-subtitle">Visit our center today or contact us now for all your digital service needs</p>
                
                <div class="cta-buttons">
                    <a href="tel:+919876543210" class="btn btn-primary">
                        <i class="fas fa-phone-alt"></i> Call Us Now
                    </a>
                    <a href="https://wa.me/919876543210" target="_blank" class="btn btn-secondary">
                        <i class="fab fa-whatsapp"></i> Message on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

     <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/919944558484?text=Hello%20Sri%20Vaasan%20Browsing%20Centre%2C%20I%20would%20like%20to%20know%20more%20about%20your%20services" class="whatsapp-float" target="_blank" style="text-decoration: none;">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Back to Top -->
    <button id="backToTop" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Footer -->
    <footer class="footer">
        <!-- Background Image with Blur Effect -->
        <div class="footer-bg"></div>
        <div class="footer-overlay"></div>
        
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="footer-logo">
                        <i class="fas fa-globe"></i>
                        <span>Sri Vaasan</span>
                    </div>
                    <p>Your trusted one-stop solution for all digital and document services in Kumbakonam since 2013. We pride ourselves on delivering fast, reliable, and affordable services to our community.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/919944558484" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> Services</a></li>
                        <li><a href="pricing.html"><i class="fas fa-chevron-right"></i> Pricing</a></li>
                        <li><a href="about.html"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-services">
                    <h4>Popular Services</h4>
                    <ul>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> Aadhar Card Services</a></li>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> TNPSC Applications</a></li>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> PAN Card Services</a></li>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> Bank Exam Forms</a></li>
                        <li><a href="services.html"><i class="fas fa-chevron-right"></i> Passport Photos</a></li>
                    </ul>
                </div>
                
                <div class="footer-social">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <div class="contact-item-footer">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h5>Address</h5>
                                <p>1A, Ramasamy Kovil East Street<br>Kumbakonam - 612001</p>
                            </div>
                        </div>
                        
                        <div class="contact-item-footer">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h5>Phone</h5>
                                <p><a href="tel:+919876543210"> +91 9944558484</a></p>
                                <!-- <p><a href="tel:+914352123456">+91 4352 123456</a></p> -->
                            </div>
                        </div>
                        
                        <div class="contact-item-footer">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h5>Working Hours</h5>
                                <p>Mon-Sat: 8:00 AM - 9:00 PM<br>Sunday: 9:00 AM - 2:00 PM</p>
                            </div>
                        </div>
                    </div>
                    <div class="open-status-footer" id="footer-status">
                        <i class="fas fa-circle"></i> <span id="current-status-footer">Now Open: 8:00 AM - 9:00 PM</span>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 Sri Vaasan Browsing & E-Sevai Maiyam. All rights reserved.</p>
                <p>Your trusted digital solution center in Kumbakonam | Designed with <i class="fas fa-heart" style="color: var(--secondary);"></i> for the community</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Mobile Menu Toggle
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');
            const navOverlay = document.querySelector('.nav-overlay');
            const navLinks = document.querySelectorAll('.nav-link');
            
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
                navOverlay.classList.toggle('active');
                document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : 'auto';
            });
            
            navOverlay.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
            
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    navOverlay.classList.remove('active');
                    document.body.style.overflow = 'auto';
                    
                    // Update active nav link
                    navLinks.forEach(item => item.classList.remove('active'));
                    link.classList.add('active');
                });
            });

            // Contact Form Submission
        

            // FAQ Toggle
            const faqQuestions = document.querySelectorAll('.faq-question');
            faqQuestions.forEach(question => {
                question.addEventListener('click', () => {
                    const faqItem = question.parentElement;
                    faqItem.classList.toggle('active');
                });
            });

            // Animate on scroll
            function animateOnScroll() {
                const elements = document.querySelectorAll('.animate-on-scroll');
                const windowHeight = window.innerHeight;
                
                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    
                    if (elementTop < windowHeight - 100) {
                        element.classList.add('animated');
                    }
                });
            }
            
            animateOnScroll();
            window.addEventListener('scroll', animateOnScroll);

            // Update open/closed status
            function updateOpenStatus() {
                const now = new Date();
                const hours = now.getHours();
                const minutes = now.getMinutes();
                const day = now.getDay();
                
                const statusElements = [
                    document.getElementById('current-status'),
                    document.getElementById('current-status-footer')
                ];
                
                let isOpen = false;
                let statusText = '';
                
                // Monday to Saturday: 8 AM to 9 PM
                if (day >= 1 && day <= 6) {
                    if (hours >= 8 && hours < 21) {
                        isOpen = true;
                        const closingTime = 21;
                        const remainingHours = closingTime - hours - (minutes > 0 ? 1 : 0);
                        const remainingMinutes = minutes > 0 ? 60 - minutes : 0;
                        statusText = `Open - Closes in ${remainingHours}h ${remainingMinutes}m`;
                    } else {
                        statusText = 'Currently Closed';
                    }
                }
                // Sunday: 9 AM to 2 PM
                else if (day === 0) {
                    if (hours >= 9 && hours < 14) {
                        isOpen = true;
                        const closingTime = 14;
                        const remainingHours = closingTime - hours - (minutes > 0 ? 1 : 0);
                        const remainingMinutes = minutes > 0 ? 60 - minutes : 0;
                        statusText = `Open - Closes in ${remainingHours}h ${remainingMinutes}m`;
                    } else {
                        statusText = 'Currently Closed';
                    }
                }
                
                // Update all status elements
                statusElements.forEach(element => {
                    if (element) {
                        const icon = element.querySelector('i');
                        const textSpan = element.querySelector('span');
                        
                        if (textSpan) {
                            textSpan.textContent = statusText;
                        }
                        
                        if (icon) {
                            if (isOpen) {
                                icon.style.color = '#4cd964';
                            } else {
                                icon.style.color = '#dc3545';
                            }
                        }
                    }
                });
            }
            
            updateOpenStatus();
            setInterval(updateOpenStatus, 60000);

            // Close menu on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (navMenu.classList.contains('active')) {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('active');
                        navOverlay.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                }
            });

            // Notification function
            function showNotification(message, type = 'success') {
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 100px;
                    right: 20px;
                    background: ${type === 'success' ? 'var(--success)' : 'var(--danger)'};
                    color: white;
                    padding: 15px 25px;
                    border-radius: 10px;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                    z-index: 10000;
                    animation: slideInRight 0.5s ease;
                    font-weight: 600;
                    max-width: 400px;
                `;
                notification.textContent = message;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'slideOutRight 0.5s ease';
                    setTimeout(() => notification.remove(), 500);
                }, 5000);
            }

            // Add animation styles
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);

            // Phone number click tracking
            document.querySelectorAll('a[href^="tel:"]').forEach(link => {
                link.addEventListener('click', function() {
                    // In real implementation, you would track this event
                    console.log('Phone number clicked:', this.href);
                });
            });

            // WhatsApp click tracking
            document.querySelectorAll('a[href*="whatsapp"]').forEach(link => {
                link.addEventListener('click', function() {
                    // In real implementation, you would track this event
                    console.log('WhatsApp link clicked:', this.href);
                });
            });
        });
        // Back to top button
            const backToTopBtn = document.getElementById('backToTop');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('show');
                } else {
                    backToTopBtn.classList.remove('show');
                }
            });
            
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
    </script>
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
<div id="successToast" class="toast-success">
    Thank you! Your message has been sent successfully.
    We will contact you within 24 hours.
</div>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const toast = document.getElementById("successToast");
    if (toast) {
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
});
</script>


</body>
</html>