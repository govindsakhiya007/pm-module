<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

use App\Models\Scopes\CompanyScope;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'assigned_to',
        'task_name',
        'description',
        'status',
        'priority',
        'start_date',
        'end_date'
    ];

    // Company global scope
    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->company_id = Auth::user()->company_id;
            }
        });
        
        static::addGlobalScope(
            new CompanyScope
        );
    }

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    public function employee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }
}
