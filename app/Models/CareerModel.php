<?php

namespace App\Models;

use CodeIgniter\Model;

class CareerModel extends Model
{
    protected $table = 'career';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name'];
}
