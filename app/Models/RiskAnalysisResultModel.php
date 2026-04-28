<?php

namespace App\Models;

use CodeIgniter\Model;

class RiskAnalysisResultModel extends Model
{
    protected $table         = 'risk_analysis_results';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'analysis_name', 'analysis_date', 'impact_json', 'threat_importance_json', 'control_value_json', 'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';


    // Get recent analyses with creator name
    public function getRecentAnalyses()
    {
        $query = $this->select('risk_analysis_results.*, users.full_name as creator')
                      ->join('users', 'users.id = risk_analysis_results.created_by', 'left')
                      ->orderBy('analysis_date', 'DESC')
                      ->limit(5);
        return $query->find();

    }


}
