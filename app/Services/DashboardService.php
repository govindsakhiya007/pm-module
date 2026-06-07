<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\WorkLog;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function getDashboardStats()
    {
        return Cache::remember(
            'dashboard_stats',
            60,
            function () {

                return [

                    'projects' => [

                        'total' =>
                            Project::count(),

                        'completed' =>
                            Project::where(
                                'status',
                                'completed'
                            )->count(),

                        'pending' =>
                            Project::where(
                                'status',
                                'on_hold'
                            )->count(),

                    ],

                    'tasks' => [

                        'total' =>
                            Task::count(),

                        'completed' =>
                            Task::where(
                                'status',
                                'completed'
                            )->count(),

                        'pending' =>
                            Task::where(
                                'status',
                                'todo'
                            )->count(),
                    ]

                ];
            }
        );
    }
}