<?php

namespace App\Models;

use CodeIgniter\Model;

class ThreatModel extends Model
{
    protected $table         = 'threats';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'name', 'description', 'category', 'frequency', 'created_by', 'vulnerability_id', 'likelihood', 'impact', 'risk_score', 'risk_level'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getThreatsWithCreator()
    {
        return $this->select('threats.*, users.full_name as creator_name')
                    ->join('users', 'users.id = threats.created_by', 'left')
                    ->findAll();
    }
}
