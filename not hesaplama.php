<?php
$vize = "";
$final = "";
$ortalama = "";
$durum = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vize ve final notlarını al
    $vize = isset($_POST['vize']) ? floatval($_POST['vize']) : 0;
    $final = isset($_POST['final']) ? floatval($_POST['final']) : 0;
    
    // Vizenin %40'ı ve Finalin %60'ını hesapla
    $ortalama = ($vize * 0.4) + ($final * 0.6);
    
    // Geçme durumu kontrolü (örnek olarak geçme notunu 50 kabul ettim)
    if ($ortalama >= 50) {
        $durum = "Geçti";
    } else {
        $durum = "Kaldı";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vize ve Final Not Ortalaması Hesaplama</title>
    <style>
        /* Modern ve şık bir görünüm için CSS */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #203a43;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }
        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #f8fafc;
        }
        input[type="number"]:focus {
            border-color: #2c5364;
            outline: none;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(44, 83, 100, 0.1);
        }
        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2c5364 0%, #0f2027 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.1s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(15, 32, 39, 0.3);
        }
        button:hover {
            background: linear-gradient(135deg, #203a43 0%, #0f2027 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(15, 32, 39, 0.4);
        }
        button:active {
            transform: scale(0.98);
        }
        .result {
            margin-top: 30px;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            animation: slideUpFade 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .result.success {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .result.danger {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .ortalama-text {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .durum-text {
            font-size: 18px;
            font-weight: 500;
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <!-- Modern tipografi için Google Fonts eklentisi -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h2>Not Hesaplama Modülü</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="vize">Vize Notu (%40)</label>
            <input type="number" id="vize" name="vize" min="0" max="100" step="0.01" required placeholder="Örn: 75" value="<?= htmlspecialchars((string)$vize) ?>">
        </div>
        <div class="form-group">
            <label for="final">Final Notu (%60)</label>
            <input type="number" id="final" name="final" min="0" max="100" step="0.01" required placeholder="Örn: 80" value="<?= htmlspecialchars((string)$final) ?>">
        </div>
        <button type="submit">Notu Hesapla</button>
    </form>

    <?php if ($ortalama !== ""): ?>
        <div class="result <?= ($ortalama >= 50) ? 'success' : 'danger' ?>">
            <div class="ortalama-text"><?= number_format($ortalama, 2, ',', '.') ?></div>
            <div class="durum-text">
                Durum: <strong><?= $durum ?></strong>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
