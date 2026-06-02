<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro SILAP</title>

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
            margin-bottom:40px;
        }

        .titulo{
            color:#7b1020;
            font-weight:bold;
        }

        .seccion{
            background:#7b1020;
            color:white;
            padding:10px 15px;
            border-radius:10px;
            margin-top:40px;
            margin-bottom:20px;
            text-align:center;
            font-weight:bold;
            letter-spacing:1px;
        }

        .btn-guardar{
            background:#7b1020;
            color:white;
            padding:12px 30px;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            width:auto;
        }

        .btn-guardar:hover{
            background:#5c0c18;
        }

        th{
            background:#f8f9fa;
            vertical-align:middle;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="contenedor">

        <div class="text-center mb-5">


            <h2 class="titulo mt-4">

                REGISTRO PERSONAL SILAP

            </h2>

        </div>

        <form action="/registro"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <!-- DATOS PERSONALES -->

            <div class="seccion">
                DATOS PERSONALES
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Nombre(s)</label>

                    <input type="text"
                        name="nombre"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Apellido paterno</label>

                    <input type="text"
                        name="apellido_paterno"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Apellido materno</label>

                    <input type="text"
                        name="apellido_materno"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Entidad federativa</label>

                    <input type="text"
                        name="entidad_federativa"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Municipio o Delegación</label>

                    <input type="text"
                        name="municipio"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Domicilio</label>

                    <input type="text"
                        name="domicilio"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Colonia</label>

                    <input type="text"
                        name="colonia"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Código Postal</label>

                    <input type="text"
                        name="cp"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Teléfono 1</label>

                    <input type="text"
                        name="telefono1"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Teléfono 2</label>

                    <input type="text"
                        name="telefono2"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Correo electrónico</label>

                    <input type="email"
                        name="correo"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>CURP</label>

                    <input type="text"
                        name="curp"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Lugar de nacimiento</label>

                    <input type="text"
                        name="lugar_nacimiento"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Fecha de nacimiento</label>

                    <input type="date"
                        name="fecha_nacimiento"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Edad</label>

                    <input type="number"
                        name="edad"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Mayor de edad</label>

                    <select name="mayor_edad"
                        class="form-control">

                        <option>SI</option>
                        <option>NO</option>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Clave de elector</label>

                    <input type="text"
                        name="clave_elector"
                        class="form-control">

                </div>

            </div>

            <!-- INCLUSION LABORAL -->

            <div class="seccion">
                INCLUSIÓN LABORAL
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Es persona con discapacidad</label>

                    <select name="discapacidad"
                        class="form-control">

                        <option>SI</option>
                        <option>NO</option>

                    </select>
                
                </div>

                 <div class="col-md-4 mb-3">

                    <label>Tipo de discapacidad</label>

                    <input type="text"
                        name="tipo_discapacidad"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Pertenece a un grupo vulnerable</label>

                    <select name="grupo_vulnerable"
                        class="form-control">

                        <option>SI</option>
                        <option>NO</option>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label>A que grupo pertenece</label>

                    <input type="text"
                        name="grupo_vulnerable"
                        class="form-control">

                </div>
            </div>

            <!-- ESCOLARIDAD -->

<div class="seccion">
    ESCOLARIDAD Y OTROS CONOCIMIENTOS
</div>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <tr>

                <th width="30%">
                    Último grado de estudios
                </th>

                <td>

                    <select name="grado_estudios"
                        class="form-select">

                        <option>Sin instrucción</option>

                        <option>Saber leer y escribir</option>

                        <option>Primaria</option>

                        <option>Secundaria/Sec. Técnica</option>

                        <option>Prepa o Vocacional</option>

                        <option>Carrera Comercial</option>

                        <option>Carrera Técnica</option>

                        <option>Profesional Técnico</option>

                        <option>T. Superior Universitario</option>

                        <option>Licenciatura</option>

                        <option>Maestría</option>

                        <option>Doctorado</option>

                    </select>

                </td>

            </tr>

            <tr>

                <th>
                    Carrera o especialidad
                </th>

                <td>

                    <input type="text"
                        name="carrera_especialidad"
                        class="form-control">

                </td>

            </tr>

            <tr>

                <th>
                    Situación académica
                </th>

                <td>

                    <div class="row">

                        <div class="col-md-2">

                            <div class="form-check">

                                <input type="radio"
                                    name="situacion_academica"
                                    value="Estudiante"
                                    class="form-check-input">

                                <label class="form-check-label">
                                    Estudiante
                                </label>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="form-check">

                                <input type="radio"
                                    name="situacion_academica"
                                    value="Diploma"
                                    class="form-check-input">

                                <label class="form-check-label">
                                    Diploma
                                </label>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-check">

                                <input type="radio"
                                    name="situacion_academica"
                                    value="Trunca"
                                    class="form-check-input">

                                <label class="form-check-label">
                                    Trunca
                                </label>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-check">

                                <input type="radio"
                                    name="situacion_academica"
                                    value="Pasante"
                                    class="form-check-input">

                                <label class="form-check-label">
                                    Pasante
                                </label>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-check">

                                <input type="radio"
                                    name="situacion_academica"
                                    value="Titulado"
                                    class="form-check-input">

                                <label class="form-check-label">
                                    Titulado
                                </label>

                            </div>

                        </div>

                    </div>

                </td>

            </tr>

            <tr>

                <th>
                    Conocimientos y habilidades
                </th>

                <td>

                    <textarea name="habilidades"
                        rows="3"
                        class="form-control"></textarea>

                </td>

            </tr>

            <tr>

                <th>
                    Idioma
                </th>

                <td>

                    <div class="row">

                        <div class="col-md-4">

                            <input type="text"
                                name="idioma"
                                class="form-control"
                                placeholder="Ejemplo: Inglés">

                        </div>

                        <div class="col-md-8">

                            <select name="nivel_idioma"
                                class="form-select">

                                <option>Básico</option>

                                <option>Intermedio</option>

                                <option>Avanzado</option>

                            </select>

                        </div>

                    </div>

                </td>

            </tr>

        </table>

    </div>

</div>

            <!-- PERFIL -->

            <div class="seccion">
                PERFIL LABORAL (ÚLTIMO TRABAJO O TRABAJO ACTUAL)
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Nombre o Razón Social</label>

                    <input type="text"
                        name="empresa"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Título de Puesto Ocupado</label>

                    <input type="text"
                        name="puesto_ocupado"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Fecha que salió</label>

                    <input type="date"
                        name="fecha_salio"
                        class="form-control">

                </div>
            </div>

            <!-- PUESTO -->

            <div class="seccion">
                PUESTO DESEADO
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Puesto deseado</label>

                    <input type="text"
                        name="puesto_deseado"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Salario pretendido</label>

                    <input type="text"
                        name="salario_pretendido"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Vinculación</label>

                    <input type="text"
                        name="vinculacion"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Colocado</label>

                    <select name="colocado"
                        class="form-control">

                        <option>SI</option>
                        <option>NO</option>

                    </select>

                </div>
            </div>

            <!-- CV -->

            <div class="seccion">
                CURRICULUM
            </div>

            <div class="mb-4">

                <label>Subir CV</label>

                <input type="file"
                    name="cv"
                    class="form-control">

            </div>

            <div class="text-center mt-5">

            <button class="btn-guardar">

                GUARDAR REGISTRO

            </button>

</div>
        

        </form>

    </div>

</div>

</body>

</html>
