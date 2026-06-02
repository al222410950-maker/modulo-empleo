<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Vacantes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .contenedor{

            margin-top:40px;
            margin-bottom:40px;

        }

        .titulo{

            color:#7b1020;
            font-weight:bold;

        }

        .card-vacante{

            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,.1);

        }

        .card-vacante img{

            height:220px;
            object-fit:cover;

        }

        .btn-lerma{

            background:#7b1020;
            color:white;
            border:none;

        }

        .btn-lerma:hover{

            background:#5c0c18;
            color:white;

        }

    </style>

</head>

<body>

<div class="container contenedor">

    <div class="d-flex justify-content-between align-items-center mb-5">

        <h1 class="titulo">

            Vacantes Disponibles

        </h1>

        <div>

            <a href="/"
                class="btn btn-dark">

                Inicio

            </a>


        </div>

    </div>

    <div class="row">

        @foreach($vacantes as $v)

        <div class="col-md-4 mb-4">

            <div class="card card-vacante h-100">

                @if($v->imagen)

                <img src="{{ asset('storage/'.$v->imagen) }}">

                @endif

                <div class="card-body">

                    <h4>

                        {{ $v->empresa }}

                    </h4>

                    <h5 class="text-secondary">

                        {{ $v->vacante }}

                    </h5>

                    <p class="mt-3">

                        {{ $v->descripcion }}

                    </p>

                

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>

</html>