import 'dart:async';
import 'dart:convert';
import 'dart:typed_data';

import 'package:flutter/material.dart';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:video_player/video_player.dart';
import 'package:flutter/services.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:connectivity_plus/connectivity_plus.dart';
import 'package:hive_flutter/hive_flutter.dart';
import 'package:hive/hive.dart';
import 'package:flutter/foundation.dart' show kIsWeb;
// Conditional import for storage helpers
import 'storage/storage_io.dart' if (dart.library.html) 'storage/storage_web.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await Hive.initFlutter();
  await Hive.openBox('mediaCache');
  runApp(const FlutterPlayerApp());
}

class FlutterPlayerApp extends StatelessWidget {
  const FlutterPlayerApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'CMS Player',
      theme: ThemeData(colorSchemeSeed: Colors.indigo, useMaterial3: true),
      home: const PlayerHome(),
    );
  }
}

class PlayerHome extends StatefulWidget {
  const PlayerHome({super.key});

  @override
  State<PlayerHome> createState() => _PlayerHomeState();
}

class _PlayerHomeState extends State<PlayerHome> {
  final macController = TextEditingController(text: '');
  final baseUrlController = TextEditingController(
    text: 'https://abettech.com/cms/public',
  );
  List<MediaItem> media = [];
  int currentIndex = 0;
  Timer? timer;
  StreamSubscription<dynamic>? _connSub;
  bool isOnline = true;
  String? _deviceId; // For displaying which identifier was used (MAC/Android ID)
  bool _showDeviceId = false;
  Timer? _deviceIdTimer;

  VideoPlayerController? _videoController;
  bool _hasRetriedVideo = false;

  @override
  void dispose() {
    timer?.cancel();
    _videoController?.dispose();
    _connSub?.cancel();
    _deviceIdTimer?.cancel();
    macController.dispose();
    baseUrlController.dispose();
    super.dispose();
  }

  Future<void> fetchMedia({String type = 'all'}) async {
    final mac = macController.text.trim();
    final base = baseUrlController.text.trim().replaceAll(RegExp(r'/+$'), '');
    if (mac.isEmpty || base.isEmpty) return;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('mac_address', mac);
    await prefs.setString('base_url', base);
    final encMac = Uri.encodeComponent(mac);
    final uri = Uri.parse(
        '$base/api/devices/$encMac/media?type=$type');
    final res = await http.get(uri, headers: {
      'Accept': 'application/json',
      'User-Agent': 'CMS-Player/1.0',
      'Connection': 'keep-alive',
    }).timeout(const Duration(seconds: 30));
    
    if (res.statusCode == 200) {
      final data = (json.decode(res.body)['data'] as List?) ?? [];
      final fetched = data.map((e) => MediaItem.fromJson(e)).toList();
      // Persist list in Hive (URLs and metadata)
      final box = Hive.box('mediaCache');
      final List<Map<String, dynamic>> toStore = fetched
          .map((m) => {
                'id': m.id,
                'title': m.title,
                'file_type': m.fileType,
                'file_size': m.fileSize,
                'preview_url': m.previewUrl,
                'local_path': null,
              })
          .toList();
      await box.put('last_list', toStore);
      // Pre-cache files (best-effort). Images fully; videos streamed on demand.
      unawaited(_warmCache(fetched));
      setState(() {
        media = fetched;
        currentIndex = 0;
      });
      if (media.isNotEmpty) {
        _startPlayback();
      }
    } else {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Failed to fetch media: ${res.statusCode}')),
      );
      // Fallback to cached list
      unawaited(_loadCachedMedia());
      // Do not show the MAC dialog here; it's only shown once on first install
    }
  }

  Future<void> _loadCachedMedia() async {
    try {
      final box = Hive.box('mediaCache');
      final cached = box.get('last_list');
      if (cached is List) {
        final List<MediaItem> items = cached
            .whereType<Map>()
            .map((e) => MediaItem.fromJson(e.cast<String, dynamic>()))
            .toList();
        if (items.isNotEmpty) {
          setState(() {
            media = items;
            currentIndex = 0;
          });
          _startPlayback();
        }
      }
    } catch (_) {}
  }

  Future<void> _warmCache(List<MediaItem> items) async {
    if (kIsWeb) return; // skip on web
    for (final item in items) {
      if (!item.isVideo) {
        try {
          final uri = Uri.parse(item.previewUrl);
          final resp = await http.get(uri);
          if (resp.statusCode == 200) {
            final fileName = uri.pathSegments.isNotEmpty ? uri.pathSegments.last : 'img_${item.id}';
            final bytes = resp.bodyBytes;
            await saveBytesToCache(fileName, bytes);
          }
        } catch (_) {}
      }
    }
  }

  @override
  void initState() {
    super.initState();
    _bootstrap();
    _connSub = Connectivity().onConnectivityChanged.listen((event) {
      bool online;
      if (event is List<ConnectivityResult>) {
        online = event.any((e) => e != ConnectivityResult.none);
      } else if (event is ConnectivityResult) {
        online = event != ConnectivityResult.none;
      } else {
        online = true;
      }
      if (online != isOnline) {
        setState(() {
          isOnline = online;
        });
        if (online && media.isEmpty) {
          unawaited(fetchMedia(type: 'all'));
        }
        if (!online) {
          _disposeVideo();
          if (media.isEmpty) {
            unawaited(_loadCachedMedia());
          }
        }
      }
    });
  }

  Future<void> _bootstrap() async {
    final prefs = await SharedPreferences.getInstance();
    // Restore base URL
    final savedBase = prefs.getString('base_url');
    if (savedBase != null && savedBase.isNotEmpty) {
      baseUrlController.text = savedBase;
    }
    // Try saved MAC first
    final savedMac = prefs.getString('mac_address');
    if (savedMac != null && savedMac.isNotEmpty) {
      macController.text = savedMac;
      setState(() {
        _deviceId = 'CACHED: $savedMac';
      });
      unawaited(fetchMedia(type: 'all'));
      // If first run, still show dialog to allow confirm/override
      if (!(prefs.getBool('mac_prompt_shown') ?? false) && mounted) {
        WidgetsBinding.instance.addPostFrameCallback((_) {
          unawaited(_promptMacDialog(prefillId: savedMac));
        });
      }
      // Background attempt to override with a real MAC if available
      unawaited(_tryNativeOverride());
      return;
    }
    // Try native MAC via platform channel; fallback to ANDROID_ID automatically (no prompt)
    const channel = MethodChannel('device.info');
    try {
      final String? mac = await channel.invokeMethod<String>('getMacAddress');
      if (mac != null && mac.isNotEmpty && mac != '02:00:00:00:00:00') {
        macController.text = mac;
        await prefs.setString('mac_address', mac);
        _deviceId = 'MAC: $mac';
        _showDeviceBanner();
        unawaited(fetchMedia(type: 'all'));
        if (!(prefs.getBool('mac_prompt_shown') ?? false) && mounted) {
          WidgetsBinding.instance.addPostFrameCallback((_) {
            unawaited(_promptMacDialog(prefillId: mac));
          });
        }
        return;
      }
    } catch (_) {}
    try {
      final String? androidId = await channel.invokeMethod<String>('getAndroidId');
      if (androidId != null && androidId.isNotEmpty) {
        macController.text = androidId;
        await prefs.setString('mac_address', androidId);
        _deviceId = 'ANDROID_ID: $androidId';
        _showDeviceBanner();
        unawaited(fetchMedia(type: 'all'));
        if (!(prefs.getBool('mac_prompt_shown') ?? false) && mounted) {
          WidgetsBinding.instance.addPostFrameCallback((_) {
            unawaited(_promptMacDialog(prefillId: androidId));
          });
        }
        return;
      }
    } catch (_) {}
    // Last resort: prompt user to enter the identifier manually (first install only)
    if (!(prefs.getBool('mac_prompt_shown') ?? false) && mounted) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        unawaited(_promptMacDialog(prefillId: ''));
      });
    }
  }

  bool _isValidMac(String v) {
    final mac = v.toUpperCase();
    if (mac == '02:00:00:00:00:00') return false;
    final re = RegExp(r'^[0-9A-F]{2}(:[0-9A-F]{2}){5}$');
    return re.hasMatch(mac);
  }

  Future<void> _tryNativeOverride() async {
    const channel = MethodChannel('device.info');
    try {
      final String? mac = await channel.invokeMethod<String>('getMacAddress');
      if (mac != null && mac.isNotEmpty && _isValidMac(mac)) {
        final prefs = await SharedPreferences.getInstance();
        if (macController.text.trim() != mac) {
          macController.text = mac;
          await prefs.setString('mac_address', mac);
          setState(() {
            _deviceId = 'MAC: $mac';
          });
          _showDeviceBanner();
          unawaited(fetchMedia(type: 'all'));
        } else {
          setState(() {
            _deviceId = 'MAC: $mac';
          });
        }
        return;
      }
    } catch (_) {}
  }

  void _showDeviceBanner() {
    _deviceIdTimer?.cancel();
    setState(() {
      _showDeviceId = true;
    });
    _deviceIdTimer = Timer(const Duration(seconds: 4), () {
      if (!mounted) return;
      setState(() {
        _showDeviceId = false;
      });
    });
  }

  Future<void> _promptMacDialog({String prefillId = ''}) async {
    final prefs = await SharedPreferences.getInstance();
    await showDialog(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => Dialog(
        backgroundColor: Colors.transparent,
        insetPadding: const EdgeInsets.symmetric(horizontal: 24),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(16),
          child: Material(
            color: Colors.white,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: const BoxDecoration(
                    gradient: LinearGradient(
                      colors: [Color(0xFF3F51B5), Color(0xFF2196F3)],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                  ),
                  child: Row(
                    children: const [
                      Icon(Icons.tv, color: Colors.white),
                      SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          'Set up your Player',
                          style: TextStyle(
                            color: Colors.white,
                            fontSize: 18,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 12),
                const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 16),
                  child: Text(
                    'Enter your device\'s MAC address or Android ID to link this player.',
                    style: TextStyle(color: Colors.black87),
                  ),
                ),
                const SizedBox(height: 12),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16),
                  child: TextField(
                    controller: macController,
                    autofocus: true,
                    textInputAction: TextInputAction.done,
                    decoration: InputDecoration(
                      hintText: prefillId.isEmpty ? '38:54:F5:A1:0D:4D' : prefillId,
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                      prefixIcon: const Icon(Icons.qr_code_2),
                    ),
                    onSubmitted: (_) {},
                  ),
                ),
                const SizedBox(height: 16),
                Padding(
                  padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                  child: GestureDetector(
                    onTap: () async {
                      final entered = macController.text.trim();
                      if (entered.isNotEmpty) {
                        await prefs.setString('mac_address', entered);
                        await prefs.setBool('mac_prompt_shown', true);
                        if (ctx.mounted) Navigator.of(ctx).pop();
                        setState(() {
                          _deviceId = 'MANUAL: $entered';
                        });
                        _showDeviceBanner();
                        unawaited(fetchMedia(type: 'all'));
                      }
                    },
                    child: Container(
                      height: 48,
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(8),
                        gradient: const LinearGradient(
                          colors: [Color(0xFF3F51B5), Color(0xFF2196F3)],
                        ),
                        boxShadow: const [
                          BoxShadow(
                            color: Color(0x33000000),
                            blurRadius: 8,
                            offset: Offset(0, 4),
                          ),
                        ],
                      ),
                      alignment: Alignment.center,
                      child: const Text(
                        'Continue',
                        style: TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.w600,
                          fontSize: 16,
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Future<void> _startPlayback() async {
    timer?.cancel();
    _disposeVideo();
    _hasRetriedVideo = false; // Reset retry flag for new video
    if (media.isEmpty) return;
    final item = media[currentIndex];
    
    if (item.isVideo) {
      print('🎬 Starting video playback: ${item.title} (${item.previewUrl})');
      final uri = Uri.parse(item.previewUrl);
      
      // Use simple network constructor for better Android TV compatibility
      _videoController = VideoPlayerController.networkUrl(
        uri,
        httpHeaders: {
          'User-Agent': 'CMS-Player/1.0',
          'Accept': '*/*',
          'Connection': 'keep-alive',
          'Range': 'bytes=0-',
        },
        videoPlayerOptions: VideoPlayerOptions(
          mixWithOthers: false,
          allowBackgroundPlayback: false,
        ),
      );
      
      print('📡 Initializing video controller...');
      try {
        await _videoController!.initialize();
        print('✅ Video initialized. Duration: ${_videoController!.value.duration}, Size: ${_videoController!.value.size}');
        print('🎞️ Aspect ratio: ${_videoController!.value.aspectRatio}');
        
        // Force UI update immediately after initialization
        if (mounted) setState(() {});
        
        // Critical: Wait longer for Android TV codec warmup and surface attachment
        await Future.delayed(const Duration(milliseconds: 2000));
        
        if (!mounted) return;
        
        // Add listener before playing
        _videoController!.addListener(() {
          final v = _videoController!.value;
          if (v.hasError) {
            print('❌ Video playback error: ${v.errorDescription}');
            if (!_hasRetriedVideo) {
              _hasRetriedVideo = true;
              print('🔄 Retrying video playback...');
              Future.delayed(const Duration(seconds: 2), () {
                if (_videoController != null && !_videoController!.value.isPlaying) {
                  _videoController!.play();
                }
              });
            } else {
              print('⏭️ Skipping to next after retry failed');
              Future.microtask(() => _next());
            }
          } else if (v.isInitialized &&
              v.duration > Duration.zero &&
              (v.position + const Duration(milliseconds: 250)) >= v.duration) {
            print('✔️ Video completed, moving to next');
            _next();
          }
        });
        
        // Ensure video starts playing
        print('▶️ Starting video playback...');
        await _videoController!.play();
        await Future.delayed(const Duration(milliseconds: 500));
        
        if (_videoController!.value.isPlaying) {
          print('✅ Video is now playing!');
        } else {
          print('⚠️ Video controller says not playing, attempting manual play...');
          unawaited(_videoController!.play());
        }
        
      } catch (e, stack) {
        print('❌ Video initialization failed: $e');
        print('Stack: $stack');
        // Skip to next media on error
        _next();
        return;
      }
    } else {
      // Image playback
      print('🖼️ Displaying image: ${item.title}');
      timer = Timer(const Duration(seconds: 5), _next);
    }
    
    if (mounted) setState(() {});
  }

  void _disposeVideo() {
    _videoController?.dispose();
    _videoController = null;
  }

  void _next() {
    _disposeVideo();
    if (media.isEmpty) return;
    setState(() {
      currentIndex = (currentIndex + 1) % media.length;
    });
    unawaited(_startPlayback());
  }

  @override
  Widget build(BuildContext context) {
    final item = media.isNotEmpty ? media[currentIndex] : null;
    return Scaffold(
      backgroundColor: Colors.black,
      body: Stack(
        children: [
          // Device ID display (left top)
          if (_deviceId != null)
            Positioned(
              left: 8,
              top: 8,
              child: GestureDetector(
                onTap: () => _promptMacDialog(prefillId: macController.text),
                onLongPress: _tryNativeOverride,
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: Colors.black54,
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Text(
                    'ID: ${_deviceId!}',
                    style: const TextStyle(color: Colors.white70, fontSize: 14),
                  ),
                ),
              ),
            ),
          // Settings button (right top)
          Positioned(
            right: 8,
            top: 8,
            child: GestureDetector(
              onTap: () => _promptMacDialog(prefillId: macController.text),
              child: Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: Colors.black54,
                  borderRadius: BorderRadius.circular(6),
                ),
                child: const Icon(
                  Icons.settings,
                  color: Colors.white70,
                  size: 24,
                ),
              ),
            ),
          ),
          // Fullscreen media view
          if (item != null && !item.isVideo)
            Positioned.fill(
              child: _OfflineAwareImage(key: ValueKey(item.previewUrl), url: item.previewUrl),
            ),
          if (item != null && item.isVideo)
            Positioned.fill(
              child: _videoController == null || !_videoController!.value.isInitialized
                  ? const Center(child: CircularProgressIndicator())
                  : Stack(
                      children: [
                        Container(
                          color: Colors.black,
                          width: double.infinity,
                          height: double.infinity,
                          child: FittedBox(
                            fit: BoxFit.contain,
                            alignment: Alignment.center,
                            child: SizedBox(
                              width: _videoController!.value.size.width,
                              height: _videoController!.value.size.height,
                              child: VideoPlayer(_videoController!),
                            ),
                          ),
                        ),
                        // Debug overlay to confirm video is playing
                        Positioned(
                          bottom: 8,
                          right: 8,
                          child: Container(
                            padding: const EdgeInsets.all(8),
                            color: Colors.black54,
                            child: Text(
                              'Video: ${_videoController!.value.position.inSeconds}s / ${_videoController!.value.duration.inSeconds}s\n'
                              'Size: ${_videoController!.value.size.width.toInt()}x${_videoController!.value.size.height.toInt()}\n'
                              'Playing: ${_videoController!.value.isPlaying}',
                              style: const TextStyle(color: Colors.white, fontSize: 12),
                            ),
                          ),
                        ),
                      ],
                    ),
            ),
          // Offline overlay
          if (!isOnline && media.isEmpty)
            const Positioned.fill(
              child: ColoredBox(
                color: Colors.black54,
                child: Center(
                  child: Text(
                    'Please connect with internet',
                    style: TextStyle(
                        color: Colors.white,
                        fontSize: 20,
                        fontWeight: FontWeight.w600),
                    textAlign: TextAlign.center,
                  ),
                ),
              ),
            ),
          // Empty state if no media
          if (isOnline && item == null)
            const Positioned.fill(
              child: Center(
                child: Text(
                  'No media loaded',
                  style: TextStyle(color: Colors.white70),
                ),
              ),
            ),
        ],
      ),
    );
  }
}

class MediaItem {
  final int id;
  final String title;
  final String fileType;
  final int fileSize;
  final String previewUrl;
  final String? localPath; // cached file path for offline (images only)

  bool get isVideo => fileType.startsWith('video/');

  MediaItem({
    required this.id,
    required this.title,
    required this.fileType,
    required this.fileSize,
    required this.previewUrl,
    this.localPath,
  });

  factory MediaItem.fromJson(Map<String, dynamic> json) => MediaItem(
        id: json['id'] as int,
        title: json['title'] as String? ?? '',
        fileType: json['file_type'] as String? ?? 'application/octet-stream',
        fileSize: (json['file_size'] as num?)?.toInt() ?? 0,
        previewUrl: json['preview_url'] as String,
        localPath: json['local_path'] as String?,
      );
}

class _OfflineAwareImage extends StatefulWidget {
  final String url;
  const _OfflineAwareImage({super.key, required this.url});

  @override
  State<_OfflineAwareImage> createState() => _OfflineAwareImageState();
}

class _OfflineAwareImageState extends State<_OfflineAwareImage> {
  String? _localPath;

  @override
  void initState() {
    super.initState();
    _prepare();
  }

  Future<void> _prepare() async {
    if (kIsWeb) return;
    try {
      final uri = Uri.parse(widget.url);
      final fileName = uri.pathSegments.isNotEmpty ? uri.pathSegments.last : 'img_cache';
      final path = await buildCachePath(fileName);
      if (await fileExists(path)) {
        setState(() => _localPath = path);
        return;
      }
      // If online, download and cache once
      final resp = await http.get(uri);
      if (resp.statusCode == 200) {
        final saved = await saveBytesToCache(fileName, resp.bodyBytes);
        if (saved != null && mounted) setState(() => _localPath = saved);
      }
    } catch (_) {}
  }

  @override
  void didUpdateWidget(covariant _OfflineAwareImage oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.url != widget.url) {
      _localPath = null;
      _prepare();
    }
  }

  @override
  Widget build(BuildContext context) {
    if (kIsWeb) {
      return Image.network(
        widget.url,
        fit: BoxFit.contain,
        errorBuilder: (_, __, ___) => const SizedBox.shrink(),
      );
    }
    if (_localPath != null) {
      return _AwaitBytes(
        path: _localPath!,
        builder: (bytes) {
          if (bytes == null) {
            return Image.network(
              widget.url,
              fit: BoxFit.contain,
              errorBuilder: (_, __, ___) => const SizedBox.shrink(),
            );
          }
          return Image.memory(
            bytes,
            fit: BoxFit.contain,
            errorBuilder: (_, __, ___) => const SizedBox.shrink(),
          );
        },
      );
    }
    // Fallback to network while caching
    return Image.network(
      widget.url,
      fit: BoxFit.contain,
      errorBuilder: (_, __, ___) => const SizedBox.shrink(),
    );
  }
}

Uint8List? _lastBytes;
Future<Uint8List?> _readBytesOnce(String path) async {
  _lastBytes = await readFileBytes(path);
  return _lastBytes;
}

class _AwaitBytes extends StatefulWidget {
  final String path;
  final Widget Function(Uint8List?) builder;
  const _AwaitBytes({required this.path, required this.builder});

  @override
  State<_AwaitBytes> createState() => _AwaitBytesState();
}

class _AwaitBytesState extends State<_AwaitBytes> {
  Uint8List? _bytes;
  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final b = await _readBytesOnce(widget.path);
    if (mounted) setState(() => _bytes = b);
  }

  @override
  Widget build(BuildContext context) {
    return widget.builder(_bytes);
  }
}
