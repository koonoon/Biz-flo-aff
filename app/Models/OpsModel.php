<?php

namespace App\Models;

use CodeIgniter\Model;

class OpsModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id',
        'user_id',
        'floor_no',
        'company_room',
        'company_name',
        'ceo_name',
        'company_businessnum',
        'resident_number',
        'security_deposit',
        'maintenance_fee',
    ];

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

}
