<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Dashboard Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f4f6f9;
        }

        .sidebar{

            width:260px;
            height:100vh;
            background:#7b1020;
            position:fixed;
            padding:30px;
            color:white;

        }

        .sidebar h3{

            font-weight:bold;
            margin-bottom:40px;

        }

        .sidebar a{

            display:block;
            color:white;
            text-decoration:none;
            padding:15px;
            border-radius:10px;
            margin-bottom:10px;
            transition:.3s;

        }

        .sidebar a:hover{

            background:rgba(255,255,255,.1);

        }

        .contenido{

            margin-left:280px;
            padding:40px;

        }

        .card-panel{

            border:none;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);

        }

        .icono{

            font-size:50px;
            color:#7b1020;

        }

        .numero{

            font-size:40px;
            font-weight:bold;

        }

    </style>

</head>

<body>

<div class="sidebar">

    <h3>

        Administrativo

    </h3>

    <a href="/dashboard">

        <i class="bi bi-speedometer2"></i>
        Dashboard

    </a>

    <a href="/solicitantes">

        <i class="bi bi-people-fill"></i>
        Solicitantes SILAP

    </a>

    <a href="/vacantes">

        <i class="bi bi-briefcase-fill"></i>
        Vacantes Públicas

    </a>

    <a href="/vacantes/create">

        <i class="bi bi-plus-circle-fill"></i>
        Agregar Vacante

    </a>

    <a href="/">

        <i class="bi bi-house-fill"></i>
        Ir al Inicio

    </a>

</div>

<div class="contenido">

    <h1 class="mb-5">

        Panel Administrativo

    </h1>

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card card-panel">

                <div class="card-body text-center p-5">

                    <i class="bi bi-people-fill icono"></i>

                    <div class="numero mt-3">

                        {{ $solicitantes }}

                    </div>

                    <h5>

                        Solicitantes Registrados

                    </h5>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card card-panel">

                <div class="card-body text-center p-5">

                    <i class="bi bi-briefcase-fill icono"></i>

                    <div class="numero mt-3">

                        {{ $vacantes }}

                    </div>

                    <h5>

                        Vacantes Activas

                    </h5>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>