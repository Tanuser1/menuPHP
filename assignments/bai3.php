<?php
header('Content-Type: text/html; charset=UTF-8');

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $x = isset($_POST['x']) ? (float)$_POST['x'] : 0;
  $n = isset($_POST['n']) ? (int)$_POST['n'] : 0;

  if ($n < 1) {
    $error = "Giá trị n phải lớn hơn 0";
  } elseif ($n > 50) {
    $error = "Giá trị n không được vượt quá 50 để tránh tràn số";
  } else {
    $sum = 0;
    $i = 1;
    $factorial = 1;
    while ($i <= $n) {
      $factorial *= $i;
      $sum += pow($x, $i) / $factorial;
      $i++;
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
      background: rgba(255, 255, 255, 0.9);
    }

    h2 {
      color: black;
      text-align: center;
    }

    .form-group {
      margin-bottom: 16px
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
      font-weight: bold;
    }

    .btn:hover {
      background: #00bcd4;
      color: #002833;
    }

    .section {
      margin-top: 16px
    }

    pre {
      white-space: pre-wrap;
      word-break: break-word;
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 12px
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
  </style>
</head>

<body>
  <div class="card">
    <h2>BÀI 3: TÍNH BIỂU THỨC S(x, n)</h2>
    <form method="post" class="section">
      <div class="form-group">
        <label for="x">Nhập x:</label>
        <input type="number" step="any" id="x" name="x"
          value="<?php echo isset($_POST['x']) ? htmlspecialchars($_POST['x']) : '1' ?>" required>
      </div>
      <div class="form-group">
        <label for="n">Nhập n:</label>
        <input type="number" id="n" name="n"
          value="<?php echo isset($_POST['n']) ? htmlspecialchars($_POST['n']) : '5' ?>" min="1" max="50" required>
      </div>
      <button type="submit" class="btn">Tính S(x,n)</button>
    </form>

    <?php if ($error) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($result !== null) { ?>
      <div class="success">Kết quả tính toán:</div>
      <div class="section">
        <pre><?php
              echo "S(x, n) = x + (x²/2!) + (x³/3!) + ... + (xⁿ/n!)\n";
              echo "Với x = " . $_POST['x'] . ", n = " . $_POST['n'] . "\n";
              echo "→ Kết quả: " . $result;
              ?></pre>
      </div>
    <?php } ?>
  </div>
</body>

</html>