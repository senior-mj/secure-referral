<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = ['name', 'email', 'status'];
}