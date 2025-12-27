<?php
  $host = gethostname();
  $ip_server = $_SERVER['SERVER_ADDR'];
  // Membuat warna tema berdasarkan hostname agar tiap container punya identitas visual
  $hash = md5($host);
  $color_hex = substr($hash, 0, 6);
  $accent_color = "#" . $color_hex;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Load Balancing - Kelompok 7</title>
    <style>
        :root { --accent: <?php echo $accent_color; ?>; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f7f9; 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
            border-top: 8px solid var(--accent);
        }
        .status-badge {
            background: #e1fdec;
            color: #15803d;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
        h1 { color: #1e293b; margin: 10px 0; font-size: 1.8rem; }
        p { color: #64748b; line-height: 1.6; }
        .server-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
        .info-item { margin-bottom: 10px; }
        .info-label { font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { font-family: 'Courier New', Courier, monospace; font-weight: bold; color: var(--accent); font-size: 1.1rem; }
        .refresh-hint { font-size: 0.85rem; color: #94a3b8; font-style: italic; }
        .footer { margin-top: 30px; font-size: 0.75rem; color: #cbd5e1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="status-badge">● SYSTEM ACTIVE</div>
        <h1>Load Balancing Berhasil</h1>
        <p>Trafik Anda saat ini sedang dialihkan dan dilayani oleh infrastruktur container berikut:</p>
        
        <div class="server-info">
            <div class="info-item">
                <div class="info-label">Current Backend ID</div>
                <div class="info-value"><?php echo $host; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Server IP Address</div>
                <div class="info-value"><?php echo $ip_server; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Load Balancer</div>
                <div class="info-value">Traefik Proxy v2.10</div>
            </div>
        </div>

        <p class="refresh-hint">Tekan <b>F5 (Refresh)</b> untuk simulasi distribusi beban trafik.</p>
        
        <div class="footer">UAS Praktik Sistem Operasi - Kelompok 7</div>
    </div>
</body>
</html>
