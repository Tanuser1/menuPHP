<?php
header('Content-Type: text/html; charset=UTF-8');

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $input = isset($_POST['arr']) ? $_POST['arr'] : '';
  $numbers = array_map('intval', explode(',', $input));

  if (count($numbers) != 10) {
    $error = "Vui lòng nhập đúng 10 số nguyên, cách nhau bằng dấu phẩy.";
  } else {
    $countPositive = 0;
    $countNegative = 0;

    foreach ($numbers as $num) {
      if ($num > 0) $countPositive++;
      elseif ($num < 0) $countNegative++;
    }

    $result = [
      'numbers' => $numbers,
      'positive' => $countPositive,
      'negative' => $countNegative
    ];
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bài 8</title>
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

    input[type="text"] {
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
    <h2>BÀI 8: ĐẾM PHẦN TỬ ÂM & DƯƠNG</h2>
    <form method="post" class="section">
      <div class="form-group">
        <label for="arr">Nhập 10 số nguyên (cách nhau bằng dấu phẩy):</label>
        <input type="text" id="arr" name="arr"
          value="<?php echo isset($_POST['arr']) ? htmlspecialchars($_POST['arr']) : '1,-2,3,-4,5,6,-7,8,-9,10' ?>"
          required>
      </div>
      <button type="submit" class="btn">Đếm</button>
    </form>

    <?php if (!empty($error)) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($result) { ?>
      <div class="success">Kết quả:</div>
      <div class="section">
        <pre><?php
              echo "Mảng: " . implode(', ', $result['numbers']) . "\n";
              echo "Số phần tử dương: " . $result['positive'] . "\n";
              echo "Số phần tử âm: " . $result['negative'];
              ?></pre>
      </div>
    <?php } ?>
  </div>
</body>

</html>