<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMK Negeri 1 Sanden - Navbar Aktif</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const mobileNavToggle = document.querySelector('.modern-mobile-toggle');
      const navMenu = document.querySelector('.modern-navmenu ul');
      const dropdowns = document.querySelectorAll('.modern-dropdown');
      const header = document.querySelector('.modern-header');
      const navLinks = document.querySelectorAll('.nav-link');

      // Mobile navigation toggle
      mobileNavToggle.addEventListener('click', function() {
        this.classList.toggle('active');
        navMenu.classList.toggle('show');
      });

      // Dropdown functionality for mobile
      dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        link.addEventListener('click', function(e) {
          if (window.innerWidth < 1200) {
            e.preventDefault();
            dropdown.classList.toggle('active');
          }
        });
      });

      // Header scroll effect
      window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      });

      // Close mobile menu when clicking outside
      document.addEventListener('click', function(e) {
        if (window.innerWidth < 1200 &&
          !e.target.closest('.modern-navmenu') &&
          !e.target.closest('.modern-mobile-toggle')) {
          mobileNavToggle.classList.remove('active');
          navMenu.classList.remove('show');
        }
      });

      // Smooth scrolling
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          if (this.getAttribute('href').startsWith('#')) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
              if (window.innerWidth < 1200) {
                mobileNavToggle.classList.remove('active');
                navMenu.classList.remove('show');
              }

              window.scrollTo({
                top: targetSection.offsetTop - 80,
                behavior: 'smooth'
              });

              history.pushState(null, null, targetId);
            }
          }
        });
      });

      // 🔥 Scroll spy untuk navbar aktif
      const sections = document.querySelectorAll("section, #hero, #about, #headmasters, #teachers, #visimisi, #majors, #achievements, #galleries, #blogs, #announcements, #testimonials, #contact");

      window.addEventListener("scroll", () => {
        let current = "";
        sections.forEach(section => {
          const sectionTop = section.offsetTop - 100;
          if (pageYOffset >= sectionTop) {
            current = "#" + section.getAttribute("id");
          }
        });

        navLinks.forEach(link => {
          link.classList.remove("active");
          if (link.getAttribute("href") === current) {
            link.classList.add("active");
          }
        });
      });
    });
  </script>

  <style>
    :root {
      --primary-light: #3b82f6;
      --primary-dark: #1e40af;
      --text-dark: #1f2937;
      --glass-bg: rgba(255, 255, 255, 0.95);
      --glass-border: rgba(255, 255, 255, 0.2);
      --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.15);
      --border-radius: 12px;
      --transition: all 0.3s ease;
      --font-heading: 'Poppins', sans-serif;
    }

    body {
      font-family: 'Inter', sans-serif;
      padding-top: 80px;
      background-color: #f8fafc;
      color: #334155;
    }

    /* Modern Navigation Styles */
    .modern-header {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--glass-border);
      box-shadow: var(--shadow-sm);
      padding: 0.8rem 0;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      transition: var(--transition);
    }

    .modern-header.scrolled {
      padding: 0.6rem 0;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--shadow-md);
    }

    .modern-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.5rem;
      max-width: 1400px;
      margin: 0 auto;
    }

    /* Modern Logo */
    .modern-logo {
      display: flex;
      align-items: center;
      text-decoration: none;
      transition: var(--transition);
    }

    .modern-logo-img {
      height: 48px;
      width: auto;
      transition: var(--transition);
    }

    .modern-logo h1 {
      margin: 0;
      font-family: var(--font-heading);
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--primary-dark);
      margin-left: 0.8rem;
    }

    /* Modern Navigation */
    .modern-navmenu ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      gap: 0.3rem;
    }

    .modern-navmenu a {
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      padding: 0.8rem 1.2rem;
      border-radius: var(--border-radius);
      transition: var(--transition);
      position: relative;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .modern-navmenu a:hover,
    .modern-navmenu a.active {
      color: var(--primary-light);
      background: rgba(59, 130, 246, 0.1);
    }

    .modern-navmenu a.active::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 50%;
      transform: translateX(-50%);
      width: 20px;
      height: 3px;
      background: var(--primary-light);
      border-radius: 2px;
    }

    /* Modern Dropdown */
    .modern-dropdown {
      position: relative;
    }

    .modern-dropdown>a {
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    .modern-dropdown ul {
      position: absolute;
      top: 100%;
      left: 0;
      background: var(--glass-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      min-width: 220px;
      box-shadow: var(--shadow-lg);
      border-radius: var(--border-radius);
      padding: 0.5rem 0;
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: var(--transition);
      z-index: 1000;
      border: 1px solid var(--glass-border);
    }

    .modern-dropdown:hover>ul {
      opacity: 1;
      visibility: visible;
      transform: translateY(5px);
    }

    .modern-dropdown ul li a {
      display: flex;
      align-items: center;
      padding: 0.8rem 1.5rem;
      color: var(--text-dark);
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      transition: var(--transition);
    }

    .modern-dropdown ul li:last-child a {
      border-bottom: none;
    }

    .modern-dropdown ul li a:hover {
      background: rgba(59, 130, 246, 0.1);
      color: var(--primary-light);
      padding-left: 1.8rem;
    }

    .modern-dropdown ul li a i {
      margin-right: 0.8rem;
      font-size: 0.9rem;
    }

    /* Mobile Navigation */
    .modern-mobile-toggle {
      display: none;
      flex-direction: column;
      justify-content: center;
      width: 32px;
      height: 32px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
      position: relative;
    }

    .modern-mobile-toggle span {
      width: 25px;
      height: 2.5px;
      background: var(--primary-dark);
      margin: 3px 0;
      transition: var(--transition);
      transform-origin: center;
      border-radius: 2px;
    }

    .modern-mobile-toggle.active span:nth-child(1) {
      transform: rotate(45deg) translate(6px, 6px);
    }

    .modern-mobile-toggle.active span:nth-child(2) {
      opacity: 0;
    }

    .modern-mobile-toggle.active span:nth-child(3) {
      transform: rotate(-45deg) translate(6px, -6px);
    }

    /* Responsive Design */
    @media (max-width: 1199.98px) {
      .modern-mobile-toggle {
        display: flex;
      }

      .modern-navmenu ul {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 280px;
        height: calc(100vh - 70px);
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        flex-direction: column;
        padding: 2rem 1rem;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
        overflow-y: auto;
        border-right: 1px solid var(--glass-border);
      }

      .modern-navmenu ul.show {
        left: 0;
      }

      .modern-dropdown ul {
        position: static;
        box-shadow: none;
        border: none;
        margin-left: 1rem;
        display: none;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: transparent;
        backdrop-filter: none;
      }

      .modern-dropdown.active>ul {
        display: block;
      }
    }

    @media (max-width: 768px) {
      .modern-container {
        padding: 0 1rem;
      }

      .modern-logo h1 {
        font-size: 1.5rem;
      }

      .modern-logo-img {
        height: 42px;
      }

      body {
        padding-top: 70px;
      }
    }
  </style>
</head>

<body>
  <!-- Modern Header -->
  <header id="header" class="modern-header">
    <div class="modern-container">
      <!-- Logo -->
      <a href="#hero" class="modern-logo">
        <img src="../frontend/user.tamplate/assets/img/erasebg-transformed.png" alt="Logo SMK Negeri 1 Sanden" class="modern-logo-img">
        <h1>SMKN 1 Sanden</h1>
      </a>

      <!-- Navbar -->
      <nav id="navmenu" class="modern-navmenu">
        <ul>
          <li><a href="#hero" class="nav-link active">Beranda</a></li>
          <li class="modern-dropdown">
            <a href="#" class="nav-link">Profil <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#about" class="nav-link">Tentang Sekolah</a></li>
              <li><a href="#headmasters" class="nav-link">Kepala Sekolah</a></li>
              <li><a href="#teachers" class="nav-link">Guru & Staf</a></li>
              <li><a href="#visimisi" class="nav-link">Visi & Misi</a></li>
            </ul>
          </li>
          <li><a href="#majors" class="nav-link">Jurusan</a></li>
          <li><a href="#achievements" class="nav-link">Prestasi</a></li>
          <li><a href="#galleries" class="nav-link">Galeri</a></li>
          <li class="modern-dropdown">
            <a href="#" class="nav-link">Informasi <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#blogs" class="nav-link">Artikel</a></li>
              <li><a href="#announcements" class="nav-link">Pengumuman</a></li>
            </ul>
          </li>
          <li><a href="#testimonials" class="nav-link">Testimoni</a></li>
          <li><a href="#contact" class="nav-link">Kontak</a></li>
        </ul>
        <button class="modern-mobile-toggle">
          <span></span><span></span><span></span>
        </button>
      </nav>
    </div>
  </header>

</body>


</html>