<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CloudinaryService
{
    protected ?string $cloudName;
    protected ?string $apiKey;
    protected ?string $apiSecret;
    protected string $folder;

    public function __construct()
    {
        $this->cloudName = config('cloudinary.cloud_name');
        $this->apiKey = config('cloudinary.api_key');
        $this->apiSecret = config('cloudinary.api_secret');
        $this->folder = config('cloudinary.folder', 'rn_enterprises_vehicles');
    }

    /**
     * Check if Cloudinary credentials are fully configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->cloudName) && !empty($this->apiKey) && !empty($this->apiSecret);
    }

    /**
     * Generate an unencoded Cloudinary signature according to API standards.
     * Parameters must be sorted alphabetically and joined with '&', followed by api_secret, then hashed with sha1.
     */
    protected function generateSignature(array $params): string
    {
        ksort($params);
        $parts = [];
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '') {
                $parts[] = "{$key}={$value}";
            }
        }

        return sha1(implode('&', $parts) . $this->apiSecret);
    }

    /**
     * Upload an image file to Cloudinary.
     *
     * @param UploadedFile|string $file
     * @param string|null $customFolder
     * @return array{url: string, public_id: ?string}
     */
    public function upload(UploadedFile|string $file, ?string $customFolder = null): array
    {
        $targetFolder = $customFolder ?? $this->folder;

        if ($this->isConfigured()) {
            return $this->uploadToCloudinary($file, $targetFolder);
        }

        // Fallback for local development if Cloudinary credentials are not yet entered in .env
        return $this->localFallbackUpload($file);
    }

    /**
     * Upload directly to Cloudinary using REST API.
     */
    protected function uploadToCloudinary(UploadedFile|string $file, string $folder): array
    {
        $timestamp = time();
        $paramsToSign = [
            'folder' => $folder,
            'timestamp' => $timestamp,
        ];

        $signature = $this->generateSignature($paramsToSign);
        $url = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload";

        $request = Http::timeout(60);

        if ($file instanceof UploadedFile) {
            $response = $request->attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($url, [
                'api_key' => $this->apiKey,
                'timestamp' => $timestamp,
                'folder' => $folder,
                'signature' => $signature,
            ]);
        } else {
            // String path, base64 data, or remote URL
            $response = $request->post($url, [
                'file' => $file,
                'api_key' => $this->apiKey,
                'timestamp' => $timestamp,
                'folder' => $folder,
                'signature' => $signature,
            ]);
        }

        if ($response->successful()) {
            $data = $response->json();
            return [
                'url' => $data['secure_url'] ?? $data['url'],
                'public_id' => $data['public_id'] ?? null,
            ];
        }

        $errorMsg = $response->json('error.message') ?? $response->body();
        Log::error('Cloudinary upload error: ' . $errorMsg);
        throw new \RuntimeException('Failed to upload image to Cloudinary: ' . $errorMsg);
    }

    /**
     * Extract Cloudinary public ID from a Cloudinary URL.
     * Example: https://res.cloudinary.com/dpunztd9n/image/upload/v1790494407/rn_enterprises_vehicles/tedmweob9wprahq1bh6s.png
     * Result: rn_enterprises_vehicles/tedmweob9wprahq1bh6s
     */
    public function extractPublicId(?string $url): ?string
    {
        if (empty($url) || !str_contains($url, 'res.cloudinary.com')) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) {
            return null;
        }

        if (preg_match('#/upload/(?:v\d+/)?(.+?)(?:\.[a-zA-Z0-9]+)?$#', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Delete an asset from Cloudinary by its public ID or Cloudinary URL.
     */
    public function delete(?string $publicIdOrUrl): bool
    {
        if (empty($publicIdOrUrl) || !$this->isConfigured()) {
            return true;
        }

        // If a full Cloudinary URL was provided, extract the public_id
        if (str_starts_with($publicIdOrUrl, 'http://') || str_starts_with($publicIdOrUrl, 'https://')) {
            $publicId = $this->extractPublicId($publicIdOrUrl);
        } else {
            // Strip any file extension if present
            $publicId = preg_replace('/\.[a-zA-Z0-9]+$/', '', $publicIdOrUrl);
        }

        if (empty($publicId)) {
            return true;
        }

        try {
            $timestamp = time();
            $paramsToSign = [
                'public_id' => $publicId,
                'timestamp' => $timestamp,
            ];

            $signature = $this->generateSignature($paramsToSign);
            $url = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy";

            $response = Http::timeout(30)->post($url, [
                'public_id' => $publicId,
                'api_key' => $this->apiKey,
                'timestamp' => $timestamp,
                'signature' => $signature,
            ]);

            $result = $response->json('result');

            if ($response->successful() && ($result === 'ok' || $result === 'not found')) {
                Log::info("Cloudinary image deleted successfully: {$publicId}");
                return true;
            }

            $errorMsg = $response->json('error.message') ?? $response->body();
            Log::warning("Failed to delete Cloudinary image [{$publicId}]: {$errorMsg}");
            return false;
        } catch (\Throwable $e) {
            Log::warning("Cloudinary delete exception for [{$publicId}]: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Local storage fallback when Cloudinary is not configured in .env.
     */
    protected function localFallbackUpload(UploadedFile|string $file): array
    {
        if ($file instanceof UploadedFile) {
            $filename = Str::random(24) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/vehicles');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            return [
                'url' => asset('uploads/vehicles/' . $filename),
                'public_id' => null,
            ];
        }

        return [
            'url' => (string) $file,
            'public_id' => null,
        ];
    }
}
