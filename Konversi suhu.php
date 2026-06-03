<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Konversi Suhu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🌡️ Konversi Suhu</h1>
            
            <?php
            $suhu = "";
            $from_unit = "Celsius";
            $to_unit = "Fahrenheit";
            $hasil = "";
            $error = "";
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $suhu = $_POST['suhu'] ?? "";
                $from_unit = $_POST['from_unit'] ?? "Celsius";
                $to_unit = $_POST['to_unit'] ?? "Fahrenheit";
                
                if (is_numeric($suhu)) {
                    $suhu = floatval($suhu);
                    
                    // Konversi ke Celsius terlebih dahulu
                    $celsius = 0;
                    switch ($from_unit) {
                        case "Celsius":
                            $celsius = $suhu;
                            break;
                        case "Fahrenheit":
                            $celsius = ($suhu - 32) * 5/9;
                            break;
                        case "Kelvin":
                            $celsius = $suhu - 273.15;
                            break;
                        case "Reamur":
                            $celsius = $suhu * 5/4;
                            break;
                    }
                    
                    // Konversi dari Celsius ke unit tujuan
                    switch ($to_unit) {
                        case "Celsius":
                            $hasil = $celsius;
                            break;
                        case "Fahrenheit":
                            $hasil = ($celsius * 9/5) + 32;
                            break;
                        case "Kelvin":
                            $hasil = $celsius + 273.15;
                            break;
                        case "Reamur":
                            $hasil = $celsius * 4/5;
                            break;
                    }
                    
                    $hasil = round($hasil, 2);
                } else {
                    $error = "❌ Masukkan nilai suhu yang valid!";
                }
            }
            ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="suhu">Masukkan Nilai Suhu:</label>
                    <input type="text" name="suhu" id="suhu" value="<?php echo htmlspecialchars($suhu); ?>" 
                           placeholder="Contoh: 100" required>
                </div>
                
                <div class="form-group">
                    <label>Konversi Dari:</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="from_unit" value="Celsius" 
                                   <?php echo $from_unit == "Celsius" ? "checked" : ""; ?>> Celsius
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="from_unit" value="Fahrenheit" 
                                   <?php echo $from_unit == "Fahrenheit" ? "checked" : ""; ?>> Fahrenheit
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="from_unit" value="Kelvin" 
                                   <?php echo $from_unit == "Kelvin" ? "checked" : ""; ?>> Kelvin
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="from_unit" value="Reamur" 
                                   <?php echo $from_unit == "Reamur" ? "checked" : ""; ?>> Reamur
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Konversi Ke:</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="to_unit" value="Celsius" 
                                   <?php echo $to_unit == "Celsius" ? "checked" : ""; ?>> Celsius
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="to_unit" value="Fahrenheit" 
                                   <?php echo $to_unit == "Fahrenheit" ? "checked" : ""; ?>> Fahrenheit
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="to_unit" value="Kelvin" 
                                   <?php echo $to_unit == "Kelvin" ? "checked" : ""; ?>> Kelvin
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="to_unit" value="Reamur" 
                                   <?php echo $to_unit == "Reamur" ? "checked" : ""; ?>> Reamur
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn">🔄 Konversi</button>
            </form>
            
            <?php if ($hasil !== "" && !$error): ?>
                <div class="result">
                    <h2>Hasil Konversi:</h2>
                    <div class="result-box">
                        <?php echo $suhu; ?> <?php echo $from_unit; ?> = 
                        <span class="result-value"><?php echo $hasil; ?></span> <?php echo $to_unit; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="info">
                <h3>📌 Rumus Konversi:</h3>
                <ul>
                    <li>Celsius ke Fahrenheit: (°C × 9/5) + 32</li>
                    <li>Celsius ke Kelvin: °C + 273.15</li>
                    <li>Celsius ke Reamur: °C × 4/5</li>
                    <li>Fahrenheit ke Celsius: (°F − 32) × 5/9</li>
                    <li>Kelvin ke Celsius: K − 273.15</li>
                    <li>Reamur ke Celsius: °Ré × 5/4</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>