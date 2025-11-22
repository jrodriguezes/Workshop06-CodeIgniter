<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CareerModel;

class Student extends BaseController
{
    public function index()
    {
        $model = new StudentModel();
        $data['students'] = $model->findAll();
        return view('students/index', $data);
    }

    public function create()
    {
        $careerModel = new CareerModel();

        $data['careers'] = $careerModel->findAll();
        return view('students/create', $data);
    }

    public function store()
    {
        $model = new StudentModel();

        $model->save([
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'career' => $this->request->getPost('career'),
        ]);

        return redirect()->to('students');
    }

    public function edit($id)
    {
        $studentModel = new StudentModel();
        $careerModel = new CareerModel();

        $data = [
            'student' => $studentModel->find($id),
            'careers' => $careerModel->findAll()
        ];
        return view('students/edit', $data);
    }

    public function update($id)
    {
        $model = new StudentModel();

        $model->update($id, [
            'first_name' => $this->request->getPost('first_name'),
            'email' => $this->request->getPost('email'),
            'career' => $this->request->getPost('career'),
        ]);

        return redirect()->to('students');
    }

    public function delete($id)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/users');
    }
}
