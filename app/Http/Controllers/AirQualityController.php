<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class AirQualityController extends Controller
{
    /**
     * Menerima data sensor dari Python (POST) dan menyimpannya ke Cache.
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $pm25 = $request->input('pm25');
        if ($pm25 === null || !is_numeric($pm25)) {
            return response()->json(['status' => 'error', 'message' => 'pm25 harus numeric'], 422);
        }

        $pm25 = (float) $pm25;

        // Simpan persisten ke file agar nilai tetap tersedia antar request
        Storage::disk('local')->put('current_pm25.txt', (string) $pm25);

        return response()->json(['status' => 'success', 'pm25' => $pm25]);
    }

    /**
     * Dihubungi oleh Browser/WebView untuk mendapatkan data tampilan.
     * Untuk testing manual, juga menerima query param ?pm25=xx untuk override.
     */
    public function getDisplayData(Request $request): JsonResponse
    {
        // Override via query param untuk testing manual
        if ($request->has('pm25') && is_numeric($request->query('pm25'))) {
            $pm25 = (float) $request->query('pm25');
        } else {
            if (Storage::disk('local')->exists('current_pm25.txt')) {
                $raw = trim(Storage::disk('local')->get('current_pm25.txt'));
                $pm25 = is_numeric($raw) ? (float) $raw : 0.0;
            } else {
                $pm25 = 0.0;
            }
        }

        if ($pm25 > 100) {
            $label = 'Buruk';
        } elseif ($pm25 > 50) {
            $label = 'Sedang';
        } else {
            $label = 'Baik';
        }

        return response()->json([
            'pm25' => $pm25,
            'label' => $label,
            'type' => 'text',
        ]);
    }

    /**
     * Endpoint bantu untuk meng-set nilai PM2.5 secara manual (GET/POST).
     * Berguna untuk development sebelum Python ready.
     * Menerima pm25 dari JSON body, query param, atau form data.
     */
    public function setManual(Request $request): JsonResponse
    {
        $pm25 = $request->input('pm25');
        if ($pm25 === null || !is_numeric($pm25)) {
            return response()->json(['status' => 'error', 'message' => 'pm25 harus numeric'], 422);
        }

        $pm25 = (float) $pm25;
        Storage::disk('local')->put('current_pm25.txt', (string) $pm25);

        return response()->json(['status' => 'success', 'pm25' => $pm25]);
    }
}
