<!DOCTYPE html>
<html>
<head>
    <title>Editar Curso</title>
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
        <h4>Editar Curso</h4>
        <form action="<?= site_url('cursos/update/' . $curso['curso']) ?>" method="post">
            <div class="input-field">
                <input type="text" id="nombre" name="nombre" value="<?= $curso['nombre'] ?>" required>
                <label for="nombre">Nombre del Curso</label>
            </div>
            
            <div class="input-field">
                <input type="text" id="profesor" name="profesor" value="<?= $curso['profesor'] ?>" required>
                <label for="profesor">Profesor</label>
            </div>
            
            <p>
                <label>
                    <input type="checkbox" name="inactivo" value="1" <?= $curso['inactivo'] ? 'checked' : '' ?>>
                    <span>Inactivo</span>
                </label>
            </p>
            
            <button type="submit" class="btn waves-effect">Actualizar</button>
            <a href="<?= site_url('cursos') ?>" class="btn grey waves-effect">Cancelar</a>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.updateTextFields();
        });
    </script>
</body>
</html>