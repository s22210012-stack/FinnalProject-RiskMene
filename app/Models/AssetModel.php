<?php

namespace App\Models;

use App\Models\BaseModel;

class AssetModel extends BaseModel
{
    protected $table = 'assets';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['name', 'type', 'value', 'description', 'created_by'];

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]',
        'type' => 'required|in_list[tangible,intangible]',
        'value' => 'required|numeric|greater_than[0]'
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;

    // Di app/Models/AssetModel.php
    public function getTotalValue()
    {
        $result = $this->selectSum('value')->first();
        return $result['value'] ?? 0;
    }

    public function getAssetsWithCreator()
    {
        return $this->select('assets.*, users.full_name as creator_name')
                    ->join('users', 'users.id = assets.created_by', 'left')
                    ->findAll();
    }

}
