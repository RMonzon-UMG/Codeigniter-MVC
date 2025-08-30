<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleAlumnoCursoModel extends Model
{
    protected $table = 'detalle_alumno_curso';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['alumno_id', 'curso_id', 'fecha_asignacion'];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    public function getCursosAlumno($alumnoId)
    {
        return $this->select('detalle_alumno_curso.*, cursos.nombre as curso_nombre, cursos.profesor')
                    ->join('cursos', 'cursos.curso = detalle_alumno_curso.curso_id')
                    ->where('alumno_id', $alumnoId)
                    ->findAll();
    }

    public function getAlumnosEnCurso($cursoId)
    {
        return $this->select('detalle_alumno_curso.*, alumnos.nombre, alumnos.apellido')
                    ->join('alumnos', 'alumnos.alumno = detalle_alumno_curso.alumno_id')
                    ->where('curso_id', $cursoId)
                    ->findAll();
    }

    public function asignarCurso($alumnoId, $cursoId)
    {
        $data = [
            'alumno_id' => $alumnoId,
            'curso_id' => $cursoId,
            'fecha_asignacion' => date('Y-m-d H:i:s')
        ];
        return $this->insert($data);
    }

    public function desasignarCurso($alumnoId, $cursoId)
    {
        return $this->where('alumno_id', $alumnoId)
                    ->where('curso_id', $cursoId)
                    ->delete();
    }

    public function alumnoTieneCursos($alumnoId)
    {
        return $this->where('alumno_id', $alumnoId)->countAllResults() > 0;
    }
}