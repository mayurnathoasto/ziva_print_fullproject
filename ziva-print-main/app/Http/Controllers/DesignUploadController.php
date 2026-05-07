<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\CartItemUpload;
use Illuminate\Http\Request;
use Cloudinary\Api\Upload\UploadApi;

class DesignUploadController extends Controller
{
    public function showEditor(CartItem $item)
    {
        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }
        return view('cart.editor', compact('item'));
    }

    public function upload(Request $request, CartItem $item)
    {
        $request->validate([
            'design_file' => 'required|file|mimes:pdf,png,jpg,jpeg|max:20000',
        ]);

        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $uploadedFile = $request->file('design_file');

        try {
            $result = (new UploadApi())->upload(
                $uploadedFile->getRealPath(),
                [
                    'folder' => 'zivaprint/designs',
                    'resource_type' => 'auto',
                ]
            );

            CartItemUpload::create([
                'cart_item_id' => $item->id,
                'file_url' => $result['secure_url'] ?? null,
                'cloudinary_public_id' => $result['public_id'] ?? null,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'file_type' => $uploadedFile->getClientMimeType(),
                'design_type' => 'upload',
                'design_preview_url' => $result['secure_url'] ?? null,
                'render_pdf_url' => null,
            ]);

            return back()->with('success', 'Design uploaded successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'design_file' => 'Cloudinary upload failed: ' . $e->getMessage(),
            ]);
        }
    }

    public function uploadOnlineDesign(Request $request, CartItem $item)
    {
        $request->validate([
            'design_json_data' => 'required|string',
        ]);

        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            // 1. Send JSON to Node.js Render Engine via native cURL (Guzzle/Http facade causes 0-bytes timeout)
            $renderEngineUrl = env('RENDER_ENGINE_URL', 'http://127.0.0.1:3000');
            
            // Build JSON body - keep as raw string to avoid double json_decode/json_encode on large base64 images
            $jsonBody = '{ "formats": "pdf,png", "fabricDocument": ' . $request->design_json_data . ' }';

            $ch = curl_init($renderEngineUrl . '/render');
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $jsonBody,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($jsonBody),
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 120,
                CURLOPT_CONNECTTIMEOUT => 10,
            ]);
            $curlResponse = curl_exec($ch);
            $curlError    = curl_error($ch);
            $httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($curlError) {
                throw new \Exception('cURL error calling render engine: ' . $curlError);
            }
            if ($httpCode < 200 || $httpCode >= 300) {
                throw new \Exception('Render engine returned HTTP ' . $httpCode . ': ' . $curlResponse);
            }

            $resultData = json_decode($curlResponse, true);
            $files = $resultData['files'] ?? [];
            
            $pdfFilePath = null;
            $pngFilePath = null;

            foreach ($files as $file) {
                if ($file['format'] === 'pdf') {
                    $pdfFilePath = $file['outputPath'];
                } elseif ($file['format'] === 'png') {
                    $pngFilePath = $file['outputPath'];
                }
            }

            if (!$pdfFilePath || !file_exists($pdfFilePath)) {
                throw new \Exception('PDF render failed or file not found.');
            }
            if (!$pngFilePath || !file_exists($pngFilePath)) {
                throw new \Exception('PNG render failed or file not found.');
            }

            // 2. Upload generated PDF to Cloudinary
            $pdfUploadResult = (new UploadApi())->upload(
                $pdfFilePath,
                [
                    'folder' => 'zivaprint/designs/print_ready',
                    'resource_type' => 'raw', 
                ]
            );

            // 3. Upload generated PNG to Cloudinary
            $pngUploadResult = (new UploadApi())->upload(
                $pngFilePath,
                [
                    'folder' => 'zivaprint/designs/previews',
                    'resource_type' => 'image',
                ]
            );

            // 4. Save to Database
            CartItemUpload::create([
                'cart_item_id' => $item->id,
                'file_url' => $pdfUploadResult['secure_url'] ?? null,
                'cloudinary_public_id' => $pdfUploadResult['public_id'] ?? null,
                'original_name' => 'online_design.pdf',
                'file_type' => 'application/pdf',
                'design_type' => 'online',
                'design_preview_url' => $pngUploadResult['secure_url'] ?? null,
                'render_pdf_url' => $pdfUploadResult['secure_url'] ?? null,
            ]);

            // Delete temporary files created by Node.js
            @unlink($pdfFilePath);
            @unlink($pngFilePath);

            return response()->json([
                'success' => true,
                'message' => 'Design processed and saved successfully.',
                'preview_url' => $pngUploadResult['secure_url'] ?? null
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Design processing failed: ' . $e->getMessage()
            ], 500);
        }
    }
}