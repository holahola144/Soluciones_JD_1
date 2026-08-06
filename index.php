<?php
/**
 * Página de Aterrizaje Pública (Landing Page)
 * Soluciones Informática JD & PortilloLab Enterprise
 */
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soluciones Informáticas JD & PortilloLab | Soporte IT, Automatización y Datos</title>
  <meta name="description" content="Servicios profesionales de soporte IT preventivo, auditoría de infraestructura y gobierno de datos. Creadores de ITAT y DS Guardian.">
  <link rel="icon" type="image/x-icon" href="favicon_1.ico">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <script src="main.js" defer></script>
</head>

<body>

  <!-- Header & Glass Navigation -->
  <header>
    <div class="container nav-container">
      <a href="#" class="logo" id="logoLink">
        <img src="logo_jd.png" alt="Soluciones Informáticas JD" class="logo-img">
        <div class="logo-text">
          <span class="logo-title">Soluciones Informáticas JD</span>
          <span class="logo-subtitle">PortilloLab Enterprise</span>
        </div>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Abrir Menú">
        <i class="fa-solid fa-bars"></i>
      </button>

      <ul class="nav-menu" id="navMenu">
        <li><a href="#inicio" class="nav-link active" id="navInicio">Inicio</a></li>
        <li><a href="#servicios" class="nav-link" id="navServicios">Servicios MSP</a></li>
        <li><a href="#herramientas" class="nav-link" id="navHerramientas">Herramientas Propietarias</a></li>
        <li><a href="#nosotros" class="nav-link" id="navNosotros">Equipo</a></li>
        <li><a href="#contacto" class="nav-link" id="navContacto">Contacto</a></li>
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <li><a href="admin.php" class="btn btn-primary"><i class="fa-solid fa-user-shield"></i> Panel Admin</a></li>
            <?php else: ?>
                <li><a href="dashboard.php" class="btn btn-primary"><i class="fa-solid fa-gauge"></i> Mi Panel</a></li>
            <?php endif; ?>
            <li><a href="logout.php" class="btn btn-secondary"><i class="fa-solid fa-right-from-bracket"></i> Salir</a></li>
        <?php else: ?>
            <li><a href="login.php" class="btn btn-secondary"><i class="fa-solid fa-right-to-bracket"></i> Ingresar</a></li>
            <li><a href="#contacto" class="btn btn-primary" id="navCTA"><i class="fa-solid fa-stethoscope"></i> Solicitar Auditoría</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="inicio" class="hero">
    <div class="container hero-grid">
      <div>
        <div class="badge"><i class="fa-solid fa-bolt"></i> Soporte IT 100% Preventivo & Gobierno de Datos</div>
        <h1 class="hero-title">Infraestructura IT Estable y Datos Listos para Producción</h1>
        <p class="hero-subtitle">
          Protegemos tu empresa contra caídas de sistema, servidores lentos y fugas de datos mediante automatización preventiva y auditorías continuas impulsadas por nuestras propias herramientas: <strong>ITAT</strong> y <strong>DS Guardian</strong>.
        </p>

        <div class="hero-cta">
          <a href="#contacto" class="btn btn-primary" id="heroBtnAudit">
            <i class="fa-solid fa-circle-check"></i> Diagnóstico Inicial Gratuito
          </a>
          <a href="#herramientas" class="btn btn-secondary" id="heroBtnTools">
            <i class="fa-solid fa-code"></i> Conocer ITAT & DS Guardian
          </a>
        </div>

        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-number">99.9%</span>
            <span class="stat-label">Disponibilidad de Servidores</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">&lt; 15 min</span>
            <span class="stat-label">Respuesta a Incidentes</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">0</span>
            <span class="stat-label">Data Leakage en Pipelines</span>
          </div>
        </div>
      </div>

      <!-- Live Terminal / Console Card Preview -->
      <div class="console-card">
        <div class="console-header">
          <div class="console-btn btn-red"></div>
          <div class="console-btn btn-yellow"></div>
          <div class="console-btn btn-green"></div>
          <span class="console-title">portillolab-terminal ~ v2.4</span>
        </div>
        <div class="console-body" id="consoleBody">
          <!-- Dynamic Terminal Content via main.js -->
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="servicios" class="section">
    <div class="container">
      <div class="section-header text-center">
        <div class="badge"><i class="fa-solid fa-gears"></i> Catálogo de Servicios</div>
        <h2 class="section-title">Soluciones Integrales para la Empresa Moderna</h2>
        <p class="section-subtitle">Brindamos cobertura completa desde el mantenimiento físico y lógico de redes hasta la analítica avanzada de datos.</p>
      </div>

      <div class="services-grid">
        <!-- Service 1 -->
        <div class="service-card" id="cardMSP">
          <div class="service-icon"><i class="fa-solid fa-server"></i></div>
          <h3 class="service-title">Soporte IT & Mantenimiento Preventivo (MSP)</h3>
          <p class="service-desc">Supervisión continua de servidores Linux/Windows con reparación automática de servicios fuera de línea.</p>
          <ul class="service-features">
            <li><i class="fa-solid fa-check"></i> Monitoreo de CPU, RAM, Disco y Red 24/7</li>
            <li><i class="fa-solid fa-check"></i> Autoreparación de MySQL, Nginx, Docker y Power BI</li>
            <li><i class="fa-solid fa-check"></i> Gestión de Tickets con Helpdesk integrado</li>
          </ul>
        </div>

        <!-- Service 2 -->
        <div class="service-card" id="cardData">
          <div class="service-icon"><i class="fa-solid fa-chart-line"></i></div>
          <h3 class="service-title">Auditoría & Gobierno de Datos (DS Guardian)</h3>
          <p class="service-desc">Aseguramiento de calidad de datos, eliminación de Data Leakage y validación de modelos analíticos.</p>
          <ul class="service-features">
            <li><i class="fa-solid fa-check"></i> Control de calidad QA previo a entrenamiento ML</li>
            <li><i class="fa-solid fa-check"></i> Winsorization de outliers sin data leakage</li>
            <li><i class="fa-solid fa-check"></i> Reportes automatizados en Markdown/PDF</li>
          </ul>
        </div>

        <!-- Service 3 -->
        <div class="service-card" id="cardNet">
          <div class="service-icon"><i class="fa-solid fa-network-wired"></i></div>
          <h3 class="service-title">Conectividad & Redes Empresariales</h3>
          <p class="service-desc">Diseño, instalación y optimización de redes cableadas e inalámbricas de alta disponibilidad.</p>
          <ul class="service-features">
            <li><i class="fa-solid fa-check"></i> Cableado estructurado y certificación de red</li>
            <li><i class="fa-solid fa-check"></i> Configuración de Firewalls y VPNs seguras</li>
            <li><i class="fa-solid fa-check"></i> Garantía de trabajo sin interrupciones</li>
          </ul>
        </div>

        <!-- Service 4 -->
        <div class="service-card" id="cardDev">
          <div class="service-icon"><i class="fa-solid fa-laptop-code"></i></div>
          <h3 class="service-title">Desarrollo Web & Tableros BI a Medida</h3>
          <p class="service-desc">Creación de aplicaciones web, APIs y tableros interactivos en Power BI para la toma de decisiones.</p>
          <ul class="service-features">
            <li><i class="fa-solid fa-check"></i> Interfaces modernas, rápidas y adaptables</li>
            <li><i class="fa-solid fa-check"></i> Tableros de control ejecutivos en Power BI</li>
            <li><i class="fa-solid fa-check"></i> Asesoramiento y soporte continuo</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Frameworks / Proprietary Tools Showcase -->
  <section id="herramientas" class="section tools-showcase">
    <div class="container">
      <div class="section-header text-center">
        <div class="badge"><i class="fa-solid fa-microchip"></i> Tecnología Propietaria</div>
        <h2 class="section-title">Nuestras Plataformas de Automatización</h2>
        <p class="section-subtitle">A diferencia de otros proveedores, operamos con software propio desarrollado para garantizar la máxima velocidad y precisión.</p>
      </div>

      <div class="tools-grid">
        <!-- Tool 1: ITAT -->
        <div class="tool-box" id="boxITAT">
          <span class="tool-badge">IT Automation</span>
          <h3 class="tool-title"><i class="fa-solid fa-terminal text-cyan"></i> ITAT Framework</h3>
          <p class="tool-desc">Toolkit en Python de grado empresarial para inventario en tiempo real, auditoría de políticas de seguridad, reparación asistida por Skills y generación de informes ejecutivos HTML Dark-Mode.</p>
          <a href="https://github.com/PortilloLab/it-automation-toolkit" target="_blank" class="btn btn-secondary" id="btnGithubITAT">
            <i class="fa-brands fa-github"></i> Ver Repositorio ITAT
          </a>
        </div>

        <!-- Tool 2: DS Guardian -->
        <div class="tool-box" id="boxDSGuardian">
          <span class="tool-badge">Data Governance</span>
          <h3 class="tool-title"><i class="fa-solid fa-shield-virus text-emerald"></i> DS Guardian</h3>
          <p class="tool-desc">Marco de trabajo especializado en calidad de datos y machine learning. Detecta fugas de información, limpia nulos/duplicados con aislamiento train-test y genera reportes técnicos de auditoría.</p>
          <a href="https://github.com/PortilloLab/ds_guardian" target="_blank" class="btn btn-secondary" id="btnGithubDSG">
            <i class="fa-brands fa-github"></i> Ver Repositorio DS Guardian
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section id="nosotros" class="section">
    <div class="container">
      <div class="section-header text-center">
        <div class="badge"><i class="fa-solid fa-users"></i> Quienes Somos</div>
        <h2 class="section-title">El Equipo Detrás de Soluciones JD</h2>
        <p class="section-subtitle">Profesionales apasionados por la tecnología, la educación y la seguridad informática.</p>
      </div>

      <div class="team-grid">
        <!-- Member 1 -->
        <div class="team-card" id="teamJose">
          <div class="team-avatar"><i class="fa-solid fa-user-gear"></i></div>
          <h3 class="team-name">José Daniel Portillo</h3>
          <p class="team-role">Fundador & Especialista en Sistemas e IA/Datos</p>
          <p class="team-bio">Técnico Especializado en Sistemas de Computadoras, Programación y Profesor ETP. Creador de ITAT y DS Guardian.</p>
        </div>

        <!-- Member 2 -->
        <div class="team-card" id="teamSergio">
          <div class="team-avatar"><i class="fa-solid fa-user-shield"></i></div>
          <h3 class="team-name">Sergio Duarte</h3>
          <p class="team-role">Licenciado en Seguridad Informática</p>
          <p class="team-bio">Especialista en hardenning de servidores, análisis de vulnerabilidades y seguridad de redes corporativas.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contacto" class="section">
    <div class="container">
      <div class="contact-grid">
        <div>
          <div class="badge"><i class="fa-solid fa-paper-plane"></i> Contacto Directo</div>
          <h2 class="section-title">¿Listo para Proteger tu Infraestructura?</h2>
          <p class="section-subtitle" style="text-align: left;">Solicita tu diagnóstico e inventario inicial sin costo. Evaluaremos el estado de tus servidores y datos.</p>

          <div class="contact-info-list">
            <div class="contact-info-item">
              <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
              <div>
                <strong>Teléfono / WhatsApp:</strong>
                <p class="text-cyan">3764 - 393390</p>
              </div>
            </div>

            <div class="contact-info-item">
              <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
              <div>
                <strong>Correo Electrónico:</strong>
                <p class="text-cyan">jsdnlportillo@gmail.com</p>
              </div>
            </div>

            <div class="contact-info-item">
              <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div>
                <strong>Ubicación:</strong>
                <p class="text-muted">Posadas, Misiones, Argentina (Servicios Remotos Globales)</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form">
          <form id="auditForm" action="procesar_contacto.php" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
              <label for="formName" class="form-label">Nombre Completo / Empresa</label>
              <input type="text" id="formName" name="nombre" class="form-input" placeholder="Ej. Carlos Gómez - Empresa X" required>
            </div>

            <div class="form-group">
              <label for="formEmail" class="form-label">Correo Electrónico</label>
              <input type="email" id="formEmail" name="email" class="form-input" placeholder="carlos@empresa.com" required>
            </div>

            <div class="form-group">
              <label for="formService" class="form-label">Servicio de Interés</label>
              <select id="formService" name="servicio" class="form-select">
                <option value="Auditoría Preventiva ITAT">Auditoría Preventiva ITAT (Soporte IT)</option>
                <option value="Auditoría de Datos DS Guardian">Auditoría & Gobierno de Datos (DS Guardian)</option>
                <option value="Conectividad y Redes">Conectividad, Firewalls y Redes</option>
                <option value="Desarrollo Web / Power BI">Desarrollo Web / Tableros Power BI</option>
              </select>
            </div>

            <div class="form-group">
              <label for="formMessage" class="form-label">Mensaje o Detalle del Requerimiento</label>
              <textarea id="formMessage" name="mensaje" class="form-textarea" rows="4" placeholder="Cuéntanos brevemente sobre la infraestructura de tu empresa..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;" id="btnSubmitForm">
              <i class="fa-solid fa-paper-plane"></i> Enviar Solicitud de Auditoría
            </button>
            <div id="formResponse" style="display: none;"></div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="logo" style="margin-bottom: 14px;">
            <img src="logo_jd.png" alt="Soluciones Informáticas JD" class="logo-img">
            <div class="logo-text">
              <span class="logo-title">Soluciones Informáticas JD</span>
              <span class="logo-subtitle">PortilloLab Enterprise</span>
            </div>
          </div>
          <p class="text-muted">Servicios de Soporte IT Preventivo, Automatización de Infraestructura y Gobierno de Datos.</p>
          <div class="footer-socials">
            <a href="https://www.linkedin.com/in/jos%C3%A9-daniel-portillo-84657025/" target="_blank" class="social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://github.com/PortilloLab" target="_blank" class="social-btn" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
            <a href="https://www.facebook.com/harsoftec/" target="_blank" class="social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/#reactivated" target="_blank" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>

        <div>
          <h4 style="color: #fff; margin-bottom: 16px;">Enlaces Rápidos</h4>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px;">
            <li><a href="#inicio" class="text-muted" style="text-decoration: none;">Inicio</a></li>
            <li><a href="#servicios" class="text-muted" style="text-decoration: none;">Servicios MSP</a></li>
            <li><a href="#herramientas" class="text-muted" style="text-decoration: none;">ITAT & DS Guardian</a></li>
            <li><a href="#contacto" class="text-muted" style="text-decoration: none;">Contacto</a></li>
          </ul>
        </div>

        <div>
          <h4 style="color: #fff; margin-bottom: 16px;">Herramientas</h4>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px;">
            <li><a href="https://github.com/PortilloLab/it-automation-toolkit" target="_blank" class="text-muted" style="text-decoration: none;">ITAT Repository</a></li>
            <li><a href="https://github.com/PortilloLab/ds_guardian" target="_blank" class="text-muted" style="text-decoration: none;">DS Guardian Repository</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; 2026 Soluciones Informáticas JD & PortilloLab. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Button -->
  <a href="https://api.whatsapp.com/send?phone=543764393390&text=Hola!%20Me%20interesa%20solicitar%20un%20diagn%C3%B3stico%20de%20infraestructura%20IT" target="_blank" class="whatsapp-float" aria-label="Contacto WhatsApp" id="floatWhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

</body>

</html>
