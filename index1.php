<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecovigilant - Seguridad Sustentable</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Íconos Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Hoja de estilos personalizada -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-shield-lock-fill me-2"></i>Ecovigilant
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="inicio">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 fw-bold mb-3">Ecovigilant</h1>
                    <p class="lead mb-4">
                        Seguridad tecnológica sustentable.<br>
                        Instalación de sistemas de videovigilancia ecológica con energías renovables.<br>
                        ¡Monitoreo y protección ambiental a otro nivel!
                    </p>
                    <a href="#servicios" class="btn btn-success btn-lg shadow">Ver Servicios</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios -->
    <section id="servicios" class="container my-5">
        <h2 class="text-center mb-5 fw-bold">Nuestros Servicios</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm p-2">
                    <div class="card-body">
                        <div class="service-icon mb-3"><i class="bi bi-person-video3"></i></div>
                        <h5 class="card-title">Asesoría Personalizada Remota</h5>
                        <p class="card-text">Orientación profesional en tiempo real para la planificación, instalación y uso de sistemas de videovigilancia ecológica.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm p-2">
                    <div class="card-body">
                        <div class="service-icon mb-3"><i class="bi bi-tools"></i></div>
                        <h5 class="card-title">Instalación y Mantenimiento</h5>
                        <p class="card-text">Instalación y mantenimiento de sistemas de cámaras y dispositivos de seguridad con energías renovables.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm p-2">
                    <div class="card-body">
                        <div class="service-icon mb-3"><i class="bi bi-mortarboard"></i></div>
                        <h5 class="card-title">Capacitaciones</h5>
                        <p class="card-text">Capacitaciones presenciales y virtuales para el uso eficiente y seguro de los sistemas de seguridad implementados.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm p-2">
                    <div class="card-body">
                        <div class="service-icon mb-3"><i class="bi bi-laptop"></i></div>
                        <h5 class="card-title">Capacitación y Formación Digital</h5>
                        <p class="card-text">Formación digital para el fortalecimiento de competencias tecnológicas en monitoreo y administración de soluciones sustentables.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="container my-5">
        <h2 class="text-center mb-4 fw-bold">Contáctanos</h2>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <form>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo" required>
                    </div>
                    <div class="mb-3">
                        <label for="mensaje" class="form-label">Mensaje</label>
                        <textarea class="form-control" id="mensaje" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Enviar Mensaje</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-2">&copy; 2025 Ecovigilant. Todos los derechos reservados.</p>
            <small>
                <i class="bi bi-geo-alt-fill"></i> Colombia &middot;
                <i class="bi bi-envelope-fill"></i> info@ecovigilant.com
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
