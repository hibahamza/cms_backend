@extends('layouts.client')

@section('title', 'Device Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">{{ $record->device_name ?? 'Device' }} {{ $record->mac_address }}</h3>
                    </div>
                    <div>
                        <a href="{{ route('client.players.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Players
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $record->device_name ?? '—' }} {{ $record->mac_address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>Android app</td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td>{{ $record->location ?? '—' }}</td>
                                </tr>
                            </table>
                            <div class="card mt-3">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                        <strong>Playlist Schedule</strong>
                                    </div>
                                    <div>
                                        @if(!empty($record->playlist_group_id))
                                            <span class="badge bg-primary" id="currentPgBadge">Assigned</span>
                                        @else
                                            <span class="badge bg-secondary" id="currentPgBadge">Not assigned</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="scheduleStatus"></div>
                                    <form onsubmit="event.preventDefault(); assignPlaylistGroup();">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-3 align-items-end">
                                            <div class="col-md-12">
                                            <label class="form-label fw-semibold">Folder / Playlist Group <small class="text-muted">Choose the folder (playlist group) to play on this device.</small></label>
                                        </div>
                                            <div class="col-md-8">
                                                
                                                <select id="playlistGroupSelect" class="form-select">
                                                    <option value="">Unassign</option>
                                                </select>
                                                
                                            </div>
                                            <div class="col-md-4">
                                            <button id="saveScheduleBtn" type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-save me-1"></i>Save
                                                </button>
                                            </div>
                                            <!-- <div class="col-md-8">
                                                <label class="form-label">Quick filter</label>
                                                <input type="text" id="pgFilter" class="form-control" placeholder="Type to filter...">
                                            </div> -->
                                            <!-- <div class="col-md-4 text-end"> -->
                                                
                                                <!-- <button type="button" class="btn btn-link w-100 mt-2 p-0" onclick="clearPgSelection()">Clear</button> -->
                                            <!-- </div> -->
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Status</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>First contact:</strong></td>
                                    <td>{{ optional($record->created_at)->format('M d Y g:i:s A') ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($record->updated_at && $record->updated_at->gte(now()->subMinute()))
                                            <span class="badge bg-success">Online</span>
                                        @else
                                            <span class="badge bg-secondary">Offline</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Last contact:</strong></td>
                                    <td>
                                        @if($record->updated_at)
                                            {{ $record->updated_at->format('M d Y g:i:s A') }}
                                            <span class="badge bg-light text-dark ms-2">{{ $record->updated_at->diffForHumans() }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Last synchronization:</strong></td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <td><strong>Synchronization state:</strong></td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <td><strong>Up since:</strong></td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <td><strong>Free storage space:</strong></td>
                                    <td>10889 MB Out of 12055 MB <span class="badge bg-success ms-2">90%</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Volume:</strong></td>
                                    <td>
                                        <div class="progress" style="height: 8px; width: 180px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Hardware model:</strong></td>
                                    <td>{{ $record->hardware_model ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Software version:</strong></td>
                                    <td>{{ $record->software_version ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last displayed file:</strong></td>
                                    <td>CLOUD/softwaredept/001VN20250628_110704.mp4</td>
                                </tr>
                            </table>
                            <hr>
                            

                            <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                fetch('{{ route('client.api.playlist-groups') }}', { headers: {'X-Requested-With': 'XMLHttpRequest'} })
                                  .then(r => r.json())
                                  .then(json => {
                                      const select = document.getElementById('playlistGroupSelect');
                                      const groups = (json.data || json || []);
                                      groups.forEach(function(pg){
                                          const opt = document.createElement('option');
                                          opt.value = pg.id;
                                          opt.textContent = pg.name;
                                          if ({{ (int)($record->playlist_group_id ?? 0) }} === pg.id) opt.selected = true;
                                          select.appendChild(opt);
                                      });
                                  }).catch(()=>{});

                                // Client-side filter
                                const filter = document.getElementById('pgFilter');
                                filter.addEventListener('input', function(){
                                    const term = this.value.toLowerCase();
                                    const select = document.getElementById('playlistGroupSelect');
                                    Array.from(select.options).forEach(function(opt, idx){
                                        if (idx === 0) return; // keep placeholder
                                        const show = opt.textContent.toLowerCase().includes(term);
                                        opt.style.display = show ? '' : 'none';
                                    });
                                });
                            });
                            function assignPlaylistGroup(){
                                const pgId = document.getElementById('playlistGroupSelect').value;
                                const btn = document.getElementById('saveScheduleBtn');
                                const status = document.getElementById('scheduleStatus');
                                btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving';
                                fetch('{{ route('client.players.schedule', $record->id) }}', {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' },
                                    body: new URLSearchParams({ _method: 'PUT', playlist_group_id: pgId })
                                }).then(r=>{
                                    if (r.ok) {
                                        status.innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert">Saved successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                                        const sel = document.getElementById('playlistGroupSelect');
                                        if (!sel.value) {
                                            document.getElementById('currentPgBadge').className='badge bg-secondary';
                                            document.getElementById('currentPgBadge').textContent='Not assigned';
                                        } else {
                                            document.getElementById('currentPgBadge').className='badge bg-primary';
                                            document.getElementById('currentPgBadge').textContent='Assigned';
                                        }
                                    } else {
                                        status.innerHTML = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Failed to save.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                                    }
                                }).catch(()=>{
                                    status.innerHTML = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Failed to save.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                                }).finally(()=>{
                                    btn.disabled = false; btn.innerHTML = '<i class="fas fa-save me-1"></i>Save';
                                });
                            }
                            function clearPgSelection(){
                                document.getElementById('playlistGroupSelect').value='';
                                assignPlaylistGroup();
                            }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.table td { vertical-align: middle; }
.badge { font-weight: 500; }
</style>
@endsection
