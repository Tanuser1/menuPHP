<?php
header('Content-Type: text/html; charset=UTF-8');

$resultA = null;
$resultB = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = isset($_POST['n']) ? (int)$_POST['n'] : 0;

  if ($n < 1) {
    $error = "Giá trị n phải lớn hơn 0";
  } elseif ($n > 1000000) {
    $error = "Giá trị n quá lớn, vui lòng nhập nhỏ hơn 1,000,000";
  } else {
    $sumA = 0.0;
    for ($i = 1; $i <= $n; $i++) {
      $sumA += $i / ($i + 1);
    }
    $resultA = $sumA;

    $sumB = 0.0;
    $j = 1;
    while (true) {
      $denominator = $j + 1;
      $term = 1 / $denominator;
      if ($term <= 0.0001) break;
      $sumB += $term;
      $j += 2;
    }
    $resultB = $sumB;
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bài 2</title>
  <link rel="stylesheet" href="../style.css" />
  <style>
    body {
      font-family: Segoe UI, Tahoma, Verdana, sans-serif;
      padding: 16px;
      line-height: 1.5
    }

    .card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 16px;
      max-width: 720px;
      margin: 0 auto;
      background: #fff
    }

    h2 {
      color: #111;
      text-align: center
    }

    .section {
      margin-top: 16px
    }

    .problem {
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 12px
    }

    .form-group {
      margin-top: 12px
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600
    }

    input[type="number"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      box-sizing: border-box
    }

    .btn {
      margin-top: 12px;
      background: cyan;
      color: #003344;
      border: none;
      padding: 10px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold
    }

    .btn:hover {
      background: #00bcd4;
      color: #002833
    }

    .error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
      padding: 8px 12px;
      border-radius: 6px;
      margin-top: 8px
    }

    .success {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #166534;
      padding: 8px 12px;
      border-radius: 6px;
      margin-top: 8px
    }

    pre {
      white-space: pre-wrap;
      word-break: break-word;
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 12px
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>BÀI 2: TÍNH TỔNG CÁC CHUỖI SỐ</h2>

    <div class="problem section">
      <strong>Đề bài</strong><br />
      a) Tính tổng: T = 1/2 + 2/3 + 3/4 + ... + n/(n+1)<br />
      b) Tính tổng: T = 1/2 + 1/4 + 1/6 + ...
    </div>

    <form method="post" class="section">
      <div class="form-group">
        <label for="n">Nhập n:</label>
        <input type="number" id="n" name="n"
          value="<?= isset($_POST['n']) ? htmlspecialchars($_POST['n']) : '10' ?>"
          min="1" max="1000000" required>
      </div>
      <button type="submit" class="btn">Tính toán</button>
    </form>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($resultA !== null && $resultB !== null && empty($error)): ?>
      <div class="success">Kết quả tính toán</div>
      <div class="section">
        <pre><?php
              $n = (int)$_POST['n'];
              echo "a) T = 1/2 + 2/3 + ... + n/(n+1)\n";
              echo "   Với n = {$n} → Tổng = {$resultA}\n\n";
              echo "b) T = 1/2 + 1/4 + 1/6 + ...\n";
              echo "Tổng = {$resultB}\n";
              ?></pre>
      </div>
    <?php endif; ?>
  </div>
</body>

</html>