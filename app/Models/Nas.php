<?php

namespace App\Models;

use CodeIgniter\Model;

class Nas extends Model
{
    protected $table            = 'nas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nasname', 'shortname', 'type', 'ports', 'secret', 'server', 'community', 'description'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'nasname' => 'required|max_length[128]|is_unique[nas.nasname,id,{id}]|valid_ip',
        'shortname' => 'permit_empty|max_length[32]',
        'type' => 'permit_empty|max_length[30]',
        'ports' => 'permit_empty|integer',
        'secret' => 'required|max_length[60]',
        'server' => 'permit_empty|max_length[64]',
        'community' => 'permit_empty|max_length[50]',
        'description' => 'permit_empty|max_length[200]',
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