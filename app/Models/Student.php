<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model {
    // This allows the controller to save data to these columns
    protected $fillable = ['name', 'email'];
}