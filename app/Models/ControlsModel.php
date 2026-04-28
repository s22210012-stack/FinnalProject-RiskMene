<?php

namespace App\Models;

use CodeIgniter\Model;

class ControlsModel extends Model
{
    protected $table         = 'controls';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'name', 'description', 'category',
        'cost', 'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getControlsWithCreator()
    {
        return $this->select('controls.*, users.full_name as creator_name')
                    ->join('users', 'users.id = controls.created_by', 'left')
                    ->findAll();
    }

}
