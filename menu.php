<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Website - Nguyễn Minh Tân</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <div class="container">
    <div class="header">
      <div class="header-background">
        <div class="header-content">
          <div class="personal-info">
            <div class="info-item">
              <span class="info-label">Họ tên:</span>
              <span class="info-value">Nguyễn Minh Tân</span>
            </div>
            <div class="info-item">
              <span class="info-label">Khoa:</span>
              <span class="info-value">Công nghệ thông tin</span>
            </div>
            <div class="info-item">
              <span class="info-label">Lớp:</span>
              <span class="info-value">CNTT1</span>
            </div>
            <div class="info-item">
              <span class="info-label">Khóa:</span>
              <span class="info-value">K63</span>
            </div>
          </div>
          <div class="search-section">
            <input
              type="text"
              placeholder="Tìm kiếm..."
              class="search-input" />
          </div>
        </div>
      </div>
    </div>

    <div class="nav">
      <div class="nav-content">
        <ul class="nav-list">
          <li><a href="#" onclick="showContent('home')">Trang chủ</a></li>
          <li><a href="#" onclick="showContent('html')">HTML</a></li>
          <li><a href="#" onclick="showContent('css')">CSS</a></li>
          <li><a href="#" onclick="showContent('php')">PHP</a></li>
          <li>
            <a href="#" onclick="showContent('javascript')">JavaScript</a>
          </li>
          <li>
            <a href="https://www.w3schools.com/">W3Schools</a>
          </li>
          <li>
            <a href="https://hocwebchuan.com/">Hocwebchuan</a>
          </li>
        </ul>
      </div>
    </div>

    <div class="welcome-section">
      <h1 class="welcome-title">
        Chào mừng bạn đến với website tìm hiểu về lập trình web
      </h1>
    </div>

    <div class="bodyContainer">
      <div id="leftDrawer">
        <div class="exercise-item" onclick="showExercise(1)">
          <h3>Bài 1</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(2)">
          <h3>Bài 2</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(3)">
          <h3>Bài 3</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(4)">
          <h3>Bài 4</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(5)">
          <h3>Bài 5</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(6)">
          <h3>Bài 6</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(7)">
          <h3>Bài 7</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(8)">
          <h3>Bài 8</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(9)">
          <h3>Bài 9</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(10)">
          <h3>Bài 10</h3>
        </div>
        <div class="exercise-item" onclick="showExercise(11)">
          <h3>Bài 11</h3>
        </div>
      </div>

      <div id="rightDrawer">
        <div class="content-header">
          <div class="top-bar dark-blue">
            <div class="left-section">
              <span class="menu-icon">☰</span>
              <span class="site-name">FREE UTS</span>
            </div>
            <div class="right-section">
              <span class="search-icon">🔍</span>
              <span class="menu-icon">☰</span>
            </div>
          </div>

          <div class="nav-bar blue">
            <ul class="nav-items">
              <li class="active"><a href="#">Lập trình</a></li>
              <li><a href="#">WordPress</a></li>
              <li><a href="#">Hosting</a></li>
              <li><a href="#">Thủ thuật</a></li>
              <li><a href="#">Tin học</a></li>
              <li><a href="#">Môn học</a></li>
            </ul>
          </div>

          <div class="language-bar orange">
            <div class="lang-buttons">
              <button>C / C++</button>
              <button>Giải thuật</button>
              <button>HTML / CSS</button>
              <button>Javascript</button>
              <button>jQuery</button>
              <button>Bootstrap</button>
              <button>PHP</button>
              <button>Java</button>
              <button>Python</button>
              <button>C#</button>
            </div>
          </div>

          <div class="breadcrumbs">
            <span style="color: blue;">Home</span> > <span style="color: blue;">Web Backend</span> > <span style="color: black;">PHP</span>
          </div>
        </div>

        <div class="main-content">
          <div id="welcome-content">
            <h1 class="main-title">Tự Học PHP</h1>
            <p class="description">
              Danh sách các bài viết trong chuyên mục Tự Học PHP, đây là những
              bài viết mới nhất được cập nhật trong mục PHP.
            </p>
            <p class="content-text">
              PHP là một ngôn ngữ lập trình phía Server dùng để xây dựng các
              ứng dụng Website. Điểm mạnh của PHP là tính dễ học, dễ sử dụng,
              có cộng đồng lớn và tài liệu phong phú. PHP được sử dụng rộng
              rãi trong việc phát triển web, từ các website đơn giản đến các
              ứng dụng web phức tạp.
            </p>
          </div>

          <!-- Nội dung HTML -->
          <div id="html-content" class="nav-content-section" style="display: none;">
            <h2>HTML - Ngôn ngữ đánh dấu siêu văn bản</h2>
            <p>HTML (HyperText Markup Language) là ngôn ngữ đánh dấu chuẩn để tạo các trang web và ứng dụng web.</p>

            <h3>Các khái niệm cơ bản:</h3>
            <ul>
              <li><strong>Thẻ (Tags):</strong> Các phần tử cấu trúc cơ bản của HTML</li>
              <li><strong>Thuộc tính (Attributes):</strong> Cung cấp thông tin bổ sung cho thẻ</li>
              <li><strong>Phần tử (Elements):</strong> Bao gồm thẻ mở, nội dung và thẻ đóng</li>
              <li><strong>DOM (Document Object Model):</strong> Cấu trúc cây của tài liệu HTML</li>
            </ul>
          </div>

          <!-- Nội dung CSS -->
          <div id="css-content" class="nav-content-section" style="display: none;">
            <h2>CSS - Cascading Style Sheets</h2>
            <p>CSS là ngôn ngữ được sử dụng để mô tả giao diện của tài liệu HTML. CSS kiểm soát layout, màu sắc, font chữ và các yếu tố thiết kế khác.</p>

            <h3>3 cách sử dụng CSS:</h3>
            <ul>
              <li><strong>Inline CSS:</strong> Viết trực tiếp trong thuộc tính style</li>
              <li><strong>Internal CSS:</strong> Viết trong thẻ &lt;style&gt; ở phần &lt;head&gt;</li>
              <li><strong>External CSS:</strong> Viết trong file .css riêng biệt</li>
            </ul>
            <h3>CSS Box Model:</h3>
            <ul>
              <li><strong>Content:</strong> Nội dung thực tế</li>
              <li><strong>Padding:</strong> Khoảng cách giữa content và border</li>
              <li><strong>Border:</strong> Đường viền</li>
              <li><strong>Margin:</strong> Khoảng cách với các phần tử khác</li>
            </ul>
          </div>

          <!-- Nội dung PHP -->
          <div id="php-content" class="nav-content-section" style="display: none;">
            <h2>PHP - Ngôn ngữ lập trình Server-side</h2>
            <p>PHP (PHP: Hypertext Preprocessor) là ngôn ngữ lập trình được thiết kế đặc biệt cho phát triển web và có thể nhúng vào HTML.</p>

            <h3>Đặc điểm của PHP:</h3>
            <ul>
              <li><strong>Open Source:</strong> Miễn phí và mã nguồn mở</li>
              <li><strong>Cross-platform:</strong> Chạy trên nhiều hệ điều hành</li>
              <li><strong>Server-side:</strong> Xử lý trên server trước khi gửi về client</li>
              <li><strong>Dynamic:</strong> Tạo nội dung web động</li>
              <li><strong>Database friendly:</strong> Kết nối dễ dàng với database</li>
            </ul>
            <h3>Các chủ đề quan trọng trong PHP:</h3>
            <ul>
              <li><strong>Variables & Data Types:</strong> Biến và kiểu dữ liệu</li>
              <li><strong>Control Structures:</strong> Cấu trúc điều khiển</li>
              <li><strong>Functions:</strong> Hàm</li>
              <li><strong>Arrays:</strong> Mảng</li>
              <li><strong>OOP:</strong> Lập trình hướng đối tượng</li>
              <li><strong>Database:</strong> Kết nối và xử lý database</li>
              <li><strong>Sessions & Cookies:</strong> Quản lý phiên</li>
              <li><strong>File Handling:</strong> Xử lý file</li>
            </ul>
          </div>

          <!-- Nội dung JavaScript -->
          <div id="javascript-content" class="nav-content-section" style="display: none;">
            <h2>JavaScript - Ngôn ngữ lập trình Client-side</h2>
            <p>JavaScript là ngôn ngữ lập trình được sử dụng để tạo ra các trang web tương tác và động. Nó chạy trực tiếp trên trình duyệt web của người dùng.</p>

            <h3>Đặc điểm của JavaScript:</h3>
            <ul>
              <li><strong>Interpreted Language:</strong> Không cần biên dịch</li>
              <li><strong>Client-side:</strong> Chạy trên trình duyệt</li>
              <li><strong>Dynamic:</strong> Có thể thay đổi nội dung HTML và CSS</li>
              <li><strong>Event-driven:</strong> Phản ứng với các sự kiện người dùng</li>
              <li><strong>Object-oriented:</strong> Hỗ trợ lập trình hướng đối tượng</li>
            </ul>
            <h3>Các khái niệm quan trọng:</h3>
            <ul>
              <li><strong>DOM Manipulation:</strong> Thao tác với HTML elements</li>
              <li><strong>Event Handling:</strong> Xử lý sự kiện người dùng</li>
              <li><strong>AJAX:</strong> Giao tiếp bất đồng bộ với server</li>
              <li><strong>JSON:</strong> Định dạng dữ liệu</li>
              <li><strong>Promises & Async/Await:</strong> Xử lý bất đồng bộ</li>
              <li><strong>ES6+ Features:</strong> Các tính năng mới của JavaScript</li>
            </ul>
          </div>

          <div
            id="exercise-11"
            class="login-register-container"
            style="display: none">
            <div class="form-container">
              <div class="facebook-login-btn-container">
                <button class="facebook-login-btn">
                  <span class="facebook-icon">f</span>
                  Login with Facebook
                </button>
              </div>

              <div class="forms-wrapper">
                <div class="login-form">
                  <h3 class="title-form">Login</h3>
                  <form>
                    <div class="form-group">
                      <label class="form-label">Username</label>
                      <input type="text" class="form-input" />
                    </div>
                    <div class="form-group">
                      <label class="form-label">Password</label>
                      <input type="password" class="form-input" />
                    </div>
                    <div class="form-group">
                      <label class="checkbox-label">
                        <input type="checkbox" />
                        Remember Me
                      </label>
                    </div>
                    <button type="submit" class="login-btn">Log In</button>
                  </form>
                </div>

                <div class="register-form">
                  <h3 class="title-form">Signup for New Account?</h3>
                  <form>
                    <div class="form-group">
                      <label class="form-label">User Name</label>
                      <input type="text" class="form-input" />
                    </div>
                    <div class="form-group">
                      <label class="form-label">User Email *</label>
                      <input type="email" class="form-input" required />
                    </div>
                    <div class="form-row">
                      <div class="form-group form-group-half-1">
                        <label class="form-label">Select title</label>
                        <select class="form-input">
                          <option>Mr.</option>
                          <option>Mrs.</option>
                          <option>Ms.</option>
                        </select>
                      </div>
                      <div class="form-group form-group-half-2">
                        <label class="form-label">Full name * BLOCK letters</label>
                        <input type="text" class="form-input" required />
                      </div>
                    </div>

                    <div class="company-section">
                      <h3 class="section-title">Company details</h3>
                      <p class="section-hint">
                        Provide detail about your company
                      </p>
                      <div class="form-group">
                        <label class="form-label">Company name</label>
                        <input type="text" class="form-input" />
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="checkbox-label">
                        <input type="checkbox" />
                        I am agree with registration
                      </label>
                    </div>
                    <button type="submit" class="register-btn">
                      Register
                    </button>
                  </form>
                </div>
              </div>
            </div>
            <hr />
          </div>

          <div
            id="loading-spinner"
            style="display: none; text-align: center; padding: 50px">
            <div
              style="
                  width: 40px;
                  height: 40px;
                  border: 4px solid #f3f3f3;
                  border-top: 4px solid #3498db;
                  border-radius: 50%;
                  animation: spin 1s linear infinite;
                  margin: 0 auto;
                "></div>
            <p style="margin-top: 20px; color: #666">Đang tải...</p>
          </div>
          <iframe
            id="exercise-frame"
            style="
                display: none;
                width: 100%;
                min-height: calc(100vh - 200px);
                border: none;
              "
            onload="hideLoading()"></iframe>
        </div>
      </div>
    </div>
  </div>

  <script>
    function showContent(contentType) {
      const allSections = [
        'welcome-content', 'html-content', 'css-content', 'php-content',
        'javascript-content', 'w3schools-content', 'hocwebchuan-content'
      ];

      allSections.forEach(sectionId => {
        const section = document.getElementById(sectionId);
        if (section) {
          section.style.display = 'none';
        }
      });

      const exerciseFrame = document.getElementById("exercise-frame");
      const exercise11 = document.getElementById("exercise-11");
      if (exerciseFrame) exerciseFrame.style.display = "none";
      if (exercise11) exercise11.style.display = "none";
      if (exerciseFrame) exerciseFrame.src = "";

      document.querySelectorAll(".exercise-item").forEach((item) => {
        item.classList.remove("active");
      });
      switch (contentType) {
        case "home":
          const titleElement = document.querySelector(".welcome-title");
          if (titleElement) {
            titleElement.textContent = "Chào mừng bạn đến với website tìm hiểu về lập trình web";
          }
          const welcomeContent = document.getElementById("welcome-content");
          if (welcomeContent) {
            welcomeContent.style.display = "block";
          }
          break;

        case "html":
          document.getElementById("html-content").style.display = "block";
          break;

        case "css":
          document.getElementById("css-content").style.display = "block";
          break;

        case "php":
          document.getElementById("php-content").style.display = "block";
          break;

        case "javascript":
          document.getElementById("javascript-content").style.display = "block";
          break;

        case "w3schools":
          document.getElementById("w3schools-content").style.display = "block";
          break;

        case "hocwebchuan":
          document.getElementById("hocwebchuan-content").style.display = "block";
          break;

        default:
          const defaultWelcome = document.getElementById("welcome-content");
          if (defaultWelcome) {
            defaultWelcome.style.display = "block";
          }
      }
    }

    function showExercise(exerciseNumber) {
      const allSections = [
        'welcome-content', 'html-content', 'css-content', 'php-content',
        'javascript-content', 'w3schools-content', 'hocwebchuan-content'
      ];

      allSections.forEach(sectionId => {
        const section = document.getElementById(sectionId);
        if (section) {
          section.style.display = 'none';
        }
      });

      const exerciseFrame = document.getElementById("exercise-frame");
      const exercise11 = document.getElementById("exercise-11");
      const loadingSpinner = document.getElementById("loading-spinner");
      if (exerciseFrame) exerciseFrame.style.display = "none";
      if (exercise11) exercise11.style.display = "none";
      if (loadingSpinner) loadingSpinner.style.display = "none";

      document.querySelectorAll(".exercise-item").forEach((item) => {
        item.classList.remove("active");
      });

      const items = document.querySelectorAll("#leftDrawer .exercise-item");
      if (items[exerciseNumber - 1]) {
        items[exerciseNumber - 1].classList.add("active");
      }

      if (exerciseNumber === 11) {
        if (window.Bai11Functions && window.Bai11Functions.showExercise11) {
          window.Bai11Functions.showExercise11();
        } else {
          if (exercise11) exercise11.style.display = "block";
        }
      } else {
        if (loadingSpinner) loadingSpinner.style.display = "block";
        if (exerciseFrame) exerciseFrame.src = `assignments/bai${exerciseNumber}.php`;
      }
    }

    function hideLoading() {
      const loadingSpinner = document.getElementById("loading-spinner");
      const exerciseFrame = document.getElementById("exercise-frame");
      if (loadingSpinner) loadingSpinner.style.display = "none";
      if (exerciseFrame) exerciseFrame.style.display = "block";
    }

    document.addEventListener("DOMContentLoaded", function() {
      const exerciseItems = document.querySelectorAll(".exercise-item");
      exerciseItems.forEach((item) => {
        item.addEventListener("mouseenter", function() {
          this.style.transform = "translateX(5px)";
        });

        item.addEventListener("mouseleave", function() {
          this.style.transform = "translateX(0)";
        });
      });
    });
  </script>

  <script src="assignments/validate11.js"></script>

  <footer>
    <div class="footer-column">
      <h3>Trang Web Của Bạn</h3>
      <p>Chào mừng bạn đến với trang web lập trình sáng tạo!</p>
    </div>

    <div class="footer-column">
      <h3>Liên Kết</h3>
      <ul>
        <li><a href="#">Trang Chủ</a></li>
        <li><a href="#">Bài Tập</a></li>
        <li><a href="#">Giới Thiệu</a></li>
        <li><a href="#">Liên Hệ</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>Liên Hệ</h3>
      <p>Email: ttannn1104@gmail.com</p>
      <p>Điện thoại: </p>
      <p>Nam Định, Việt Nam</p>
    </div>

    <div class="footer-column">
      <h3>Đăng Ký Nhận Booking :))</h3>
      <form>
        <input type="email" placeholder="Email">
        <button type="submit">Đăng Ký</button>
      </form>
    </div>
  </footer>

  <div class="copyright">
    © 2025 Trang Web lập trình PHP . All Rights Reserved.
  </div>
</body>

</html>