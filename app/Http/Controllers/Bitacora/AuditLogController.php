<?php

namespace App\Http\Controllers\Bitacora;
use App\Http\Controllers\Controller;
use App\Models\Bitacora\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Validar los filtros
        $validator = Validator::make($request->all(), [
            'action' => 'nullable|string|in:created,updated,deleted,login,logout',
            'model' => 'nullable|string',
            'date' => 'nullable|date',
            'user' => 'nullable|string|max:255',
            'date_from' => 'nullable|date|before_or_equal:date_to',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'ip_address' => 'nullable|ip',
            'model_id' => 'nullable|integer|min:1',
            'sort_column' => 'nullable|string|in:created_at',
            'sort_direction' => 'nullable|string|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.audit_logs.index')
                ->withErrors($validator)
                ->withInput();
        }

        // Consulta base
        $query = ActivityLog::with('user');

        // Aplicar filtros usando when para optimización
        $query->when($request->action, function ($q, $action) {
            return $q->where('action', $action);
        });

        $query->when($request->model, function ($q, $model) {
            return $q->where('model', 'LIKE', '%' . $model . '%');
        });

        $query->when($request->date, function ($q, $date) {
            return $q->whereDate('created_at', $date);
        });

        $query->when($request->user, function ($q, $user) {
            return $q->whereHas('user', function ($subQuery) use ($user) {
                $subQuery->where('name', 'LIKE', '%' . $user . '%')
                         ->orWhere('email', 'LIKE', '%' . $user . '%');
            });
        });

        $query->when($request->date_from && $request->date_to, function ($q) use ($request) {
            return $q->whereBetween('created_at', [$request->date_from, $request->date_to]);
        });

        $query->when($request->ip_address, function ($q, $ip_address) {
            return $q->where('ip_address', 'LIKE', '%' . $ip_address . '%');
        });

        $query->when($request->model_id, function ($q, $model_id) {
            return $q->where('model_id', $model_id);
        });

        // Aplicar ordenamiento
        $sortColumn = $request->get('sort_column', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        $query->orderBy($sortColumn, $sortDirection);

        // Obtener logs paginados
        $logs = $query->paginate(10)->withQueryString();

        // Estadísticas rápidas
        $stats = [
            'total' => ActivityLog::count(),
            'created' => ActivityLog::where('action', 'created')->count(),
            'updated' => ActivityLog::where('action', 'updated')->count(),
            'deleted' => ActivityLog::where('action', 'deleted')->count(),
        ];

        return view('bitacora.audit_logs', compact('logs', 'stats'));
    }

    public function getChanges(Request $request, $logId)
    {
        try {
            $log = ActivityLog::findOrFail($logId);
            
            return response()->json([
                'success' => true,
                'changes' => $log->changes,
                'action' => $log->action,
                'model' => $log->model,
                'created_at' => $log->created_at->format('d/m/Y H:i:s')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los cambios'
            ], 500);
        }
    }
    
    public function show($id)
    {
        $log = ActivityLog::with('user')->findOrFail($id);
        return view('admin.audit_logs.show', compact('log'));
    }

}


