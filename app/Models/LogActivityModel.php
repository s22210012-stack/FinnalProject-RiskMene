<?php

namespace App\Models;

use CodeIgniter\Model;

class LogActivityModel extends Model
{
    protected $table         = 'activity_logs';  // Sesuaikan dengan nama tabel Anda
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_id', 'action', 'details', 'ip_address', 'user_agent'
    ];
    protected $useTimestamps = false; // Kita akan mengatur created_at secara manual
    protected $createdField  = 'created_at';
    protected $updatedField  = false;  // Tidak perlu updated_at untuk log

    // Optional: auto-cast data types
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    // Optional: validation rules
    protected $validationRules = [
        'user_id' => 'permit_empty|numeric',
        'action'  => 'required|min_length[3]',
        'details' => 'permit_empty'
    ];

    /**
     * Log activity dengan error handling
     */
    public function log($userId = null, $action = null, $details = null, $ipAddress = null, $userAgent = null)
    {
        try {
            $data = [
                'user_id'    => $userId,
                'action'     => $action,
                'details'    => $details,
                'ip_address' => $ipAddress ?? service('request')->getIPAddress(),
                'user_agent' => $userAgent ?? service('request')->getUserAgent()->getAgentString()
            ];

            return $this->insert($data);
        } catch (\Exception $e) {
            // Log error tapi jangan ganggu proses utama
            log_message('error', 'Failed to log activity: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get recent activities
     */
    public function getRecentActivities($limit = 50)
    {
        return $this->select('activity_logs.*, users.full_name as user_name')
                    ->join('users', 'users.id = activity_logs.user_id', 'left')
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->find();
    }

    /**
     * Get activities by user
     */
    public function getUserActivities($userId, $limit = 20)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->find();
    }

    /**
     * Get activities by action type
     */
    public function getActivitiesByAction($action, $limit = 50)
    {
        return $this->where('action', $action)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->find();
    }
}
