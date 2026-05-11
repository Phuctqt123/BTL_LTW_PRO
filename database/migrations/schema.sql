-- File: database/schema.sql
-- Chuc nang: Khoi tao database MySQL cho phan gioi thieu, FAQ va quan tri noi dung GreenNest.

DROP DATABASE IF EXISTS greennest_db;
CREATE DATABASE IF NOT EXISTS greennest_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE greennest_db;

CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  icon VARCHAR(80) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(120) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  description TEXT NOT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS faqs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_content (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  content_key VARCHAR(120) NOT NULL UNIQUE,
  content_group VARCHAR(80) NOT NULL DEFAULT 'general',
  label VARCHAR(180) NOT NULL,
  input_type ENUM('text','textarea','url') NOT NULL DEFAULT 'text',
  content_value TEXT NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO services (title, icon, description) VALUES
('Thiết kế decor cây xanh', 'fa-seedling', 'Khảo sát mặt bằng, tư vấn concept và bố trí cây cảnh cho văn phòng, nhà mẫu, showroom.'),
('Cung cấp cây nội thất', 'fa-leaf', 'Tuyển chọn cây khỏe, dáng đẹp, chậu phù hợp với phong cách hiện đại.'),
('Chăm sóc định kỳ', 'fa-hand-holding-droplet', 'Bảo dưỡng cây, cắt tỉa, bổ sung dinh dưỡng và xử lý sâu bệnh theo lịch.');

INSERT INTO products (name, category, price, image, description, is_featured) VALUES
('Bàng Singapore', 'Cây nội thất cao cấp', 1250000, 'assets/images/Screenshot 2025-12-26 172140.png', 'Tán lá lớn, dáng cây sang, phù hợp sảnh lễ tân, phòng họp và góc sofa.', 1),
('Monstera Deliciosa', 'Cây decor hiện đại', 780000, 'assets/images/Screenshot 2025-12-26 172140.png', 'Lá xẻ độc đáo, tạo điểm nhấn xanh cho studio, căn hộ và không gian sáng tạo.', 1),
('Kim Tiền chậu gốm', 'Cây phong thủy', 520000, 'assets/images/Screenshot 2025-12-26 172140.png', 'Dễ chăm sóc, phù hợp bàn làm việc, quầy tiếp tân và quà tặng doanh nghiệp.', 1);

INSERT INTO faqs (question, answer, sort_order) VALUES
('GreenNest có khảo sát trực tiếp trước khi thiết kế không?', 'Có. Đội ngũ tư vấn sẽ khảo sát ánh sáng, diện tích, luồng gió và phong cách nội thất để đề xuất loại cây, chậu và vị trí phù hợp.', 1),
('Cây có được bảo hành sau khi bàn giao không?', 'Tất cả cây trong gói decor doanh nghiệp được theo dõi sức khỏe trong 30 ngày đầu. Gói chăm sóc định kỳ có chính sách thay thế theo hợp đồng.', 2),
('Tôi có thể gửi ảnh mặt bằng để được tư vấn online không?', 'Có. Bạn có thể chuẩn bị ảnh tổng thể, kích thước khu vực và điều kiện ánh sáng để đội ngũ tư vấn phân tích phương án phù hợp.', 3);

INSERT INTO pages (slug, title, content, image) VALUES
('about', 'Giới thiệu GreenNest', 'GreenNest Landscape là công ty chuyên thiết kế và cung cấp giải pháp cây xanh cho không gian doanh nghiệp. Chúng tôi kết hợp thẩm mỹ, khoa học và dịch vụ để mang thiên nhiên vào văn phòng, showroom và căn hộ cao cấp.', 'assets/images/Screenshot 2025-12-26 172140.png')
ON DUPLICATE KEY UPDATE title = VALUES(title), content = VALUES(content), image = VALUES(image);

INSERT INTO site_content (content_key, content_group, label, input_type, content_value) VALUES
('company.name', 'Công ty', 'Tên thương hiệu', 'text', 'GreenNest Landscape'),
('company.tagline', 'Công ty', 'Khẩu hiệu', 'text', 'Cây xanh tinh tế cho không gian sống và làm việc'),
('company.phone', 'Công ty', 'Số điện thoại', 'text', '0908 246 135'),
('company.email', 'Công ty', 'Email', 'text', 'hello@greennest.vn'),
('company.address', 'Công ty', 'Địa chỉ', 'text', '128 Nguyễn Văn Hưởng, Thảo Điền, TP. Thủ Đức, TP. Hồ Chí Minh'),
('company.hours', 'Công ty', 'Giờ làm việc', 'text', 'Thứ 2 - Thứ 7: 08:00 - 18:00'),
('site.default_description', 'SEO', 'Mô tả mặc định', 'textarea', 'Website giới thiệu công ty cây cảnh, cây xanh và decor thiên nhiên cho văn phòng, showroom.'),
('about.hero_video', 'Trang giới thiệu', 'Video nền đầu trang giới thiệu', 'text', 'assets/videos/about/about-hero.m3u8'),
('nav.about', 'Điều hướng', 'Menu giới thiệu', 'text', 'Giới thiệu'),
('nav.faq', 'Điều hướng', 'Menu FAQ', 'text', 'FAQ'),
('nav.toggle', 'Điều hướng', 'Nhãn mở menu mobile', 'text', 'Mở menu'),
('footer.description', 'Footer', 'Mô tả footer', 'textarea', 'Chúng tôi mang cây xanh vào không gian sống và làm việc bằng giải pháp tinh gọn, bền vững.'),
('footer.info_title', 'Footer', 'Tiêu đề thông tin', 'text', 'Thông tin'),
('footer.nav_title', 'Footer', 'Tiêu đề điều hướng', 'text', 'Điều hướng')
ON DUPLICATE KEY UPDATE
  content_group = VALUES(content_group),
  label = VALUES(label),
  input_type = VALUES(input_type),
  content_value = VALUES(content_value);
