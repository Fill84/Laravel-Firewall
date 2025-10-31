<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow-lg">
            <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Blocked IP Addresses</h3>
                <button type="button"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    onclick="openModal('blockIpModal')">
                    Block IP
                </button>
            </div>

            <div class="p-6">
                <!-- Success/Error Messages -->
                @if (session('success'))
                    <div class="mb-4 rounded-md border border-green-200 bg-green-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="text-green-400 hover:text-green-600">
                                    <span class="sr-only">Dismiss</span>
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="text-red-400 hover:text-red-600">
                                    <span class="sr-only">Dismiss</span>
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Filters -->
                <form method="GET" class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="ip" class="mb-1 block text-sm font-medium text-gray-700">IP Address</label>
                        <input type="text" class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            id="ip" name="ip" value="{{ request('ip') }}" placeholder="Search IP...">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Search
                        </button>
                        <a href="{{ request()->url() }}"
                            class="rounded-md bg-gray-500 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Clear
                        </a>
                    </div>
                </form>

                <!-- Statistics Row -->
                <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-lg bg-red-600 p-6 text-white">
                        <h5 class="mb-2 text-lg font-semibold">Total Blocked</h5>
                        <h3 class="text-3xl font-bold">{{ $blocked->total() }}</h3>
                    </div>
                </div>

                <!-- Blocked IPs Table -->
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Blocked At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Attempt Count</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Recent Attempts (24h)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Admin Notes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Unblocked By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($blocked as $block)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <code class="rounded bg-red-100 px-2 py-1 text-sm font-bold text-red-800">{{ $block->ip_address }}</code>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                        <span class="text-gray-600">{{ \Carbon\Carbon::parse($block->blocked_at)->diffForHumans() }}</span>
                                        <br>
                                        <small class="text-gray-500">{{ $block->blocked_at }}</small>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-sm font-semibold text-red-800">{{ $block->attempt_count }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span
                                            class="inline-flex rounded-full bg-yellow-100 px-2 py-1 text-sm font-semibold text-yellow-800">{{ $block->recent_attempts ?? 0 }}</span>
                                    </td>
                                    <td class="max-w-xs px-6 py-4 text-sm text-gray-900">
                                        @if ($block->admin_notes)
                                            <span class="block truncate" title="{{ $block->admin_notes }}">
                                                {{ $block->admin_notes }}
                                            </span>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                        @if ($block->unblocked_by)
                                            <span class="text-green-600">User #{{ $block->unblocked_by }}</span>
                                            <br>
                                            <small class="text-gray-500">{{ $block->unblocked_at }}</small>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button type="button"
                                                class="rounded bg-green-600 px-3 py-1 text-xs font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                                onclick="openUnblockModal('{{ $block->ip_address }}')" title="Unblock this IP">
                                                Unblock
                                            </button>
                                            <a href="{{ route('admin.firewall.logs') }}?ip={{ $block->ip_address }}"
                                                class="rounded bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                                title="View logs for this IP">
                                                View Logs
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="mb-4 h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                                </path>
                                            </svg>
                                            <h3 class="mb-1 text-lg font-medium text-gray-900">No blocked IPs found</h3>
                                            <p class="text-sm text-gray-500">All clear! No IPs are currently blocked by the firewall.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6 flex justify-center">
                    {{ $blocked->withQueryString()->links() }}
                </div>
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
                                <strong class="text-yellow-800">Warning:</strong>
                                <span class="text-yellow-700">This will immediately block the specified IP address from accessing your application.</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="ip_address" class="mb-1 block text-sm font-medium text-gray-700">IP Address *</label>
                        <input type="text"
                            class="@error('ip_address') border-red-500 @enderror block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"
                            id="ip_address" name="ip_address" placeholder="e.g., 192.168.1.100" required>
                        @error('ip_address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">Admin Notes</label>
                        <textarea class="@error('notes') border-red-500 @enderror block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"
                            id="notes" name="notes" rows="3" placeholder="Reason for blocking this IP (optional)..."></textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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

    <!-- Unblock IP Modal -->
    <div id="unblockModal" class="fixed inset-0 hidden h-full w-full overflow-y-auto bg-gray-600 bg-opacity-50" onclick="closeModal('unblockModal')">
        <div class="relative top-20 mx-auto w-96 rounded-md border bg-white p-5 shadow-lg" onclick="event.stopPropagation()">
            <form method="POST" id="unblockForm">
                @csrf
                <div class="mt-3">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <svg class="mr-2 inline h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Unblock IP Address
                        </h3>
                        <button type="button" onclick="closeModal('unblockModal')" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="mb-4 rounded-md border border-blue-200 bg-blue-50 p-4">
                        <div class="flex">
                            <svg class="mr-2 h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                Are you sure you want to unblock IP: <strong id="unblockIp" class="text-red-600"></strong>?
                                <br><small class="text-blue-700">This will allow the IP to access your application again.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="unblock_notes" class="mb-1 block text-sm font-medium text-gray-700">Admin Notes</label>
                        <textarea class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm" id="unblock_notes" name="notes"
                            rows="3" placeholder="Reason for unblocking (optional)..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('unblockModal')"
                            class="rounded-md bg-gray-500 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Unblock IP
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

        function openUnblockModal(ip) {
            const form = document.getElementById('unblockForm');
            const ipDisplay = document.getElementById('unblockIp');

            if (form && ipDisplay && ip) {
                form.action = `/admin/firewall/unblock/${ip}`;
                ipDisplay.textContent = ip;
                openModal('unblockModal');
            }
        }

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(function(alert) {
                if (alert.parentElement) {
                    alert.parentElement.remove();
                }
            });
        }, 5000);

        // IP address validation
        document.getElementById('ip_address').addEventListener('blur', function() {
            const ipRegex = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            const value = this.value.trim();

            if (value && !ipRegex.test(value)) {
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');

                let feedback = this.parentElement.querySelector('.error-feedback');
                if (!feedback) {
                    feedback = document.createElement('p');
                    feedback.className = 'mt-1 text-sm text-red-600 error-feedback';
                    this.parentElement.appendChild(feedback);
                }
                feedback.textContent = 'Please enter a valid IP address';
            } else {
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');

                const feedback = this.parentElement.querySelector('.error-feedback');
                if (feedback) {
                    feedback.remove();
                }
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal('blockIpModal');
                closeModal('unblockModal');
            }
        });
    </script>
</x-app-layout>
