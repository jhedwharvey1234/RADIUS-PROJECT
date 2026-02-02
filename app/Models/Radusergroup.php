<?php

namespace App\Models;

use CodeIgniter\Model;

class Radusergroup extends Model
{
    protected $table            = 'radusergroup';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'groupname', 'priority'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'username' => 'required|max_length[64]|regex_match[/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/]',
        'groupname' => 'required|max_length[64]',
        'priority' => 'required|integer',
    ];
    protected $validationMessages   = [
        'username' => [
            'regex_match' => 'The Username field must be a valid MAC address (e.g., AA:BB:CC:DD:EE:FF or AA-BB-CC-DD-EE-FF).'
        ]
    ];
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