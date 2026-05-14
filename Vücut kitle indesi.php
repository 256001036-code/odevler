<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vücut Kitle İndeksi (VKİ) Hesaplama</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        button:hover {
            background-color: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
        }
        .zayif { background-color: #ffc107; color: #fff; }
        .normal { background-color: #28a745; color: #fff; }
        .fazla-kilolu { background-color: #fd7e14; color: #fff; }
        .obez { background-color: #dc3545; color: #fff; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h2>VKİ Hesaplama</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="boy">Boyunuz (cm):</label>
            <input type="number" id="boy" name="boy" step="any" required placeholder="Örn: 175" value="<?php echo isset($_POST['boy']) ? htmlspecialchars($_POST['boy']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="kilo">Kilonuz (kg):</label>
            <input type="number" id="kilo" name="kilo" step="any" required placeholder="Örn: 70" value="<?php echo isset($_POST['kilo']) ? htmlspecialchars($_POST['kilo']) : ''; ?>">
        </div>
        <button type="submit" name="hesapla">Hesapla</button>
    </form>

    <?php
    if (isset($_POST['hesapla'])) {
        $boy_cm = floatval($_POST['boy']);
        $kilo = floatval($_POST['kilo']);

        if ($boy_cm > 0 && $kilo > 0) {
            // Boyu metreye çevir
            $boy_m = $boy_cm / 100;
            // VKİ formülü: Kilo / (Boy * Boy)
            $vki = $kilo / ($boy_m * $boy_m);
            $vki = round($vki, 2);

            $durum = "";
            $class = "";

            if ($vki < 18.5) {
                $durum = "Zayıf";
                $class = "zayif";
            } elseif ($vki >= 18.5 && $vki < 24.9) {
                $durum = "Normal";
                $class = "normal";
            } elseif ($vki >= 25 && $vki < 29.9) {
                $durum = "Fazla Kilolu";
                $class = "fazla-kilolu";
            } else {
                $durum = "Obez";
                $class = "obez";
            }

            echo "<div class='result $class'>";
            echo "VKİ Değeriniz: <strong>" . $vki . "</strong><br>";
            echo "Durumunuz: <strong>" . $durum . "</strong>";
            echo "</div>";
        } else {
            echo "<div class='result error'>Lütfen sıfırdan büyük geçerli değerler giriniz.</div>";
        }
    }
    ?>
</div>

</body>
</html>
