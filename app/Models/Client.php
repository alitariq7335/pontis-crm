<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $primaryKey = 'eid';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'company',
        'company_phone',
        'company_address',
        'status',
        'scope_type',
        'notes',
        'trade',
        'remarks',
        'lead_status',
        'state',
        'city',
        'country',
        'sp_name',
        'sp_email',
        'sp_phone',
    ];

    /**
     * Get the projects for the client.
     */
    public function projects()
    {
        return $this->hasMany(ClientProjects::class, 'eid', 'eid');
    }
}