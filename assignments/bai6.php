<?php
header('Content-Type: text/html; charset=UTF-8');

function factorial($n)
{
  if ($n < 0) return null;
  if ($n == 0 || $n == 1) return 1;

  $result = 1;
  for ($i = 2; $i <= $n; $i++) {
    $result *= $i;
  }
  return $result;
}

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = isset($_POST['n']) ? (int)$_POST['n'] : 0;

  if ($n < 0) {
    $error = "Vui lòng nhập số nguyên không âm.";
  } elseif ($n > 20) {
    $error = "Giá trị n quá lớn (n ≤ 20) để tránh tràn số trong PHP.";
  } else {
    $result = factorial($n);
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bài 6</title>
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
    <h2>BÀI 6: TÍNH n! = n(n-1)!</h2>
    <form method="post" class="section">
      <div class="form-group">
        <label for="n">Nhập n:</label>
        <input type="number" id="n" name="n"
          value="<?php echo isset($_POST['n']) ? htmlspecialchars($_POST['n']) : '5' ?>"
          min="0" max="20" required>
      </div>
      <button type="submit" class="btn">Tính n!</button>
    </form>

    <?php if ($error) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($result !== null) { ?>
      <div class="success">
        <?php echo $_POST['n'] . "! = " . $result; ?>
      </div>
    <?php } ?>
  </div>
</body>

</html>