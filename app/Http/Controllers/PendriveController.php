<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendriveController extends Controller
{
    /**
     * Get pendrive media files for a client
     */
    public function getMedia(Request $request, $clientId)
    {
        $client = Client::findOrFail($clientId);
        
        if (!$client->hasPendriveAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Pendrive access not enabled or path not accessible.',
                'data' => []
            ], 404);
        }

        $mediaFiles = $client->getPendriveMedia();

        return response()->json([
            'success' => true,
            'data' => $mediaFiles
        ]);
    }

    /**
     * Get pendrive media files for a client by MAC address
     */
    public function getMediaByMac(Request $request, $mac)
    {
        try {
            $device = \App\Models\ClientMacAddress::where('mac_address', $mac)->first();
            
            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Device not found.',
                    'data' => []
                ], 404);
            }
            
            $client = $device->client;
            
            if (!$client || !$client->hasPendriveAccess()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pendrive access not enabled or path not accessible.',
                    'data' => []
                ], 404);
            }
            
            $media = $client->getPendriveMedia();
            
            return response()->json([
                'success' => true,
                'data' => $media
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error accessing pendrive: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Serve pendrive media file
     */
    public function serveFile(Request $request, $clientId, $encodedPath)
    {
        $client = Client::findOrFail($clientId);
        
        if (!$client->hasPendriveAccess()) {
            abort(404, 'Pendrive access not enabled');
        }

        $filePath = urldecode($encodedPath);
        $fullPath = $client->pendrive_path . DIRECTORY_SEPARATOR . $filePath;

        // Security check - ensure file is within pendrive directory
        $realPendrivePath = realpath($client->pendrive_path);
        $realFilePath = realpath($fullPath);
        
        if (!$realFilePath || strpos($realFilePath, $realPendrivePath) !== 0) {
            abort(403, 'Access denied - file outside pendrive directory');
        }

        if (!file_exists($fullPath) || !is_file($fullPath)) {
            abort(404, 'File not found');
        }

        // Check if file is a supported media type
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        
        if (!in_array($extension, $allowedExtensions)) {
            abort(403, 'File type not supported');
        }

        // Get MIME type
        $mimeType = $this->getMimeType($extension);
        
        // Determine if file should be streamed (for videos)
        $isVideo = in_array($extension, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm']);

        if ($isVideo) {
            return $this->streamVideoFile($fullPath, $mimeType);
        } else {
            return $this->serveImageFile($fullPath, $mimeType);
        }
    }

    /**
     * Stream video file with range support
     */
    private function streamVideoFile($filePath, $mimeType): StreamedResponse
    {
        $fileSize = filesize($filePath);
        $range = request()->header('Range');

        if ($range) {
            // Parse range header
            $ranges = explode('=', $range);
            $offsets = explode('-', $ranges[1]);
            $offset = intval($offsets[0]);
            $length = intval($offsets[1]) ?: $fileSize - $offset;
            $length = min($length, $fileSize - $offset);

            $headers = [
                'Content-Type' => $mimeType,
                'Content-Range' => "bytes $offset-" . ($offset + $length - 1) . "/$fileSize",
                'Accept-Ranges' => 'bytes',
                'Content-Length' => $length,
            ];

            return response()->stream(function () use ($filePath, $offset, $length) {
                $file = fopen($filePath, 'rb');
                fseek($file, $offset);
                $remaining = $length;
                
                while ($remaining > 0) {
                    $chunkSize = min(8192, $remaining);
                    echo fread($file, $chunkSize);
                    $remaining -= $chunkSize;
                    flush();
                }
                
                fclose($file);
            }, 206, $headers);
        } else {
            // Serve entire file
            $headers = [
                'Content-Type' => $mimeType,
                'Content-Length' => $fileSize,
                'Accept-Ranges' => 'bytes',
            ];

            return response()->stream(function () use ($filePath) {
                $file = fopen($filePath, 'rb');
                fpassthru($file);
                fclose($file);
            }, 200, $headers);
        }
    }

    /**
     * Serve image file
     */
    private function serveImageFile($filePath, $mimeType): Response
    {
        $headers = [
            'Content-Type' => $mimeType,
            'Content-Length' => filesize($filePath),
            'Cache-Control' => 'public, max-age=3600',
        ];

        return response()->file($filePath, $headers);
    }

    /**
     * Get MIME type for file extension
     */
    private function getMimeType(string $extension): string
    {
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'webm' => 'video/webm'
        ];

        return $mimeTypes[strtolower($extension)] ?? 'application/octet-stream';
    }
}