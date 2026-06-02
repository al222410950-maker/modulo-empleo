<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Solicitantes SILAP</title>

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
            margin-top:40px;

        }

        .titulo{

            color:#7b1020;
            font-weight:bold;

        }

        .table-dark{

            background:#7b1020 !important;

        }

    </style>

</head>

<body>

<div class="container">

    <div class="contenedor">

        <div class="d-flex justify-content-between mb-4">

            <h2 class="titulo">

                Registros SILAP

            </h2>

            <a href="/dashboard"
                class="btn btn-dark">

                Volver

            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>Nombre</th>

                        <th>CURP</th>

                        <th>Fecha de Nacimiento</th>

                        <th>Edad</th>

                        <th>Teléfono</th>

                        <th>Lugar de Nacimiento</th>

                        <th>Domicilio</th>

                        <th>Colonia</th>

                        <th>Municipio</th>

                        <th>Correo Electrónico</th>

                        <th>Último grado de estudios</th>

                        <th>Carrera</th>

                        <th>Puesto Deseado</th>

                        <th>Salario Pretendido</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($solicitantes as $s)

                    <tr>

                        <td>

                            {{ $s->nombre }}
                            {{ $s->apellido_paterno }}
                            {{ $s->apellido_materno }}

                        </td>

                        <td>

                            {{ $s->curp }}

                        </td>

                        <td>

                            {{ $s->fecha_nacimiento }}

                        </td>

                        <td>

                            {{ $s->edad }}

                        </td>

                        <td>

                            {{ $s->telefono1 }}

                        </td>

                        <td>

                            {{ $s->lugar_nacimiento }}

                        </td>

                        <td>

                            {{ $s->domicilio }}

                        </td>

                        <td>

                            {{ $s->colonia }}

                        </td>

                        <td>

                            {{ $s->municipio }}

                        </td>

                        <td>

                            {{ $s->correo }}

                        </td>

                        <td>

                            {{ $s->grado_estudios }}

                        </td>

                        <td>

                            {{ $s->carrera_especialidad }}

                        </td>

                        <td>

                            {{ $s->puesto_deseado }}

                        </td>

                        <td>

                            {{ $s->salario_pretendido }}

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>