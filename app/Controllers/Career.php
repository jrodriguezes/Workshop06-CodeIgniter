<?php

namespace App\Controllers;

use App\Models\CareerModel;

class Career extends BaseController
{
    public function index()
    {
        $model = new CareerModel();
        $data['career'] = $model->findAll();
        return view('students/index', $data);
    }

    public function create()
    {
        return view('career/create');
    }

    public function store()
    {
        $model = new CareerModel();

        $model->save([
            'name' => $this->request->getPost('name'),
        ]);

        return redirect()->to('/users');
    }

    public function edit($id)
    {
        $model = new CareerModel();
        $data['career'] = $model->find($id);
        return view('career/edit', $data);
    }

    public function update($id)
    {
        $model = new CareerModel();

        $model->update($id, [
            'name' => $this->request->getPost('name'),
        ]);

        return redirect()->to('/users');
    }

    public function delete($id)
    {
        $model = new CareerModel();
        $model->delete($id);
        return redirect()->to('/users');
    }
}
