<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [

        'ticket_number',

        'subject',

        'description',

        'priority',

        'status',

        'created_by',

        'taken_by',

        'closed_by',

        'closed_at'

    ];
}