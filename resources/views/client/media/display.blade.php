<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <link rel="manifest" href="/manifest.json">
    <title>{{ $deviceName }} - Media Player</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #000;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        #player-container {
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #000;
        }

        #media-display {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
        }

        #media-display.active {
            display: block;
        }

        /* Video: no controls/poster – shown only when ready to avoid placeholder icon */
        #media-display-video {
            background: #000;
        }
        #media-display-video[style*="visibility: hidden"] {
            pointer-events: none;
        }

        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 24px;
            text-align: center;
        }

        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            border-top: 4px solid #fff;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #ff4444;
            font-size: 18px;
            text-align: center;
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 10px;
        }

        .device-info {
            position: absolute;
            left: 10px;
            top: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            z-index: 10;
        }

        .settings-button {
            position: absolute;
            right: 10px;
            top: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            z-index: 10;
            border: none;
            font-size: 24px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .settings-button:hover {
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
        }

        .pendrive-button {
            position: absolute;
            right: 60px;
            top: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            z-index: 10;
            border: none;
            font-size: 24px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pendrive-button:hover {
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
        }

        .media-info {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            z-index: 10;
        }

        .offline-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 20px;
            text-align: center;
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 10px;
        }

        .cache-status {
            position: absolute;
            bottom: 50px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 11px;
            z-index: 10;
        }

        .cache-status.caching {
            background: rgba(76, 175, 80, 0.8);
            color: #fff;
        }

        .storage-info {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.7);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 11px;
            z-index: 10;
        }

        /* Settings Modal */
        .settings-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .settings-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .settings-content {
            background-color: #222;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            color: #fff;
        }

        .settings-content h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .settings-content input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #444;
            border-radius: 6px;
            background: #333;
            color: #fff;
            font-size: 16px;
        }

        .settings-content button {
            padding: 12px 24px;
            margin: 10px 5px 0 0;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .settings-content .btn-primary {
            background-color: #4CAF50;
            color: white;
        }

        .settings-content .btn-secondary {
            background-color: #666;
            color: white;
        }

        .settings-content .btn-primary:hover {
            background-color: #45a049;
        }

        .settings-content .btn-secondary:hover {
            background-color: #555;
        }

        /* Pendrive Modal */
        .pendrive-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .pendrive-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pendrive-content {
            background-color: #222;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            color: #fff;
        }

        .pendrive-content h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .pendrive-options {
            margin-bottom: 20px;
            text-align: left;
        }

        .pendrive-option {
            background: #333;
            border: 1px solid #555;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pendrive-option:hover {
            background: #444;
            border-color: #007bff;
        }

        .pendrive-option.selected {
            background: #007bff;
            border-color: #007bff;
        }

        .pendrive-option h3 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #fff;
        }

        .pendrive-option p {
            margin: 0;
            font-size: 14px;
            color: #aaa;
        }

        .pendrive-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div id="player-container">
        <!-- Device Info -->
        <div class="device-info" id="deviceInfo">
            MAC: {{ $mac }}
            @if(isset($layout) && $layout)
                | Layout: {{ $layout->name }} ({{ $layout->width }}x{{ $layout->height }})
            @endif
        </div>

        <!-- Settings Button -->
        <button class="settings-button" id="settingsBtn" title="Settings">
            ⚙️
        </button>

        <!-- Pendrive Button -->
        <button class="pendrive-button" id="pendriveBtn" title="Select Pendrive" style="display: none;">
            📁
        </button>

        <!-- Loading Indicator -->
        <div class="loading" id="loading">
            <div class="spinner"></div>
            <div>Loading media...</div>
        </div>

        <!-- Media Display -->
        <img id="media-display" alt="Media" style="display: none; width: 100%; height: 100%; object-fit: contain;">
        <video id="media-display-video" style="display: none; width: 100%; height: 100%; object-fit: contain;" preload="auto" autoplay playsinline muted></video>

        <!-- Error Message -->
        <div class="error" id="error" style="display: none;"></div>

        <!-- Offline Message -->
        <div class="offline-message" id="offline" style="display: none;">
            <h2>📡 No Internet Connection</h2>
            <p>Please check your internet connection and try again.</p>
        </div>

        <!-- Media Info -->
        <div class="media-info" id="mediaInfo" style="display: none;">
            <div id="mediaInfoText"></div>
        </div>

        <!-- Cache Status -->
        <div class="cache-status" id="cacheStatus" style="display: none;">
            <div id="cacheStatusText">📥 Caching...</div>
        </div>

        <!-- Storage Info -->
        <div class="storage-info" id="storageInfo" style="display: none;">
            <div id="storageInfoText">💾 Storage: 0 GB / 0 GB</div>
        </div>
    </div>

    <!-- Settings Modal -->
    <div class="settings-modal" id="settingsModal">
        <div class="settings-content">
            <h2>Settings</h2>
            <p style="margin-bottom: 15px; color: #aaa;">Change MAC Address</p>
            <input type="text" id="macInput" placeholder="Enter MAC address (e.g., AA:BB:CC:DD:EE:FF)" value="{{ $mac }}">
            <div>
                <button class="btn-primary" onclick="saveMacAddress()">Save</button>
                <button class="btn-secondary" onclick="closeSettings()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Pendrive Selection Modal -->
    <div class="pendrive-modal" id="pendriveModal">
        <div class="pendrive-content">
            <h2>📁 Select Pendrive</h2>
            <p style="margin-bottom: 20px; color: #aaa;">Choose a pendrive to display media from:</p>
            
            <div class="pendrive-options" id="pendriveOptions">
                <!-- Pendrive options will be populated here -->
            </div>
            
            <div class="pendrive-actions">
                <button class="btn-primary" onclick="selectPendrive()">Select Pendrive</button>
                <button class="btn-secondary" onclick="closePendriveModal()">Cancel</button>
                <button class="btn-secondary" onclick="refreshPendrives()">🔄 Refresh</button>
            </div>
        </div>
    </div>

    <script>
        // LocalStorage key for MAC address
        const MAC_STORAGE_KEY = 'media_player_mac_address';
        const OFFLINE_MEDIA_KEY = 'offline_media_list';
        const PENDRIVE_STORAGE_KEY = 'selected_pendrive';
        // Cache API name for offline media storage (persists when internet unavailable)
        const MEDIA_CACHE_NAME = 'cms-media-offline-v1';

        // Pendrive data from server
        const AVAILABLE_PENDRIVES = @json($availablePendrives ?? []);
        let selectedPendrive = null;
        
        // Check if MAC is in URL, otherwise check localStorage
        let MAC_ADDRESS = '{{ $mac ?? '' }}';
        if (!MAC_ADDRESS || MAC_ADDRESS.trim() === '') {
            MAC_ADDRESS = localStorage.getItem(MAC_STORAGE_KEY) || '';
        }
        
        const API_BASE = '{{ url('/') }}';
        const IMAGE_DURATION = 10000; // 10 seconds for images
        
        let mediaList = [];
        let currentIndex = 0;
        let isPlaying = false;
        let imageTimer = null;
        let isOnline = navigator.onLine;
        let serviceWorkerRegistration = null;
        let cachingInProgress = false;
        // Blob URLs created from cache for offline playback (revoke when switching media)
        let lastImageBlobUrl = null;
        let lastVideoBlobUrl = null;

        const elements = {
            loading: document.getElementById('loading'),
            error: document.getElementById('error'),
            offline: document.getElementById('offline'),
            image: document.getElementById('media-display'),
            video: document.getElementById('media-display-video'),
            mediaInfo: document.getElementById('mediaInfo'),
            mediaInfoText: document.getElementById('mediaInfoText'),
            settingsBtn: document.getElementById('settingsBtn'),
            settingsModal: document.getElementById('settingsModal'),
            cacheStatus: document.getElementById('cacheStatus'),
            cacheStatusText: document.getElementById('cacheStatusText'),
            storageInfo: document.getElementById('storageInfo'),
            storageInfoText: document.getElementById('storageInfoText')
        };

        // Register Service Worker for offline support and request persistent storage
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
                .then(registration => {
                    console.log('Service Worker registered successfully:', registration.scope);
                    serviceWorkerRegistration = registration;
                    
                    // Request persistent storage for large media files
                    requestPersistentStorage();
                })
                .catch(error => {
                    console.error('Service Worker registration failed:', error);
                });
        }

        // Request persistent storage to prevent browser from evicting cached data
        async function requestPersistentStorage() {
            if (navigator.storage && navigator.storage.persist) {
                const isPersisted = await navigator.storage.persist();
                console.log(`Persistent storage granted: ${isPersisted}`);
                
                // Get storage estimate
                updateStorageInfo();
            }
        }

        // Update storage information
        async function updateStorageInfo() {
            if (navigator.storage && navigator.storage.estimate) {
                const estimate = await navigator.storage.estimate();
                const usageGB = (estimate.usage / (1024 * 1024 * 1024)).toFixed(2);
                const quotaGB = (estimate.quota / (1024 * 1024 * 1024)).toFixed(2);
                const percentUsed = ((estimate.usage / estimate.quota) * 100).toFixed(1);
                
                elements.storageInfoText.innerHTML = `💾 Storage: ${usageGB} GB / ${quotaGB} GB (${percentUsed}%)`;
                
                console.log(`Storage Usage: ${usageGB} GB / ${quotaGB} GB (${percentUsed}%)`);
                console.log(`Can store approximately ${quotaGB} GB of media`);
                
                // Show warning if storage is getting full
                if (percentUsed > 80) {
                    elements.storageInfoText.style.color = '#ff6b6b';
                } else if (percentUsed > 50) {
                    elements.storageInfoText.style.color = '#ffd43b';
                } else {
                    elements.storageInfoText.style.color = 'rgba(255, 255, 255, 0.7)';
                }
            }
        }

        /**
         * Resolve media URL for playback. When offline, returns blob URL from Cache API if cached.
         * When online, returns original preview_url. Enables offline playback of stored media.
         */
        async function resolveMediaUrl(media) {
            const url = media.preview_url;
            if (!url) return url;
            if (!navigator.onLine && 'caches' in window) {
                try {
                    const cache = await caches.open(MEDIA_CACHE_NAME);
                    const cached = await cache.match(url);
                    if (cached) {
                        const blob = await cached.blob();
                        return URL.createObjectURL(blob);
                    }
                } catch (e) {
                    console.warn('Offline cache read failed:', e);
                }
            }
            return url;
        }

        /** Revoke a blob URL to free memory (call when switching to next media) */
        function revokeBlobUrl(blobUrl) {
            if (blobUrl && blobUrl.startsWith('blob:')) {
                try { URL.revokeObjectURL(blobUrl); } catch (e) {}
            }
        }

        // Settings functionality
        document.getElementById('settingsBtn').addEventListener('click', function() {
            document.getElementById('settingsModal').classList.add('active');
            document.getElementById('macInput').value = MAC_ADDRESS || '';
        });

        // Pendrive functionality
        document.getElementById('pendriveBtn').addEventListener('click', function() {
            showPendriveModal();
        });

        function closeSettings() {
            // Only allow closing if MAC is set
            if (MAC_ADDRESS && MAC_ADDRESS.trim() !== '') {
                document.getElementById('settingsModal').classList.remove('active');
            }
        }

        const LAYOUT_LABEL = @json(isset($layout) && $layout ? ' | Layout: ' . $layout->name . ' (' . $layout->width . 'x' . $layout->height . ')' : '');

        function saveMacAddress() {
            const newMac = document.getElementById('macInput').value.trim();
            if (newMac) {
                MAC_ADDRESS = newMac;
                // Save to localStorage
                localStorage.setItem(MAC_STORAGE_KEY, newMac);
                // Update device info display
                document.getElementById('deviceInfo').textContent = 'MAC: ' + MAC_ADDRESS + LAYOUT_LABEL;
                // Close modal
                document.getElementById('settingsModal').classList.remove('active');
                // Redirect to URL with MAC address
                window.location.href = `{{ url('/display') }}/${encodeURIComponent(newMac)}`;
            } else {
                alert('Please enter a valid MAC address');
            }
        }

        // Close modal on outside click (only if MAC is already set)
        document.getElementById('settingsModal').addEventListener('click', function(e) {
            if (e.target === this && MAC_ADDRESS && MAC_ADDRESS.trim() !== '') {
                closeSettings();
            }
        });

        // Pendrive functions
        function showPendriveModal() {
            populatePendriveOptions();
            document.getElementById('pendriveModal').classList.add('active');
        }

        function closePendriveModal() {
            document.getElementById('pendriveModal').classList.remove('active');
        }

        function populatePendriveOptions() {
            const optionsContainer = document.getElementById('pendriveOptions');
            optionsContainer.innerHTML = '';

            if (AVAILABLE_PENDRIVES.length === 0) {
                optionsContainer.innerHTML = '<p style="color: #aaa; text-align: center;">No pendrives available. Please connect a pendrive and refresh.</p>';
                return;
            }

            AVAILABLE_PENDRIVES.forEach(pendrive => {
                const option = document.createElement('div');
                option.className = 'pendrive-option';
                option.dataset.pendriveId = pendrive.id;
                
                option.innerHTML = `
                    <h3>${pendrive.name}</h3>
                    <p>Path: ${pendrive.path}</p>
                    ${pendrive.last_scan ? `<p>Last scanned: ${pendrive.last_scan}</p>` : ''}
                `;
                
                option.addEventListener('click', function() {
                    // Remove selection from other options
                    document.querySelectorAll('.pendrive-option').forEach(opt => opt.classList.remove('selected'));
                    // Add selection to clicked option
                    option.classList.add('selected');
                    selectedPendrive = pendrive;
                });
                
                optionsContainer.appendChild(option);
            });

            // Check if there's a previously selected pendrive
            const savedPendrive = localStorage.getItem(PENDRIVE_STORAGE_KEY);
            if (savedPendrive) {
                try {
                    const parsedPendrive = JSON.parse(savedPendrive);
                    const matchingOption = document.querySelector(`[data-pendrive-id="${parsedPendrive.id}"]`);
                    if (matchingOption) {
                        matchingOption.click();
                    }
                } catch (e) {
                    console.error('Error parsing saved pendrive:', e);
                }
            }
        }

        function selectPendrive() {
            if (!selectedPendrive) {
                alert('Please select a pendrive first.');
                return;
            }

            // Save selected pendrive
            localStorage.setItem(PENDRIVE_STORAGE_KEY, JSON.stringify(selectedPendrive));
            
            // Close modal
            closePendriveModal();
            
            // Show pendrive button
            document.getElementById('pendriveBtn').style.display = 'flex';
            
            // Fetch pendrive media
            fetchPendriveMedia();
        }

        function refreshPendrives() {
            // Reload the page to get fresh pendrive data
            window.location.reload();
        }

        async function fetchPendriveMedia() {
            if (!selectedPendrive || !MAC_ADDRESS) {
                return;
            }

            try {
                elements.loading.style.display = 'flex';
                elements.error.style.display = 'none';
                elements.offline.style.display = 'none';

                const response = await fetch(`${API_BASE}/api/pendrive/mac/${encodeURIComponent(MAC_ADDRESS)}/media`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.success && data.data && data.data.length > 0) {
                    mediaList = data.data;
                    
                    // Update preview URLs to use pendrive API
                    mediaList.forEach(media => {
                        if (media.file_path) {
                            media.preview_url = `${API_BASE}/api/pendrive/{{ $client->id ?? '1' }}/${encodeURIComponent(media.file_path)}`;
                        }
                    });
                    
                    elements.loading.style.display = 'none';
                    currentMediaIndex = 0;
                    displayCurrentMedia();
                } else {
                    elements.loading.style.display = 'none';
                    showError('No media found on selected pendrive');
                }
            } catch (error) {
                console.error('Error fetching pendrive media:', error);
                elements.loading.style.display = 'none';
                showError('Error loading pendrive media: ' + error.message);
            }
        }

        // Initialize on page load
        window.addEventListener('DOMContentLoaded', function() {
            // Update device info if MAC is available from localStorage
            if (MAC_ADDRESS && MAC_ADDRESS.trim() !== '') {
                document.getElementById('deviceInfo').textContent = 'MAC: ' + MAC_ADDRESS + LAYOUT_LABEL;
                document.getElementById('macInput').value = MAC_ADDRESS;
                
                // Only redirect to URL with MAC when online (after restart without internet, stay on cached page and use localStorage)
                if ('{{ $mac ?? '' }}' === '' && navigator.onLine) {
                    window.location.href = `{{ url('/display') }}/${encodeURIComponent(MAC_ADDRESS)}`;
                    return;
                }
            } else {
                // No MAC address found, show the popup
                setTimeout(function() {
                    document.getElementById('settingsModal').classList.add('active');
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('macInput').focus();
                }, 100);
            }

            // Check if pendrives are available
            if (AVAILABLE_PENDRIVES.length > 0) {
                // Show pendrive button
                document.getElementById('pendriveBtn').style.display = 'flex';
                
                // Check if there's a previously selected pendrive
                const savedPendrive = localStorage.getItem(PENDRIVE_STORAGE_KEY);
                if (savedPendrive) {
                    try {
                        selectedPendrive = JSON.parse(savedPendrive);
                        fetchPendriveMedia();
                    } catch (e) {
                        console.error('Error parsing saved pendrive:', e);
                    }
                }
            }
        });

        // Online/Offline detection
        window.addEventListener('online', () => {
            isOnline = true;
            elements.offline.style.display = 'none';
            console.log('📡 Back online - fetching fresh media...');
            fetchMedia();
        });

        window.addEventListener('offline', () => {
            isOnline = false;
            console.log('📡 Offline - using cached media...');
            
            // Load cached media list from localStorage
            const cachedMediaList = localStorage.getItem(OFFLINE_MEDIA_KEY);
            if (cachedMediaList) {
                try {
                    mediaList = JSON.parse(cachedMediaList);
                    if (mediaList.length > 0) {
                        elements.offline.innerHTML = '<h2>📡 Offline Mode</h2><p>Playing cached media...</p>';
                        elements.offline.style.display = 'block';
                        setTimeout(() => {
                            elements.offline.style.display = 'none';
                        }, 3000);
                        elements.loading.style.display = 'none';
                        if (currentIndex >= mediaList.length) currentIndex = 0;
                        playMedia();
                    } else {
                        elements.offline.innerHTML = '<h2>📡 No Internet Connection</h2><p>No cached media available</p>';
                        elements.offline.style.display = 'block';
                        elements.loading.style.display = 'none';
                    }
                } catch (e) {
                    elements.offline.innerHTML = '<h2>📡 No Internet Connection</h2><p>No cached media available</p>';
                    elements.offline.style.display = 'block';
                    elements.loading.style.display = 'none';
                }
            } else {
                elements.offline.innerHTML = '<h2>📡 No Internet Connection</h2><p>No cached media available</p>';
                elements.offline.style.display = 'block';
                elements.loading.style.display = 'none';
            }
        });

        // Fetch media from API
        async function fetchMedia() {
            if (!MAC_ADDRESS || MAC_ADDRESS.trim() === '') {
                elements.loading.style.display = 'none';
                return;
            }

            if (!isOnline) {
                elements.loading.style.display = 'none';
                // Try to load from cache
                const cachedMediaList = localStorage.getItem(OFFLINE_MEDIA_KEY);
                if (cachedMediaList) {
                    try {
                        mediaList = JSON.parse(cachedMediaList);
                        if (mediaList.length > 0) {
                            currentIndex = 0;
                            playMedia();
                            return;
                        }
                    } catch (e) {
                        console.error('Error loading cached media:', e);
                    }
                }
                elements.offline.style.display = 'block';
                return;
            }

            try {
                elements.loading.style.display = 'block';
                elements.error.style.display = 'none';
                elements.offline.style.display = 'none';

                const response = await fetch(`${API_BASE}/api/devices/${encodeURIComponent(MAC_ADDRESS)}/media`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.data && data.data.length > 0) {
                    mediaList = data.data;
                    
                    // Save media list to localStorage for offline access
                    localStorage.setItem(OFFLINE_MEDIA_KEY, JSON.stringify(mediaList));
                    
                    // Start caching media files in background
                    cacheMediaFiles(mediaList);
                    
                    currentIndex = 0;
                    playMedia();
                } else {
                    showError('No media found for this device');
                }
            } catch (error) {
                console.error('Error fetching media:', error);
                
                // Try to load from cache
                const cachedMediaList = localStorage.getItem(OFFLINE_MEDIA_KEY);
                if (cachedMediaList) {
                    try {
                        mediaList = JSON.parse(cachedMediaList);
                        if (mediaList.length > 0) {
                            showError('Using cached media (offline mode)');
                            setTimeout(() => {
                                elements.error.style.display = 'none';
                                currentIndex = 0;
                                playMedia();
                            }, 2000);
                            return;
                        }
                    } catch (e) {
                        console.error('Error loading cached media:', e);
                    }
                }
                
                showError('Failed to load media. Retrying in 10 seconds...');
                setTimeout(fetchMedia, 10000);
            }
        }

        // Cache media files for offline access
        async function cacheMediaFiles(mediaList) {
            if (cachingInProgress) return;
            
            cachingInProgress = true;
            let cachedCount = 0;
            let totalSize = 0;
            
            elements.cacheStatus.style.display = 'block';
            elements.storageInfo.style.display = 'block';
            elements.cacheStatus.classList.add('caching');
            elements.cacheStatusText.textContent = `📥 Caching: 0/${mediaList.length}`;
            
            console.log(`🚀 Starting to cache ${mediaList.length} media files for offline access...`);
            
            let mediaCache = null;
            if ('caches' in window) {
                try {
                    mediaCache = await caches.open(MEDIA_CACHE_NAME);
                } catch (e) {
                    console.warn('Could not open media cache:', e);
                }
            }

            for (let i = 0; i < mediaList.length; i++) {
                const media = mediaList[i];
                
                try {
                    const response = await fetch(media.preview_url, { method: 'GET' });
                    
                    if (response.ok) {
                        // Store in Cache API for offline playback (persists when internet unavailable)
                        if (mediaCache) {
                            try {
                                await mediaCache.put(media.preview_url, response.clone());
                            } catch (putErr) {
                                console.warn(`Cache put failed for ${media.title}:`, putErr);
                            }
                        }
                        cachedCount++;
                        totalSize += media.file_size || 0;
                        
                        const sizeInMB = (totalSize / (1024 * 1024)).toFixed(2);
                        elements.cacheStatusText.textContent = `📥 Caching: ${cachedCount}/${mediaList.length} (${sizeInMB} MB)`;
                        console.log(`✅ Cached: ${media.title} (${cachedCount}/${mediaList.length}) - ${sizeInMB} MB total`);
                        
                        if (cachedCount % 5 === 0) {
                            await updateStorageInfo();
                        }
                    } else {
                        console.warn(`⚠️ Failed to cache ${media.title}: HTTP ${response.status}`);
                    }
                } catch (error) {
                    console.error(`❌ Failed to cache ${media.title}:`, error);
                }
                
                await new Promise(resolve => setTimeout(resolve, 200));
            }
            
            // Final storage update
            await updateStorageInfo();
            
            const totalSizeGB = (totalSize / (1024 * 1024 * 1024)).toFixed(2);
            elements.cacheStatusText.textContent = `✅ Cached: ${cachedCount}/${mediaList.length} (${totalSizeGB} GB)`;
            elements.cacheStatus.classList.remove('caching');
            
            setTimeout(() => {
                elements.cacheStatus.style.display = 'none';
            }, 5000);
            
            cachingInProgress = false;
            console.log(`🎉 Finished caching ${cachedCount}/${mediaList.length} media files (${totalSizeGB} GB)`);
        }

        // Display media
        function playMedia() {
            if (mediaList.length === 0) return;

            const media = mediaList[currentIndex];
            elements.loading.style.display = 'none';

            // Update media info
            elements.mediaInfoText.innerHTML = `
                ${currentIndex + 1}/${mediaList.length} - ${media.title}<br>
                ${formatFileSize(media.file_size)}
            `;
            elements.mediaInfo.style.display = 'block';

            if (media.file_type.startsWith('image/')) {
                displayImage(media);
            } else if (media.file_type.startsWith('video/')) {
                displayVideo(media);
            } else {
                nextMedia();
            }
        }

        // Display image
        function displayImage(media) {
            console.log(`🖼️ Displaying image: ${media.title}`);
            
            revokeBlobUrl(lastImageBlobUrl);
            revokeBlobUrl(lastVideoBlobUrl);
            lastImageBlobUrl = null;
            lastVideoBlobUrl = null;

            elements.video.style.display = 'none';
            elements.video.pause();
            elements.video.removeAttribute('src');
            elements.video.load();

            if (imageTimer) {
                clearTimeout(imageTimer);
                imageTimer = null;
            }

            resolveMediaUrl(media).then(function(url) {
                elements.image.src = url;
                if (url && url.startsWith('blob:')) lastImageBlobUrl = url;
                elements.image.style.display = 'block';
                elements.image.classList.add('active');
                console.log(`⏱️ Image will display for ${IMAGE_DURATION / 1000} seconds`);

                elements.image.onerror = function() {
                    console.error(`❌ Failed to load image: ${media.title}`);
                    nextMedia();
                };
                elements.image.onload = function() {
                    console.log(`✅ Image loaded successfully: ${media.title}`);
                };
                imageTimer = setTimeout(() => {
                    console.log(`⏭️ Moving to next after image timer (${IMAGE_DURATION / 1000}s)`);
                    nextMedia();
                }, IMAGE_DURATION);
            }).catch(function() {
                elements.image.src = media.preview_url;
                elements.image.style.display = 'block';
                elements.image.classList.add('active');
                elements.image.onerror = function() { nextMedia(); };
                elements.image.onload = function() {};
                imageTimer = setTimeout(nextMedia, IMAGE_DURATION);
            });
        }

        // Display video
        function displayVideo(media) {
            console.log(`🎬 Starting video: ${media.title}`);
            
            revokeBlobUrl(lastImageBlobUrl);
            revokeBlobUrl(lastVideoBlobUrl);
            lastImageBlobUrl = null;
            lastVideoBlobUrl = null;

            elements.image.style.display = 'none';
            elements.image.classList.remove('active');

            if (imageTimer) {
                clearTimeout(imageTimer);
                imageTimer = null;
            }

            // Keep video hidden until it has loaded (avoids browser's default video icon placeholder)
            elements.video.style.display = 'none';
            elements.video.style.visibility = 'hidden';

            // Muted is required for autoplay to work in most browsers (no user gesture)
            elements.video.muted = true;

            // Reset video element completely
            elements.video.pause();
            elements.video.removeAttribute('src');
            elements.video.load();
            
            let hasStartedPlaying = false;

            // Set up event handlers BEFORE setting source
            elements.video.onloadedmetadata = function() {
                const duration = elements.video.duration;
                console.log(`📹 Video loaded: ${media.title} - Duration: ${duration.toFixed(2)}s`);
            };

            const showAndPlayVideo = () => {
                if (hasStartedPlaying) return;
                hasStartedPlaying = true;
                // Show video only when ready – no placeholder/symbol
                elements.video.style.display = 'block';
                elements.video.style.visibility = 'visible';
                elements.video.muted = true;
                elements.video.play()
                    .then(() => {
                        console.log(`▶️ Video playing: ${media.title}`);
                    })
                    .catch(error => {
                        console.warn(`⚠️ Autoplay failed:`, error);
                        setTimeout(() => {
                            elements.video.muted = true;
                            elements.video.play().catch(err => {
                                console.error(`❌ Failed to play video:`, err);
                                nextMedia();
                            });
                        }, 500);
                    });
            };

            elements.video.oncanplay = function() {
                console.log(`✅ Video ready to play: ${media.title}`);
                showAndPlayVideo();
            };

            // Fallback: show when we have first frame
            elements.video.onplaying = function() {
                elements.video.style.display = 'block';
                elements.video.style.visibility = 'visible';
            };

            // When video ends, go to next media (next video or image)
            elements.video.onended = function() {
                console.log(`✔️ Video finished: ${media.title}`);
                nextMedia();
            };

            elements.video.onerror = function(e) {
                console.error(`❌ Video error: ${media.title}`, e);
                nextMedia();
            };

            revokeBlobUrl(lastVideoBlobUrl);
            lastVideoBlobUrl = null;

            resolveMediaUrl(media).then(function(url) {
                elements.video.src = url;
                if (url && url.startsWith('blob:')) lastVideoBlobUrl = url;
                elements.video.load();
            }).catch(function() {
                elements.video.src = media.preview_url;
                elements.video.load();
            });

            // Fallback: if canplay doesn't fire within 15s (slow network), show and try play anyway
            setTimeout(function() {
                if (!hasStartedPlaying && elements.video.src) {
                    console.log(`⏳ Video load slow – showing anyway: ${media.title}`);
                    showAndPlayVideo();
                }
            }, 15000);
        }

        // Move to next media
        function nextMedia() {
            currentIndex = (currentIndex + 1) % mediaList.length;
            
            // Refresh media list every 10 cycles
            if (currentIndex === 0 && mediaList.length > 0) {
                setTimeout(fetchMedia, 1000);
            } else {
                playMedia();
            }
        }

        // Show error message
        function showError(message) {
            elements.loading.style.display = 'none';
            elements.error.textContent = message;
            elements.error.style.display = 'block';
        }

        // Format file size
        function formatFileSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        // Keyboard controls
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight' || e.key === 'n') {
                nextMedia();
            } else if (e.key === 'ArrowLeft' || e.key === 'p') {
                currentIndex = (currentIndex - 1 + mediaList.length) % mediaList.length;
                playMedia();
            } else if (e.key === 'r') {
                fetchMedia();
            } else if (e.key === 's') {
                document.getElementById('settingsModal').classList.add('active');
            } else if (e.key === 'Escape') {
                closeSettings();
            }
        });

        // Check cache status periodically
        function checkCacheStatus() {
            if (serviceWorkerRegistration && serviceWorkerRegistration.active) {
                const messageChannel = new MessageChannel();
                messageChannel.port1.onmessage = (event) => {
                    const data = event.data;
                    if (data.cacheSize !== undefined) {
                        console.log(`📊 Cache Status: ${data.cacheSize} items cached`);
                        if (data.cachedItems && data.cachedItems.length > 0) {
                            console.log('📦 Cached items:', data.cachedItems.slice(0, 5), data.cachedItems.length > 5 ? '...' : '');
                        }
                    }
                };
                serviceWorkerRegistration.active.postMessage(
                    { type: 'GET_CACHE_INFO' },
                    [messageChannel.port2]
                );
            }
        }

        // Start fetching media only if MAC address is set
        if (MAC_ADDRESS && MAC_ADDRESS.trim() !== '') {
            fetchMedia();
            
            // Check cache status every 30 seconds
            setInterval(checkCacheStatus, 30 * 1000);
            
            // Refresh media every 5 minutes
            setInterval(fetchMedia, 5 * 60 * 1000);
        }
    </script>
</body>
</html>

