@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Media Manager</h3>
                    <div>
                        <button type="button" class="btn btn-primary" id="uploadBtn">
                            <i class="fas fa-upload me-2"></i>Upload Media
                        </button>
                        <button type="button" class="btn btn-success ms-2" id="createFolderBtn">
                            <i class="fas fa-folder-plus me-2"></i>New Folder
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
                                    <div class="folder-tree p-3">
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
                                                            </a>
                                                            <ul class="list-unstyled ms-4 player-list player-list-{{ $client->id }}" style="display: none;">
                                                                @if(isset($client->players) && is_array($client->players) || is_object($client->players))
                                                                    @foreach($client->players as $player)
                                                                    <li>
                                                                        <a href="#" class="folder-item d-flex align-items-center" data-type="player" data-client-id="{{ $client->id }}" data-id="{{ $player->id }}">
                                                                            <i class="fas fa-tv me-2 text-success"></i>
                                                                            <span>{{ $player->name }}</span>
                                                                        </a>
                                                                    </li>
                                                                    @endforeach
                                                                @endif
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
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title mb-0">
                                            <span id="current-folder-path">Media</span>
                                        </h5>
                                    </div>
                                    <div class="d-flex">
                                        <div class="btn-group me-2">
                                            <button class="btn btn-sm btn-outline-secondary" id="viewGrid">
                                                <i class="fas fa-th-large"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" id="viewList">
                                                <i class="fas fa-list"></i>
                                            </button>
                                        </div>
                                        <div class="input-group input-group-sm" style="width: 200px;">
                                            <input type="text" class="form-control" id="searchMedia" placeholder="Search media...">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body media-content-area" id="mediaDropzone">
                                    <div class="text-center py-5 drop-zone-message" style="display:none;">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <h4 class="text-muted">Drop files here to upload</h4>
                                        <p class="text-muted small">or click to select files</p>
                                    </div>
                                    
                                    <div class="media-grid" id="mediaItems">
                                        <!-- Media items will be loaded here -->
                                    </div>
                                    
                                    <div class="text-center py-5 empty-message">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <h4 class="text-muted">Folder is empty</h4>
                                        <p class="text-muted small">Drop to add items</p>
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
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadForm" action="@if(isset($isClientView) && $isClientView){{ route('client.media.upload') }}@else{{ route('media.upload') }}@endif" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="client_id" id="upload-client-id">
                <input type="hidden" name="player_id" id="upload-player-id">
                <input type="hidden" name="folder_id" id="upload-folder-id">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Media File</label>
                        <input type="file" class="form-control" id="file" name="file" accept="video/*,image/*,application/pdf,application/zip" required>
                        <div class="form-text">Supported formats: MP4, JPG, PNG, PDF, ZIP, and more.</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_4k" name="is_4k">
                            <label class="form-check-label" for="is_4k">
                                4K Content
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="upload-destination">
                            <p>Uploading to: <span id="upload-destination-text">Media</span></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New Folder Modal -->
<div class="modal fade" id="newFolderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="newFolderForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="folderName" class="form-label">Folder Name</label>
                        <input type="text" class="form-control" id="folderName" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .folder-tree {
        max-height: 500px;
        overflow-y: auto;
    }
    
    .folder-item {
        padding: 8px;
        border-radius: 4px;
        color: #333;
        text-decoration: none;
        transition: all 0.2s;
        margin-bottom: 3px;
        display: block;
    }
    
    .folder-item:hover {
        background-color: rgba(0,0,0,0.05);
    }
    
    .folder-item.active {
        background-color: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    
    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .media-item {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        transition: all 0.3s;
    }
    
    .media-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .media-item .media-preview {
        height: 150px;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .media-item .media-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .media-item .media-preview .video-icon {
        font-size: 40px;
        color: #6c757d;
    }
    
    .media-item .media-info {
        padding: 10px;
    }
    
    .media-item .media-title {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .media-item .media-meta {
        font-size: 12px;
        color: #6c757d;
    }
    
    .media-actions {
        display: flex;
        justify-content: flex-end;
        transition: opacity 0.3s;
    }
    
    .media-item:hover .media-actions {
        opacity: 1;
    }
    
    .media-actions .btn {
        padding: 2px 5px;
        font-size: 0.7rem;
    }
    
    .btn.btn-danger.delete-folder {
        padding: 2px 5px;
        font-size: 0.7rem;
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .btn.btn-danger.delete-media {
        padding: 2px 5px;
        font-size: 0.7rem;
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .media-content-area {
        min-height: 500px;
        border: 2px dashed transparent;
        transition: all 0.3s;
        position: relative;
    }
    
    .media-content-area.drag-active {
        border-color: #3498db;
        background-color: rgba(52, 152, 219, 0.05);
    }
    
    .drop-zone-message {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.9);
        z-index: 10;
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
        let currentClientId = null;
        let currentPlayerId = null;
        let currentFolderId = null;
        
        // Handle folder clicks
        $('.folder-item').on('click', function(e) {
            e.preventDefault();
            
            $('.folder-item').removeClass('active');
            $(this).addClass('active');
            
            const folderType = $(this).data('type');
            
            if (folderType === 'client') {
                // Show/hide player list
                const clientId = $(this).data('id');
                $(`.player-list`).hide();
                $(`.player-list-${clientId}`).show();
                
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
                
                // Load client folders in sidebar
                renderClientFolders(clientId);
                
                // Load client media
                loadClientMedia(clientId);
            } else if (folderType === 'player') {
                currentFolder = 'player';
                currentClientId = $(this).data('client-id');
                currentPlayerId = $(this).data('id');
                currentFolderId = null;
                
                // Get parent client name
                const clientName = $(this).closest('li').parent().prev().find('span').text();
                
                // Update path
                $('#current-folder-path').text(`Media / ${clientName} / ${$(this).find('span').text()}`);
                $('#upload-destination-text').text(`${clientName} / ${$(this).find('span').text()}`);
                
                // Set upload form values
                $('#upload-client-id').val(currentClientId);
                $('#upload-player-id').val(currentPlayerId);
                
                // Load player media
                loadPlayerMedia(currentClientId, currentPlayerId);
            } else {
                // Root folder
                currentFolder = 'root';
                currentClientId = null;
                currentPlayerId = null;
                currentFolderId = null;
                
                // Update path
                $('#current-folder-path').text('Media');
                $('#upload-destination-text').text('Media');
                
                // Set upload form values
                $('#upload-client-id').val('');
                $('#upload-player-id').val('');
                
                // Load root media
                loadRootMedia();
            }
        });
        
        // Handle clicks on folder items in media grid
        $(document).on('click', '.media-item.folder-item', function() {
            const folderId = $(this).data('id');
            currentFolderId = folderId;
            
            // Get folder name
            const folderName = $(this).find('.media-title').text();
            
            // Update folder path
            let currentPath = $('#current-folder-path').text();
            $('#current-folder-path').text(`${currentPath} / ${folderName}`);
            $('#upload-destination-text').text(`${currentPath} / ${folderName}`);
            
            // Set the folder ID in the upload form
            $('#upload-folder-id').val(folderId);
            
            // Load folder contents
            loadFolderContents(folderId);
        });
        
        // Function to load folder contents
        function loadFolderContents(folderId) {
            const container = $('#mediaItems');
            container.empty();
            
            // Show loading indicator
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading folder contents...</p></div>');
            
            // Get folder details first to know its parent
            @if(isset($isClientView) && $isClientView)
            const folderUrl = '{{ route("client.folders.show", ["id" => "__FOLDER_ID__"]) }}'.replace('__FOLDER_ID__', folderId);
            @else
            const folderUrl = `{{ url('api/folders') }}/${folderId}`;
            @endif
            
            $.get(folderUrl, function(folder) {
                // Set current folder context
                currentFolderId = folderId;
                
                // Then get media in this folder
                const mediaParams = {
                    folder_id: folderId,
                    _token: '{{ csrf_token() }}'
                };
                
                if (folder.client_id) {
                    currentClientId = folder.client_id;
                    mediaParams.client_id = folder.client_id;
                }
                
                if (folder.player_id) {
                    currentPlayerId = folder.player_id;
                    mediaParams.player_id = folder.player_id;
                }
                
                // Update upload form values
                $('#upload-client-id').val(currentClientId);
                $('#upload-player-id').val(currentPlayerId);
                $('#upload-folder-id').val(currentFolderId);
                
                // Get subfolders
                const folderParams = {
                    parent_id: folderId,
                    _token: '{{ csrf_token() }}'
                };
                
                // Choose the correct endpoint based on view type
                let mediaUrl;
                @if(isset($isClientView) && $isClientView)
                if (folder.player_id) {
                    mediaUrl = '{{ route("client.media.player-media", ["player" => "__PLAYER_ID__"]) }}'.replace('__PLAYER_ID__', folder.player_id);
                } else {
                    mediaUrl = '{{ route("client.media.client-media") }}';
                }
                @else
                if (folder.player_id) {
                    mediaUrl = `{{ url('api/media/clients') }}/${folder.client_id}/players/${folder.player_id}/media`;
                } else {
                    mediaUrl = `{{ url('api/media/clients') }}/${folder.client_id}/media`;
                }
                @endif
                
                // Load subfolders and media in parallel
                $.when(
                    @if(isset($isClientView) && $isClientView)
                    $.get('{{ route("client.folders.index") }}', folderParams),
                    @else
                    $.get(`{{ url('api/folders') }}`, folderParams),
                    @endif
                    $.get(mediaUrl, mediaParams)
                ).done(function(foldersResponse, mediaResponse) {
                    container.empty();
                    
                    let hasContent = false;
                    
                    // Add parent folder navigation (back button)
                    container.append(`
                        <div class="media-item folder-item" data-type="back-folder" data-parent="${folder.parent_id || ''}">
                            <div class="media-preview">
                                <div class="folder-icon"><i class="fas fa-level-up-alt fa-3x text-secondary"></i></div>
                            </div>
                            <div class="media-info">
                                <div class="media-title">Back</div>
                                <div class="media-meta">
                                    Parent Folder
                                </div>
                            </div>
                        </div>
                    `);
                    
                    // Add subfolders
                    const folders = foldersResponse[0];
                    if (folders && folders.length > 0) {
                        hasContent = true;
                        folders.forEach(subfolder => {
                            container.append(`
                                <div class="media-item folder-item" data-id="${subfolder.id}" data-type="folder">
                                    <div class="media-preview">
                                        <div class="folder-icon"><i class="fas fa-folder fa-3x text-warning"></i></div>
                                    </div>
                                    <div class="media-info">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="media-title">${subfolder.name}</div>
                                            <button class="btn btn-sm btn-danger delete-folder" data-id="${subfolder.id}" title="Delete Folder">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="media-meta">
                                            Folder
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                    }
                    
                    // Add media items
                    const media = mediaResponse[0];
                    if (media && media.length > 0) {
                        hasContent = true;
                        renderMediaItems(media, container);
                    }
                    
                    // If no content, show empty message
                    if (!hasContent) {
                        $('.empty-message').show();
                    } else {
                        $('.empty-message').hide();
                    }
                }).fail(function() {
                    container.html('<div class="alert alert-danger">Failed to load folder contents</div>');
                });
            }).fail(function() {
                container.html('<div class="alert alert-danger">Failed to load folder details</div>');
            });
        }
        
        // Handle back folder navigation
        $(document).on('click', '.media-item.folder-item[data-type="back-folder"]', function() {
            const parentId = $(this).data('parent');
            
            // Update path by removing the last segment
            let currentPath = $('#current-folder-path').text();
            const pathParts = currentPath.split(' / ');
            pathParts.pop(); // Remove last segment
            const newPath = pathParts.join(' / ');
            $('#current-folder-path').text(newPath);
            $('#upload-destination-text').text(newPath);
            
            if (parentId) {
                // Navigate to parent folder
                currentFolderId = parentId;
                loadFolderContents(parentId);
            } else {
                // Go back to appropriate context (root, client, or player)
                currentFolderId = null;
                $('#upload-folder-id').val(''); // Clear folder ID in upload form
                
                if (currentFolder === 'root') {
                    loadRootMedia();
                } else if (currentFolder === 'client') {
                    loadClientMedia(currentClientId);
                } else if (currentFolder === 'player') {
                    loadPlayerMedia(currentClientId, currentPlayerId);
                }
            }
        });
        
        // Load root media on page load
        loadRootMedia();
        
        // Handle Upload button click
        $('#uploadBtn').on('click', function() {
            // Make sure the form has the current context
            $('#upload-client-id').val(currentClientId);
            $('#upload-player-id').val(currentPlayerId);
            $('#upload-folder-id').val(currentFolderId);
            
            // Update upload destination text
            $('#upload-destination-text').text($('#current-folder-path').text());
            
            $('#uploadModal').modal('show');
        });
        
        // Handle Create Folder button click
        $('#createFolderBtn').on('click', function() {
            $('#newFolderModal').modal('show');
        });
        
        // Handle New Folder form submission
        $('#newFolderForm').on('submit', function(e) {
            e.preventDefault();
            
            const folderName = $('#folderName').val();
            
            if (!folderName) {
                alert('Please enter a folder name');
                return;
            }
            
            // Create folder data
            const folderData = {
                name: folderName
            };
            
            // Add client and player IDs if in a client or player folder
            if (currentClientId) {
                folderData.client_id = currentClientId;
            }
            
            if (currentPlayerId) {
                folderData.player_id = currentPlayerId;
            }
            
            if (currentFolderId) {
                folderData.parent_id = currentFolderId;
            }
            
            // Set folder type based on current location
            if (currentFolder === 'root') {
                folderData.type = 'folder';
            } else if (currentFolder === 'client') {
                folderData.type = 'client';
            } else if (currentFolder === 'player') {
                folderData.type = 'player';
            }
            
            // Create folder with AJAX
            $.ajax({
                url: @if(isset($isClientView) && $isClientView) '{{ route("client.folders.store") }}' @else '{{ route("folders.store") }}' @endif,
                type: 'POST',
                data: folderData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    $('#newFolderModal').modal('hide');
                    
                    // Reset form
                    $('#newFolderForm')[0].reset();
                    
                    // Add the new folder to the current view directly
                    const container = $('#mediaItems');
                    const newFolderHtml = `
                        <div class="media-item folder-item" data-id="${response.id}" data-type="folder">
                            <div class="media-preview">
                                <div class="folder-icon"><i class="fas fa-folder fa-3x text-warning"></i></div>
                            </div>
                            <div class="media-info">
                                <div class="media-title">${response.name}</div>
                                <div class="media-meta">
                                    Folder
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Hide empty message if showing
                    $('.empty-message').hide();
                    
                    // Append new folder at the beginning of the container
                    if (container.children().length > 0) {
                        $(newFolderHtml).insertAfter(container.children().first());
                    } else {
                        container.append(newFolderHtml);
                    }
                    
                    // Show success message
                    alert('Folder created successfully');
                },
                error: function(xhr) {
                    console.error('Folder creation failed', xhr);
                    alert('Folder creation failed. Please try again.');
                }
            });
        });
        
        // Handle view switches
        $('#viewGrid').on('click', function() {
            $('.media-grid').css('display', 'grid');
        });
        
        $('#viewList').on('click', function() {
            $('.media-grid').css('display', 'block');
        });
        
        // Handle search
        $('#searchMedia').on('keyup', function() {
            const searchText = $(this).val().toLowerCase();
            $('.media-item').each(function() {
                const title = $(this).find('.media-title').text().toLowerCase();
                if(title.includes(searchText)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        // Drag and drop functionality
        const dropzone = document.getElementById('mediaDropzone');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropzone.classList.add('drag-active');
            $('.drop-zone-message').show();
        }
        
        function unhighlight() {
            dropzone.classList.remove('drag-active');
            $('.drop-zone-message').hide();
        }
        
        dropzone.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const files = e.dataTransfer.files;
            if (files && files.length) {
                // Handle file upload
                uploadFiles(files);
            }
        }
        
        function uploadFiles(files) {
            if (files.length === 0) return;
            
            const file = files[0]; // For now, just handle the first file
            
            // Show loading indicator
            const loadingHtml = `
                <div class="loading-indicator" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.8); z-index: 1000; display: flex; align-items: center; justify-content: center;">
                    <div>
                        <div class="spinner-border text-primary" role="status"></div>
                        <div class="mt-2">Uploading...</div>
                    </div>
                </div>
            `;
            $('.media-content-area').append(loadingHtml);
            
            // Create FormData
            const formData = new FormData();
            formData.append('file', file);
            formData.append('title', file.name);
            formData.append('is_4k', '0'); // Set default value for is_4k to false
            formData.append('_token', '{{ csrf_token() }}');
            
            if (currentClientId) {
                formData.append('client_id', currentClientId);
            }
            
            if (currentPlayerId) {
                formData.append('player_id', currentPlayerId);
            }
            
            // Only add folder_id if we're currently in a folder
            if (currentFolderId) {
                formData.append('folder_id', currentFolderId);
            }
            
            // Upload with AJAX
            $.ajax({
                url: @if(isset($isClientView) && $isClientView) '{{ route("client.media.upload") }}' @else '{{ route("media.upload") }}' @endif,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Remove loading indicator
                    $('.loading-indicator').remove();
                    
                    $('#uploadModal').modal('hide');
                    
                    // Refresh media list based on current context
                    if (currentFolderId) {
                        loadFolderContents(currentFolderId);
                    } else if (currentFolder === 'root') {
                        loadRootMedia();
                    } else if (currentFolder === 'client') {
                        loadClientMedia(currentClientId);
                    } else if (currentFolder === 'player') {
                        loadPlayerMedia(currentClientId, currentPlayerId);
                    }
                    
                    // Reset form
                    $('#uploadForm')[0].reset();
                },
                error: function(xhr) {
                    // Remove loading indicator
                    $('.loading-indicator').remove();
                    
                    console.error('Upload failed', xhr);
                    alert('Upload failed. Please try again. Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            });
        }
        
        // Functions to load media
        function loadRootMedia() {
            // Clear current content
            const container = $('#mediaItems');
            container.empty();
            
            // Show loading indicator
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading media...</p></div>');
            
            // First load any folders in root
            @if(isset($isClientView) && $isClientView)
            $.get('{{ route("client.folders.index") }}', function(foldersResponse) {
            @else
            $.get('{{ route("folders.index") }}', function(foldersResponse) {
            @endif
                console.log('Folders response:', foldersResponse);
                // Then get root media
                @if(isset($isClientView) && $isClientView)
                // For client view, use the client media endpoint
                $.get('{{ route("client.media.client-media") }}', function(mediaResponse) {
                @else
                // For admin view, use the regular endpoint
                $.get('{{ url("api/media/clients") }}', function(mediaResponse) {
                @endif
                    container.empty();
                    
                    let hasContent = false;
                    
                    // Add folders if any
                    if (foldersResponse && foldersResponse.folders && foldersResponse.folders.length > 0) {
                        hasContent = true;
                        foldersResponse.folders.forEach(folder => {
                            container.append(`
                                <div class="media-item folder-item" data-id="${folder.id}" data-type="folder">
                                    <div class="media-preview">
                                        <div class="folder-icon"><i class="fas fa-folder fa-3x text-warning"></i></div>
                                    </div>
                                    <div class="media-info">
                                        <div class="media-title">${folder.name}</div>
                                        <div class="media-meta">
                                            Folder
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                    }
                    
                    // Add root media items (those without client_id or player_id)
                    const rootMedia = @json($rootMedia ?? []);
                    if (rootMedia && rootMedia.length > 0) {
                        hasContent = true;
                        renderMediaItems(rootMedia, container);
                    }
                    
                    // If no content, show empty message
                    if (!hasContent) {
                        $('.empty-message').show();
                    } else {
                        $('.empty-message').hide();
                    }
                }).fail(function(xhr) {
                    console.error('Failed to load root media:', xhr.responseText);
                    
                    // Still try to display root media from the view data
                    const rootMedia = @json($rootMedia ?? []);
                    container.empty();
                    
                    if (rootMedia && rootMedia.length > 0) {
                        renderMediaItems(rootMedia, container);
                        $('.empty-message').hide();
                    } else {
                        $('.empty-message').show();
                    }
                });
            }).fail(function(xhr) {
                console.error('Failed to load folders:', xhr.responseText);
                
                // Still try to display root media from the view data
                const rootMedia = @json($rootMedia ?? []);
                container.empty();
                
                if (rootMedia && rootMedia.length > 0) {
                    renderMediaItems(rootMedia, container);
                    $('.empty-message').hide();
                } else {
                    $('.empty-message').show();
                }
            });
        }
        
        function loadClientMedia(clientId) {
            // Clear current content
            const container = $('#mediaItems');
            container.empty();
            
            // Show loading indicator
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading client media...</p></div>');
            
            // First load client folders - use the correct client API endpoint
            @if(isset($isClientView) && $isClientView)
            // For client view, use the special endpoint that doesn't need clientId parameter
            $.get('{{ route("client.folders.index") }}', function(folders) {
            @else
            // For admin view, use the regular endpoint with clientId
            $.get(`{{ url('api/clients') }}/${clientId}/folders`, function(folders) {
            @endif
                // Then get client media
                @if(isset($isClientView) && $isClientView)
                // For client view, use the client media endpoint
                $.get('{{ route("client.media.client-media") }}', function(media) {
                @else
                // For admin view, use the regular endpoint
                $.get(`{{ url('api/media/clients') }}/${clientId}/media`, function(media) {
                @endif
                    container.empty();
                    
                    let hasContent = false;
                    
                    // Add folders if any
                    if (folders && folders.folders && folders.folders.length > 0) {
                        hasContent = true;
                        folders.folders.forEach(folder => {
                            container.append(`
                                <div class="media-item folder-item" data-id="${folder.id}" data-type="folder">
                                    <div class="media-preview">
                                        <div class="folder-icon"><i class="fas fa-folder fa-3x text-warning"></i></div>
                                    </div>
                                    <div class="media-info">
                                        <div class="media-title">${folder.name}</div>
                                        <div class="media-meta">
                                            Folder
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                    }
                    
                    // Add media items
                    if (media && media.length > 0) {
                        hasContent = true;
                        renderMediaItems(media, container);
                    }
                    
                    // If no content, show empty message
                    if (!hasContent) {
                        $('.empty-message').show();
                    } else {
                        $('.empty-message').hide();
                    }
                }).fail(function(xhr) {
                    console.error('Failed to load client media:', xhr.responseText);
                    container.html('<div class="alert alert-danger">Failed to load media. Please try refreshing the page.</div>');
                });
            }).fail(function(xhr) {
                console.error('Failed to load client folders:', xhr.responseText);
                container.html('<div class="alert alert-danger">Failed to load folders. Please try refreshing the page.</div>');
            });
        }
        
        function loadPlayerMedia(clientId, playerId) {
            // Clear current content
            const container = $('#mediaItems');
            container.empty();
            
            // Show loading indicator
            container.html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Loading player media...</p></div>');
            
            // First load player folders
            @if(isset($isClientView) && $isClientView)
            // For client view, use the client player folders endpoint
            $.get('{{ route("client.folders.player-folders", ["player" => "__PLAYER_ID__"]) }}'.replace('__PLAYER_ID__', playerId), function(folders) {
            @else
            // For admin view, use the regular endpoint
            $.get(`{{ url('api/clients') }}/${clientId}/players/${playerId}/folders`, function(folders) {
            @endif
                // Then get player media
                @if(isset($isClientView) && $isClientView)
                // For client view, use the client player media endpoint
                $.get('{{ route("client.media.player-media", ["player" => "__PLAYER_ID__"]) }}'.replace('__PLAYER_ID__', playerId), function(media) {
                @else
                // For admin view, use the regular endpoint
                $.get(`{{ url('api/media/clients') }}/${clientId}/players/${playerId}/media`, function(media) {
                @endif
                    container.empty();
                    
                    let hasContent = false;
                    
                    // Add folders if any
                    if (folders && folders.folders && folders.folders.length > 0) {
                        hasContent = true;
                        folders.folders.forEach(folder => {
                            container.append(`
                                <div class="media-item folder-item" data-id="${folder.id}" data-type="folder">
                                    <div class="media-preview">
                                        <div class="folder-icon"><i class="fas fa-folder fa-3x text-warning"></i></div>
                                    </div>
                                    <div class="media-info">
                                        <div class="media-title">${folder.name}</div>
                                        <div class="media-meta">
                                            Folder
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                    }
                    
                    // Add media items
                    if (media && media.length > 0) {
                        hasContent = true;
                        renderMediaItems(media, container);
                    }
                    
                    // If no content, show empty message
                    if (!hasContent) {
                        $('.empty-message').show();
                    } else {
                        $('.empty-message').hide();
                    }
                }).fail(function(xhr) {
                    console.error('Failed to load player media:', xhr.responseText);
                    container.html('<div class="alert alert-danger">Failed to load media. Please try refreshing the page.</div>');
                });
            }).fail(function(xhr) {
                console.error('Failed to load player folders:', xhr.responseText);
                container.html('<div class="alert alert-danger">Failed to load folders. Please try refreshing the page.</div>');
            });
        }
        
        function renderMediaItems(mediaItems, container) {
            if (!container) container = $('#mediaItems');
                
            mediaItems.forEach(item => {
                const fileType = item.file_type || '';
                const isImage = fileType.startsWith('image/');
                const isVideo = fileType.startsWith('video/');
                
                let preview = '';
                if (isImage) {
                    // Fix image path by accessing directly from public/storage folder
                    const imageFileName = item.file_path ? item.file_path.split('/').pop() : '';
                    preview = `<div class="media-preview">
                        <img src="/storage/media/${imageFileName}" alt="${item.title}">
                    </div>`;
                } else if (isVideo) {
                    preview = `<div class="media-preview">
                        <div class="video-icon"><i class="fas fa-film"></i></div>
                    </div>`;
                } else {
                    preview = `<div class="media-preview">
                        <div class="video-icon"><i class="fas fa-file"></i></div>
                    </div>`;
                }
                
                container.append(`
                    <div class="media-item" data-id="${item.id}">
                        ${preview}
                        <div class="media-info">
                            <div class="media-title">${item.title}</div>
                            <div class="media-meta">
                                ${formatFileSize(item.file_size || 0)} • 
                                ${item.is_4k ? '4K' : 'HD'}
                            </div>
                            <div class="media-actions mt-2">
                                <button class="btn btn-sm btn-danger delete-media" data-id="${item.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `);
            });
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Handle upload form submission
        $('#uploadForm').on('submit', function(e) {
            e.preventDefault();
            
            // Show loading indicator
            const loadingHtml = `
                <div class="loading-indicator" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.8); z-index: 1000; display: flex; align-items: center; justify-content: center;">
                    <div>
                        <div class="spinner-border text-primary" role="status"></div>
                        <div class="mt-2">Uploading...</div>
                    </div>
                </div>
            `;
            $('.media-content-area').append(loadingHtml);
            
            const formData = new FormData(this);
            
            // Make sure folder_id is set correctly
            if (currentFolderId) {
                formData.set('folder_id', currentFolderId);
            } else {
                // If no folder selected, remove folder_id to ensure it goes to root
                formData.delete('folder_id');
            }
            
            // Ensure is_4k is sent as a proper value
            const is4kChecked = $('#is_4k').is(':checked');
            formData.set('is_4k', is4kChecked ? '1' : '0');
            
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Remove loading indicator
                    $('.loading-indicator').remove();
                    
                    $('#uploadModal').modal('hide');
                    
                    // Refresh media list based on current context
                    if (currentFolderId) {
                        loadFolderContents(currentFolderId);
                    } else if (currentFolder === 'root') {
                        loadRootMedia();
                    } else if (currentFolder === 'client') {
                        loadClientMedia(currentClientId);
                    } else if (currentFolder === 'player') {
                        loadPlayerMedia(currentClientId, currentPlayerId);
                    }
                    
                    // Reset form
                    $('#uploadForm')[0].reset();
                },
                error: function(xhr) {
                    // Remove loading indicator
                    $('.loading-indicator').remove();
                    
                    console.error('Upload failed', xhr);
                    alert('Upload failed. Please try again. Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            });
        });
        
        // Handle delete media button click
        $(document).on('click', '.delete-media', function(e) {
            e.stopPropagation(); // Prevent event bubbling
            
            const mediaId = $(this).data('id');
            if (confirm('Are you sure you want to delete this media? This action cannot be undone.')) {
                // Delete media with AJAX
                $.ajax({
                    url: @if(isset($isClientView) && $isClientView) 
                        '{{ route("client.media.destroy", ["media" => "__MEDIA_ID__"]) }}'.replace('__MEDIA_ID__', mediaId) 
                        @else 
                        '{{ route("media.destroy", ["media" => "__MEDIA_ID__"]) }}'.replace('__MEDIA_ID__', mediaId) 
                        @endif,
                    type: 'POST',
                    data: {
                        '_method': 'DELETE',
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Refresh the current view
                        if (currentFolderId) {
                            loadFolderContents(currentFolderId);
                        } else if (currentFolder === 'root') {
                            loadRootMedia();
                        } else if (currentFolder === 'client') {
                            loadClientMedia(currentClientId);
                        } else if (currentFolder === 'player') {
                            loadPlayerMedia(currentClientId, currentPlayerId);
                        }
                        
                        // Show success message
                        alert('Media deleted successfully');
                    },
                    error: function(xhr) {
                        console.error('Media deletion failed', xhr);
                        alert('Failed to delete media. Please try again. Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            }
        });
        
        // Handle delete folder button click
        $(document).on('click', '.delete-folder', function(e) {
            e.stopPropagation(); // Prevent event bubbling
            
            const folderId = $(this).data('id');
            if (confirm('Are you sure you want to delete this folder and all its contents? This action cannot be undone.')) {
                // Delete folder with AJAX
                $.ajax({
                    url: @if(isset($isClientView) && $isClientView) 
                        '{{ route("client.folders.destroy", ["id" => "__FOLDER_ID__"]) }}'.replace('__FOLDER_ID__', folderId) 
                        @else 
                        '{{ route("folders.destroy", ["id" => "__FOLDER_ID__"]) }}'.replace('__FOLDER_ID__', folderId) 
                        @endif,
                    type: 'POST',
                    data: {
                        '_method': 'DELETE',
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Refresh the current view
                        if (currentFolderId) {
                            loadFolderContents(currentFolderId);
                        } else if (currentFolder === 'root') {
                            loadRootMedia();
                        } else if (currentFolder === 'client') {
                            loadClientMedia(currentClientId);
                        } else if (currentFolder === 'player') {
                            loadPlayerMedia(currentClientId, currentPlayerId);
                        }
                        
                        // Show success message
                        alert('Folder deleted successfully');
                    },
                    error: function(xhr) {
                        console.error('Folder deletion failed', xhr);
                        alert('Failed to delete folder. Please try again. Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            }
        });
        
        // Add client folders to sidebar
        function renderClientFolders(clientId) {
            const folderParams = { client_id: clientId };
            
            @if(isset($isClientView) && $isClientView)
            $.get('{{ route("client.folders.index") }}', folderParams, function(response) {
            @else
            $.get('{{ route("folders.index") }}', folderParams, function(response) {
            @endif
                const folders = response.folders || [];
                
                // Create folder list container if it doesn't exist
                let folderList = $(`.client-folders-${clientId}`);
                if (folderList.length === 0) {
                    $(`.player-list-${clientId}`).after(`<ul class="list-unstyled ms-4 client-folders-${clientId}"></ul>`);
                    folderList = $(`.client-folders-${clientId}`);
                }
                
                // Clear any existing folders
                folderList.empty();
                
                // Add folders
                folders.forEach(folder => {
                    folderList.append(`
                        <li>
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="#" class="folder-item d-flex align-items-center flex-grow-1" data-type="client-folder" data-client-id="${clientId}" data-id="${folder.id}">
                                    <i class="fas fa-folder me-2 text-warning"></i>
                                    <span>${folder.name}</span>
                                </a>
                                <button class="btn btn-sm btn-danger delete-folder" data-id="${folder.id}" title="Delete Folder">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </li>
                    `);
                });
            });
        }
        
        // Handle client folder click
        $(document).on('click', '.folder-item[data-type="client-folder"]', function(e) {
            e.preventDefault();
            
            $('.folder-item').removeClass('active');
            $(this).addClass('active');
            
            const folderId = $(this).data('id');
            currentFolderId = folderId;
            
            // Get folder name
            const folderName = $(this).find('span').text();
            
            // Get client name
            const clientName = $(this).closest('li').parent().prev().find('span').text();
            
            // Update path
            $('#current-folder-path').text(`Media / ${clientName} / ${folderName}`);
            $('#upload-destination-text').text(`${clientName} / ${folderName}`);
            
            // Set upload form values
            $('#upload-client-id').val($(this).data('client-id'));
            $('#upload-player-id').val('');
            $('#upload-folder-id').val(folderId);
            
            // Load folder contents
            loadFolderContents(folderId);
        });
    });
</script>
@endsection 