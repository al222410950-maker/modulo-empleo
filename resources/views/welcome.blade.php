<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Módulo de Empleo Lerma</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONOS -->

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f5f7fa;
            font-family:Arial, Helvetica, sans-serif;
        }

        /* TOPBAR */

        .topbar{
            background:#7b1020;
            color:white;
            padding:8px 0;
            font-size:14px;
        }

        .topbar i{
            margin-right:5px;
        }

        /* NAVBAR */

        .navbar{
            background:white;
            padding:20px 0;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        .logo{
            height:80px;
        }

        .navbar-nav .nav-link{
            color:#333;
            font-weight:600;
            margin-left:15px;
        }

        .navbar-nav .nav-link:hover{
            color:#7b1020;
        }

        .btn-admin{
            background:#7b1020;
            color:white;
            border-radius:10px;
            padding:10px 20px;
            font-weight:bold;
        }

        .btn-admin:hover{
            background:#5c0c18;
            color:white;
        }

        /* HERO */

        .hero{
            padding:120px 0;
            background:
            linear-gradient(rgba(0,0,0,.5),
            rgba(0,0,0,.5)),
            url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=1400&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
            color:white;
        }

        .titulo{
            font-size:65px;
            font-weight:bold;
        }

        .texto{
            font-size:22px;
            color:#f1f1f1;
        }

        .btn-lerma{
            background:#7b1020;
            color:white;
            padding:15px 30px;
            border-radius:12px;
            font-weight:bold;
            border:none;
        }

        .btn-lerma:hover{
            background:#5c0c18;
            color:white;
        }

        /* ESTADISTICAS */

        .estadisticas{
            margin-top:-70px;
        }

        .card-stat{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
        }

        .numero{
            font-size:45px;
            font-weight:bold;
            color:#7b1020;
        }

        .icono{
            font-size:45px;
            color:#7b1020;
        }

        /* INFO */

        .section{
            padding:90px 0;
        }

        .titulo-section{
            font-weight:bold;
            color:#444;
        }

        .card-info{
            border:none;
            border-radius:20px;
            box-shadow:0 2px 15px rgba(0,0,0,.08);
            transition:.3s;
        }

        .card-info:hover{
            transform:translateY(-5px);
        }

        /* FOOTER */

        footer{
            background:#7b1020;
            color:white;
            padding:30px 0;
        }

    </style>

</head>

<body>

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="container d-flex justify-content-between">

            <div>

                <i class="bi bi-geo-alt-fill"></i>
                Lerma, Estado de México

            </div>

            <div>

                <i class="bi bi-telephone-fill"></i>
                Dirección de Desarrollo Económico

            </div>

        </div>

    </div>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <!-- LOGO -->

            <a href="/">

                <img src="{{ asset('images/logo-lerma.png') }}"
                    class="logo">

            </a>

            <!-- MENU -->

            <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                id="menu">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">

                        <a href="/"
                            class="nav-link">

                            Inicio

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="/vacantes"
                            class="nav-link">

                            Vacantes

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="/registro"
                            class="nav-link">

                            Regístrate

                        </a>

                    </li>

                </ul>

                <a href="/admin"
                    class="btn btn-admin">

                    <i class="bi bi-person-fill-lock"></i>
                    Administrativo

                </a>

            </div>

        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-7">

                    <h1 class="titulo">

                        Impulsando el Empleo
                        y Desarrollo Económico
                        de Lerma

                    </h1>

                    <p class="texto mt-4">

                        Plataforma oficial para consulta de vacantes
                        y registro ciudadano del municipio de Lerma.

                    </p>

                    <div class="mt-4">

                        <a href="/vacantes"
                            class="btn btn-lerma me-3">

                            <i class="bi bi-briefcase-fill"></i>
                            Ver Vacantes

                        </a>

                        <a href="/registro"
                            class="btn btn-light btn-lg">

                            <i class="bi bi-person-plus-fill"></i>
                            Registrarme

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ESTADISTICAS -->

    <section class="estadisticas">

        <div class="container">

            <div class="row">

                <div class="col-md-4 mb-4">

                    <div class="card card-stat">

                        <div class="card-body text-center p-5">

                            <i class="bi bi-briefcase-fill icono"></i>

                            <div class="numero mt-3">
                                120+
                            </div>

                            <h5>
                                Vacantes Publicadas
                            </h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="card card-stat">

                        <div class="card-body text-center p-5">

                            <i class="bi bi-people-fill icono"></i>

                            <div class="numero mt-3">
                                350+
                            </div>

                            <h5>
                                Ciudadanos Registrados
                            </h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="card card-stat">

                        <div class="card-body text-center p-5">

                            <i class="bi bi-building-fill icono"></i>

                            <div class="numero mt-3">
                                40+
                            </div>

                            <h5>
                                Empresas Vinculadas
                            </h5>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- INFORMACION -->

    <section class="section">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="titulo-section">

                    Dirección de Desarrollo Económico

                </h2>

                <p class="text-secondary mt-3">

                    Promoviendo oportunidades laborales y fortaleciendo
                    el crecimiento económico del municipio de Lerma.

                </p>

            </div>

            <div class="row justify-content-center">

                <!-- VACANTES -->

                <div class="col-md-5 mb-4">

                    <div class="card card-info h-100">

                        <div class="card-body p-5 text-center">

                            <i class="bi bi-briefcase-fill icono"></i>

                            <h4 class="mt-4">

                                Vacantes

                            </h4>

                            <p class="text-secondary">

                                Consulta oportunidades laborales disponibles
                                en el municipio de Lerma.

                            </p>

                        </div>

                    </div>

                </div>

                <!-- REGISTRO -->

                <div class="col-md-5 mb-4">

                    <div class="card card-info h-100">

                        <div class="card-body p-5 text-center">

                            <i class="bi bi-person-vcard-fill icono"></i>

                            <h4 class="mt-4">

                                Registro Ciudadano

                            </h4>

                            <p class="text-secondary">

                                Registra tu información laboral,
                                experiencia y currículum vitae.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->

    <footer>

        <div class="container text-center">

            <p class="mb-0">

                H. Ayuntamiento de Lerma · Dirección de Desarrollo Económico

            </p>

        </div>

    </footer>

    <!-- JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>