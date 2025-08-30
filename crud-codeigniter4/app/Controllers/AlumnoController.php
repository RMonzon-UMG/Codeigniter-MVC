<?php

namespace App\Controllers;

use App\Models\AlumnoModel;
use App\Models\CursoModel;
use App\Models\DetalleAlumnoCursoModel;
use CodeIgniter\Controller;

class AlumnoController extends Controller
{
    protected $alumnoModel;
    protected $cursoModel;
    protected $detalleModel;

    public function __construct()
    {
        $this->alumnoModel = new AlumnoModel();
        $this->cursoModel = new CursoModel();
        $this->detalleModel = new DetalleAlumnoCursoModel();
    }

    public function index()
    {
        $data['alumnos'] = $this->alumnoModel->findAll();
        return view('alumnos/index', $data);
    }

    public function create()
    {
        return view('alumnos/create');
    }

    public function store()
    {
        $datos = [
            'nombre'         => $this->request->getPost('nombre'),
            'apellido'       => $this->request->getPost('apellido'),
            'direccion'      => $this->request->getPost('direccion'),
            'movil'          => $this->request->getPost('movil'),
            'email'          => $this->request->getPost('email'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'user'           => 'admin', 
            'inactivo'       => 0,
        ];
        $this->alumnoModel->save($datos);

        return redirect()->to('/alumnos');
    }

    public function edit($id)
    {
        $data['alumno'] = $this->alumnoModel->find($id);
        return view('alumnos/edit', $data);
    }

    public function update($id)
    {
        $this->alumnoModel->update($id, [
            'nombre'    => $this->request->getPost('nombre'),
            'apellido'  => $this->request->getPost('apellido'),
            'direccion' => $this->request->getPost('direccion'),
            'movil'     => $this->request->getPost('movil'),
            'email'     => $this->request->getPost('email'),
            'user'      => 'admin', 
            'inactivo'  => $this->request->getPost('inactivo') ?? 0,
        ]);

        return redirect()->to('/alumnos');
    }

    public function delete($id)
    {
        $this->alumnoModel->delete($id);
        return redirect()->to('/alumnos');
    }

    public function getCursosDisponibles($alumnoId)
    {
        $cursosAsignados = $this->detalleModel->getCursosAlumno($alumnoId);
        $cursosAsignadosIds = array_column($cursosAsignados, 'curso_id');
        
        if (empty($cursosAsignadosIds)) {
            $cursosDisponibles = $this->cursoModel->where('inactivo', 0)->findAll();
        } else {
            $cursosDisponibles = $this->cursoModel
                ->where('inactivo', 0)
                ->whereNotIn('curso', $cursosAsignadosIds)
                ->findAll();
        }
        
        return $this->response->setJSON($cursosDisponibles);
    }

    public function asignarCurso()
    {
        $alumnoId = $this->request->getPost('alumno_id');
        $cursoId = $this->request->getPost('curso_id');
        
        try {
            $this->detalleModel->asignarCurso($alumnoId, $cursoId);
            return $this->response->setJSON(['success' => true, 'message' => 'Curso asignado correctamente']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al asignar curso: ' . $e->getMessage()]);
        }
    }

    public function getCursosAsignados($alumnoId)
    {
        $cursos = $this->detalleModel->getCursosAlumno($alumnoId);
        return $this->response->setJSON($cursos);
    }

    public function desasignarCurso()
    {
        $alumnoId = $this->request->getPost('alumno_id');
        $cursoId = $this->request->getPost('curso_id');
        
        try {
            $this->detalleModel->desasignarCurso($alumnoId, $cursoId);
            return $this->response->setJSON(['success' => true, 'message' => 'Curso desasignado correctamente']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al desasignar curso: ' . $e->getMessage()]);
        }
    }

    public function tieneCursosAsignados($alumnoId)
    {
        $tieneCursos = $this->detalleModel->alumnoTieneCursos($alumnoId);
        return $this->response->setJSON(['tieneCursos' => $tieneCursos]);
    }
}
