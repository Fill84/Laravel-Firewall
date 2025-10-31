@extends('layouts.app')

@section('title', 'Blocked IPs')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Blocked IP Addresses</h3>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#blockIpModal">
                            Block IP
                        </button>
                    </div>

                    <div class="card-body">
                        <!-- Success/Error Messages -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Filters -->
                        <form method="GET" class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="ip" class="form-label">IP Address</label>
                                <input type="text" class="form-control" id="ip" name="ip" value="{{ request('ip') }}" placeholder="Search IP...">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    <a href="{{ request()->url() }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </div>
                        </form>

                        <!-- Statistics Row -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Blocked</h5>
                                        <h3>{{ $blocked->total() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Blocked IPs Table -->
                        <div class="table-responsive">
                            <table class="table-striped table-hover table">
                                <thead class="table-dark">
                                    <tr>
                                        <th>IP Address</th>
                                        <th>Blocked At</th>
                                        <th>Attempt Count</th>
                                        <th>Recent Attempts (24h)</th>
                                        <th>Admin Notes</th>
                                        <th>Unblocked By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blocked as $block)
                                        <tr>
                                            <td>
                                                <code class="text-danger fw-bold">{{ $block->ip_address }}</code>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ \Carbon\Carbon::parse($block->blocked_at)->diffForHumans() }}</span>
                                                <br>
                                                <small class="text-muted">{{ $block->blocked_at }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger fs-6">{{ $block->attempt_count }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning text-dark fs-6">{{ $block->recent_attempts ?? 0 }}</span>
                                            </td>
                                            <td>
                                                @if ($block->admin_notes)
                                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $block->admin_notes }}">
                                                        {{ $block->admin_notes }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($block->unblocked_by)
                                                    <span class="text-success">User #{{ $block->unblocked_by }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ $block->unblocked_at }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#unblockModal"
                                                        data-ip="{{ $block->ip_address }}" title="Unblock this IP">
                                                        <i class="fas fa-unlock"></i> Unblock
                                                    </button>
                                                    <a href="{{ route('admin.firewall.logs') }}?ip={{ $block->ip_address }}" class="btn btn-sm btn-info"
                                                        title="View logs for this IP">
                                                        <i class="fas fa-eye"></i> View Logs
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-4 text-center">
                                                <div class="text-muted">
                                                    <i class="fas fa-shield-alt fa-3x mb-3"></i>
                                                    <h5>No blocked IPs found</h5>
                                                    <p>All clear! No IPs are currently blocked by the firewall.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $blocked->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Block IP Modal -->
    <div class="modal fade" id="blockIpModal" tabindex="-1" aria-labelledby="blockIpModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.firewall.block') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="blockIpModalLabel">
                            <i class="fas fa-ban text-danger"></i> Block IP Address
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> This will immediately block the specified IP address from accessing your application.
                        </div>

                        <div class="mb-3">
                            <label for="ip_address" class="form-label">IP Address *</label>
                            <input type="text" class="form-control @error('ip_address') is-invalid @enderror" id="ip_address" name="ip_address" placeholder="e.g., 192.168.1.100"
                                required>
                            @error('ip_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Admin Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Reason for blocking this IP (optional)..."></textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-ban"></i> Block IP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Unblock IP Modal -->
    <div class="modal fade" id="unblockModal" tabindex="-1" aria-labelledby="unblockModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="unblockForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="unblockModalLabel">
                            <i class="fas fa-unlock text-success"></i> Unblock IP Address
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Are you sure you want to unblock IP: <strong id="unblockIp" class="text-danger"></strong>?
                            <br><small>This will allow the IP to access your application again.</small>
                        </div>

                        <div class="mb-3">
                            <label for="unblock_notes" class="form-label">Admin Notes</label>
                            <textarea class="form-control" id="unblock_notes" name="notes" rows="3" placeholder="Reason for unblocking (optional)..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-unlock"></i> Unblock IP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        .card {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .table th {
            border-top: none;
        }

        .badge {
            font-size: 0.8em;
        }

        .text-truncate {
            max-width: 200px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle unblock modal
            const unblockModal = document.getElementById('unblockModal');
            if (unblockModal) {
                unblockModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const ip = button.getAttribute('data-ip');
                    const form = document.getElementById('unblockForm');
                    const ipDisplay = document.getElementById('unblockIp');

                    if (form && ipDisplay && ip) {
                        form.action = `/admin/firewall/unblock/${ip}`;
                        ipDisplay.textContent = ip;
                    }
                });
            }

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // IP address validation
            const ipInput = document.getElementById('ip_address');
            if (ipInput) {
                ipInput.addEventListener('blur', function() {
                    const ipRegex = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
                    const value = this.value.trim();

                    if (value && !ipRegex.test(value)) {
                        this.classList.add('is-invalid');
                        let feedback = this.parentElement.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentElement.appendChild(feedback);
                        }
                        feedback.textContent = 'Please enter a valid IP address';
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
            }
        });
    </script>
@endpush
