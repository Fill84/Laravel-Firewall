<x-app-layout>
    <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow-lg">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Firewall Logs</h3>
            </div>

            <div class="p-6">
                <!-- Filters -->
                <form method="GET" class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-6">
                    <div>
                        <label for="ip" class="mb-1 block text-sm font-medium text-gray-700">IP Address</label>
                        <input type="text" class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            id="ip" name="ip" value="{{ request('ip') }}" placeholder="Enter IP address">
                    </div>
                    <div>
                        <label for="event_type" class="mb-1 block text-sm font-medium text-gray-700">Event Type</label>
                        <select class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" id="event_type"
                            name="event_type">
                            <option value="">All Events</option>
                            <option value="suspicious_request" {{ request('event_type') == 'suspicious_request' ? 'selected' : '' }}>Suspicious Request</option>
                            <option value="blocked_access_attempt" {{ request('event_type') == 'blocked_access_attempt' ? 'selected' : '' }}>Blocked Access</option>
                        </select>
                    </div>
                    <div>
                        <label for="from_date" class="mb-1 block text-sm font-medium text-gray-700">From Date</label>
                        <input type="date" class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            id="from_date" name="from_date" value="{{ request('from_date') }}">
                    </div>
                    <div>
                        <label for="to_date" class="mb-1 block text-sm font-medium text-gray-700">To Date</label>
                        <input type="date" class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            id="to_date" name="to_date" value="{{ request('to_date') }}">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Filter
                        </button>
                        <a href="{{ request()->url() }}"
                            class="rounded-md bg-gray-500 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Clear
                        </a>
                    </div>
                </form>

                <!-- Logs Table -->
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date/Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Event Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Path</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User Agent</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($logs as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $log->created_at }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <code class="rounded bg-gray-100 px-2 py-1 text-sm text-gray-800">{{ $log->ip_address }}</code>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span
                                            class="{{ $log->event_type == 'suspicious_request' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800' }} inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                                            {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <code class="rounded bg-gray-100 px-2 py-1 text-sm text-gray-800">{{ $log->path }}</code>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">{{ $log->method }}</span>
                                    </td>
                                    <td class="max-w-xs truncate px-6 py-4 text-sm text-gray-900">{{ Str::limit($log->user_agent, 50) }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                        <a href="{{ route('admin.firewall.logs.detail', $log->id) }}" class="text-blue-600 underline hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="mb-4 h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <h3 class="mb-1 text-sm font-medium text-gray-900">No logs found</h3>
                                            <p class="text-sm text-gray-500">No firewall logs match your current filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $logs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
