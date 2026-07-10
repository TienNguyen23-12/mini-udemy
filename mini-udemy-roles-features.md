# Mini Udemy — Nền Tảng Học Trực Tuyến

**Mô tả dự án:** Giảng viên đăng tải khóa học theo chương mục (Video, Tài liệu); Học viên mua khóa học, theo dõi tiến độ học tập (%) và làm bài trắc nghiệm (Quiz) cuối bài.

**Stack:** VueJS (Frontend) + Laravel (Backend)

**Định hướng:** Không làm CRUD đơn giản. Xây theo hướng sản phẩm SaaS thực tế (rút gọn theo mô hình Coursera/Udemy) để phù hợp đưa vào CV xin thực tập/junior.

---

## Mục Lục

1. [Danh sách Role](#1-danh-sách-role)
2. [Super Admin](#2-super-admin)
3. [Instructor (Giảng viên)](#3-instructor-giảng-viên)
4. [Student (Học viên)](#4-student-học-viên)
7. [Bảng Phân Quyền Tổng Quan](#7-bảng-phân-quyền-tổng-quan)

---

## 1. Danh Sách Role

| # | Role | Mô tả ngắn |
|---|------|-----------|
| 1 | **Super Admin** | Toàn quyền quản trị hệ thống |
| 2 | **Instructor** | Giảng viên — tạo & quản lý khóa học |
| 3 | **Student** | Học viên — mua & học khóa học |

---

## 2. Super Admin

Role có toàn quyền trên hệ thống.

### 2.1 Dashboard
- Tổng doanh thu
- Tổng số học viên
- Tổng số giảng viên
- Tổng số khóa học
- Khóa học bán chạy
- Doanh thu theo tháng
- Số học viên đăng ký theo ngày
- Top instructor
- Top category

### 2.2 Quản Lý User

**Student**
- Xem danh sách / Tìm kiếm / Filter
- Xem profile
- Khóa / Mở khóa tài khoản
- Reset password
- Xem lịch sử học
- Xem lịch sử mua khóa học

**Instructor**
- Duyệt / Từ chối đăng ký instructor
- Khóa / Mở khóa
- Xem doanh thu
- Xem khóa học

### 2.3 Quản Lý Category
- CRUD (VD: Backend, Frontend, Mobile, DevOps, AI, Database)
- Thuộc tính: icon, màu, slug, trạng thái

### 2.4 Quản Lý Tag
- CRUD (VD: Laravel, VueJS, PHP, Docker, Redis)

### 2.5 Quản Lý Course
- Xem tất cả / Chỉnh sửa / Xóa
- Ẩn / Hiện / Featured
- Reject / Approve

### 2.7 Coupon
- CRUD (VD: SUMMER20, NEWUSER, WELCOME50)
- Thuộc tính: % hoặc fixed amount, số lượng, thời gian, min order

### 2.8 Payment
- Quản lý cổng thanh toán: VNPay, Momo, Stripe
- Xem trạng thái: pending, success, failed, refund

### 2.9 Báo Cáo
- Doanh thu theo: ngày / tuần / tháng / năm

### 2.10 Log
- Audit log (VD: "Admin A delete course", "Admin B approve course", "Admin C block instructor")

### 2.11 Notification
- Gửi thông báo: toàn hệ thống / theo role / theo user

---

## 3. Instructor (Giảng Viên)

Đây là role có nhiều tính năng nhất.

### 3.1 Dashboard
-- Tổng học viên
- Tổng khóa học
- Tổng review
- Tỷ lệ hoàn thành khóa học

### 3.2 Quản Lý Course (CRUD)

**Thông tin cơ bản**
- Title, Subtitle, Description
- Thumbnail, Preview video
- Price, Discount
- Language, Level (Beginner / Intermediate / Advanced)
- Estimated duration
- Category, Tag

**Curriculum** — Course gồm nhiều Section, mỗi Section gồm nhiều Lesson

- **Section**: CRUD section (VD: Laravel → Section 1, Section 2, Section 3)
- **Lesson**: CRUD lesson — có nhiều loại:
  - Video
  - PDF
  - Code
  - Quiz

**Chi tiết từng loại nội dung**

| Loại | Chi tiết |
|------|----------|
| **Video** | Upload (mp4 / youtube / vimeo); có duration, preview, downloadable |
| **PDF** | Upload tài liệu |
| **Source Code** | Upload file zip |
| **Quiz** | CRUD, gồm nhiều Question (xem mục 3.3) |

### 3.3 Quiz Chi Tiết

**Question**
- Loại: Single choice / Multiple choice / True-False
- Đáp án (VD: A, B, C, D) — có đánh dấu đáp án đúng

**Cấu hình Quiz**
- Passing score (VD: 80%)
- Time limit (VD: 20 phút)

### 3.5 Announcement
- Gửi thông báo (VD: "Có bài mới", "Có quiz mới", "Update lesson")

### 3.6 Review
- Xem rating & comment
- Reply review

### 3.8 Student Management
- Xem danh sách học viên đã mua khóa
- Xem tiến độ học & điểm quiz

### 3.9 Earnings
- Xem doanh thu
- Lịch sử thanh toán

### 3.10 Profile
- CRUD: avatar, bio, social, experience

---

## 4. Student (Học Viên)

### 4.1 Authentication
- Register / Login / Forgot password
- Email verify

### 4.2 Profile
- Đổi avatar, đổi password, thông tin cá nhân

### 4.3 Browse Course
- Tìm kiếm, Filter (category, level, price, rating)
- Sort (newest, best seller, highest rating, lowest price)

### 4.4 Wishlist
- Thêm khóa học yêu thích

### 4.5 Cart
- Thêm / Xóa khóa học
- Áp dụng coupon

### 4.6 Checkout
- Thanh toán

### 4.7 My Courses
- Danh sách khóa học đã mua

### 4.8 Learning (phần quan trọng nhất)

**Giao diện**
- Sidebar: danh sách Section → Lesson
- Main content: Video / PDF / Quiz
- Nút Next lesson / Previous lesson

**Progress**
- Tự động lưu tiến độ (VD: Lesson 1 ✓, Lesson 2 ✓, Lesson 3 70%)
- Hiển thị % hoàn thành tổng (35%, 80%, 100%)

**Discussion**
- Đặt câu hỏi, Instructor trả lời

**Quiz**
- Làm quiz, hiển thị score & pass/fail

**Certificate**
- Điều kiện: hoàn thành 100% lesson + Pass quiz
- Hiển thị & Download PDF

**Review**
- Đánh giá sao (1-5) + comment

**Notification**
- Nhận thông báo: bài mới, instructor trả lời, khuyến mãi

**Purchase History**
- Lịch sử mua hàng, download invoice

---

---


