<?php

namespace App\Models;

use CodeIgniter\Model;

class BaseModel extends Model
{
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [];

    // Hapus method logActivity dari BaseModel
    // Method ini sebaiknya dipindah ke helper atau service terpisah
}
