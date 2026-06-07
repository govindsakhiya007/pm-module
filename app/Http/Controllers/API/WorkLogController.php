<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\Http\Requests\StoreWorkLogRequest;
use App\Http\Requests\ReplyWorkLogRequest;

use App\Models\WorkLog;
use App\Services\WorkLogService;

class WorkLogController extends Controller
{
    private $workLogService;

    public function __construct(WorkLogService $workLogService)
    {
        $this->workLogService = $workLogService;
    }

    // List work logs with pagination
    public function index()
    {
        $logs = WorkLog::with([
            'employee',
            'replies.manager'
        ])
        ->latest()
        ->paginate(10);

        return response()->json(
            $logs
        );
    }

    // Create a new work log entry
    public function store(StoreWorkLogRequest $request)
    {
        $workLog = $this->workLogService->create($request->validated());
        return response()->json([
            'message' => 'Work log submitted',
            'data' => $workLog
        ]);
    }

    // Reply to a work log entry
    public function reply($id, ReplyWorkLogRequest $request)
    {
        $reply = $this->workLogService->reply($id, $request->validated());
        return response()->json([
            'message' => 'Reply added',
            'data' => $reply
        ]);
    }
}
