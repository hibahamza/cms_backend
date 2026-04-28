import 'dart:typed_data';

Future<String?> saveBytesToCache(String fileName, Uint8List bytes) async {
  return null; // Not supported on web
}

Future<bool> fileExists(String path) async {
  return false;
}

Future<String> buildCachePath(String fileName) async {
  return fileName;
}

Future<String?> downloadToCache(String url, String fileName) async {
  return null;
}

Future<Uint8List?> readFileBytes(String path) async {
  return null; // Not supported on web
}

