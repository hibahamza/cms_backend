@extends('layouts.client')

@section('title', 'Media Manager')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Media Manager</h3>
                    <div class="command-bar">
                        <button type="button" class="btn btn-command" id="uploadBtn">
                            <i class="fas fa-upload icon"></i>
                            <span>Upload</span>
                        </button>
                        <div class="command-sep" aria-hidden="true"></div>
                        <button type="button" class="btn btn-command" id="createFolderBtn">
                            <i class="fas fa-folder-plus icon"></i>
                            <span>New folder</span>
                        </button>
                        <button type="button" class="btn btn-command text-danger d-none" id="deleteFolderBtn">
                            <i class="fas fa-folder-minus icon"></i>
                            <span>Delete folder</span>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Folder Tree -->
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Folders</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="p-3">
                                        <input type="text" id="folderSearch" class="form-control form-control-sm mb-2" placeholder="Search folders" autocomplete="off">
                                    </div>
                                    <div class="folder-tree px-3 pb-3">
                                        <ul class="list-unstyled">
                                            <li>
                                                <a href="#" class="folder-item d-flex align-items-center" data-folder="root">
                                                    <i class="fas fa-folder me-2 text-warning"></i>
                                                    <span>Media</span>
                                                </a>
                                                <ul class="list-unstyled ms-4 client-list">
                                                    @if(isset($clients) && is_array($clients) || is_object($clients))
                                                        @foreach($clients as $client)
                                                        <li>
                                                            <a href="#" class="folder-item d-flex align-items-center" data-type="client" data-id="{{ $client->id }}">
                                                                <i class="fas fa-building me-2 text-primary"></i>
                                                                <span>{{ $client->name }}</span>
                                                                <i class="fas fa-chevron-right ms-auto text-muted small chevron"></i>
                                                            </a>
                                                            <ul class="list-unstyled ms-4 player-list player-list-{{ $client->id }}" style="display: none;" data-client-id="{{ $client->id }}">
                                                                <!-- Client folders will be injected here -->
                                                            </ul>
                                                        </li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Media Content -->
                        <div class="col-md-9">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-layer-group text-secondary me-2"></i>
                                        <span id="current-folder-path" class="path-pill">Media</span>
                                        <span id="items-count" class="badge-soft ms-2">0</span>
                                    </div>
                                    <div class="segmented" role="group" aria-label="Filter type">
                                        <button type="button" class="filter-chip active" id="filterAll" data-type="all">
                                            <i class="fas fa-border-all me-1"></i> All
                                        </button>
                                        <button type="button" class="filter-chip" id="filterImages" data-type="images">
                                            <i class="fas fa-image me-1"></i> Images
                                        </button>
                                        <button type="button" class="filter-chip" id="filterVideos" data-type="videos">
                                            <i class="fas fa-video me-1"></i> Videos
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                    <!-- Toolbar -->
                    <div class="toolbar mb-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-tool" id="toolRefresh" title="Refresh"><i class="fas fa-sync"></i></button>
                            <div class="tool-sep"></div>
                            <button type="button" class="btn-tool" id="toolUpload" title="Upload"><i class="fas fa-upload"></i></button>
                            <button type="button" class="btn-tool" id="toolNewFolder" title="New folder"><i class="fas fa-folder-plus"></i></button>
                            <button type="button" class="btn-tool d-none" id="toolDeleteFolder" title="Delete folder"><i class="fas fa-folder-minus"></i></button>
                            <button type="button" class="btn-tool d-none" id="toolEmptyFolder" title="Empty folder"><i class="fas fa-trash-alt"></i></button>
                            <div class="tool-sep"></div>
                            <div class="form-check ms-2">
                                <input class="form-check-input" type="checkbox" id="selectAllMedia" title="Select All">
                                <label class="form-check-label small" for="selectAllMedia" style="cursor: pointer; user-select: none;">Select All</label>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="dropdown">
                                <button class="btn-tool" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Sort">
                                    <i class="fas fa-sort"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="sortDropdown">
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="name-asc"><i class="fas fa-sort-alpha-down me-2"></i>Name (A-Z)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="name-desc"><i class="fas fa-sort-alpha-up me-2"></i>Name (Z-A)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="date-desc"><i class="fas fa-sort-numeric-down me-2"></i>Newest First</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="date-asc"><i class="fas fa-sort-numeric-up me-2"></i>Oldest First</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="size-desc"><i class="fas fa-sort-amount-down me-2"></i>Largest First</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="size-asc"><i class="fas fa-sort-amount-up me-2"></i>Smallest First</a></li>
                                </ul>
                            </div>
                            <div class="tool-sep"></div>
                            <button type="button" class="btn-tool" id="toolGridView" title="Grid View"><i class="fas fa-th"></i></button>
                            <button type="button" class="btn-tool" id="toolListView" title="List View"><i class="fas fa-list"></i></button>
                        </div>
                    </div>
                                    <div class="dropzone-hint">Drag & drop images or videos here to upload</div>
                                    <div id="mediaItems" class="media-grid" data-view-mode="grid">
                                        <!-- Media items will be loaded here -->
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary"></div>
                                            <p class="mt-2">Loading media...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade modal-simple modal-amazing" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Upload media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="uploadTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="uploadTitle" name="title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <div id="modalDrop" class="upload-drop" role="button">
                            <div class="drop-inner">
                                <div class="drop-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <div class="drop-text">Upload or <span class="link">browse</span></div>
                                <div class="drop-sub">Images (JPG, PNG) • Videos (MP4)</div>
                            </div>
                            <input type="file" id="uploadFile" name="file" class="upload-input" required>
                        </div>
                        <div id="selectedFileName" class="file-name d-none mt-1"></div>
                        <div id="uploadProgress" class="progress d-none mt-2" style="height: 8px;">
                            <div class="progress-bar" id="uploadProgressBar" role="progressbar" style="width: 0%" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="upload4K" name="is_4k">
                            <label class="form-check-label" for="upload4K">4K</label>
                        </div>
                    </div>
                    <input type="hidden" id="upload-client-id" name="client_id" value="{{ Auth::guard('client')->user()->id }}">
                    <input type="hidden" id="upload-player-id" name="player_id" value="">
                    <input type="hidden" id="upload-folder-id" name="folder_id" value="">
                    <div class="form-text">Destination: <strong id="upload-destination-text">Media</strong></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Folder Modal -->
<div class="modal fade modal-simple modal-amazing" id="createFolderModal" tabindex="-1" aria-labelledby="createFolderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createFolderModalLabel">Create folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createFolderForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="folderName" class="form-label">Folder Name</label>
                        <input type="text" class="form-control" id="folderName" name="name" required>
                        <div class="form-hint">Give your folder a clear, short name</div>
                    </div>
                    <input type="hidden" id="folder-client-id" name="client_id" value="{{ Auth::guard('client')->user()->id }}">
                    <input type="hidden" id="folder-player-id" name="player_id" value="">
                    <input type="hidden" id="folder-parent-id" name="parent_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Status bar -->
<div class="status-bar mt-2 d-flex justify-content-between align-items-center px-3 py-2">
  <div id="breadcrumbPath">Media</div>
  <div><span id="statusItems">Items: 0</span>, <span id="statusSum">Sum: 0</span></div>
</div>
@endsection

@section('styles')
<style>
    :root { --border:#e5e7eb; --muted:#6b7280; --bg:#f9fafb; --ink:#111827; --ink-2:#374151; --brand:#2563eb; }
    .card { border-color: var(--border); }
    .card-header { background: #fff; }
    .card-title { color: var(--ink); font-weight: 700; }
    .gap-2 { gap: 8px; }
    .folder-tree {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
    }
    .chevron { transition: transform .15s ease; }
    .chevron.rotate { transform: rotate(90deg); }
    
    .folder-item {
        color: var(--ink-2);
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 4px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .folder-item:hover {
        background-color: #f3f4f6;
        color: var(--ink);
    }
    
    .folder-item.active {
        background-color: rgba(37,99,235,0.08);
        color: var(--ink);
    }
    
    .media-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 12px;
    }
    @media (max-width: 1400px) { .media-grid { grid-template-columns: repeat(5, 1fr); } }
    @media (max-width: 1200px) { .media-grid { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 992px)  { .media-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px)  { .media-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 576px)  { .media-grid { grid-template-columns: repeat(1, 1fr); } }
    
    .media-grid.list-mode {
        grid-template-columns: 1fr;
    }
    
    .media-item {
        width: 100%;
        border: 0;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        transition: transform .15s ease, box-shadow .15s ease;
        position: relative;
        box-shadow: 0 6px 24px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
        padding:8px;
    }
    
    .media-item:hover {
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }
    
    .media-item.grid-view { width: 100%; }
    
    .media-item.selected {
        border: 2px solid #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
    }
    
    .media-item .media-checkbox {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 10;
        width: 20px;
        height: 20px;
        cursor: pointer;
        background: rgba(255,255,255,0.9);
        border: 2px solid #2563eb;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .media-item .media-checkbox input[type="checkbox"] {
        cursor: pointer;
        margin: 0;
    }
    
    .media-item.list-view {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 12px;
        padding: 12px;
    }
    
    .media-item.list-view .media-preview {
        width: 80px;
        height: 80px;
        flex-shrink: 0;
        min-width: 80px;
    }
    
    .media-item.list-view .media-body {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .media-item.list-view .action-row {
        flex-shrink: 0;
        margin-top: auto;
    }
    
    .media-item.list-view .media-head {
        margin-top: 0 !important;
    }
    
    .media-preview {
        width: 100%;
        height: 50px;
        background: var(--bg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--muted);
        position: relative;
        border: 1px solid var(--border);
        border-radius: 8px;
    }
    .media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 8px; }
    .chip { position:absolute; left:6px; bottom:6px; background: rgba(17,24,39,0.72); color:#fff; font-size:9px; padding:1px 5px; border-radius:999px; }
    .chip-type { backdrop-filter: blur(2px); }
    .badge-ext { position:absolute; top:6px; left:6px; background:#2563eb; color:#fff; font-size:9px; padding:1px 5px; border-radius:6px; text-transform: lowercase; box-shadow:0 1px 2px rgba(0,0,0,.15); }
    .overlay-play { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:#fff; }
    .overlay-play i { font-size:16px; opacity:.9; text-shadow:0 1px 2px rgba(0,0,0,.3); }
    
    .media-body { padding: 8px 2px 6px; }
    .media-head { display:flex; align-items:center; justify-content:space-between; padding: 2px 2px 8px; }
    .media-time { font-weight: 700; font-size: 12px; color: var(--ink); }
    .avatar-sm { width: 40px; height: 16px; background:#e5e7eb; border-radius:20px; display:inline-flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; color:#6b7280; }
    
    .media-title {
        font-weight: 600;
        margin-bottom: 0;
        font-size: 12px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .media-actions { margin-left:auto; opacity:.8; }
    .btn-icon { border:none; background:transparent; color:#ef4444; padding:2px 4px; border-radius:6px; font-size:12px; }
    .btn-icon:hover { background:#fee2e2; }

    .chip-row { display:flex; gap:6px; padding: 0 2px 8px; }
    .pill { background:#f3f4f6; color:#374151; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; }

    .action-row { display:flex; align-items:center; gap:10px; padding:10px 2px 0; }
    .action-btn { width:36px; height:36px; border-radius:10px; border:1px solid var(--border); background:#fff; color:#6b7280; display:inline-flex; align-items:center; justify-content:center; }
    .action-btn:hover { background:#f3f4f6; color:#111827; }
    .action-btn.danger { color:#ef4444; border-color:#fecaca; }
    .action-btn.danger:hover { background:#fee2e2; }

    .media-sub { display:flex; align-items:center; gap:6px; margin-top:6px; }
    .dot { color: var(--muted); }

    .media-meta {
        font-size: 0.8rem;
        color: var(--muted);
    }
    
    .media-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    
    .media-item:hover .media-actions {
        opacity: 1;
    }
    
    .media-actions .btn {
        padding: 2px 6px;
        font-size: 0.75rem;
    }
    .dropzone-hint { border: 1.5px dashed var(--border); border-radius: 10px; padding: 16px; text-align: center; color: var(--muted); margin-bottom: 12px; background: #fff; }
    #mediaItems.drag-over { outline: 3px dashed #0d6efd; outline-offset: 4px; border-radius: 8px; background: rgba(13,110,253,0.04); }

    /* Command bar (Microsoft-like) */
    .command-bar { display: inline-flex; align-items: center; gap: 4px; padding: 4px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
    .btn-command { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border: none; background: transparent; color: #111827; border-radius: 6px; font-weight: 600; }
    .btn-command .icon { width: 16px; text-align: center; color: #374151; }
    .btn-command:hover { background: #f3f4f6; }
    .btn-command:active { background: #e5e7eb; }
    .command-sep { width: 1px; height: 22px; background: #e5e7eb; margin: 0 2px; }

    /* Segmented filter chips */
    .segmented { display: inline-flex; align-items: center; gap: 6px; background: #fff; border: 1px solid var(--border); padding: 4px; border-radius: 999px; }
    .filter-chip { border: none; background: transparent; padding: 6px 12px; border-radius: 999px; color: var(--ink-2); font-weight: 600; }
    .filter-chip:hover { background: #f3f4f6; }
    .filter-chip.active { background: rgba(37,99,235,0.08); color: var(--brand); }

    /* Path pill */
    .path-pill { display: inline-block; padding: 6px 10px; border: 1px solid var(--border); border-radius: 999px; background: #fff; color: var(--ink-2); font-weight: 600; }
    .badge-soft { display:inline-block; padding: 2px 8px; border-radius: 999px; background: rgba(17,24,39,0.06); color: var(--ink-2); font-weight: 700; font-size: 12px; }

    /* Simple modal styling */
    .modal-simple .modal-content { border: 1px solid var(--border) !important; border-radius: 12px !important; }
    .modal-simple .modal-header { background: #fff !important; border-bottom: 1px solid var(--border) !important; }
    .modal-simple .modal-footer { border-top: 1px solid var(--border) !important; }
    .form-hint { font-size: .8rem; color: var(--muted); margin-top: 6px; }
    /* Government-simple tone: flatter buttons, clear borders */
    .modal-gov .btn { border-radius: 6px; font-weight: 600; }
    .modal-gov .btn-outline-secondary { border-color: var(--border); color: var(--ink-2); }
    .modal-gov .btn-outline-secondary:hover { background: #f3f4f6; }
    .modal-gov .modal-title { font-weight: 700; }
    .modal-gov .form-label { font-weight: 600; }
    /* Amazing modal */
    .modal-amazing .modal-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #fff; }
    .modal-amazing .modal-title { color: #fff; }
    .modal-amazing .btn-close { filter: invert(1); opacity: .7; }
    .upload-drop { position: relative; border: 1.5px dashed var(--border); border-radius: 12px; background: var(--bg); text-align: center; padding: 20px; cursor: pointer; }
    .upload-drop:hover { background: #eef2ff; border-color: #c7d2fe; }
    .upload-input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .drop-inner { pointer-events: none; }
    .drop-icon { font-size: 28px; color: #6366f1; margin-bottom: 6px; }
    .drop-text { font-weight: 700; color: var(--ink); }
    .drop-text .link { color: #2563eb; text-decoration: underline; }
    .drop-sub { font-size: 12px; color: var(--muted); }
    .file-name { font-size: 12px; color: var(--ink-2); }

    /* Toolbar */
    .toolbar { display:inline-flex; align-items:center; gap:6px; background:#fff; border:1px solid var(--border); border-radius:8px; padding:4px; }
    .btn-tool { width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:none; background:transparent; border-radius:6px; color:var(--ink-2); }
    .btn-tool:hover { background:#f3f4f6; }
    .btn-tool.active { background:rgba(37,99,235,0.08); color:var(--brand); }
    .tool-sep { width:1px; height:20px; background:var(--border); margin:0 2px; }
    
    .dropdown-menu {
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 4px;
    }
    
    .dropdown-item {
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 14px;
    }
    
    .dropdown-item:hover {
        background: #f3f4f6;
    }
    
    .dropdown-item.active {
        background: rgba(37,99,235,0.08);
        color: var(--brand);
    }

    /* Status bar */
    .status-bar { border:1px solid var(--border); border-radius:8px; background:#fff; color:var(--ink-2); font-weight:600; }
/* Preview modal small sizing */
.preview-modal { max-width: 680px; max-height: 500px; }
.preview-modal .modal-body { padding: 12px; max-height: 400px; overflow: hidden; }
.preview-modal img, .preview-modal video { 
    border-radius: 10px; 
    box-shadow: 0 6px 16px rgba(0,0,0,.08); 
    max-height: 350px; 
    width: auto; 
    height: auto; 
    object-fit: contain; 
}
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Setup AJAX with CSRF token for all requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        let currentFolder = 'root';
        let currentClientId = {{ Auth::guard('client')->user()->id }};
        let currentPlayerId = null;
        let currentFolderId = null;
        let isGridView = true;
        let activeType = 'all';
        let allMediaData = []; // Stores all media for sorting/filtering
        let currentSort = 'date-desc'; // Current sort option
        let selectedMediaIds = []; // Array to store IDs of selected media
        
        // Load initial media
        loadRootMedia();
        // Drag & Drop upload
        const $mediaItems = $('#mediaItems');
        // Make the whole content area accept drops
        $(document).on('dragover dragenter', function(e){ e.preventDefault(); e.stopPropagation(); });
        $('.card-body, #mediaItems').on('dragover dragenter', function(e){ e.preventDefault(); e.stopPropagation(); $mediaItems.addClass('drag-over'); });
        $('.card-body, #mediaItems').on('dragleave dragend drop', function(e){ e.preventDefault(); e.stopPropagation(); $mediaItems.removeClass('drag-over'); });
        $('#mediaItems').on('drop', function(e){
            const dt = e.originalEvent.dataTransfer; if (!dt || !dt.files || dt.files.length === 0) { return false; }
            const file = dt.files[0];
            const formData = new FormData();
            formData.append('title', file.name);
            formData.append('file', file);
            formData.append('is_4k', '');
            formData.append('client_id', currentClientId);
            formData.append('_token', '{{ csrf_token() }}');
            if (currentFolder === 'player' && currentPlayerId) { formData.append('player_id', currentPlayerId); }
            if (currentFolderId) { formData.append('folder_id', currentFolderId); }
            const hint = $('<div class="text-muted small mb-2">Uploading '+file.name+'...</div>');
            $mediaItems.prepend(hint);
            $.ajax({ url: '{{ route("client.media.upload") }}', type: 'POST', data: formData, processData: false, contentType: false, headers: { 'Accept': 'application/json' } })
              .done(function(){
                if (currentFolder === 'root') loadRootMedia();
                else if (currentFolder === 'client') loadClientMedia(currentClientId);
                else if (currentFolder === 'player') loadPlayerMedia(currentClientId, currentPlayerId);
                showAlert('success', 'Media uploaded successfully!');
              })
              .fail(function(xhr){
                const msg = xhr.responseJSON?.error || xhr.responseText || 'Upload failed.';
                showAlert('error', msg);
              })
              .always(function(){ hint.remove(); });
            return false;
        });
        
        // Folder search filter
        $('#folderSearch').on('input', function(){
            const q = $(this).val().toString().toLowerCase();
            $('.player-list li').each(function(){
                const name = $(this).find('span').first().text().toLowerCase();
                $(this).toggle(name.indexOf(q) !== -1);
            });
        });

        // Handle folder clicks (delegated so dynamically injected folders work)
        $(document).on('click', '.folder-item', function(e) {
            e.preventDefault();
            
            $('.folder-item').removeClass('active');
            $(this).addClass('active');
            
            const folderType = $(this).data('type');
            
            if (folderType === 'client') {
                // Show/hide client playlists
                const clientId = $(this).data('id');
                const $plist = $(`.player-list-${clientId}`);
                const expanded = $plist.is(':visible');
                $(`.player-list`).hide();
                $('.folder-item .chevron').removeClass('rotate');
                if (!expanded) {
                    $plist.show();
                    $(this).find('.chevron').addClass('rotate');
                }
                
                currentFolder = 'client';
                currentClientId = clientId;
                currentPlayerId = null;
                currentFolderId = null;
                
                // Update path
                $('#current-folder-path').text(`Media / ${$(this).find('span').text()}`);
                $('#upload-destination-text').text(`${$(this).find('span').text()}`);
                
                // Set upload form values
                $('#upload-client-id').val(clientId);
                $('#upload-player-id').val('');
                $('#upload-folder-id').val('');
                
                // Hide empty folder button when not in a folder
                $('#toolEmptyFolder').addClass('d-none');
                
                // Load client media
                loadClientMedia(clientId);
                // Load client folders (playlists) and render list items
                $.get('{{ route("client.folders.client-folders", ["client" => "__CLIENT_ID__"]) }}'.replace('__CLIENT_ID__', clientId), function(resp){
                    const folders = resp?.folders || resp || [];
                // Remove existing injected folders
                $plist.find('li').remove();
                    folders.forEach(function(f){
                        const li = `
                            <li>
                                <a href="#" class="folder-item d-flex align-items-center" data-type="folder" data-folder-id="${f.id}" data-folder-name="${f.name}">
                                    <i class="fas fa-folder me-2 text-warning"></i>
                                    <span>${f.name}</span>
                                </a>
                            </li>`;
                        $plist.append(li);
                    });
                });
                // Set Create Folder to target this client (playlist)
                $('#folder-client-id').val(clientId);
                $('#deleteFolderBtn').addClass('d-none');
            } else if (folderType === 'playlist-root') {
                const clientId = $(this).data('client-id');
                currentFolder = 'playlist-root';
                currentClientId = clientId;
                currentPlayerId = null;
                currentFolderId = null;
                $('#current-folder-path').text(`Media / ${$(`[data-id="${clientId}"]`).find('span').text()} / Playlists`);
                $('#upload-client-id').val(clientId);
                $('#upload-player-id').val('');
                $('#upload-folder-id').val('');
                loadFolderTree();
            } else if (folderType === 'folder') {
                // Load media for a specific folder
                currentFolderId = $(this).data('folder-id');
                $('#upload-folder-id').val(currentFolderId);
                // Update path to include selected folder name
                const folderName = $(this).find('span').text();
                const clientName = $(`[data-id="${currentClientId}"]`).find('span').first().text();
                $('#current-folder-path').text(`Media / ${clientName} / Playlists / ${folderName}`);
                currentFolder = 'folder';
                loadClientMedia(currentClientId);
                $('#deleteFolderBtn').removeClass('d-none').data('folder-id', currentFolderId).data('folder-name', folderName);
                $('#toolEmptyFolder').removeClass('d-none');
            }
        });
        
        // Upload button click
        $('#uploadBtn, #toolUpload').on('click', function() {
            $('#uploadModal').modal('show');
        });
        
        // Create folder button click
        $('#createFolderBtn, #toolNewFolder').on('click', function() {
            $('#createFolderModal').modal('show');
        });
        
        // Refresh button click
        $('#toolRefresh').on('click', function() {
            if (currentFolder === 'root') {
                loadRootMedia();
            } else if (currentFolder === 'client') {
                loadClientMedia(currentClientId);
            } else if (currentFolder === 'player') {
                loadPlayerMedia(currentClientId, currentPlayerId);
            } else if (currentFolder === 'folder') {
                loadClientMedia(currentClientId);
            }
        });
        
        // Empty folder button click
        $('#toolEmptyFolder').on('click', function(){
            if (!currentFolderId) return;
            const folderName = $('#deleteFolderBtn').data('folder-name') || 'this folder';
            if (confirm(`Are you sure you want to empty "${folderName}"? This will delete all media files in this folder. This action cannot be undone.`)) {
                emptyCurrentFolder();
            }
        });
        
        // View toggle buttons
        $('#toolGridView').on('click', function(){
            isGridView = true;
            $('#toolGridView').addClass('active');
            $('#toolListView').removeClass('active');
            $('#mediaItems').removeClass('list-mode').attr('data-view-mode', 'grid');
            renderMedia(allMediaData);
        });
        
        $('#toolListView').on('click', function(){
            isGridView = false;
            $('#toolListView').addClass('active');
            $('#toolGridView').removeClass('active');
            $('#mediaItems').addClass('list-mode').attr('data-view-mode', 'list');
            renderMedia(allMediaData);
        });
        
        // Set initial view
        $('#toolGridView').addClass('active');
        
        // Sort option clicks
        $('.sort-option').on('click', function(e){
            e.preventDefault();
            currentSort = $(this).data('sort');
            $('.sort-option').removeClass('active');
            $(this).addClass('active');
            renderMedia(allMediaData);
        });
        
        // Set default sort option
        $('.sort-option[data-sort="date-desc"]').addClass('active');
        
        // Select All checkbox
        $('#selectAllMedia').on('change', function(){
            const isChecked = $(this).is(':checked');
            $('.media-checkbox input[type="checkbox"]').prop('checked', isChecked);
            updateSelectedMedia();
        });
        
        // Individual media checkbox (delegated)
        $(document).on('change', '.media-checkbox input[type="checkbox"]', function(){
            updateSelectedMedia();
            updateSelectAllState();
        });
        
        // Delete folder button click
        $('#deleteFolderBtn').on('click', function(){
            const folderId = $(this).data('folder-id');
            const folderName = $(this).data('folder-name');
            if (!folderId) return;
            const modal = new bootstrap.Modal(document.getElementById('deleteFolderModal'));
            $('#delete-folder-name').text(folderName || 'this folder');
            $('#confirmDeleteFolder').data('folder-id', folderId);
            modal.show();
        });
        
        // Upload form submit
        $('#uploadForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const uploadBtn = $(this).find('button[type="submit"]');
            const progress = $('#uploadProgress');
            const bar = $('#uploadProgressBar');
            
            uploadBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Uploading...');
            progress.removeClass('d-none');
            bar.css('width','0%').text('0%');
            
            $.ajax({
                url: '{{ route("client.media.upload") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function(){
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(evt){
                        if (evt.lengthComputable) {
                            const percent = Math.round((evt.loaded / evt.total) * 100);
                            bar.css('width', percent + '%').text(percent + '%');
                        }
                    });
                    return xhr;
                },
                success: function(response) {
                    $('#uploadModal').modal('hide');
                    $('#uploadForm')[0].reset();
                    $('#selectedFileName').addClass('d-none').text('');
                    progress.addClass('d-none');
                    
                    // Reload current media
                    if (currentFolder === 'root') {
                        loadRootMedia();
                    } else if (currentFolder === 'client') {
                        loadClientMedia(currentClientId);
                    } else if (currentFolder === 'player') {
                        loadPlayerMedia(currentClientId, currentPlayerId);
                    }
                    
                    // Show success message
                    showAlert('success', 'Media uploaded successfully!');
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    let errorMessage = xhr.responseJSON?.error || 'Upload failed. Please try again.';
                    
                    if (Object.keys(errors).length > 0) {
                        errorMessage = Object.values(errors).flat().join('<br>');
                    }
                    
                    if (!errorMessage && xhr.responseText) {
                        errorMessage = xhr.responseText;
                    }
                    console.error('Upload error:', xhr.status, errorMessage);
                    showAlert('error', errorMessage);
                    progress.addClass('d-none');
                },
                complete: function() {
                    uploadBtn.prop('disabled', false).html('Upload');
                }
            });
        });
        // Upload: show selected file name
        $(document).on('change', '#uploadFile', function(){
            const f = this.files && this.files[0];
            if (f) { $('#selectedFileName').removeClass('d-none').text(f.name); }
        });
        
        // Create folder form submit
        $('#createFolderForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            const submitBtn = $(this).find('button[type="submit"]');
            
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Creating...');
            
            $.ajax({
                url: '{{ route("client.folders.store") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#createFolderModal').modal('hide');
                    $('#createFolderForm')[0].reset();
                    
                    // Reload folder tree
                    loadFolderTree();
                    
                    showAlert('success', 'Folder created successfully!');
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    let errorMessage = 'Failed to create folder. Please try again.';
                    
                    if (Object.keys(errors).length > 0) {
                        errorMessage = Object.values(errors).flat().join('<br>');
                    }
                    
                    showAlert('error', errorMessage);
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('Create Folder');
                }
            });
        });
        
        // View toggle buttons
        // List/Grid toggles removed; always grid view
        
        // Expand preview handler
        $(document).on('click', '.action-btn.view', function(){
            const url = $(this).data('url');
            const type = ($(this).data('type') || '').toString();
            const title = $(this).data('title') || '';
            const isVideo = type.startsWith('video/');
            const body = $('#previewBody');
            $('#previewTitle').text(title || (isVideo ? 'Video' : 'Image'));
            body.empty();
            if (isVideo) {
                body.html('<video controls autoplay style="width:100%;height:auto;border-radius:12px;outline:none;"><source src="'+url+'" type="'+type+'"></video>');
            } else {
                body.html('<img src="'+url+'" alt="'+title+'" style="max-width:100%;height:auto;border-radius:12px;">');
            }
            new bootstrap.Modal(document.getElementById('previewModal')).show();
        });

        // Functions to load media
        function loadRootMedia() {
            const container = $('#mediaItems');
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading media...</p></div>');
            
            const params = activeQueryParams();
            // Ensure we're loading root media (no folder) - remove folder_id if present
            delete params.folder_id;
            
            $.get('{{ route("client.media.client-media") }}', params, function(mediaResponse) {
                container.empty();
                renderMedia(mediaResponse);
                // Hide empty folder button when in root
                $('#toolEmptyFolder').addClass('d-none');
            }).fail(function() {
                container.html('<div class="text-center py-5"><p class="text-muted">Failed to load media.</p></div>');
            });
        }
        
        function loadClientMedia(clientId) {
            const container = $('#mediaItems');
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading client media...</p></div>');
            
            $.get('{{ route("client.media.client-media") }}', activeQueryParams(), function(mediaResponse) {
                container.empty();
                renderMedia(mediaResponse);
                // Show/hide empty folder button based on folder selection
                if (currentFolderId) {
                    $('#toolEmptyFolder').removeClass('d-none');
                } else {
                    $('#toolEmptyFolder').addClass('d-none');
                }
            }).fail(function() {
                container.html('<div class="text-center py-5"><p class="text-muted">Failed to load media.</p></div>');
            });
        }
        
        function loadPlayerMedia(clientId, playerId) {
            const container = $('#mediaItems');
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading player media...</p></div>');
            
            $.get('{{ route("client.media.player-media", ["player" => "__PLAYER_ID__"]) }}'.replace('__PLAYER_ID__', playerId), activeQueryParams(), function(mediaResponse) {
                container.empty();
                renderMedia(mediaResponse);
            }).fail(function() {
                container.html('<div class="text-center py-5"><p class="text-muted">Failed to load media.</p></div>');
            });
        }

        // Filter controls
        function activeQueryParams() {
            const params = {};
            if (activeType !== 'all') params.type = activeType;
            if (currentFolderId) params.folder_id = currentFolderId;
            return params;
        }
        $('#filterAll, #filterImages, #filterVideos').on('click', function() {
            $('#filterAll, #filterImages, #filterVideos').removeClass('active');
            $(this).addClass('active');
            activeType = $(this).data('type');
            if (currentFolder === 'root') {
                loadRootMedia();
            } else if (currentFolder === 'client') {
                loadClientMedia(currentClientId);
            } else if (currentFolder === 'player') {
                loadPlayerMedia(currentClientId, currentPlayerId);
            }
        });
        
        function formatTime(timestamp) {
            if (!timestamp) return 'Unknown';
            const date = new Date(timestamp);
            const hours = date.getHours();
            const minutes = date.getMinutes().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'pm' : 'am';
            const displayHours = hours % 12 || 12;
            return `${displayHours}:${minutes} ${ampm}`;
        }

        function renderMedia(media) {
            const container = $('#mediaItems');
            
            // Store media data for sorting
            allMediaData = media || [];
            
            // Sort media based on current sort option
            let sortedMedia = [...allMediaData];
            sortedMedia = sortMedia(sortedMedia, currentSort);
            
            if (!sortedMedia || sortedMedia.length === 0) {
                container.html('<div class="text-center py-5"><p class="text-muted">No media found.</p></div>');
                $('#items-count').text('0');
                $('#selectAllMedia').prop('checked', false);
                return;
            }
            
            let html = '';
            sortedMedia.forEach(function(item) {
                const viewClass = isGridView ? 'grid-view' : 'list-view';
                const iconClass = getMediaIcon(item.file_type);
                const isImage = item.file_type && item.file_type.startsWith('image/');
                const isVideo = item.file_type && item.file_type.startsWith('video/');
                const typeLabel = isImage ? 'Image' : (isVideo ? 'Video' : 'File');
                const shortType = (item.file_type || '').split('/')[0] || 'file';
                const previewUrl = item.preview_url || '#';
                const fallbackIcon = `<i class="${iconClass}"></i>`;
                const ext = (item.title || '').split('.').pop();
                const preview = isImage ? `<img src="${previewUrl}" alt="${item.title}" onerror="this.outerHTML='${fallbackIcon.replace(/"/g,'&quot;')}'">` : fallbackIcon;
                const isSelected = selectedMediaIds.includes(item.id);
                const fileSize = item.file_size ? formatFileSize(item.file_size) : '';

                if (isGridView) {
                    html += `
                        <div class="media-item ${viewClass} ${isSelected ? 'selected' : ''}" data-id="${item.id}" title="${item.title}">
                            <div class="media-checkbox" style="margin-top:-8px;margin-left:-2px">
                                <input type="checkbox" value="${item.id}" ${isSelected ? 'checked' : ''}>
                            </div>
                            <div class="media-body">
                                <div class="media-head" style="margin-top:-14px">
                                    <div class="avatar-sm" style="visibility:hidden">${ext || 'file'}</div>
                                    <div class="media-time">${formatTime(item.created_at)}</div>
                                </div>
                                
                                <div class="media-preview">${preview}
                                    ${isVideo ? '<div class="overlay-play"><i class="fas fa-play-circle"></i></div>' : ''}
                                </div>
                                <div class="action-row">
                                    <button class="action-btn view" title="Expand" data-id="${item.id}" data-url="${previewUrl}" data-type="${item.file_type}" data-title="${item.title}"><i class="fas fa-expand"></i></button>
                                    <button class="action-btn" title="Schedule" style="visibility:hidden"><i class="far fa-clock"></i></button>
                                    <button class="action-btn danger" title="Delete" onclick="openDeleteModal(${item.id})"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>`;
                } else {
                    // List view
                    html += `
                        <div class="media-item ${viewClass} ${isSelected ? 'selected' : ''}" data-id="${item.id}" title="${item.title}">
                            <div class="media-checkbox">
                                <input type="checkbox" value="${item.id}" ${isSelected ? 'checked' : ''}>
                            </div>
                            <div class="media-preview">${preview}
                                ${isVideo ? '<div class="overlay-play"><i class="fas fa-play-circle"></i></div>' : ''}
                            </div>
                            <div class="media-body">
                                <div class="media-head d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="media-title">${item.title || 'Untitled'}</div>
                                        <div class="media-meta mt-1">
                                            <span>${fileSize}</span>
                                            <span class="dot">•</span>
                                            <span>${formatTime(item.created_at)}</span>
                                            <span class="dot">•</span>
                                            <span>${ext || 'file'}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="action-row">
                                    <button class="action-btn view" title="Expand" data-id="${item.id}" data-url="${previewUrl}" data-type="${item.file_type}" data-title="${item.title}"><i class="fas fa-expand"></i></button>
                                    <button class="action-btn" title="Schedule" style="visibility:hidden"><i class="far fa-clock"></i></button>
                                    <button class="action-btn danger" title="Delete" onclick="openDeleteModal(${item.id})"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>`;
                }
            });
            
            container.html(html);
            $('#items-count').text(sortedMedia.length);
            updateSelectAllState();
        }
        
        function sortMedia(media, sortType) {
            if (!media || media.length === 0) return media;
            
            const sorted = [...media];
            
            switch(sortType) {
                case 'name-asc':
                    sorted.sort((a, b) => (a.title || '').localeCompare(b.title || ''));
                    break;
                case 'name-desc':
                    sorted.sort((a, b) => (b.title || '').localeCompare(a.title || ''));
                    break;
                case 'date-desc':
                    sorted.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
                    break;
                case 'date-asc':
                    sorted.sort((a, b) => new Date(a.created_at || 0) - new Date(b.created_at || 0));
                    break;
                case 'size-desc':
                    sorted.sort((a, b) => (b.file_size || 0) - (a.file_size || 0));
                    break;
                case 'size-asc':
                    sorted.sort((a, b) => (a.file_size || 0) - (b.file_size || 0));
                    break;
                default:
                    // Default: date-desc
                    sorted.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
            }
            
            return sorted;
        }
        
        function updateSelectedMedia() {
            selectedMediaIds = [];
            $('.media-checkbox input[type="checkbox"]:checked').each(function(){
                selectedMediaIds.push(parseInt($(this).val()));
            });
        }
        
        function updateSelectAllState() {
            const totalCheckboxes = $('.media-checkbox input[type="checkbox"]').length;
            const checkedCheckboxes = $('.media-checkbox input[type="checkbox"]:checked').length;
            $('#selectAllMedia').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
        }
        
        function emptyCurrentFolder() {
            if (!currentFolderId) return;
            
            const btn = $('#toolEmptyFolder');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            // Get all media in current folder
            $.get('{{ route("client.media.client-media") }}', { folder_id: currentFolderId }, function(media) {
                if (!media || media.length === 0) {
                    showAlert('info', 'Folder is already empty.');
                    btn.prop('disabled', false).html('<i class="fas fa-trash-alt"></i>');
                    return;
                }
                
                // Delete all media files
                let deletePromises = media.map(function(item) {
                    return $.ajax({
                        url: '{{ url("client/media") }}/' + item.id,
                        type: 'POST',
                        data: { _method: 'DELETE', _token: '{{ csrf_token() }}' }
                    });
                });
                
                Promise.all(deletePromises).then(function() {
                    showAlert('success', `Successfully deleted ${media.length} media file(s).`);
                    loadClientMedia(currentClientId);
                    selectedMediaIds = [];
                    $('#selectAllMedia').prop('checked', false);
                }).catch(function() {
                    showAlert('error', 'Some files could not be deleted.');
                }).finally(function() {
                    btn.prop('disabled', false).html('<i class="fas fa-trash-alt"></i>');
                });
            }).fail(function() {
                showAlert('error', 'Failed to load folder contents.');
                btn.prop('disabled', false).html('<i class="fas fa-trash-alt"></i>');
            });
        }
        
        function getMediaIcon(fileType) {
            if (!fileType || typeof fileType !== 'string') {
                return 'fas fa-file text-secondary';
            }
            if (fileType.startsWith('video/')) {
                return 'fas fa-video text-primary';
            } else if (fileType.startsWith('image/')) {
                return 'fas fa-image text-success';
            } else if (fileType.startsWith('audio/')) {
                return 'fas fa-music text-warning';
            } else {
                return 'fas fa-file text-secondary';
            }
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        function showAlert(type, message) {
            let alertClass = 'alert-info';
            if (type === 'success') {
                alertClass = 'alert-success';
            } else if (type === 'error') {
                alertClass = 'alert-danger';
            } else if (type === 'info') {
                alertClass = 'alert-info';
            }
            const alert = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('.main-content').prepend(alert);
            
            // Auto-dismiss after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        }
        
        function loadFolderTree() {
            // For now, just reload media to reflect newly added folders
            loadClientMedia(currentClientId);
        }
        
        // Confirm delete folder
        $('#confirmDeleteFolder').on('click', function(){
            const folderId = $(this).data('folder-id');
            if (!folderId) return;
            const btn = $(this);
            btn.prop('disabled', true).text('Deleting...');
            $.ajax({
                url: '{{ url("client/api/folders") }}/' + folderId,
                type: 'POST',
                data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                success: function(){
                    bootstrap.Modal.getInstance(document.getElementById('deleteFolderModal')).hide();
                    $('#deleteFolderBtn').addClass('d-none').data('folder-id','').data('folder-name','');
                    // Refresh folder list
                    const $plist = $(`.player-list-${currentClientId}`);
                    $.get('{{ route("client.folders.client-folders", ["client" => "__CLIENT_ID__"]) }}'.replace('__CLIENT_ID__', currentClientId), function(resp){
                        const folders = resp?.folders || resp || [];
                        $plist.find('li').remove();
                        folders.forEach(function(f){
                            const li = `
                                <li>
                                    <a href="#" class="folder-item d-flex align-items-center" data-type="folder" data-folder-id="${f.id}" data-folder-name="${f.name}">
                                        <i class="fas fa-folder me-2 text-warning"></i>
                                        <span>${f.name}</span>
                                    </a>
                                </li>`;
                            $plist.append(li);
                        });
                    });
                    showAlert('success', 'Folder deleted successfully!');
                },
                error: function(xhr){
                    showAlert('error', xhr.responseJSON?.message || 'Failed to delete folder.');
                },
                complete: function(){
                    btn.prop('disabled', false).text('Delete');
                }
            });
        });
    });
    
    // Global functions
    let selectedMediaId = null;
    function openDeleteModal(mediaId) {
        selectedMediaId = mediaId;
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    }
    function deleteMedia(mediaId) {
        
        $.ajax({
            url: '{{ url("client/media") }}/' + mediaId,
            type: 'POST',
            data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
            success: function() {
                $(`.media-item[data-id="${mediaId}"]`).fadeOut();
                showAlert('success', 'Media deleted successfully!');
            },
            error: function() {
                showAlert('error', 'Failed to delete media.');
            }
        });
    }
</script>
<!-- Delete Confirm Modal -->
<div class="modal fade modal-gov" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteConfirmLabel">Delete media</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this media item? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" onclick="deleteMedia(selectedMediaId); bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();">Delete</button>
      </div>
    </div>
  </div>
  </div>
<!-- Delete Folder Confirm Modal -->
<div class="modal fade modal-gov" id="deleteFolderModal" tabindex="-1" aria-labelledby="deleteFolderLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteFolderLabel">Delete folder</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete <strong id="delete-folder-name">this folder</strong>? Any device assignments to this folder's playlist will be unassigned. This cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteFolder">Delete</button>
      </div>
    </div>
  </div>
  </div>
<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered preview-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="previewTitle">Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="previewBody"></div>
    </div>
  </div>
  </div>
@endsection

