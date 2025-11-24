<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Network Diagnostic | Speedtest</title>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/animejs@3.2.1/lib/anime.min.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #007bff, #6610f2);
      color: white;
      text-align: center;
      height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    h1 {
      margin-bottom: 30px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.2);
    }

    button {
      padding: 15px 30px;
      font-size: 18px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      background: #fff;
      color: #007bff;
      font-weight: bold;
      transition: 0.3s;
    }

    button:hover {
      transform: scale(1.05);
      background: #e8e8ff;
    }

    .spinner {
      margin-top: 20px;
      width: 50px;
      height: 50px;
      border: 6px solid rgba(255,255,255,0.3);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .result {
      margin-top: 30px;
      background: rgba(255,255,255,0.1);
      padding: 20px;
      border-radius: 15px;
      width: 320px;
      text-align: left;
      opacity: 0;
    }

    .result p {
      margin: 5px 0;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <h1>Network Diagnostic</h1>
  <button id="startBtn" onclick="runSpeedtest()">🚀 Mulai Speedtest</button>

  <div id="loading" class="spinner" style="display:none;"></div>

  <div id="result" class="result"></div>

  <script>
    function runSpeedtest() {
      const btn = document.getElementById('startBtn');
      const loader = document.getElementById('loading');
      const result = document.getElementById('result');

      btn.disabled = true;
      loader.style.display = "block";
      result.style.opacity = 0;
      result.innerHTML = "";

      axios.get('/speedtest')
        .then(res => {
          const data = res.data;

          const download = (data.download.bandwidth / 125000).toFixed(2); // Mbps
          const upload = (data.upload.bandwidth / 125000).toFixed(2);     // Mbps
          const ping = data.ping.latency.toFixed(2);
          const isp = data.isp;
          const ip = data.interface.externalIp;

          result.innerHTML = `
            <p><strong>Ping:</strong> ${ping} ms</p>
            <p><strong>Download:</strong> ${download} Mbps</p>
            <p><strong>Upload:</strong> ${upload} Mbps</p>
            <p><strong>ISP:</strong> ${isp}</p>
            <p><strong>IP Publik:</strong> ${ip}</p>
          `;

          anime({
            targets: result,
            opacity: [0, 1],
            translateY: [-20, 0],
            duration: 800,
            easing: 'easeOutExpo'
          });
        })
        .catch(err => {
          result.innerHTML = `<p style="color: red;">Gagal menjalankan speedtest.<br>${err}</p>`;
        })
        .finally(() => {
          loader.style.display = "none";
          btn.disabled = false;
        });
    }
  </script>
</body>
</html>
