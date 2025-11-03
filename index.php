<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sotfwaresport - Tecnología del Futuro</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="ASSETS/CSS/estiloInd.css">
  <link rel="shortcut icon" href="ASSETS/IMG/logo SOFTWARSPORT.jpg">
  
  <style>
    :root {
      --primary: #00f3ff;
      --secondary: #3a3aff;
      --accent: #ff4d6d;
      --dark: #0a0a1a;
      --darker: #050510;
      --light: #ffffff;
      --glass: rgba(255, 255, 255, 0.05);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto', sans-serif;
      background: var(--dark);
      color: var(--light);
      overflow-x: hidden;
      cursor: none;
      line-height: 1.6;
    }

    /* Cursor Personalizado */
    .custom-cursor {
      position: fixed;
      top: 0;
      left: 0;
      width: 20px;
      height: 20px;
      background: transparent;
      border: 2px solid var(--primary);
      border-radius: 50%;
      pointer-events: none;
      transform: translate(-50%, -50%);
      transition: all 0.1s ease;
      z-index: 10000;
    }

    .custom-cursor.cursor-hover {
      transform: translate(-50%, -50%) scale(2);
      background: var(--primary);
      box-shadow: 0 0 20px var(--primary);
    }

    /* Efectos Generales */
    .cyber-border {
      position: relative;
      overflow: hidden;
    }

    .cyber-border::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, 
        transparent 48%, 
        var(--primary) 50%, 
        transparent 52%);
      background-size: 600% 600%;
      animation: borderScan 4s linear infinite;
      z-index: 1;
      pointer-events: none;
    }

    @keyframes borderScan {
      0% { background-position: 0 0; }
      100% { background-position: 100% 100%; }
    }

    .neon-text {
      font-family: 'Orbitron', monospace;
      text-shadow: 0 0 10px var(--primary),
                   0 0 20px var(--primary),
                   0 0 30px var(--primary);
    }

    .holographic-effect {
      background: linear-gradient(45deg, 
        rgba(0, 243, 255, 0.1), 
        rgba(58, 58, 255, 0.15), 
        rgba(255, 77, 109, 0.1));
      position: relative;
      overflow: hidden;
    }

    .holographic-effect::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, 
        transparent 48%, 
        rgba(255,255,255,0.1) 50%, 
        transparent 52%);
      animation: hologram 6s linear infinite;
    }

    @keyframes hologram {
      0% { transform: translate(0,0) rotate(0deg); }
      100% { transform: translate(100%,100%) rotate(360deg); }
    }

    .cyber-button {
      background: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
      padding: 12px 30px;
      position: relative;
      overflow: hidden;
      transition: all 0.3s;
      text-decoration: none;
      display: inline-block;
      font-family: 'Orbitron', monospace;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .cyber-button:hover {
      background: var(--primary);
      color: var(--dark);
      box-shadow: 0 0 20px var(--primary);
      transform: scale(1.05);
    }

    /* Navbar */
    .navbar {
      background: rgba(10, 10, 26, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(0, 243, 255, 0.3);
    }

    .navbar-brand {
      font-family: 'Orbitron', monospace;
      font-weight: 900;
      font-size: 1.8rem;
    }

    .nav-link {
      font-family: 'Orbitron', monospace;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s;
    }

    .nav-link:hover {
      color: var(--primary) !important;
      text-shadow: 0 0 10px var(--primary);
    }

    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      background: radial-gradient(circle at center, rgba(0, 243, 255, 0.1) 0%, var(--dark) 70%);
    }

    #particles-canvas {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .hero h1 {
      font-family: 'Orbitron', monospace;
      font-weight: 900;
      font-size: 4rem;
      margin-bottom: 1.5rem;
      background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero p {
      font-size: 1.5rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }

    /* Sections */
    section {
      padding: 100px 0;
      position: relative;
    }

    .section-title {
      font-family: 'Orbitron', monospace;
      font-weight: 700;
      font-size: 3rem;
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--primary), transparent);
    }

    /* Service Cards */
    .service-card {
      background: var(--glass);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      transition: all 0.3s;
      cursor: pointer;
      padding: 30px;
      height: 100%;
      position: relative;
      overflow: hidden;
    }

    .service-card:hover {
      transform: translateY(-10px) scale(1.02);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 30px var(--primary);
      border-color: var(--primary);
    }

    .service-card .service-icon {
      font-size: 3rem;
      color: var(--primary);
      margin-bottom: 1.5rem;
      display: block;
    }

    .service-card h3 {
      font-family: 'Orbitron', monospace;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .service-card p {
      opacity: 0.8;
      margin-bottom: 1.5rem;
    }

    /* Progress Bars */
    .tech-progress {
      position: relative;
    }

    .progress {
      height: 4px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 2px;
      overflow: visible;
    }

    .progress-bar {
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      position: relative;
      animation: progressGlow 2s ease-in-out infinite alternate;
    }

    @keyframes progressGlow {
      0% { box-shadow: 0 0 5px var(--primary); }
      100% { box-shadow: 0 0 15px var(--primary); }
    }

    /* About Section */
    .about-card {
      background: var(--glass);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px;
      margin-bottom: 30px;
    }

    .stat-box {
      text-align: center;
      padding: 20px;
    }

    .stat-number {
      font-family: 'Orbitron', monospace;
      font-size: 3rem;
      font-weight: 900;
      color: var(--primary);
      display: block;
    }

    .stat-label {
      font-size: 1.1rem;
      opacity: 0.8;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* Team Section */
    .team-card {
      background: var(--glass);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }

    .team-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 0 30px rgba(0, 243, 255, 0.3);
    }

    .team-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      margin: 0 auto 20px;
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: var(--dark);
    }

    /* Contact Form */
    .contact-form {
      background: var(--glass);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: var(--light);
      border-radius: 8px;
      padding: 12px 16px;
      transition: all 0.3s;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.1);
      border-color: var(--primary);
      box-shadow: 0 0 10px rgba(0, 243, 255, 0.3);
      color: var(--light);
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .form-label {
      color: var(--primary);
      font-weight: 500;
      font-family: 'Orbitron', monospace;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 0.9rem;
    }

    /* Footer */
    .footer {
      background: var(--darker);
      border-top: 1px solid rgba(0, 243, 255, 0.3);
      padding: 60px 0 30px;
    }

    .footer-section h4 {
      font-family: 'Orbitron', monospace;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .footer-link {
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      transition: all 0.3s;
      display: block;
      margin-bottom: 8px;
    }

    .footer-link:hover {
      color: var(--primary);
      text-shadow: 0 0 5px var(--primary);
    }

    .social-icons a {
      display: inline-block;
      width: 40px;
      height: 40px;
      background: var(--glass);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      text-align: center;
      line-height: 38px;
      color: var(--primary);
      margin-right: 10px;
      transition: all 0.3s;
    }

    .social-icons a:hover {
      background: var(--primary);
      color: var(--dark);
      box-shadow: 0 0 15px var(--primary);
    }

    /* Animaciones adicionales */
    .animated-img {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    .floating {
      animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2.5rem;
      }
      
      .hero p {
        font-size: 1.2rem;
      }
      
      .section-title {
        font-size: 2rem;
      }
      
      .service-card {
        margin-bottom: 30px;
      }
    }

    /* Matrix fallback */
    .matrix-fallback {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--dark);
      z-index: 9999;
      display: none;
      font-family: monospace;
      color: var(--primary);
      overflow: hidden;
    }
  </style>
</head>

<body>
  <!-- Cursor personalizado -->
  <div class="custom-cursor"></div>
  
  <!-- Matrix Fallback Animation -->
  <div class="matrix-fallback" id="matrix"></div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand neon-text" href="#inicio">
        <i class="fas fa-microchip me-2"></i>Sotfwaresport
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
          <li class="nav-item"><a class="nav-link" href="#equipo">Equipo</a></li>
          <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
          <li class="nav-item"><a class="nav-link" href="VISTA/login.php">Sistema de Domicilios</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="inicio" class="hero cyber-border">
    <canvas id="particles-canvas"></canvas>
    <div class="container hero-content">
      <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="zoom-in">
          <h1 class="neon-text">Tecnología del Futuro</h1>
          <p class="lead">Soluciones innovadoras para problemas digitales del mañana</p>
          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="#servicios" class="cyber-button">Explorar Servicios</a>
            <a href="#contacto" class="cyber-button">Contactar Ahora</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Servicios -->
  <section id="servicios" class="py-5">
    <div class="container">
      <h2 class="section-title neon-text" data-aos="fade-up">Nuestros Servicios</h2>
      <div class="row g-4">
        <!-- Desarrollo de Software -->
        <div class="col-lg-4 col-md-6" data-aos="fade-right" data-aos-delay="100">
          <div class="service-card holographic-effect">
            <i class="fas fa-code service-icon floating"></i>
            <h3 class="neon-text">Desarrollo de Software</h3>
            <p>Creamos aplicaciones revolucionarias con tecnologías de vanguardia</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 95%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Inteligencia Artificial -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-card holographic-effect">
            <i class="fas fa-brain service-icon floating"></i>
            <h3 class="neon-text">Inteligencia Artificial</h3>
            <p>Implementamos IA avanzada para automatizar y optimizar procesos</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 92%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ciberseguridad -->
        <div class="col-lg-4 col-md-6" data-aos="fade-left" data-aos-delay="300">
          <div class="service-card holographic-effect">
            <i class="fas fa-shield-alt service-icon floating"></i>
            <h3 class="neon-text">Ciberseguridad</h3>
            <p>Protección cuántica contra amenazas digitales del futuro</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 98%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Cloud Computing -->
        <div class="col-lg-4 col-md-6" data-aos="fade-right" data-aos-delay="400">
          <div class="service-card holographic-effect">
            <i class="fas fa-cloud service-icon floating"></i>
            <h3 class="neon-text">Cloud Computing</h3>
            <p>Infraestructura en la nube escalable y de alto rendimiento</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 89%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Blockchain -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="service-card holographic-effect">
            <i class="fas fa-link service-icon floating"></i>
            <h3 class="neon-text">Blockchain</h3>
            <p>Tecnología distribuida para transacciones seguras y transparentes</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 87%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- IoT Solutions -->
        <div class="col-lg-4 col-md-6" data-aos="fade-left" data-aos-delay="600">
          <div class="service-card holographic-effect">
            <i class="fas fa-wifi service-icon floating"></i>
            <h3 class="neon-text">IoT Solutions</h3>
            <p>Conectamos dispositivos para crear ecosistemas inteligentes</p>
            <div class="tech-progress">
              <div class="progress">
                <div class="progress-bar" style="width: 85%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Nosotros -->
  <section id="nosotros" class="py-5">
    <div class="container">
      <h2 class="section-title neon-text" data-aos="fade-up">Acerca de Nosotros</h2>
      <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
          <div class="about-card holographic-effect">
        <p class="lead text-center mb-4">
          Sotfwaresport, somos pioneros en la transformación digital del futuro.
        </p>
        <h3 class="neon-text">Misión</h3>
        <p> 
         En Sotfwaresport nos dedicamos a la creación de páginas web y aplicaciones personalizadas para pequeñas y medianas empresas, brindando herramientas digitales que optimizan su rendimiento. Trabajamos con innovación, confianza y calidad para ofrecer soluciones únicas que respondan a las necesidades reales de nuestros clientes.
        </p>
        <h3 class="neon-text">Visión</h3>
        <p>
          Ser una empresa reconocida a nivel nacional por impulsar el crecimiento digital de miles de pequeñas y medianas empresas, destacándonos por nuestro enfoque personalizado y el impacto positivo de nuestras soluciones tecnológicas.
        </p>
          </div>
        </div>
      </div>
      
      <!-- Estadísticas -->
      <div class="row mt-5">
        <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
          <div class="stat-box">
            <span class="stat-number neon-text">1+</span>
            <span class="stat-label">Proyectos Completados</span>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
          <div class="stat-box">
            <span class="stat-number neon-text">1+</span>
            <span class="stat-label">Clientes Satisfechos</span>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
          <div class="stat-box">
            <span class="stat-number neon-text">24/7</span>
            <span class="stat-label">Soporte Técnico</span>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
          <div class="stat-box">
            <span class="stat-number neon-text">99.9%</span>
            <span class="stat-label">Uptime Garantizado</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Equipo -->
  <section id="equipo" class="py-5">
    <div class="container">
      <h2 class="section-title neon-text" data-aos="fade-up">Nuestro Equipo</h2>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="team-card holographic-effect">
            <div class="team-avatar" style="overflow: hidden;">
              <img src="ASSETS/IMG/foto 1.jpg" alt="Diego Ladino" 
                   style="width: 100%; height: 100%; object-fit: cover;
                   border: 2px solid var(--primary); border-radius: 50%;
                   box-shadow: 0 0 15px var(--primary);">
            </div>
            <h3 class="neon-text">Diego Ladino</h3>
            <p class="text-primary">CEO &amp; Fundador</p>
            <p>Visionario tecnológico con 1 años de experiencia en sistemas.</p>
          </div>
        </div>
        
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="team-card holographic-effect">
            <div class="team-avatar" style="overflow: hidden;">
              <img src="ASSETS/IMG/foto2.jpg" alt="Keiner Orozco"
                   style="width: 100%; height: 100%; object-fit: cover;
                   border: 2px solid var(--primary); border-radius: 50%;
                   box-shadow: 0 0 15px var(--primary);">
            </div>
            <h3 class="neon-text">Keiner Orozco</h3>
            <p class="text-primary">CTO &amp; Líder de IA</p>
            <p>Experto en inteligencia artificial y machine learning, y el goat en el futbol.</p>
          </div>
        </div>
      </div>
    </div>
  
  </section>

  <!-- Contacto -->
  <section id="contacto" class="py-5">
    <div class="container">
      <h2 class="section-title neon-text" data-aos="fade-up">Contacta con Nosotros</h2>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="contact-form" data-aos="fade-up" data-aos-delay="200">
            <form>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="nombre" class="form-label">Nombre Completo</label>
                  <input type="text" class="form-control" id="nombre" placeholder="Tu nombre completo">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Correo Electrónico</label>
                  <input type="email" class="form-control" id="email" placeholder="tu@email.com">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="telefono" class="form-label">Teléfono</label>
                  <input type="tel" class="form-control" id="telefono" placeholder="+57 3126548325">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="empresa" class="form-label">Empresa</label>
                  <input type="text" class="form-control" id="empresa" placeholder="Nombre de tu empresa">
                </div>
              </div>
              <div class="mb-3">
                <label for="servicio" class="form-label">Servicio de Interés</label>
                <select class="form-control" id="servicio">
                  <option>Selecciona un servicio</option>
                  <option>Desarrollo de Software</option>
                  <option>Inteligencia Artificial</option>
                  <option>Ciberseguridad</option>
                  <option>Cloud Computing</option>
                  <option>Blockchain</option>
                  <option>IoT Solutions</option>
                </select>
              </div>
              <div class="mb-4">
                <label for="mensaje" class="form-label">Mensaje</label>
                <textarea class="form-control" id="mensaje" rows="5" placeholder="Cuéntanos sobre tu proyecto..."></textarea>
              </div>
              <div class="text-center">
                <button type="submit" class="cyber-button">Enviar Mensaje</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <div class="footer-section">
            <h4><i class="fas fa-microchip me-2"></i>Sotfwaresport</h4>
            <p>Transformando el futuro digital con tecnología  y soluciones innovadoras que trascienden las limitaciones actuales.</p>
            <div class="social-icons mt-3">
              <a href="#"><i class="fab fa-twitter"></i></a>
              <a href="#"><i class="fab fa-linkedin"></i></a>
              <a href="#"><i class="fab fa-github"></i></a>
              <a href="#"><i class="fab fa-discord"></i></a>
            </div>
          </div>
        </div>
        
        <div class="col-lg-2 col-md-6 mb-4">
          <div class="footer-section">
            <h4>Servicios</h4>
            <a href="#" class="footer-link">Desarrollo de Software</a>
            <a href="#" class="footer-link">Inteligencia Artificial</a>
            <a href="#" class="footer-link">Ciberseguridad</a>
            <a href="#" class="footer-link">Cloud Computing</a>
            <a href="#" class="footer-link">Blockchain</a>
            <a href="#" class="footer-link">IoT Solutions</a>
          </div>
        </div>
        
        <div class="col-lg-2 col-md-6 mb-4">
          <div class="footer-section">
            <h4>Empresa</h4>
            <a href="#nosotros" class="footer-link">Acerca de</a>
            <a href="#equipo" class="footer-link">Equipo</a>
            <a href="#" class="footer-link">Carreras</a>
            <a href="#" class="footer-link">Blog</a>
            <a href="#" class="footer-link">Noticias</a>
            <a href="#contacto" class="footer-link">Contacto</a>
          </div>
        </div>
        
        <div class="col-lg-4 mb-4">
          <div class="footer-section">
            <h4>Contacto</h4>
            <p><i class="fas fa-map-marker-alt me-2"></i>Cra. 10 No. 31 - 29 Sur 111811 Bogotá Colombia</p>
            <p><i class="fas fa-phone me-2"></i>+57 (313) 8444247</p>
            <p><i class="fas fa-envelope me-2"></i>diegofelipeladinobalderra22@gmail.com</p>
            <p><i class="fas fa-clock me-2"></i>24/7 Soporte Disponible</p>
          </div>
        </div>
      </div>
      
      <hr style="border-color: rgba(0, 243, 255, 0.3); margin: 40px 0 20px;">
      
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-0">&copy; 2025 Sotfwaresport. Todos los derechos reservados.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <a href="#" class="footer-link me-3">Política de Privacidad</a>
          <a href="#" class="footer-link me-3">Términos de Servicio</a>
          <a href="#" class="footer-link">Cookies</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.3.4/tsparticles.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  
  <script>
    // Inicializar AOS
    AOS.init({
      duration: 1000,
      once: true,
      offset: 100
    });

    // Partículas interactivas mejoradas
    tsParticles.load("particles-canvas", {
      particles: {
        number: { 
          value: 100,
          density: {
            enable: true,
            value_area: 800
          }
        },
        color: { 
          value: ["#00f3ff", "#3a3aff", "#ff4d6d"]
        },
        shape: { 
          type: ["circle", "triangle", "polygon"],
          polygon: { nb_sides: 6 }
        },
        opacity: { 
          value: 0.6,
          random: true,
          anim: {
            enable: true,
            speed: 1,
            opacity_min: 0.1
          }
        },
        size: { 
          value: 3,
          random: true,
          anim: {
            enable: true,
            speed: 2,
            size_min: 0.5
          }
        },
        line_linked: {
          enable: true,
          distance: 150,
          color: "#00f3ff",
          opacity: 0.4,
          width: 1
        },
        move: {
          enable: true,
          speed: 2,
          direction: "none",
          random: true,
          straight: false,
          out_mode: "out",
          bounce: false,
          attract: {
            enable: true,
            rotateX: 600,
            rotateY: 1200
          }
        }
      },
      interactivity: {
        detect_on: "canvas",
        events: {
          onhover: { 
            enable: true, 
            mode: ["repulse", "bubble"]
          },
          onclick: { 
            enable: true, 
            mode: "push"
          },
          resize: true
        },
        modes: {
          repulse: {
            distance: 100,
            duration: 0.4
          },
          bubble: {
            distance: 200,
            size: 8,
            duration: 0.3,
            opacity: 8
          },
          push: {
            particles_nb: 4
          }
        }
      },
      retina_detect: true
    });

    // Efecto Matrix de fallback mejorado
    const chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()";
    const matrix = document.getElementById("matrix");
    
    function createMatrix() {
      if (!window.WebGLRenderingContext) {
        matrix.style.display = "block";
        matrix.style.fontFamily = "monospace";
        matrix.style.fontSize = "12px";
        matrix.style.lineHeight = "12px";
        
        let matrixText = "";
        for (let i = 0; i < 2000; i++) {
          matrixText += chars[Math.floor(Math.random() * chars.length)];
          if (i % 80 === 0) matrixText += "\n";
        }
        
        setInterval(() => {
          matrixText = matrixText.split('').map(char => 
            Math.random() > 0.98 ? chars[Math.floor(Math.random() * chars.length)] : char
          ).join('');
          matrix.innerHTML = matrixText;
        }, 100);
      }
    }
    createMatrix();

    // Cursor personalizado mejorado
    const customCursor = document.querySelector('.custom-cursor');
    let mouseX = 0, mouseY = 0;
    let cursorX = 0, cursorY = 0;

    document.addEventListener('mousemove', e => {
      mouseX = e.clientX;
      mouseY = e.clientY;
    });

    function animateCursor() {
      cursorX += (mouseX - cursorX) * 0.1;
      cursorY += (mouseY - cursorY) * 0.1;
      
      customCursor.style.transform = `translate(${cursorX}px, ${cursorY}px)`;
      requestAnimationFrame(animateCursor);
    }
    animateCursor();

    // Efectos de cursor en elementos interactivos
    const interactiveElements = document.querySelectorAll('a, button, .service-card, .team-card, input, textarea, select');
    interactiveElements.forEach(el => {
      el.addEventListener('mouseenter', () => {
        customCursor.classList.add('cursor-hover');
      });
      el.addEventListener('mouseleave', () => {
        customCursor.classList.remove('cursor-hover');
      });
    });

    // Navegación suave
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Efecto de escritura para el título principal
    function typeWriter(element, text, speed = 100) {
      let i = 0;
      element.innerHTML = '';
      
      function type() {
        if (i < text.length) {
          element.innerHTML += text.charAt(i);
          i++;
          setTimeout(type, speed);
        }
      }
      type();
    }

    // Activar efecto de escritura cuando se carga la página
    window.addEventListener('load', () => {
      const heroTitle = document.querySelector('.hero h1');
      if (heroTitle) {
        const originalText = heroTitle.textContent;
        setTimeout(() => {
          typeWriter(heroTitle, originalText, 80);
        }, 1000);
      }
    });

    // Parallax effect para el hero
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const hero = document.querySelector('.hero');
      const rate = scrolled * -0.3;
      
      if (hero) {
        hero.style.transform = `translateY(${rate}px)`;
      }
    });

    // Contador animado para estadísticas
    function animateCounter(element, start, end, duration) {
      let startTimestamp = null;
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const current = Math.floor(progress * (end - start) + start);
        element.textContent = current + (element.textContent.includes('+') ? '+' : '') + 
                             (element.textContent.includes('%') ? '%' : '') +
                             (element.textContent.includes('/') ? '/7' : '');
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      };
      window.requestAnimationFrame(step);
    }

    // Observer para activar contadores cuando entran en vista
    const observerOptions = {
      threshold: 0.5,
      rootMargin: '0px 0px -100px 0px'
    };

    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const statNumber = entry.target.querySelector('.stat-number');
          const text = statNumber.textContent;
          
          if (text.includes('500')) {
            animateCounter(statNumber, 0, 500, 2000);
          } else if (text.includes('50')) {
            animateCounter(statNumber, 0, 50, 1500);
          } else if (text.includes('99.9')) {
            animateCounter(statNumber, 0, 99.9, 2500);
          }
          
          statsObserver.unobserve(entry.target);
        }
      });
    }, observerOptions);

    document.querySelectorAll('.stat-box').forEach(stat => {
      statsObserver.observe(stat);
    });

    // Validación y envío del formulario
    const contactForm = document.querySelector('#contacto form');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Aquí puedes agregar la lógica de envío del formulario
        // Por ahora, solo mostramos una alerta
        const submitBtn = this.querySelector('.cyber-button');
        const originalText = submitBtn.textContent;
        
        submitBtn.textContent = 'Enviando...';
        submitBtn.style.pointerEvents = 'none';
        
        setTimeout(() => {
          submitBtn.textContent = '¡Mensaje Enviado!';
          setTimeout(() => {
            submitBtn.textContent = originalText;
            submitBtn.style.pointerEvents = 'auto';
            this.reset();
          }, 2000);
        }, 1500);
      });
    }

    // Easter egg: Konami code
    let konamiCode = [];
    const konami = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65];
    
    document.addEventListener('keydown', (e) => {
      konamiCode.push(e.keyCode);
      if (konamiCode.length > konami.length) {
        konamiCode.shift();
      }
      
      if (JSON.stringify(konamiCode) === JSON.stringify(konami)) {
        // Activar modo matrix
        document.body.style.background = 'linear-gradient(45deg, #000, #001100, #000)';
        customCursor.style.borderColor = '#00ff00';
        document.querySelectorAll('.neon-text').forEach(el => {
          el.style.color = '#00ff00';
          el.style.textShadow = '0 0 10px #00ff00, 0 0 20px #00ff00, 0 0 30px #00ff00';
        });
        
        setTimeout(() => {
          location.reload();
        }, 5000);
      }
    });

    // Preloader
    window.addEventListener('load', () => {
      const preloader = document.createElement('div');
      preloader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--dark);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10001;
        transition: opacity 0.5s ease;
      `;
      
      preloader.innerHTML = `
        <div style="text-align: center;">
          <i class="fas fa-microchip fa-3x neon-text" style="animation: pulse 1s infinite;"></i>
          <p class="neon-text mt-3">Inicializando Sistema...</p>
        </div>
      `;
      
      document.body.appendChild(preloader);
      
      setTimeout(() => {
        preloader.style.opacity = '0';
        setTimeout(() => {
          preloader.remove();
        }, 500);
      }, 2000);
    });
  </script>
</body>
</html>