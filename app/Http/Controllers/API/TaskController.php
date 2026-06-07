<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

use App\Services\TaskService;
use App\Http\Resources\TaskResource;

use App\Models\Task;

class TaskController extends Controller
{

    protected $taskService;

    public function __construct(
        TaskService $taskService
    ) {
        $this->taskService =$taskService;
    }

    // List all tasks
    public function index(Request $request)
    {
        try {
            $tasks =
                $this->taskService
                    ->getAllTasks(
                        $request->all()
                    );

            return TaskResource::collection(
                $tasks
            );
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Create task
    public function store(
        StoreTaskRequest $request
    ) {
        try {
            $data = $request->validated();

            $data['company_id'] = auth()->user()->company_id;

            $task = $this->taskService->createTask($data);

            return new TaskResource(
                $task
            );
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Task creation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get task
    public function show($id)
    {
        try {
            $task =
                $this->taskService
                    ->getTask($id);

            return new TaskResource(
                $task
            );
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Task not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    // Update task
    public function update(
        UpdateTaskRequest $request,
        $id
    ) {
        try {
            $data = $request->validated();

            $task =
                $this->taskService
                    ->updateTask(
                        $id,
                        $data
                    );

            return new TaskResource(
                $task
            );
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Task update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete task
    public function destroy($id)
    {
        try {
            $this->taskService
                ->deleteTask($id);

            return response()->json([
                'success' => true,
                'message' => 'Task deleted'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Delete failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}