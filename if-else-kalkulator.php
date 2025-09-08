<?php
// if-else-kalkulator.php
$result = null; $err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a  = isset($_POST['a']) ? (float)$_POST['a'] : 0;
    $b  = isset($_POST['b']) ? (float)$_POST['b'] : 0;
    $op = $_POST['op'] ?? '+';

    if ($op === '+') {
        $result = $a + $b;
    } elseif ($op === '-') {
        $result = $a - $b;
    } elseif ($op === '*') {
        $result = $a * $b;
    } elseif ($op === '/') {
        if ($b == 0) $err = 'Tidak bisa bagi 0';
        else $result = $a / $b;
    } elseif ($op === '%') {
        if ($b == 0) $err = 'Tidak bisa mod 0';
        else $result = $a % $b;
    } elseif ($op === '**') {
        $result = $a ** $b;
    } else {
        $err = 'Operator tidak dikenali';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator If Else</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #fff;
            padding: 30px 25px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
        }
        input, select {
            width: calc(100% - 20px);
            padding: 12px 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
        }
        input:focus, select:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37,117,252,0.3);
            outline: none;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
        .error {
            margin-top: 15px;
            color: #e74c3c;
            font-weight: bold;
        }
        .result {
            margin-top: 15px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            color: #2c3e50;
            font-weight: bold;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator (if / else if)</h2>
        <form method="post">
            <input type="text" name="a" placeholder="Angka 1" required>
            <select name="op">
                <option>+</option><option>-</option><option>*</option>
                <option>/</option><option>%</option><option>**</option>
            </select>
            <input type="text" name="b" placeholder="Angka 2" required>
            <button type="submit">Hitung</button>
        </form>
        <?php if($err): ?>
            <div class="error"><?= $err ?></div>
        <?php endif; ?>
        <?php if($result !== null): ?>
            <div class="result">Hasil: <?= $result ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
