<!DOCTYPE html>
<html>
<head>
    <title>Crear Curso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <nav class="blue darken-1">
        <div class="nav-wrapper container">
            <a href="#" class="brand-logo">Sistema Académico</a>
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="<?= site_url('/alumnos') ?>">Alumnos</a></li>
                <li class="active"><a href="<?= site_url('/cursos') ?>">Cursos</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h4>Crear Nuevo Curso</h4>
        <form action="<?= site_url('cursos/store') ?>" method="post">
            <div class="input-field">
                <input type="text" id="nombre" name="nombre" required>
                <label for="nombre">Nombre del Curso</label>
            </div>
            
            <div class="input-field">
                <input type="text" id="profesor" name="profesor" required>
                <label for="profesor">Profesor</label>
            </div>
            
            <button type="submit" class="btn waves-effect">Guardar</button>
            <a href="<?= site_url('cursos') ?>" class="btn grey waves-effect">Cancelar</a>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>