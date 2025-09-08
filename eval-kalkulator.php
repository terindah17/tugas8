<?php
// eval-kalkulator.php
$result = null; $err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // batasi operator agar tidak disalahgunakan
    $allowed = ['+','-','*','/','%','**'];
    $a  = $_POST['a'] ?? '0';
    $b  = $_POST['b'] ?? '0';
    $op = $_POST['op'] ?? '+';

    if (!in_array($op, $allowed, true)) {
        $err = 'Operator tidak diizinkan';
    } else {
        $expr = '(' . (float)$a . ') ' . $op . ' (' . (float)$b . ')';
        if ($op === '/' && (float)$b == 0) $err = 'Tidak bisa bagi 0';
        elseif ($op === '%' && (float)$b == 0) $err = 'Tidak bisa mod 0';
        else {
            // HANYA untuk demo
            $result = @eval("return $expr;");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Eval</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #667eea, #764ba2);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calc-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        padding: 25px;
        width: 380px;
    }
    .calc-card h3 {
        font-weight: 600;
        text-align: center;
        color: white;
        margin-bottom: 20px;
    }
    select, input {
        border-radius: 12px !important;
    }
    .btn-op {
        font-size: 18px;
        font-weight: bold;
        border-radius: 12px;
        transition: 0.2s;
    }
    .btn-op:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
    }
    .result-box {
        background: white;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin-top: 15px;
    }
    .error-box {
        background: #ff4d4d;
        color: white;
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        margin-top: 15px;
        font-weight: 500;
    }
</style>
</head>
<body>
<div class="calc-card">
    <h3>Kalkulator Eval</h3>
    <form method="post" class="text-center">
        <div class="row g-2 mb-3">
            <div class="col-5">
                <input type="number" step="any" name="a" class="form-control" placeholder="Angka 1" required>
            </div>
            <div class="col-2">
                <select name="op" class="form-select">
                    <option>+</option>
                    <option>-</option>
                    <option>*</option>
                    <option>/</option>
                    <option>%</option>
                    <option>**</option>
                </select>
            </div>
            <div class="col-5">
                <input type="number" step="any" name="b" class="form-control" placeholder="Angka 2" required>
            </div>
        </div>
        <button class="btn btn-light btn-op w-100">Hitung</button>
    </form>

    <?php if($err): ?>
        <div class="error-box"><?= $err ?></div>
    <?php endif; ?>

    <?php if($result !== null && !$err): ?>
        <div class="result-box">Hasil: <?= $result ?></div>
    <?php endif; ?>
</div>
</body>
</html>
