<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Agregar Vacante</title>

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

    </style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="contenedor">

                <h2 class="titulo text-center mb-4">

                    Agregar Vacante

                </h2>

                <form action="/vacantes"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <label>

                            Nombre de la Empresa

                        </label>

                        <input type="text"
                            name="empresa"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>

                            Vacante

                        </label>

                        <input type="text"
                            name="vacante"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>

                            Descripción

                        </label>

                        <textarea name="descripcion"
                            rows="4"
                            class="form-control"></textarea>

                    </div>

                    <div class="mb-4">

                        <label>

                            Imagen

                        </label>

                        <input type="file"
                            name="imagen"
                            class="form-control">

                    </div>

                    <button class="btn btn-lerma w-100">

                        GUARDAR VACANTE

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>

</html> 