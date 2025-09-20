<?php
header('Content-Type: text/html; charset=UTF-8');

function isPerfectNumber($n)
{
  if ($n < 2) return false;
  $sum = 1;
  for ($i = 2; $i <= sqrt($n); $i++) {
    if ($n % $i == 0) {
      $sum += $i;
      if ($i != $n / $i) {
        $sum += $n / $i;
      }
    }
  }
  return $sum == $n;
}

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $num = isset($_POST['num']) ? (int)$_POST['num'] : 0;

  if ($num < 1) {
    $error = "Vui lòng nhập số nguyên dương lớn hơn 0.";
  } else {
    $result = isPerfectNumber($num);
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bài 5</title>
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
    <h2>BÀI 5: KIỂM TRA SỐ HOÀN HẢO</h2>
    <form method="post" class="section">
      <div class="form-group">
        <label for="num">Nhập số nguyên dương:</label>
        <input type="number" id="num" name="num"
          value="<?php echo isset($_POST['num']) ? htmlspecialchars($_POST['num']) : '6' ?>"
          min="1" required>
      </div>
      <button type="submit" class="btn">Kiểm tra</button>
    </form>

    <?php if ($error) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($result !== null) { ?>
      <div class="success">
        <?php
        if ($result) {
          echo "✅ " . $_POST['num'] . " là số hoàn hảo!";
        } else {
          echo "❌ " . $_POST['num'] . " không phải là số hoàn hảo.";
        }
        ?>
      </div>
    <?php } ?>
  </div>
</body>

</html>