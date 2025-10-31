<?php

namespace Fill84\LaravelFirewall\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class Firewall
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $this->getClientIp($request);

        // Check if IP is whitelisted
        if ($this->isWhitelisted($ip)) {
            return $next($request);
        }

        // Check if IP is already blocked
        if ($this->isBlocked($ip)) {
            $this->logAttempt($request, 'blocked_access_attempt');
            return abort(403, 'Your IP has been blocked due to repeated suspicious activity');
        }

        // Check if current request matches suspicious patterns
        if ($this->isSuspiciousRequest($request)) {
            $this->logAttempt($request, 'suspicious_request');

            // Check if this IP should be blocked now
            if ($this->shouldBlock($ip)) {
                $this->blockIp($ip);
                return abort(403, 'Your IP has been blocked due to repeated suspicious activity');
            }

            return abort(404, 'The requested resource does not exist');
        }

        return $next($request);
    }

    /**
     * Check if IP is whitelisted
     */
    protected function isWhitelisted(string $ip): bool
    {
        $whitelist = config('firewall.whitelist_ips', []);
        return in_array($ip, $whitelist);
    }

    /**
     * Check if the request matches suspicious patterns
     */
    protected function isSuspiciousRequest(Request $request): bool
    {
        $path = $request->path();
        $fullUrl = $request->fullUrl();
        $suspiciousPaths = config('firewall.suspicious_paths', []);

        foreach ($suspiciousPaths as $pattern) {
            if (
                $this->matchesPattern($path, $pattern) ||
                $this->matchesPattern($fullUrl, $pattern)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Match a string against a pattern with wildcards
     */
    protected function matchesPattern(string $string, string $pattern): bool
    {
        // Escape special regex characters first, then convert wildcard patterns
        $escaped = preg_quote($pattern, '/');

        // Convert escaped wildcard patterns back to regex equivalents
        $regex = '/^' . str_replace(
            ['\*', '\?'],
            ['.*', '.'],
            $escaped
        ) . '$/i';

        return preg_match($regex, $string) === 1;
    }

    /**
     * Get the client's IP address
     */
    protected function getClientIp(Request $request): string
    {
        // Check for proxy headers
        if ($request->header('CF-Connecting-IP')) {
            return $request->header('CF-Connecting-IP');
        }

        if ($request->header('X-Forwarded-For')) {
            $ips = explode(',', $request->header('X-Forwarded-For'));
            return trim($ips[0]);
        }

        return $request->ip();
    }

    /**
     * Check if an IP is blocked
     */
    protected function isBlocked(string $ip): bool
    {
        $tableName = config('firewall.tables.blocks', 'firewall_blocks');

        return DB::table($tableName)
            ->where('ip_address', $ip)
            ->where('is_blocked', true)
            ->exists();
    }

    /**
     * Check if IP should be blocked based on attempt count
     */
    protected function shouldBlock(string $ip): bool
    {
        $tableName = config('firewall.tables.logs', 'firewall_logs');
        $maxAttempts = config('firewall.max_attempts', 3);

        $count = DB::table($tableName)
            ->where('ip_address', $ip)
            ->where('event_type', 'suspicious_request')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        return $count >= $maxAttempts;
    }

    /**
     * Block an IP address
     */
    protected function blockIp(string $ip): void
    {
        $tableName = config('firewall.tables.blocks', 'firewall_blocks');

        // Check if record exists first
        $existing = DB::table($tableName)->where('ip_address', $ip)->first();

        if ($existing) {
            // Update existing record
            DB::table($tableName)
                ->where('ip_address', $ip)
                ->update([
                    'is_blocked' => true,
                    'blocked_at' => now(),
                    'attempt_count' => DB::raw('attempt_count + 1'),
                    'updated_at' => now(),
                ]);
        } else {
            // Insert new record
            DB::table($tableName)->insert([
                'ip_address' => $ip,
                'is_blocked' => true,
                'blocked_at' => now(),
                'attempt_count' => 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Static method to log attempts from outside the middleware
     */
    public static function logAttemptStatic(Request $request, string $eventType): void
    {
        $instance = new self();
        $instance->logAttempt($request, $eventType);
    }

    /**
     * Log the attempt with comprehensive information
     */
    public function logAttempt(Request $request, string $eventType): void
    {
        $ip = $this->getClientIp($request);
        $tableName = config('firewall.tables.logs', 'firewall_logs');
        $logDetailed = config('firewall.log_detailed_info', true);

        $logData = [
            'ip_address' => $ip,
            'event_type' => $eventType,
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'method' => $request->method(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->header('referer'),
            'created_at' => now(),
        ];

        if ($logDetailed) {
            $logData = array_merge($logData, [
                'headers' => json_encode($request->headers->all()),
                'query_params' => json_encode($request->query()),
                'post_data' => json_encode($request->except(['password', 'password_confirmation'])),
                'server_data' => json_encode([
                    'SERVER_NAME' => $request->server('SERVER_NAME'),
                    'SERVER_ADDR' => $request->server('SERVER_ADDR'),
                    'REMOTE_PORT' => $request->server('REMOTE_PORT'),
                    'REQUEST_TIME' => $request->server('REQUEST_TIME'),
                ]),
                'geo_data' => json_encode($this->getGeoData($ip)),
            ]);
        }

        DB::table($tableName)->insert($logData);
    }

    /**
     * Get geographical data for an IP (placeholder - integrate with a service)
     */
    protected function getGeoData(string $ip): array
    {
        if (!config('firewall.enable_geo_logging', false)) {
            return [];
        }

        // You can integrate with services like ipapi.co, ipinfo.io, etc.
        // For now, returning basic structure
        return [
            'ip' => $ip,
            'country' => null,
            'city' => null,
            'timezone' => null,
        ];
    }
}
