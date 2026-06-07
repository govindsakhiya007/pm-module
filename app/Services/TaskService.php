<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Events\TaskCreated;

use App\Repositories\TaskRepository;

class TaskService
{
    protected $taskRepository;

    public function __construct(
        TaskRepository $taskRepository
    ) {
        $this->taskRepository = $taskRepository;
    }

    public function getAllTasks($filters)
    {
        return $this
            ->taskRepository
            ->getAll($filters);
    }

    public function getTask($id)
    {
        return $this
            ->taskRepository
            ->findById($id);
    }

    public function createTask($data)
    {
        DB::beginTransaction();

        try {
            $task =
                $this->taskRepository
                    ->create($data);

            DB::commit();
            
            // Trigger event
            event(new TaskCreated($task));

            return $task;

        } catch (\Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    public function updateTask($id, $data)
    {
        DB::beginTransaction();

        try {
            $task =
                $this->taskRepository
                    ->update($id, $data);

            DB::commit();

            return $task;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteTask($id)
    {
        return $this
            ->taskRepository
            ->delete($id);
    }
}