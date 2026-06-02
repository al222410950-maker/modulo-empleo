<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .login{

            width:400px;
            margin:auto;
            margin-top:120px;
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);

        }

        .titulo{
            color:#7b1020;
            font-weight:bold;
        }

        .btn-login{
            background:#7b1020;
            color:white;
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
        }

    </style>

</head>
<body>

<div class="login">

    <h2 class="text-center titulo mb-4">

        Administrativo

    </h2>

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    <form method="POST" action="/admin">

        @csrf

        <div class="mb-3">

            <label>Usuario</label>

            <input type="text"
                name="usuario"
                class="form-control">

        </div>

        <div class="mb-4">

            <label>Contraseña</label>

            <input type="password"
                name="password"
                class="form-control">

        </div>

        <button class="btn-login">

            INGRESAR

        </button>

    </form>

</div>

</body>
</html>