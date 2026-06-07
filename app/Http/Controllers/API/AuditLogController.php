<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AuditLog;

class AuditLogController extends Controller
{
    // Get audit logs with optional filtering
    public function index(Request $request)
    {
        $query = AuditLog::query();

        // Optional filtering by user_id
        if ($request->has('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        // Optional filtering by entity_type
        if ($request->has('entity_type')) {
            $query->where('entity_type', $request->input('entity_type'));
        }

        // Optional filtering by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->input('start_date'),
                $request->input('end_date')
            ]);
        }

        // Paginate results
        $auditLogs = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($auditLogs);
    }
}
