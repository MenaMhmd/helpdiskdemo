<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table      = 'ticketstable';
    public    $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'date',
        'priority',
        'assigned_to',
    ];

    // Priority color helper
    public function getPriorityClassAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'h',
            'medium' => 'm',
            default  => 'l',
        };
    }

    // Priority badge helper
    public function getPriorityBadgeAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'b-urgent',
            'medium' => 'b-pending',
            default  => 'b-open',
        };
    }
}