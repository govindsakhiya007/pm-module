<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

use App\Models\Scopes\CompanyScope;

class Project extends Model
{
    protected $fillable = [
        'company_id',
        'project_name',
        'description',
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
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }
}
