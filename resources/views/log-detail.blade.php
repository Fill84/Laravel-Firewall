<x-app-layout>
    <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <nav class="mb-4 flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('admin.firewall.logs') }}" class="text-blue-600 hover:text-blue-800">Firewall Logs</a>
                    </li>
                    <li>
                        <svg class="h-5 w-5 flex-shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </li>
                    <li class="text-gray-500">Log Detail #{{ $log->id }}</li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold text-gray-900">Log Entry Details</h1>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Main Log Information -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Basic Information -->
                <div class="rounded-lg bg-white shadow">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                                <dd class="mt-1">
                                    <code class="rounded bg-gray-100 px-2 py-1 text-sm text-gray-800">{{ $log->ip_address }}</code>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Event Type</dt>
                                <dd class="mt-1">
                                    <span
                                        class="{{ $log->event_type == 'suspicious_request' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800' }} inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                                        {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Timestamp</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $log->created_at }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">HTTP Method</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">{{ $log->method }}</span>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Path</dt>
                                <dd class="mt-1">
                                    <code class="break-all rounded bg-gray-100 px-2 py-1 text-sm text-gray-800">{{ $log->path }}</code>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Full URL</dt>
                                <dd class="mt-1">
                                    <code class="break-all rounded bg-gray-100 px-2 py-1 text-sm text-gray-800">{{ $log->url }}</code>
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">User Agent</dt>
                                <dd class="mt-1 break-all text-sm text-gray-900">{{ $log->user_agent ?: '-' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Referer</dt>
                                <dd class="mt-1 break-all text-sm text-gray-900">{{ $log->referer ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Headers -->
                @if ($log->headers)
                    <div class="rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h3 class="text-lg font-medium text-gray-900">HTTP Headers</h3>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto rounded-lg bg-gray-50 p-4">
                                <pre class="text-sm text-gray-800">{{ json_encode($log->headers, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Query Parameters -->
                @if ($log->query_params && count($log->query_params) > 0)
                    <div class="rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h3 class="text-lg font-medium text-gray-900">Query Parameters</h3>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto rounded-lg bg-gray-50 p-4">
                                <pre class="text-sm text-gray-800">{{ json_encode($log->query_params, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- POST Data -->
                @if ($log->post_data && count($log->post_data) > 0)
                    <div class="rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h3 class="text-lg font-medium text-gray-900">POST Data</h3>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto rounded-lg bg-gray-50 p-4">
                                <pre class="text-sm text-gray-800">{{ json_encode($log->post_data, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="rounded-lg bg-white shadow">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                    </div>
                    <div class="space-y-3 p-6">
                        <button onclick="openBlockModal('{{ $log->ip_address }}')"
                            class="w-full rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Block This IP
                        </button>
                        <a href="{{ route('admin.firewall.logs') }}?ip={{ $log->ip_address }}"
                            class="block w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            View All Logs from IP
                        </a>
                        <a href="{{ route('admin.firewall.blocked') }}"
                            class="block w-full rounded-md bg-gray-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Manage Blocked IPs
                        </a>
                    </div>
                </div>

                <!-- Server Information -->
                @if ($log->server_data)
                    <div class="rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h3 class="text-lg font-medium text-gray-900">Server Information</h3>
                        </div>
                        <div class="p-6">
                            <dl class="space-y-3">
                                @foreach ($log->server_data as $key => $value)
                                    <div>
                                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ $key }}</dt>
                                        <dd class="mt-1 break-all text-sm text-gray-900">{{ $value ?: '-' }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif

                <!-- Geo Information -->
                @if ($log->geo_data && count($log->geo_data) > 0)
                    <div class="rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h3 class="text-lg font-medium text-gray-900">Geographic Information</h3>
                        </div>
                        <div class="p-6">
                            <dl class="space-y-3">
                                @foreach ($log->geo_data as $key => $value)
                                    @if ($value)
                                        <div>
                                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ ucfirst($key) }}</dt>
                                            <dd class="mt-1 text-sm text-gray-900">{{ $value }}</dd>
                                        </div>
                                    @endif
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Block IP Modal -->
    <div id="blockIpModal" class="fixed inset-0 hidden h-full w-full overflow-y-auto bg-gray-600 bg-opacity-50" onclick="closeModal('blockIpModal')">
        <div class="relative top-20 mx-auto w-96 rounded-md border bg-white p-5 shadow-lg" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('admin.firewall.block') }}">
                @csrf
                <div class="mt-3">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <svg class="mr-2 inline h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Block IP Address
                        </h3>
                        <button type="button" onclick="closeModal('blockIpModal')" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="mb-4 rounded-md border border-yellow-200 bg-yellow-50 p-4">
                        <div class="flex">
                            <svg class="mr-2 h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                Are you sure you want to block IP: <strong id="blockIpDisplay" class="text-red-600"></strong>?
                                <br><small class="text-yellow-700">This will immediately block this IP from accessing your application.</small>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="ip_address" id="blockIpInput">

                    <div class="mb-6">
                        <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">Admin Notes</label>
                        <textarea class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm" id="notes" name="notes"
                            rows="3" placeholder="Reason for blocking this IP...">Blocked from log entry #{{ $log->id }} - {{ $log->event_type }}</textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('blockIpModal')"
                            class="rounded-md bg-gray-500 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Block IP
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function openBlockModal(ip) {
            document.getElementById('blockIpInput').value = ip;
            document.getElementById('blockIpDisplay').textContent = ip;
            openModal('blockIpModal');
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal('blockIpModal');
            }
        });
    </script>
</x-app-layout>
