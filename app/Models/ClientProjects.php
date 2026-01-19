<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProjects extends Model
{
    use HasFactory;

    protected $primaryKey = 'project_id';

    protected $fillable = [
        'eid',
        'project_name',
        'project_scope',
        'status',
        'deadline',
        'details',
        'type',
        'size',
        'location',
        'rates',
        'obstacles',
        'division',
        'bid_proposal',
    ];

    protected $casts = [
        'deadline' => 'date',
        'rates' => 'decimal:2',
    ];

    /**
     * Get the client that owns the project.
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'eid', 'eid');
    }
}