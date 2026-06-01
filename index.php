<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Kian A. Jacquez | Software Developer & Web Designer</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0a;
            color: #ededed;
            line-height: 1.5;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
            cursor: none;
        }

        /* Light Mode */
        body.light-mode {
            background-color: #f5f5f7;
            color: #111111;
        }
        body.light-mode .navbar,
        body.light-mode .glass-card,
        body.light-mode .skill-card,
        body.light-mode .project-card,
        body.light-mode .contact-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        body.light-mode .footer {
            background: #111;
            color: #ddd;
        }
        body.light-mode .contact-item {
            background: rgba(0,0,0,0.04);
        }
        body.light-mode .profile-img {
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 2px solid rgba(230,57,70,0.3);
        }

        /* Custom Cursor */
        .cursor-dot {
            width: 8px;
            height: 8px;
            background-color: #e63946;
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
        }
        .cursor-outline {
            width: 32px;
            height: 32px;
            border: 2px solid rgba(230, 57, 70, 0.6);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transition: all 0.15s ease-out;
        }

        /* Loading Screen */
        .loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000000;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        .loader {
            width: 60px;
            height: 60px;
            border: 4px solid #e63946;
            border-top: 4px solid transparent;
            border-radius: 50%;
            animation: spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Particles Canvas */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        /* Sticky Navbar Blur */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(16px);
            background: rgba(10, 10, 10, 0.7);
            border-bottom: 1px solid rgba(230, 57, 70, 0.3);
            transition: all 0.3s;
            padding: 1rem 2rem;
        }
        body.light-mode .navbar {
            background: rgba(245, 245, 247, 0.8);
            border-bottom: 1px solid rgba(230, 57, 70, 0.4);
        }
        .nav-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff, #e63946);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        .nav-links a {
            text-decoration: none;
            color: inherit;
            font-weight: 500;
            transition: 0.3s;
            position: relative;
        }
        .nav-links a:hover {
            color: #e63946;
        }
        .theme-toggle {
            background: none;
            border: none;
            font-size: 1.4rem;
            cursor: pointer;
            color: #e63946;
            transition: transform 0.2s;
        }
        @media (max-width: 768px) {
            .nav-container { flex-direction: column; gap: 1rem; }
            .nav-links { gap: 1.2rem; flex-wrap: wrap; justify-content: center; }
            .navbar { padding: 1rem; }
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }
        section {
            margin: 6rem 0;
        }

        /* Hero Section (No image, clean left-aligned) */
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, #e63946);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: fadeUp 0.8s ease-out;
        }
        .subtitle {
            font-size: 1.8rem;
            margin: 0.5rem 0;
            font-weight: 600;
        }
        .typed-container {
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
            color: #e63946;
        }
        .intro-text {
            max-width: 700px;
            margin: 1rem auto;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .btn-group {
            margin-top: 2rem;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.8rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
            display: inline-block;
        }
        .btn-primary {
            background: #e63946;
            color: white;
            box-shadow: 0 0 12px rgba(230,57,70,0.4);
        }
        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(230,57,70,0.5);
            background: #c92a3a;
        }
        .btn-outline {
            border: 2px solid #e63946;
            color: #e63946;
            background: transparent;
        }
        .btn-outline:hover {
            background: #e63946;
            color: #fff;
            transform: translateY(-4px);
        }

        /* Glassmorphism Cards */
        .glass-card, .skill-card, .project-card, .contact-card {
            background: rgba(20, 20, 30, 0.65);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            border: 1px solid rgba(230, 57, 70, 0.3);
            transition: all 0.3s ease;
            padding: 2rem;
        }
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: #e63946;
            box-shadow: 0 20px 30px -12px rgba(230,57,70,0.2);
        }

        /* About Section: Profile Picture + Details */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 2rem;
            align-items: center;
        }
        @media (max-width: 900px) {
            .about-grid { grid-template-columns: 1fr; text-align: center; }
            .profile-picture { display: flex; justify-content: center; }
        }
        .profile-picture {
            display: flex;
            justify-content: center;
        }
        .profile-img {
    width: 260px;
    height: 260px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #e63946;
    box-shadow: 0 20px 30px -8px rgba(230,57,70,0.4);
    animation: floatAvatar 5s ease-in-out infinite;
}

.profile-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
        .profile-img svg {
            width: 75%;
            height: 75%;
        }
        @keyframes floatAvatar {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .profile-details p {
            margin: 1rem 0;
        }
        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }
        .skill-tags span {
            background: rgba(230,57,70,0.15);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            border-left: 2px solid #e63946;
        }

        /* Skills Glowing Cards */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1.8rem;
            margin-top: 2rem;
        }
        .skill-card {
            text-align: center;
            padding: 1.8rem 1rem;
            transition: all 0.3s;
            animation: floatBase 3s ease-in-out infinite;
        }
        .skill-card i {
            font-size: 3rem;
            color: #e63946;
            margin-bottom: 1rem;
        }
        .skill-card h3 {
            font-size: 1.3rem;
        }
        .skill-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 0 20px rgba(230,57,70,0.6);
            border-color: #e63946;
        }
        @keyframes floatBase {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0px); }
        }

        /* Portfolio */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        .project-card {
            overflow: hidden;
            padding: 0;
            background: rgba(20, 20, 30, 0.7);
        }
        .project-img {
            height: 200px;
            overflow: hidden;
        }
        .project-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .project-card:hover .project-img img {
            transform: scale(1.1);
        }
        .project-info {
            padding: 1.5rem;
        }
        .project-info h3 {
            margin-bottom: 0.5rem;
        }
        .preview-btn {
            margin-top: 1rem;
            display: inline-block;
            background: rgba(230,57,70,0.2);
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            color: #e63946;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }
        .preview-btn:hover {
            background: #e63946;
            color: white;
        }

        /* Contact */
        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 2.5rem;
        }
        @media (max-width: 800px) {
            .contact-wrapper { grid-template-columns: 1fr; }
        }
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255,255,255,0.05);
            padding: 1rem;
            border-radius: 20px;
            transition: 0.2s;
        }
        .contact-item i {
            font-size: 1.8rem;
            color: #e63946;
        }
        .social-links {
            display: flex;
            gap: 1.2rem;
            margin-top: 1rem;
        }
        .social-links a {
            color: #fff;
            background: rgba(230,57,70,0.2);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            font-size: 1.5rem;
        }
        .social-links a:hover {
            background: #e63946;
            transform: translateY(-5px);
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(20,20,30,0.7);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            color: #fff;
            transition: all 0.3s;
        }
        body.light-mode .form-group input, 
        body.light-mode .form-group textarea {
            background: #fff;
            color: #000;
            border-color: #ccc;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #e63946;
            box-shadow: 0 0 12px rgba(230,57,70,0.6);
        }
        button[type="submit"] {
            background: #e63946;
            border: none;
            width: 100%;
            padding: 1rem;
            border-radius: 40px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button[type="submit"]:hover {
            background: #c92a3a;
            transform: scale(1.01);
        }

        .footer {
            text-align: center;
            padding: 2rem;
            background: #030303;
            margin-top: 4rem;
            border-top: 1px solid rgba(230,57,70,0.3);
        }
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #e63946;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            z-index: 99;
            box-shadow: 0 0 10px rgba(230,57,70,0.6);
        }
        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        /* Fade-up Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1), transform 0.8s ease;
        }
        .fade-up.revealed {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="loader-wrapper" id="loader"><div class="loader"></div></div>
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>
    <canvas id="particles-canvas"></canvas>

    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">KJ<span style="color:#e63946;">.</span></div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="theme-toggle" id="themeToggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="hero-content">
                <h1>Jacquez, Kian A.</h1>
                <div class="subtitle">Software Developer</div>
                <div class="typed-container"><span id="typed-role"></span></div>
                <div class="intro-text fade-up">
                    “I create modern, responsive, and user-friendly websites that combine creativity, functionality, and performance. With 2 years of experience in web development and design, I help turn ideas into professional digital experiences.”
                </div>
                <div class="btn-group">
                    <a href="#portfolio" class="btn btn-primary">View Portfolio</a>
                    <a href="#contact" class="btn btn-outline">Contact Me</a>
                </div>
            </div>
        </section>

        <!-- About Section with Picture -->
        <section id="about">
            <h2 style="font-size:2.2rem; margin-bottom:2rem;">About <span style="color:#e63946;">Me</span></h2>
            <div class="about-grid">
                <div class="profile-picture">
                <div class="profile-img">
                     <img src="Kianphoto.png" alt="Kian Profile">
                </div>
                </div>
                <div class="glass-card profile-details">
                    <h3>Professional Profile</h3>
                    <p><i class="fas fa-code" style="color:#e63946;"></i> <strong>2+ years</strong> of hands-on experience in web design & programming.</p>
                    <p><i class="fas fa-laptop-code"></i> Expert in crafting pixel-perfect, responsive interfaces.</p>
                    <p><i class="fas fa-rocket"></i> Passionate about turning complex requirements into smooth digital products.</p>
                    <div class="skill-tags">
                        <span>HTML5/CSS3</span><span>JavaScript</span><span>PHP</span><span>Responsive Design</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section Glowing Cards -->
        <section id="skills">
            <h2 style="font-size:2.2rem; margin-bottom:1rem;">Tech <span style="color:#e63946;">Arsenal</span></h2>
            <div class="skills-grid">
                <div class="skill-card"><i class="fab fa-html5"></i><h3>HTML5</h3><p>Semantic, SEO</p></div>
                <div class="skill-card"><i class="fab fa-css3-alt"></i><h3>CSS3</h3><p>Flex/Grid, Animation</p></div>
                <div class="skill-card"><i class="fab fa-js"></i><h3>JavaScript</h3><p>ES6+, DOM, APIs</p></div>
                <div class="skill-card"><i class="fab fa-php"></i><h3>PHP</h3><p>Backend & DB</p></div>
                <div class="skill-card"><i class="fas fa-paint-brush"></i><h3>UI/UX Design</h3><p>Figma, Prototyping</p></div>
                <div class="skill-card"><i class="fas fa-mobile-alt"></i><h3>Responsive Web</h3><p>Mobile-first</p></div>
            </div>
        </section>

        <!-- Portfolio Section -->
        <section id="portfolio">
            <h2 style="font-size:2.2rem; margin-bottom:2rem;">Featured <span style="color:#e63946;">Projects</span></h2>
            <div class="projects-grid">
                <div class="project-card">
                    <div class="project-img"><img src="https://picsum.photos/id/20/400/250" alt="E-Commerce"></div>
                    <div class="project-info"><h3>Urban Mart E‑Commerce</h3><p>Full-stack online shop with cart & PHP backend, fully responsive.</p><a href="#" class="preview-btn">Live Preview →</a></div>
                </div>
                <div class="project-card">
                    <div class="project-img"><img src="https://picsum.photos/id/26/400/250" alt="Dashboard"></div>
                    <div class="project-info"><h3>Analytics Dashboard</h3><p>Interactive dashboard with charts, dark mode, real-time data widgets.</p><a href="#" class="preview-btn">Live Preview →</a></div>
                </div>
                <div class="project-card">
                    <div class="project-img"><img src="https://picsum.photos/id/133/400/250" alt="Agency"></div>
                    <div class="project-info"><h3>Creative Agency</h3><p>Glassmorphic brand website with GSAP animations & modern UI.</p><a href="#" class="preview-btn">Live Preview →</a></div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact">
            <h2 style="font-size:2.2rem; margin-bottom:2rem;">Let’s <span style="color:#e63946;">Connect</span></h2>
            <div class="contact-wrapper">
                <div class="contact-card" style="padding:1.5rem;">
                    <div class="contact-info">
                        <div class="contact-item"><i class="fas fa-envelope"></i><span>kianjacquezzz@gmail.com</span></div>
                        <div class="contact-item"><i class="fas fa-phone-alt"></i><span>0954 446 9473</span></div>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-github"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-dribbble"></i></a>
                        </div>
                    </div>
                </div>
                <div class="contact-card" style="padding:1.5rem;">
                    <form id="contactForm">
                        <div class="form-group"><input type="text" placeholder="Your Name" required></div>
                        <div class="form-group"><input type="email" placeholder="Email Address" required></div>
                        <div class="form-group"><textarea rows="4" placeholder="Tell me about your project..."></textarea></div>
                        <button type="submit">Send Message <i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <footer class="footer">
        <p>© 2026 Jacquez, Kian A. All Rights Reserved.</p>
    </footer>

    <div class="scroll-top" id="scrollTopBtn"><i class="fas fa-arrow-up"></i></div>

    <script>
        // Loader
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.style.opacity = '0';
            setTimeout(() => { loader.style.visibility = 'hidden'; loader.style.display = 'none'; }, 900);
            
            new Typed('#typed-role', {
                strings: ['Web Designer', 'Creative Programmer', 'UI/UX Enthusiast', 'Problem Solver'],
                typeSpeed: 70, backSpeed: 45, backDelay: 1600, loop: true, cursorChar: '|'
            });
            
            // Reveal animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if(entry.isIntersecting) entry.target.classList.add('revealed'); });
            }, { threshold: 0.1 });
            document.querySelectorAll('.fade-up, .glass-card, .skill-card, .project-card, .contact-card, .intro-text, .profile-details, .profile-picture').forEach(el => {
                el.classList.add('fade-up');
                observer.observe(el);
            });
            document.querySelector('.hero h1')?.classList.add('revealed');
        });

        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            const icon = themeToggle.querySelector('i');
            if(document.body.classList.contains('light-mode')) {
                icon.classList.remove('fa-moon'); icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun'); icon.classList.add('fa-moon');
            }
        });

        // Smooth scroll
        document.querySelectorAll('.nav-links a, .btn-primary, .btn-outline').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const hash = this.getAttribute('href');
                if(hash && hash.startsWith('#') && hash !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(hash);
                    if(target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Scroll to top
        const scrollBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            scrollBtn.classList.toggle('show', window.scrollY > 500);
        });
        scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // Contact form alert
        document.getElementById('contactForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('✨ Thank you! Kian will get back to you soon.');
            e.target.reset();
        });

        // Custom cursor
        const dot = document.querySelector('.cursor-dot'), outline = document.querySelector('.cursor-outline');
        document.addEventListener('mousemove', (e) => {
            dot.style.transform = `translate(${e.clientX - 4}px, ${e.clientY - 4}px)`;
            outline.style.transform = `translate(${e.clientX - 16}px, ${e.clientY - 16}px)`;
        });
        document.querySelectorAll('a, button, .btn, .preview-btn, .social-links a').forEach(el => {
            el.addEventListener('mouseenter', () => { outline.style.transform = `scale(1.4)`; outline.style.borderColor = '#ffffff'; });
            el.addEventListener('mouseleave', () => { outline.style.transform = `scale(1)`; outline.style.borderColor = 'rgba(230,57,70,0.6)'; });
        });

        // Particle background
        const canvas = document.getElementById('particles-canvas');
        const ctx = canvas.getContext('2d');
        let width = window.innerWidth, height = window.innerHeight;
        let particles = [];
        function resizeCanvas() {
            width = window.innerWidth; height = window.innerHeight;
            canvas.width = width; canvas.height = height;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();
        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 2.2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.3;
                this.speedY = (Math.random() - 0.5) * 0.2;
                this.color = `rgba(230, 57, 70, ${Math.random() * 0.4 + 0.1})`;
            }
            update() {
                this.x += this.speedX; this.y += this.speedY;
                if(this.x < 0) this.x = width; if(this.x > width) this.x = 0;
                if(this.y < 0) this.y = height; if(this.y > height) this.y = 0;
            }
            draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fillStyle = this.color; ctx.fill(); }
        }
        function initParticles() { particles = Array.from({ length: 100 }, () => new Particle()); }
        function animateParticles() { ctx.clearRect(0, 0, width, height); particles.forEach(p => { p.update(); p.draw(); }); requestAnimationFrame(animateParticles); }
        initParticles(); animateParticles();
    </script>
</body>
</html>