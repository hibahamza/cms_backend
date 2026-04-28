@extends('admin.layouts.app')

@section('title', 'Manage Clients')

@section('breadcrumbs')
    <li class="breadcrumb-item active">Clients</li>
@endsection

@section('admin_content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fas fa-users me-2 text-primary"></i>Clients</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus me-1"></i> Add New Client
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="snackbar" class="position-fixed bottom-0 start-50 translate-middle-x mb-3" style="z-index:1080; display:none;">
                    <div id="snackBody" class="alert alert-dark shadow-sm py-2 px-3 mb-0" role="alert"></div>
                </div>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                    </div>
                @endif
                @if (session('generated_password'))
                    <div class="alert alert-info">
                        <strong>Generated Password:</strong> {{ session('generated_password') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-muted">ID</th>
                                <th class="text-muted">Name</th>
                                <th class="text-muted">Email</th>
                                <th class="text-muted">Company</th>
                                <th class="text-muted">Location</th>
                                <th class="text-muted">Password</th>
                                <th class="text-muted">Status</th>
                                <th class="text-muted">Remaining Days</th>
                                <th class="text-muted text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clients as $client)
                                <tr>
                                    <td class="text-muted">#{{ $client->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $client->name }}</div>
                                        <small class="text-muted">Client</small>
                                    </td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->company_name ?? '-' }}</td>
                                    <td>{{ $client->location }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($client->generated_password)
                                                <code class="me-2" id="pwd-{{ $client->id }}">{{ $client->generated_password }}</code>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="copyPwd('pwd-{{ $client->id }}')"><i class="fas fa-copy"></i></button>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $client->status === 'active' ? 'bg-success' : 'bg-danger' }}" id="status-{{ $client->id }}">{{ ucfirst($client->status) }}</span>
                                    </td>
                                    <td>
                                        @if($client->expires_at)
                                            @if($client->isExpired())
                                                <span class="badge bg-danger">Expired</span>
                                            @else
                                                <span class="badge {{ $client->remaining_days <= 30 ? 'bg-warning' : 'bg-info' }}" id="days-{{ $client->id }}">
                                                    {{ $client->remaining_days }} days left
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Not Set</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <!-- Toggle Status Button -->
                                            <button class="btn btn-sm {{ $client->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}" 
                                                    data-client-id="{{ $client->id }}"
                                                    data-action="toggle-status"
                                                    title="{{ $client->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas fa-{{ $client->status === 'active' ? 'pause' : 'play' }}"></i>
                                            </button>
                                            
                                            <!-- Extend Subscription Button -->
                                            <button class="btn btn-sm btn-outline-warning" 
                                                    onclick="extendSubscription({{ $client->id }})" 
                                                    title="Extend by 365 days">
                                                <i class="fas fa-calendar-plus"></i>
                                            </button>
                                            
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                            
                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this client?')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyPwd(id) {
    const el = document.getElementById(id);
    if (!el) return;
    const range = document.createRange();
    range.selectNode(el);
    const sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(range);
    try {
        document.execCommand('copy');
        sel.removeAllRanges();
        showSnack('Password copied to clipboard');
    } catch (e) {
        sel.removeAllRanges();
        showSnack('Failed to copy');
    }
}

function showSnack(text){
    const sb = document.getElementById('snackbar');
    const body = document.getElementById('snackBody');
    if (!sb || !body) return;
    body.textContent = text;
    sb.style.display = 'block';
    sb.classList.add('show');
    setTimeout(()=>{ sb.style.display='none'; sb.classList.remove('show'); }, 2000);
}

// Add event listener for toggle status buttons
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('[data-action="toggle-status"]')) {
            e.preventDefault();
            const button = e.target.closest('[data-action="toggle-status"]');
            const clientId = button.getAttribute('data-client-id');
            toggleStatus(clientId, button);
        }
    });
});

function toggleStatus(clientId, buttonElement) {
    if (!confirm('Are you sure you want to change the client status?')) {
        return;
    }

    // Show loading state
    const originalContent = buttonElement.innerHTML;
    buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    buttonElement.disabled = true;

    const url = `{{ route('admin.clients.toggle-status', 1) }}`.replace('1', clientId);
    console.log('Fetching URL:', url);

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const statusElement = document.getElementById(`status-${clientId}`);
            const icon = buttonElement.querySelector('i');
            
            if (data.status === 'active') {
                statusElement.textContent = 'Active';
                statusElement.className = 'badge bg-success';
                buttonElement.className = 'btn btn-sm btn-outline-danger';
                icon.className = 'fas fa-pause';
                buttonElement.title = 'Deactivate';
            } else {
                statusElement.textContent = 'Inactive';
                statusElement.className = 'badge bg-danger';
                buttonElement.className = 'btn btn-sm btn-outline-success';
                icon.className = 'fas fa-play';
                buttonElement.title = 'Activate';
            }
            
            showSnack(data.message);
        } else {
            showSnack(data.message || 'Failed to update status');
            buttonElement.innerHTML = originalContent;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSnack('Failed to update status: ' + error.message);
        buttonElement.innerHTML = originalContent;
    })
    .finally(() => {
        buttonElement.disabled = false;
    });
}

function extendSubscription(clientId) {
    if (!confirm('Are you sure you want to extend this client\'s subscription by 365 days?')) {
        return;
    }

    fetch(`{{ route('admin.clients.extend-subscription', 1) }}`.replace('1', clientId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const daysElement = document.getElementById(`days-${clientId}`);
            if (daysElement) {
                daysElement.textContent = `${data.remaining_days} days left`;
                daysElement.className = `badge ${data.remaining_days <= 30 ? 'bg-warning' : 'bg-info'}`;
            }
            showSnack(data.message);
        } else {
            showSnack('Failed to extend subscription');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSnack('Failed to extend subscription');
    });
}
</script>
@endsection 