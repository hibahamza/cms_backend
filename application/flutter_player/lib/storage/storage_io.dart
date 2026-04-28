import 'dart:io';
import 'dart:typed_data';

import 'package:path_provider/path_provider.dart';

Future<String> _ensureCacheDir() async {
  final Directory base = await getApplicationDocumentsDirectory();
  final Directory dir = Directory('${base.path}/media_cache');
  if (!await dir.exists()) {
    await dir.create(recursive: true);
  }
  return dir.path;
}

Future<String?> saveBytesToCache(String fileName, Uint8List bytes) async {
  try {
    final String dir = await _ensureCacheDir();
    final File file = File('$dir/$fileName');
    await file.writeAsBytes(bytes, flush: true);
    return file.path;
  } catch (_) {
    return null;
  }
}

Future<bool> fileExists(String path) async {
  try {
    return await File(path).exists();
  } catch (_) {
    return false;
  }
}

Future<String> buildCachePath(String fileName) async {
  final String dir = await _ensureCacheDir();
  return '$dir/$fileName';
}

Future<String?> downloadToCache(String url, String fileName) async {
  try {
    final HttpClient client = HttpClient();
    final Uri uri = Uri.parse(url);
    final HttpClientRequest req = await client.getUrl(uri);
    final HttpClientResponse resp = await req.close();
    if (resp.statusCode != 200) {
      client.close(force: true);
      return null;
    }
    final String path = await buildCachePath(fileName);
    final File out = File(path);
    final IOSink sink = out.openWrite();
    await resp.forEach((chunk) => sink.add(chunk));
    await sink.flush();
    await sink.close();
    client.close(force: true);
    return path;
  } catch (_) {
    return null;
  }
}

Future<Uint8List?> readFileBytes(String path) async {
  try {
    final File f = File(path);
    if (!await f.exists()) return null;
    return await f.readAsBytes();
  } catch (_) {
    return null;
  }
}

