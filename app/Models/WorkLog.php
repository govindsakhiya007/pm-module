<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{   
    // Mass assignable attributes
    protected $fillable = [
        'task_id',
        'employee_id',
        'description',
        'hours_worked',
        'attachment'
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function replies()
    {
        return $this->hasMany(WorkLogReply::class);
    }
}
