<?php

namespace App\Models;

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'profile_image',
        'preferred_language',
        'date_of_birth',
        'gender',
        'address'
    ];

    protected $useTimestamps = true;
}