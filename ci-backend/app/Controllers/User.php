<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class User extends ResourceController
{
    public function index()
    {
        return $this->response->setJSON([
            "status" => true,
            "message" => "API working fine "
        ]);
    }
}