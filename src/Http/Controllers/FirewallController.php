<?php

namespace Fill84\LaravelFirewall\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class FirewallController extends Controller
{
    /**
     * Display firewall logs
     */
    public function logs(Request $request)
    {
        $tableName = config('firewall.tables.logs', 'firewall_logs');

        $query = DB::table($tableName)
            ->orderBy('created_at', 'desc');

        // Filter by IP
        if ($request->filled('ip')) {
            $query->where('ip_address', $request->ip);
        }

        // Filter by event type
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', $request->to_date);
        }

        $logs = $query->paginate(50);

        return view('firewall::logs', compact('logs'));
    }

    /**
     * Display blocked IPs
     */
    public function blocked(Request $request)
    {
        $blocksTable = config('firewall.tables.blocks', 'firewall_blocks');
        $logsTable = config('firewall.tables.logs', 'firewall_logs');

        $query = DB::table($blocksTable)
            ->where('is_blocked', true)
            ->orderBy('blocked_at', 'desc');

        if ($request->filled('ip')) {
            $query->where('ip_address', 'like', '%' . $request->ip . '%');
        }

        $blocked = $query->paginate(50);

        // Get attempt counts for each IP
        foreach ($blocked as $block) {
            $block->recent_attempts = DB::table($logsTable)
                ->where('ip_address', $block->ip_address)
                ->where('created_at', '>=', now()->subHours(24))
                ->count();
        }

        return view('firewall::blocked', compact('blocked'));
    }

    /**
     * Unblock an IP address
     */
    public function unblock(Request $request, string $ip)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $tableName = config('firewall.tables.blocks', 'firewall_blocks');

        DB::table($tableName)
            ->where('ip_address', $ip)
            ->update([
                'is_blocked' => false,
                'unblocked_at' => now(),
                'unblocked_by' => Auth::id(),
                'admin_notes' => $request->notes,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', "IP address {$ip} has been unblocked successfully.");
    }

    /**
     * Manually block an IP address
     */
    public function block(Request $request)
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'notes' => 'nullable|string|max:1000',
        ]);

        $tableName = config('firewall.tables.blocks', 'firewall_blocks');

        DB::table($tableName)->updateOrInsert(
            ['ip_address' => $request->ip_address],
            [
                'is_blocked' => true,
                'blocked_at' => now(),
                'attempt_count' => DB::raw('attempt_count + 1'),
                'admin_notes' => $request->notes,
                'updated_at' => now(),
            ]
        );

        return redirect()
            ->back()
            ->with('success', "IP address {$request->ip_address} has been blocked successfully.");
    }

    /**
     * Delete old logs
     */
    public function cleanupLogs(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $tableName = config('firewall.tables.logs', 'firewall_logs');

        $deleted = DB::table($tableName)
            ->where('created_at', '<', now()->subDays($request->days))
            ->delete();

        return redirect()
            ->back()
            ->with('success', "Deleted {$deleted} log entries older than {$request->days} days.");
    }

    /**
     * Get statistics
     */
    public function stats()
    {
        $blocksTable = config('firewall.tables.blocks', 'firewall_blocks');
        $logsTable = config('firewall.tables.logs', 'firewall_logs');

        $stats = [
            'total_blocks' => DB::table($blocksTable)
                ->where('is_blocked', true)
                ->count(),

            'blocks_today' => DB::table($blocksTable)
                ->where('is_blocked', true)
                ->where('blocked_at', '>=', now()->startOfDay())
                ->count(),

            'attempts_today' => DB::table($logsTable)
                ->where('event_type', 'suspicious_request')
                ->where('created_at', '>=', now()->startOfDay())
                ->count(),

            'top_attackers' => DB::table($logsTable)
                ->select('ip_address', DB::raw('COUNT(*) as attempt_count'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('ip_address')
                ->orderBy('attempt_count', 'desc')
                ->limit(10)
                ->get(),

            'top_paths' => DB::table($logsTable)
                ->select('path', DB::raw('COUNT(*) as hit_count'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('path')
                ->orderBy('hit_count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('firewall::stats', compact('stats'));
    }

    /**
     * View detailed log entry
     */
    public function logDetail($id)
    {
        $tableName = config('firewall.tables.logs', 'firewall_logs');
        $log = DB::table($tableName)->find($id);

        if (!$log) {
            abort(404);
        }

        // Decode JSON fields
        $log->headers = json_decode($log->headers, true) ?? [];
        $log->query_params = json_decode($log->query_params, true) ?? [];
        $log->post_data = json_decode($log->post_data, true) ?? [];
        $log->server_data = json_decode($log->server_data, true) ?? [];
        $log->geo_data = json_decode($log->geo_data, true) ?? [];

        return view('firewall::log-detail', compact('log'));
    }
}
