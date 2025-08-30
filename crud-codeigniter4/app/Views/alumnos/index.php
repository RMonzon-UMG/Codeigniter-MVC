<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <nav class="blue darken-1">
        <div class="nav-wrapper container">
            <a href="#" class="brand-logo">Sistema Académico</a>
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li class="active"><a href="<?= site_url('/alumnos') ?>">Alumnos</a></li>
                <li><a href="<?= site_url('/cursos') ?>">Cursos</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
    <h4>Alumnos</h4>
    <a class="btn waves-effect" href="<?= site_url('alumnos/create') ?>">➕ Nuevo Alumno</a>
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Dirección</th>
            <th>Móvil</th>
            <th>Email</th>
            <th>Detalle</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alumnos as $alumno): ?>
        <tr>
            <td><?= $alumno['alumno'] ?></td>
            <td><?= $alumno['nombre'] ?></td>
            <td><?= $alumno['apellido'] ?></td>
            <td><?= $alumno['direccion'] ?></td>
            <td><?= $alumno['movil'] ?></td>
            <td><?= $alumno['email'] ?></td>
            <td>
                <i class="material-icons course-assignment-icon" 
                   data-alumno-id="<?= $alumno['alumno'] ?>"
                   style="cursor: pointer; color: gray;">assignment</i>
                <i class="material-icons course-view-icon" 
                   data-alumno-id="<?= $alumno['alumno'] ?>"
                   style="cursor: pointer; color: blue; margin-left: 10px;">visibility</i>
            </td>
            <td><?= $alumno['inactivo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a class="btn-small blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>">✏️ Editar</a>
                <a class="btn-small red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <!-- Modal para Asignar Cursos -->
    <div id="modalAsignarCurso" class="modal">
        <div class="modal-content">
            <h4>Asignar Curso</h4>
            <div class="row">
                <div class="col s12">
                    <p>Selecciona un curso para asignar al alumno:</p>
                    <div class="input-field">
                        <select id="selectCurso">
                            <option value="" disabled selected>Selecciona un curso</option>
                        </select>
                        <label>Cursos Disponibles</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect btn-flat">Cancelar</a>
            <a href="#!" id="btnAsignarCurso" class="waves-effect btn">Asignar</a>
        </div>
    </div>

    <!-- Modal para Ver Cursos Asignados -->
    <div id="modalVerCursos" class="modal">
        <div class="modal-content">
            <h4>Cursos Asignados</h4>
            <div id="listaCursosAsignados">
                <!-- Se llenará dinámicamente -->
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect btn-flat">Cerrar</a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar modals
            var modals = document.querySelectorAll('.modal');
            M.Modal.init(modals);
            
            // Inicializar select
            var selects = document.querySelectorAll('select');
            M.FormSelect.init(selects);

            let alumnoSeleccionado = null;

            // Verificar estado de cursos asignados al cargar la página
            checkAllStudentsAssignments();

            // Event listeners para iconos de asignación
            document.querySelectorAll('.course-assignment-icon').forEach(icon => {
                icon.addEventListener('click', function() {
                    alumnoSeleccionado = this.dataset.alumnoId;
                    cargarCursosDisponibles(alumnoSeleccionado);
                    var modalAsignar = M.Modal.getInstance(document.getElementById('modalAsignarCurso'));
                    modalAsignar.open();
                });
            });

            // Event listeners para iconos de ver cursos
            document.querySelectorAll('.course-view-icon').forEach(icon => {
                icon.addEventListener('click', function() {
                    const alumnoId = this.dataset.alumnoId;
                    cargarCursosAsignados(alumnoId);
                    var modalVer = M.Modal.getInstance(document.getElementById('modalVerCursos'));
                    modalVer.open();
                });
            });

            // Botón asignar curso
            document.getElementById('btnAsignarCurso').addEventListener('click', function() {
                const cursoId = document.getElementById('selectCurso').value;
                if (!cursoId) {
                    M.toast({html: 'Por favor selecciona un curso'});
                    return;
                }
                asignarCurso(alumnoSeleccionado, cursoId);
            });

            function cargarCursosDisponibles(alumnoId) {
                fetch(`<?= site_url('alumnos/getCursosDisponibles') ?>/${alumnoId}`)
                    .then(response => response.json())
                    .then(data => {
                        const select = document.getElementById('selectCurso');
                        select.innerHTML = '<option value="" disabled selected>Selecciona un curso</option>';
                        data.forEach(curso => {
                            const option = document.createElement('option');
                            option.value = curso.curso;
                            option.textContent = `${curso.nombre} - ${curso.profesor}`;
                            select.appendChild(option);
                        });
                        M.FormSelect.init(document.querySelectorAll('select'));
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        M.toast({html: 'Error al cargar cursos'});
                    });
            }

            function asignarCurso(alumnoId, cursoId) {
                const formData = new FormData();
                formData.append('alumno_id', alumnoId);
                formData.append('curso_id', cursoId);

                fetch('<?= site_url('alumnos/asignarCurso') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        M.toast({html: data.message});
                        var modal = M.Modal.getInstance(document.getElementById('modalAsignarCurso'));
                        modal.close();
                        updateAssignmentIcon(alumnoId);
                    } else {
                        M.toast({html: data.message});
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    M.toast({html: 'Error al asignar curso'});
                });
            }

            function cargarCursosAsignados(alumnoId) {
                fetch(`<?= site_url('alumnos/getCursosAsignados') ?>/${alumnoId}`)
                    .then(response => response.json())
                    .then(data => {
                        const container = document.getElementById('listaCursosAsignados');
                        if (data.length === 0) {
                            container.innerHTML = '<p>No tiene cursos asignados</p>';
                        } else {
                            let html = '<div class="collection">';
                            data.forEach(curso => {
                                html += `
                                    <div class="collection-item">
                                        <div>
                                            <strong>${curso.curso_nombre}</strong> - ${curso.profesor}
                                            <br>
                                            <small>Asignado: ${curso.fecha_asignacion}</small>
                                            <a href="#!" class="secondary-content btn-small red" onclick="desasignarCurso(${alumnoId}, ${curso.curso_id})">
                                                <i class="material-icons">delete</i>
                                            </a>
                                        </div>
                                    </div>
                                `;
                            });
                            html += '</div>';
                            container.innerHTML = html;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        M.toast({html: 'Error al cargar cursos asignados'});
                    });
            }

            function checkAllStudentsAssignments() {
                document.querySelectorAll('.course-assignment-icon').forEach(icon => {
                    const alumnoId = icon.dataset.alumnoId;
                    updateAssignmentIcon(alumnoId);
                });
            }

            function updateAssignmentIcon(alumnoId) {
                fetch(`<?= site_url('alumnos/tieneCursosAsignados') ?>/${alumnoId}`)
                    .then(response => response.json())
                    .then(data => {
                        const icon = document.querySelector(`[data-alumno-id="${alumnoId}"]`);
                        if (data.tieneCursos) {
                            icon.style.color = 'green';
                            icon.title = 'Alumno con cursos asignados';
                        } else {
                            icon.style.color = 'gray';
                            icon.title = 'Sin cursos asignados';
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Función global para desasignar curso
            window.desasignarCurso = function(alumnoId, cursoId) {
                if (!confirm('¿Está seguro de desasignar este curso?')) return;

                const formData = new FormData();
                formData.append('alumno_id', alumnoId);
                formData.append('curso_id', cursoId);

                fetch('<?= site_url('alumnos/desasignarCurso') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        M.toast({html: data.message});
                        cargarCursosAsignados(alumnoId);
                        updateAssignmentIcon(alumnoId);
                    } else {
                        M.toast({html: data.message});
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    M.toast({html: 'Error al desasignar curso'});
                });
            }
        });
    </script>
</body>
</html>
