<?php
header('Content-Type: text/html; charset=UTF-8');

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $x = isset($_POST['x']) ? (float)$_POST['x'] : 0.0;
  $n = isset($_POST['n']) ? (int)$_POST['n'] : 0;

  if ($n < 1) {
    $error = "Giá trị n phải ≥ 1";
  } elseif ($n > 200) {
    $error = "Giá trị n quá lớn, vui lòng nhập ≤ 200";
  } else {
    $sum = 0.0;
    $term = $x; // x^1 / 1!
    for ($k = 1; $k <= $n; $k++) {
      if ($k == 1) $term = $x;
      else $term = $term * $x / $k; // x^k/k! = (x^(k-1)/(k-1)!)*x/k
      $sum += $term;
    }
    $result = $sum;
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bài 3</title>

  <!-- GỌI CSS CHUNG GIỐNG BÀI 4 -->
  <link rel="stylesheet" href="../style.css?v=<?= time() ?>" />

  <style>
    body {
      font-family: Segoe UI, Tahoma, Verdana, sans-serif;
      padding: 16px;
      line-height: 1.5;
      /* Giữ nền ảnh từ style.css, nên không cần gán background riêng ở đây */
    }

    .card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 16px;
      max-width: 720px;
      margin: 0 auto;
      background: rgba(255, 255, 255, 0.9);
      /* trong mờ để thấy nền ảnh */
      backdrop-filter: blur(2px);
      /* hiệu ứng mờ nhẹ như bài 4 */
    }

    h2 {
      color: black;
      text-align: center;
    }

    .section {
      margin-top: 16px;
    }

    .problem {
      background: rgba(249, 250, 251, 0.85);
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 12px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
    }

    input[type="number"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      box-sizing: border-box;
    }

    .btn {
      margin-top: 12px;
      background: cyan;
      color: #003344;
      border: none;
      padding: 10px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    .btn:hover {
      background: #00bcd4;
      color: #002833;
    }

    .error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
      padding: 8px 12px;
      border-radius: 6px;
      margin-top: 8px;
    }

    .success {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #166534;
      padding: 8px 12px;
      border-radius: 6px;
      margin-top: 8px;
    }

    pre {
      white-space: pre-wrap;
      word-break: break-word;
      background: rgba(249, 250, 251, 0.85);
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 12px;
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>BÀI 3: TÍNH S(x, n)</h2>

    <div class="problem section">
      <strong>Đề bài</strong><br />
      Tính: S(x, n) = x + x²/2! + x³/3! + … + xⁿ/n!
    </div>

    <form method="post" class="section">
      <div class="form-row">
        <div>
          <label for="x">Nhập x:</label>
          <input type="number" id="x" name="x" step="any"
            value="<?= isset($_POST['x']) ? htmlspecialchars($_POST['x']) : '2' ?>" required>
        </div>
        <div>
          <label for="n">Nhập n</label>
          <input type="number" id="n" name="n" min="1" max="200"
            value="<?= isset($_POST['n']) ? htmlspecialchars($_POST['n']) : '5' ?>" required>
        </div>
      </div>
      <button type="submit" class="btn">Tính toán</button>
    </form>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result !== null && empty($error)): ?>
      <div class="success">Kết quả tính toán</div>
      <div class="section">
        <pre>
<?php
      $xShow = isset($_POST['x']) ? (float)$_POST['x'] : 0.0;
      $nShow = isset($_POST['n']) ? (int)$_POST['n'] : 0;
      $val = number_format($result, 6, '.', '');
      echo "S($xShow, $nShow) = $val";
?>
        </pre>
      </div>
    <?php endif; ?>
  </div>
</body>

</html>