<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    protected $table = 'visitors';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'phone',
        'purpose',
        'meet',
        'in_time',
        'out_time'
    ];
}