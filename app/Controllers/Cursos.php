<?php

namespace App\Controllers;
use App\Models\CursoModel;

class Cursos extends BaseController
{
    public function index()
    {
        $model = new CursoModel();
        $data['cursos'] = $model->findAll();
        return view('cursos/listado', $data);
    }

    public function create()
    {
        return view('cursos/crear');
    }

    public function store()
    {
        $model = new CursoModel();
        $model->insert([
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ]);
        return redirect()->to('/cursos');
    }

    public function edit($id)
    {
        $model = new CursoModel();
        $data['curso'] = $model->find($id);
        return view('cursos/editar', $data);
    }

    public function update($id)
    {
        $model = new CursoModel();
        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ]);
        return redirect()->to('/cursos');
    }

    public function delete($id)
    {
        $model = new CursoModel();
        $model->delete($id);
        return redirect()->to('/cursos');
    }
}
