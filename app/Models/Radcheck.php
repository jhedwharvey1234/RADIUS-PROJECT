<?php

namespace App\Models;

use CodeIgniter\Model;

class Radcheck extends Model
{
    protected $table            = 'radcheck';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'attribute', 'op', 'value'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'username' => 'required|max_length[64]',
        'attribute' => 'required|max_length[64]',
        'op' => 'required|max_length[2]|in_list[==,:=,+=,!=,>,<,=~,!~,=*,!*]',
        'value' => 'required|max_length[253]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $afterFind      = [];
    protected $afterDelete    = [];
}