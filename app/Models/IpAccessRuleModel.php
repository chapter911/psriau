<?php

namespace App\Models;

use CodeIgniter\Model;

class IpAccessRuleModel extends Model
{
    protected $table            = 'ip_access_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ip_address',
        'rule_type',
        'source',
        'reason',
        'blocked_hits',
        'expires_at',
        'created_by',
        'created_by_name',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
