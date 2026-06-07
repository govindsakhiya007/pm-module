<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\ProjectRepository;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Repositories\TaskRepository;
use App\Repositories\Interfaces\TaskRepositoryInterface;

use App\Models\Task;
use App\Models\Project;
use App\Models\WorkLog;

use App\Observers\TaskObserver;
use App\Observers\ProjectObserver;
use App\Observers\WorkLogObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class,
            TaskRepositoryInterface::class,
            TaskRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        Project::observe(ProjectObserver::class);
        WorkLog::observe(WorkLogObserver::class);
    }
}
