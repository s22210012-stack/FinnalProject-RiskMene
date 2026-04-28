<?php

namespace App\Models;

use CodeIgniter\Model;

class ThreatControlMatrixModel extends Model
{
    protected $table         = 'threat_control_matrix';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'threat_id', 'control_id', 'effectiveness', 'analysis_date', 'created_by'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllWithThreats()
    {
        return $this->select('threat_control_matrix.*, threats.name as threat_name, controls.name as control_name')
                    ->join('threats', 'threats.id = threat_control_matrix.threat_id', 'left')
                    ->join('controls', 'controls.id = threat_control_matrix.control_id', 'left')
                    ->findAll();
    }

    public function getMatrixWithDetails($analysisDate = null)
    {
        if ($analysisDate === null) {
            $analysisDate = date('Y-m-d');
        } else {
            $analysisDate = '2026-04-08'; // HANYA UNTUK TESTING
        }

        return $this->select('tcm.*, a.name as threat_name, a.frequency as threat_value, c.name as control_name')
                    ->from('threat_control_matrix tcm')
                    ->join('threats a', 'a.id = tcm.threat_id')
                    ->join('controls c', 'c.id = tcm.control_id')
                    ->where('tcm.analysis_date', $analysisDate)
                    ->findAll();
    }

    public function getLatestAnalysisDate()
    {
        $result = $this->select('analysis_date')
                       ->orderBy('analysis_date', 'DESC')
                       ->first();
        return $result ? $result['analysis_date'] : date('Y-m-d');
    }

}
