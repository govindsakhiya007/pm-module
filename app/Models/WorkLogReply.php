<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLogReply extends Model
{   
    // Mass assignable attributes
    protected $fillable = [
        'work_log_id',
        'manager_id',
        'message'
    ];

    // Relationships
    public function workLog()
    {
        return $this->belongsTo(WorkLog::class);    
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
