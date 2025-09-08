<?php
if ($_POST) {
    $a = explode(',', $_POST['a']);
    $b = explode(',', $_POST['b']);

    $hasil = array_map(function($x, $y) {
        return $x + $y;
    }, $a, $b);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Array Map</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 20px;
            width: 420px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.25);
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            font-weight: bold;
            color: #fff;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
        }
        button {
            margin-top: 12px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            background: #4facfe;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #00c6ff;
            transform: scale(1.05);
        }
        h3 {
            margin-top: 20px;
            background: white;
            padding: 12px;
            border-radius: 12px;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Array Map</h2>
        <form method="post">
            <input type="text" name="a" placeholder="Array 1 (contoh: 1,2,3)" required>
            <input type="text" name="b" placeholder="Array 2 (contoh: 4,5,6)" required>
            <button type="submit">Hitung Penjumlahan</button>
        </form>
        <?php if (isset($hasil)): ?>
            <h3>Hasil: <?= implode(', ', $hasil) ?></h3>
        <?php endif; ?>
    </div>
</body>
</html>
