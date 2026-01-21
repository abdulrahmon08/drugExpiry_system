<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    /**
     * Display a listing of the alerts.
     */
    public function index(Request $request)
    {
        $query = Alert::with(['drug', 'user']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        } else {
            // Default: show active alerts
            $query->where('status', 'active');
        }

        // Filter by alert type
        if ($request->has('type') && $request->type) {
            $query->where('alert_type', $request->type);
        }

        // Sort by date (newest first)
        $query->orderBy('created_at', 'desc');

        $alerts = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total_active' => Alert::where('status', 'active')->count(),
            'total_expired' => Alert::where('alert_type', 'expired')->where('status', 'active')->count(),
            'total_near_expiry' => Alert::where('alert_type', 'near_expiry')->where('status', 'active')->count(),
            'total_resolved' => Alert::where('status', 'resolved')->count(),
        ];

        return view('alerts.index', compact('alerts', 'stats'));
    }

    /**
     * Display the specified alert.
     */
    public function show(Alert $alert)
    {
        $alert->load(['drug', 'user']);
        return view('alerts.show', compact('alert'));
    }

    /**
     * Resolve an alert (mark as resolved).
     */
    public function resolve(Alert $alert)
    {
        if ($alert->status === 'active') {
            $alert->update([
                'status' => 'resolved',
                'user_id' => Auth::id(),
                'resolved_at' => now(),
            ]);

            return redirect()->route('alerts.index')
                ->with('success', 'Alert resolved successfully!');
        }

        return redirect()->route('alerts.index')
            ->with('error', 'Alert is already resolved or dismissed.');
    }

    /**
     * Dismiss an alert (mark as dismissed).
     */
    public function dismiss(Alert $alert)
    {
        if ($alert->status === 'active') {
            $alert->update([
                'status' => 'dismissed',
                'user_id' => Auth::id(),
                'resolved_at' => now(),
            ]);

            return redirect()->route('alerts.index')
                ->with('success', 'Alert dismissed successfully!');
        }

        return redirect()->route('alerts.index')
            ->with('error', 'Alert is already resolved or dismissed.');
    }

    /**
     * Resolve all active alerts.
     */
    public function resolveAll()
    {
        $count = Alert::where('status', 'active')
            ->update([
                'status' => 'resolved',
                'user_id' => Auth::id(),
                'resolved_at' => now(),
            ]);

        return redirect()->route('alerts.index')
            ->with('success', "{$count} alerts resolved successfully!");
    }

    /**
     * Get active alerts count (for AJAX requests).
     */
    public function count()
    {
        return response()->json([
            'count' => Alert::where('status', 'active')->count()
        ]);
    }
}
