<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar Vacante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .contenedor{

            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
            margin-top:50px;

        }

        .titulo{

            color:#7b1020;
            font-weight:bold;

        }

        .btn-lerma{

            background:#7b1020;
            color:white;
            border:none;
            padding:12px;

        }

        .btn-lerma:hover{

            background:#5c0c18;
            color:white;

        }

        .imagen{

            width:100%;
            height:250px;
            object-fit:cover;
            border-radius:15px;
            margin-bottom:20px;

        }

    </style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="contenedor">

                <h2 class="titulo text-center mb-4">

                    Editar Vacante

                </h2>

                @if($vacante->imagen)

                <img src="{{ asset('storage/'.$vacante->imagen) }}"
                    class="imagen">

                @endif

                <form action="/vacantes/{{ $vacante->id }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>

                            Empresa

                        </label>

                        <input type="text"
                            name="empresa"
                            value="{{ $vacante->empresa }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>

                            Vacante

                        </label>

                        <input type="text"
                            name="vacante"
                            value="{{ $vacante->vacante }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>

                            Descripción

                        </label>

                        <textarea name="descripcion"
                            rows="4"
                            class="form-control">{{ $vacante->descripcion }}</textarea>

                    </div>

                    <div class="mb-4">

                        <label>

                            Cambiar imagen

                        </label>

                        <input type="file"
                            name="imagen"
                            class="form-control">

                    </div>

                    <button class="btn btn-lerma w-100">

                        ACTUALIZAR VACANTE

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>

</html>