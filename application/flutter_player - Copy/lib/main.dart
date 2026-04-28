import 'dart:async';
import 'dart:convert';

import 'package:chewie/chewie.dart';
import 'package:flutter/material.dart';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:video_player/video_player.dart';
import 'package:flutter/services.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:connectivity_plus/connectivity_plus.dart';

void main() {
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

  VideoPlayerController? _videoController;
  ChewieController? _chewieController;

  @override
  void dispose() {
    timer?.cancel();
    _chewieController?.dispose();
    _videoController?.dispose();
    _connSub?.cancel();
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
        '$base/public/api/devices/$encMac/media?type=$type');
    final res = await http.get(uri, headers: {'Accept': 'application/json'});
    
    if (res.statusCode == 200) {
      final data = (json.decode(res.body)['data'] as List?) ?? [];
      setState(() {
        media = data.map((e) => MediaItem.fromJson(e)).toList();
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
          timer?.cancel();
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
      unawaited(fetchMedia(type: 'all'));
      return;
    }
    // Try native MAC via platform channel; if not available, prompt user (prefill with ANDROID_ID)
    const channel = MethodChannel('device.info');
    try {
      final String? mac = await channel.invokeMethod<String>('getMacAddress');
      if (mac != null && mac.isNotEmpty && mac != '02:00:00:00:00:00') {
        macController.text = mac;
        await prefs.setString('mac_address', mac);
        unawaited(fetchMedia(type: 'all'));
        return;
      }
    } catch (_) {}
    String prefill = '';
    try {
      final String? androidId = await channel.invokeMethod<String>('getAndroidId');
      if (androidId != null && androidId.isNotEmpty) {
        prefill = androidId;
      }
    } catch (_) {}
    if (mounted) {
      await _promptMacDialog(prefillId: prefill);
      if (macController.text.trim().isNotEmpty) {
        await prefs.setString('mac_address', macController.text.trim());
        unawaited(fetchMedia(type: 'all'));
      }
    }
  }

  Future<void> _promptMacDialog({String prefillId = ''}) async {
    await showDialog(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => AlertDialog(
        title: const Text('Enter Device MAC / ID'),
        content: TextField(
          controller: macController,
          decoration: InputDecoration(hintText: prefillId.isEmpty ? 'b4:05:a1:4c:98:41' : prefillId),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(ctx).pop(),
            child: const Text('OK'),
          )
        ],
      ),
    );
  }

  Future<void> _startPlayback() async {
    timer?.cancel();
    _disposeVideo();
    if (media.isEmpty) return;
    final item = media[currentIndex];
    if (item.isVideo) {
      _videoController = VideoPlayerController.networkUrl(
        Uri.parse(item.previewUrl),
        videoPlayerOptions: VideoPlayerOptions(mixWithOthers: true),
      );
      try {
        await _videoController!.initialize();
      } catch (_) {}
      _chewieController = ChewieController(
        videoPlayerController: _videoController!,
        autoPlay: true,
        looping: false,
        autoInitialize: true,
        showControls: false,
        allowFullScreen: false,
        allowMuting: true,
      );
      _videoController!.addListener(() {
        final v = _videoController!.value;
        if (v.hasError) {
          // Skip to next on error
          Future.microtask(() => _next());
        } else if (v.isInitialized && v.position >= v.duration) {
          _next();
        }
      });
    } else {
      timer = Timer(const Duration(seconds: 5), _next);
    }
    if (mounted) setState(() {});
  }

  void _disposeVideo() {
    _chewieController?.dispose();
    _chewieController = null;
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
          // Fullscreen media view
          Positioned.fill(
            child: item == null
                ? const SizedBox.shrink()
                : item.isVideo
                    ? (_chewieController == null
                        ? const Center(child: CircularProgressIndicator())
                        : SizedBox.expand(
                            child: Chewie(controller: _chewieController!)))
                    : Image.network(
                        item.previewUrl,
                        fit: BoxFit.cover,
                        errorBuilder: (_, __, ___) => const SizedBox.shrink(),
                      ),
          ),
          // Offline overlay
          if (!isOnline)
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

  bool get isVideo => fileType.startsWith('video/');

  MediaItem({
    required this.id,
    required this.title,
    required this.fileType,
    required this.fileSize,
    required this.previewUrl,
  });

  factory MediaItem.fromJson(Map<String, dynamic> json) => MediaItem(
        id: json['id'] as int,
        title: json['title'] as String? ?? '',
        fileType: json['file_type'] as String? ?? 'application/octet-stream',
        fileSize: (json['file_size'] as num?)?.toInt() ?? 0,
        previewUrl: json['preview_url'] as String,
      );
}
