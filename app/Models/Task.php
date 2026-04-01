<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // This allows these specific columns to be filled with mass assignment (e.g., Task::create([...]))
    protected $fillable = [
        'title', 
        'due_date', 
        'priority', 
        'status'
    ];
}
