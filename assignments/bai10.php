<?php
header('Content-Type: text/html; charset=UTF-8');

class Person
{
  protected $name;
  protected $dob;
  protected $hometown;

  public function __construct($name, $dob, $hometown)
  {
    $this->name = $name;
    $this->dob = $dob;
    $this->hometown = $hometown;
  }

  public function getInfo()
  {
    return [
      'Họ tên' => $this->name,
      'Ngày sinh' => $this->dob,
      'Quê quán' => $this->hometown
    ];
  }
}

class SinhVien extends Person
{
  private $class;

  public function __construct($name, $dob, $hometown, $class)
  {
    parent::__construct($name, $dob, $hometown);
    $this->class = $class;
  }

  public function getInfo()
  {
    $info = parent::getInfo();
    $info['Lớp'] = $this->class;
    return $info;
  }
}

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $dob = trim($_POST['dob']);
  $hometown = trim($_POST['hometown']);
  $class = trim($_POST['class']);

  $sv = new SinhVien($name, $dob, $hometown, $class);
  $result = $sv->getInfo();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bài 10</title>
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

    input[type="text"],
    input[type="date"] {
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
    <h2>BÀI 10: TẠO THÔNG TIN SINH VIÊN</h2>
    <form method="post" class="section">
      <div class="form-group">
        <label for="name">Họ tên:</label>
        <input type="text" id="name" name="name" required
          value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
      </div>
      <div class="form-group">
        <label for="dob">Ngày sinh:</label>
        <input type="date" id="dob" name="dob" required
          value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : '' ?>">
      </div>
      <div class="form-group">
        <label for="hometown">Quê quán:</label>
        <input type="text" id="hometown" name="hometown" required
          value="<?php echo isset($_POST['hometown']) ? htmlspecialchars($_POST['hometown']) : '' ?>">
      </div>
      <div class="form-group">
        <label for="class">Lớp:</label>
        <input type="text" id="class" name="class" required
          value="<?php echo isset($_POST['class']) ? htmlspecialchars($_POST['class']) : '' ?>">
      </div>
      <button type="submit" class="btn">Hiển thị thông tin</button>
    </form>

    <?php if ($result) { ?>
      <div class="success">Thông tin sinh viên:</div>
      <div class="section">
        <pre><?php
              foreach ($result as $key => $value) {
                echo $key . ": " . $value . "\n";
              }
              ?></pre>
      </div>
    <?php } ?>
  </div>
</body>

</html>