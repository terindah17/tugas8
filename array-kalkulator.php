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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #36d1dc, #5b86e5); /* biru toska → biru tua */
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calc-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        padding: 25px;
        width: 450px;
        text-align: center;
    }
    h2 {
        color: white;
        font-weight: 600;
        margin-bottom: 20px;
    }
    input {
        border-radius: 12px !important;
        margin-bottom: 12px;
    }
    .btn-calc {
        border-radius: 12px;
        font-weight: 600;
        transition: 0.2s;
    }
    .btn-calc:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
    }
    .result-box {
        background: white;
        border-radius: 12px;
        padding: 12px;
        margin-top: 15px;
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }
</style>
</head>
<body>
<div class="calc-card">
    <h2>Kalkulator Array Map</h2>
    <form method="post">
        <input type="text" name="a" class="form-control" placeholder="Angka array 1 (contoh: 1,2,3)" required>
        <input type="text" name="b" class="form-control" placeholder="Angka array 2 (contoh: 4,5,6)" required>
        <button type="submit" class="btn btn-light btn-calc w-100">Hitung Penjumlahan</button>
    </form>
    <?php if (isset($hasil)): ?>
        <div class="result-box">
            Hasil: <?= implode(', ', $hasil) ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
