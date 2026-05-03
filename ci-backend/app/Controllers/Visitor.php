<?php

namespace App\Controllers;

use App\Models\VisitorModel;

class Visitor extends BaseController
{
    public function index()
    {   
        $model = new VisitorModel();
        return $this->response->setJSON($model->findAll());
    }

   public function create()
{
    $model = new VisitorModel();

    $data = [
        'name'    => $this->request->getVar('name'),
        'phone'   => $this->request->getVar('phone'),
        'purpose' => $this->request->getVar('purpose'),
        'meet'    => $this->request->getVar('meet'),
        'in_time' => date('Y-m-d H:i:s')
    ];

    $model->insert($data);
    $insertedId = $model->getInsertID();  
    return $this->response->setJSON([
        'status' => 'success',
        'id'     => $insertedId          
    ]);
}

    public function update($id = null)
    {
        $model = new VisitorModel();

        $data = [
            'out_time' => date('Y-m-d H:i:s')
        ];

        $model->update($id, $data);

        return $this->response->setJSON(['status' => 'updated']);
    }
}