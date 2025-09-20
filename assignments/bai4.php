<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

if (!isset($_SESSION['numbers'])) {
  $_SESSION['numbers'] = [];
}

$message = '';
$finished = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $num = isset($_POST['num']) ? (int)$_POST['num'] : 0;

  if ($num === 0) {
    $finished = true;
    $message = "Bạn đã nhập số 0 → chương trình dừng lại.";
  } else {
    $_SESSION['numbers'][] = $num;
    $message = "Bạn vừa nhập số: $num";
  }
}

if ($finished) {
  $allNumbers = $_SESSION['numbers'];
  session_destroy();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bài 4</title>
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
    <h2>BÀI 4: NHẬP SỐ CHO ĐẾN KHI GẶP 0</h2>
    <?php if (!$finished) { ?>
      <form method="post" class="section">
        <div class="form-group">
          <label for="num">Nhập số:</label>
          <input type="number" id="num" name="num" required>
        </div>
        <button type="submit" class="btn">Gửi</button>
      </form>
    <?php } ?>

    <?php if ($message) { ?>
      <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <?php if ($finished) { ?>
      <div class="section">
        <pre><?php
              if (!empty($allNumbers)) {
                echo "Các số bạn đã nhập: " . implode(', ', $allNumbers);
              } else {
                echo "Bạn chưa nhập số nào trước khi nhập 0.";
              }
              ?></pre>
      </div>
    <?php } ?>
  </div>
</body>

</html>