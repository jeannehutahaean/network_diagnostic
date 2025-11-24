<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Speedlog; 

class SpeedtestController extends Controller
{
    public function run()
    {
        try {
            $command = 'C:\speedtest\speedtest.exe --accept-license --accept-gdpr --format=json';
            $output = shell_exec($command);

            if (!$output) {
                return response()->json(['error' => 'Speedtest gagal dijalankan. Periksa path EXE.']);
            }

            $data = json_decode($output, true);

            if (!$data) {
                return response()->json(['error' => 'JSON tidak valid dari speedtest.']);
            }

            // ========== KONVERSI KE Mbps ==========
            $download_mbps = isset($data['download']['bandwidth'])
                ? round(($data['download']['bandwidth'] * 8) / 1000000, 2)
                : 0;

            $upload_mbps = isset($data['upload']['bandwidth'])
                ? round(($data['upload']['bandwidth'] * 8) / 1000000, 2)
                : 0;

            // ========== SIMPAN KE DB ==========
            Speedlog::create([
                'time' => now(),
                'isp' => $data['isp'] ?? '-',
                'internal_ip' => $data['interface']['internalIp'] ?? '-',
                'external_ip' => $data['interface']['externalIp'] ?? '-',
                'server_name' => $data['server']['name'] ?? '-',
                'server_location' => $data['server']['location'] ?? '-',
                'ping' => $data['ping']['latency'] ?? 0,
                'download' => $download_mbps,
                'upload' => $upload_mbps,
                'result_url' => $data['result']['url'] ?? '-',
            ]);

            // KIRIM KE FRONTEND (VERSI SUDAH DIKONVERSI)
            $data['download_mbps'] = $download_mbps;
            $data['upload_mbps'] = $upload_mbps;

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
