@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg text-center">
    <h1 class="text-2xl font-semibold mb-6">Network Speed Test (UBP IT Support)</h1>

    <button onclick="runSpeedTest()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
        Jalankan Tes Kecepatan
    </button>

    <!-- Loading Animasi -->
    <div id="loading" class="hidden mt-6">
        <div class="flex justify-center items-center space-x-2">
            <div class="w-4 h-4 bg-blue-500 rounded-full animate-bounce"></div>
            <div class="w-4 h-4 bg-blue-500 rounded-full animate-bounce delay-150"></div>
            <div class="w-4 h-4 bg-blue-500 rounded-full animate-bounce delay-300"></div>
        </div>
        <p class="text-gray-500 mt-2">Menjalankan speed test...</p>
    </div>

    <pre id="speedResult" class="bg-gray-100 mt-6 p-4 rounded text-left text-sm font-mono hidden"></pre>
</div>

<script>
function runSpeedTest() {
    document.getElementById('loading').classList.remove('hidden');
    document.getElementById('speedResult').classList.add('hidden');

    fetch('/network/speedtest')
        .then(response => response.json())
        .then(data => {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('speedResult').classList.remove('hidden');

            if (data.error) {
                document.getElementById('speedResult').textContent = "❌ " + data.error;
                return;
            }

            let result = `
📡 ISP: ${data.isp}
🌐 Internal IP: ${data.interface.internalIp}
🌐 External IP: ${data.interface.externalIp}
🏠 Server: ${data.server.name} - ${data.server.location}
⚡ Ping: ${data.ping.latency} ms
⬇️ Download: ${(data.download.bandwidth / 125000).toFixed(2)} Mbps
⬆️ Upload: ${(data.upload.bandwidth / 125000).toFixed(2)} Mbps
🔗 Result URL: ${data.result.url}
            `;

            document.getElementById('speedResult').textContent = result;
        })
        .catch(err => {
            document.getElementById('speedResult').textContent = "❌ Gagal: " + err;
        });
}
</script>
@endsection
