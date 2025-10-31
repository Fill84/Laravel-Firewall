@extends('layouts.app')

@section('title', 'Firewall Logs')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Firewall Logs</h3>
                    </div>

                    <div class="card-body">
                        <!-- Filters -->
                        <form method="GET" class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label for="ip" class="form-label">IP Address</label>
                                <input type="text" class="form-control" id="ip" name="ip" value="{{ request('ip') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="event_type" class="form-label">Event Type</label>
                                <select class="form-select" id="event_type" name="event_type">
                                    <option value="">All Events</option>
                                    <option value="suspicious_request" {{ request('event_type') == 'suspicious_request' ? 'selected' : '' }}>Suspicious Request</option>
                                    <option value="blocked_access_attempt" {{ request('event_type') == 'blocked_access_attempt' ? 'selected' : '' }}>Blocked Access</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ request()->url() }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </div>
                        </form>

                        <!-- Logs Table -->
                        <div class="table-responsive">
                            <table class="table-striped table">
                                <thead>
                                    <tr>
                                        <th>Date/Time</th>
                                        <th>IP Address</th>
                                        <th>Event Type</th>
                                        <th>Path</th>
                                        <th>Method</th>
                                        <th>User Agent</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $log)
                                        <tr>
                                            <td>{{ $log->created_at }}</td>
                                            <td>
                                                <code>{{ $log->ip_address }}</code>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $log->event_type == 'suspicious_request' ? 'warning' : 'danger' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}
                                                </span>
                                            </td>
                                            <td><code>{{ $log->path }}</code></td>
                                            <td><span class="badge bg-info">{{ $log->method }}</span></td>
                                            <td>{{ Str::limit($log->user_agent, 50) }}</td>
                                            <td>
                                                <a href="{{ route('admin.firewall.logs.detail', $log->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No logs found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        {{ $logs->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
