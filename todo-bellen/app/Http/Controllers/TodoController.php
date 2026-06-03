<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the todos.
     */
    public function index(Request $request)
    {
        $query = Todo::query();

        // Apply Status Filter
        if ($request->filled('status') && in_array($request->status, ['pending', 'completed'])) {
            $query->where('status', $request->status);
        }

        // Apply Priority Filter
        if ($request->filled('priority') && in_array($request->priority, ['normal', 'medium', 'high'])) {
            $query->where('priority', $request->priority);
        }

        $todos = $query->orderByRaw('due_date IS NULL, due_date ASC')
                      ->orderBy('created_date', 'desc')
                      ->get();

        // Calculate statistics for the dashboard
        $stats = [
            'total' => Todo::count(),
            'completed' => Todo::where('status', 'completed')->count(),
            'pending' => Todo::where('status', 'pending')->count(),
            'high_priority' => Todo::where('priority', 'high')->count(),
        ];

        return view('todos.index', [
            'todos' => $todos,
            'stats' => $stats,
            'currentStatus' => $request->status,
            'currentPriority' => $request->priority,
        ]);
    }
}
