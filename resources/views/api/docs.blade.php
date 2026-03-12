<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>API Docs</title>
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; line-height: 1.5; padding: 2rem; background: #f7f7f7; }
        h1, h2, h3 { margin-top: 1.6rem; }
        pre { background: #1e1e1e; color: #d4d4d4; padding: 1rem; overflow-x: auto; border-radius: 8px; }
        code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
        .badge { display: inline-block; padding: 0.1rem 0.5rem; border-radius: 0.4rem; font-size: 0.8rem; margin-right: 0.3rem; }
        .badge-get { background: #2d8bff; color: white; }
        .badge-post { background: #0b9d58; color: white; }
        .badge-auth { background: #7a2cff; color: white; }
        .endpoint { margin: 1rem 0; padding: 1rem; background: white; border-radius: 10px; box-shadow: 0 1px 5px rgba(0,0,0,0.08); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    </style>
</head>
<body>
    <h1>API Documentation</h1>
    <p>Trang này mô tả các endpoint API hiện có trong dự án. Dùng <code>/api/docs</code> để xem lại khi cần.</p>

    <h2>Thông tin chung</h2>
    <ul>
        <li><strong>Base URL</strong>: <code>http://{host}/api</code> (ví dụ: <code>http://localhost:8000/api</code>)</li>
        <li><strong>Định dạng</strong>: JSON request/response</li>
        <li><strong>Xác thực</strong>: Sử dụng token Bearer (Sanctum). Token được lấy từ <code>/admin/login</code>.</li>
    </ul>

    <h2>1. Xác thực Admin</h2>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /admin/login</h3>
        <p>Lấy token đăng nhập cho admin.</p>
        <p><strong>Request</strong> (JSON):</p>
        <pre>{
  "email": "admin@example.com",
  "password": "password"
}</pre>
        <p><strong>Response</strong> (JSON):</p>
        <pre>{
  "success": true,
  "token": "...",
  "admin": { ... }
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /admin/logout</h3>
        <p>Đăng xuất admin (hủy token hiện tại).</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /admin/me</h3>
        <p>Lấy thông tin admin hiện tại.</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
    </div>

    <h2>2. Admin (Quản lý người dùng Hav)</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /admin/data</h3>
        <p>Lấy danh sách admin.</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /admin/create</h3>
        <p>Tạo mới admin.</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
        <p><strong>Body (JSON)</strong>:</p>
        <pre>{
  "ho_va_ten": "Nguyen Van A",
  "email": "admin2@example.com",
  "password": "password",
  "so_dien_thoai": "0901234567",
  "ma_quyen": 1,
  "trang_thai": 1
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /admin/update</h3>
        <p>Cập nhật thông tin admin.</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
        <p><strong>Body (JSON)</strong>:</p>
        <pre>{
  "id": 1,
  "ho_va_ten": "Nguyen Van A Updated",
  "trang_thai": 1
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /admin/delete</h3>
        <p>Xóa admin theo ID.</p>
        <p><strong>Headers</strong>:</p>
        <pre>Authorization: Bearer {token}</pre>
        <p><strong>Body (JSON)</strong>:</p>
        <pre>{
  "id": 2
}</pre>
    </div>

    <h2>3. Chức vụ</h2>
    <p>Các endpoint quản lý <strong>chức vụ</strong> (Chức vụ => vai trò người dùng).</p>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chuc-vu/data</h3>
        <p>Lấy danh sách chức vụ.</p>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-vu/create</h3>
        <p>Tạo mới chức vụ.</p>
        <pre>{
  "ten_chuc_vu": "Quản trị",
  "mo_ta": "Quyền cao nhất",
  "trang_thai": 1
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-vu/update</h3>
        <p>Cập nhật chức vụ.</p>
        <pre>{
  "id": 1,
  "ten_chuc_vu": "Quản trị (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-vu/delete</h3>
        <p>Xóa chức vụ.</p>
        <pre>{
  "id": 2
}</pre>
    </div>

    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-vu/tim-kiem</h3>
        <p>Tìm kiếm chức vụ theo từ khóa.</p>
        <pre>{
  "term": "Quản"
}</pre>
    </div>

    <h2>4. Chức năng (Feature)</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chuc-nang/data</h3>
        <p>Lấy danh sách chức năng.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-nang/create</h3>
        <p>Tạo mới chức năng.</p>
        <pre>{
  "ten_chuc_nang": "Quản lý người dùng",
  "mo_ta": "Cho phép xem/sửa người dùng",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-nang/update</h3>
        <p>Cập nhật chức năng.</p>
        <pre>{
  "id": 1,
  "ten_chuc_nang": "Quản lý user (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-nang/delete</h3>
        <p>Xóa chức năng.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chuc-nang/tim-kiem</h3>
        <p>Tìm kiếm chức năng theo từ khóa.</p>
        <pre>{
  "term": "Người dùng"
}</pre>
    </div>

    <h2>5. Chi Tiết Phân Quyền</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chi-tiet-phan-quyen/data</h3>
        <p>Lấy danh sách chi tiết phân quyền (mối quan hệ giữa chức vụ và chức năng).</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phan-quyen/create</h3>
        <p>Tạo mới chi tiết phân quyền.</p>
        <pre>{
  "id_chuc_vu": 1,
  "id_chuc_nang": 2,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phan-quyen/update</h3>
        <p>Cập nhật chi tiết phân quyền.</p>
        <pre>{
  "id": 1,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phan-quyen/delete</h3>
        <p>Xóa chi tiết phân quyền.</p>
        <pre>{
  "id": 1
}</pre>
    </div>

    <h2>6. Đối tác</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /doi-tac/data</h3>
        <p>Lấy danh sách đối tác.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /doi-tac/create</h3>
        <p>Tạo đối tác.</p>
        <pre>{
  "id_admin": 1,
  "ho_va_ten": "Công ty ABC",
  "so_dien_thoai": "0912345678",
  "email": "abc@doitac.com",
  "password": "password",
  "dia_chi": "123 Đường A",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /doi-tac/update</h3>
        <p>Cập nhật đối tác.</p>
        <pre>{
  "id": 1,
  "ho_va_ten": "Công ty ABC (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /doi-tac/delete</h3>
        <p>Xóa đối tác.</p>
        <pre>{
  "id": 2
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /doi-tac/tim-kiem</h3>
        <p>Tìm kiếm đối tác theo từ khóa.</p>
        <pre>{
  "term": "Công ty"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /doi-tac/change-status</h3>
        <p>Thay đổi trạng thái đối tác.</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>7. Người dùng</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /nguoi-dung/data</h3>
        <p>Lấy danh sách người dùng.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /nguoi-dung/create</h3>
        <p>Tạo người dùng mới.</p>
        <pre>{
  "id_chuc_vu": 2,
  "id_doi_tac": 1,
  "ho_va_ten": "Nguyễn Văn B",
  "so_dien_thoai": "0987654321",
  "email": "nguoidung@example.com",
  "password": "password",
  "du_lieu_khuon_mat": null,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /nguoi-dung/update</h3>
        <p>Cập nhật người dùng.</p>
        <pre>{
  "id": 1,
  "ho_va_ten": "Nguyễn Văn B (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /nguoi-dung/delete</h3>
        <p>Xóa người dùng.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /nguoi-dung/tim-kiem</h3>
        <p>Tìm kiếm người dùng theo từ khóa.</p>
        <pre>{
  "term": "Nguyễn"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /nguoi-dung/change-status</h3>
        <p>Thay đổi trạng thái người dùng (kích hoạt / khóa).</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>8. Gói</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /goi/data</h3>
        <p>Lấy danh sách gói.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /goi/create</h3>
        <p>Tạo gói mới.</p>
        <pre>{
  "ten_goi": "Gói A",
  "so_nguoi_toi_da": 50,
  "so_phong_toi_da": 5,
  "thoi_han": 60,
  "mo_ta": "Gói tiêu chuẩn",
  "is_nguoi_dung": 1,
  "is_open": 1,
  "is_hien_thi": 1,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /goi/update</h3>
        <p>Cập nhật gói.</p>
        <pre>{
  "id": 1,
  "ten_goi": "Gói A (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /goi/delete</h3>
        <p>Xóa gói.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /goi/tim-kiem</h3>
        <p>Tìm kiếm gói theo từ khóa.</p>
        <pre>{
  "term": "Gói"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /goi/change-status</h3>
        <p>Thay đổi trạng thái gói.</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>9. Chi tiết gói</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chi-tiet-goi/data</h3>
        <p>Lấy danh sách chi tiết gói (mapping giữa gói và quyền truy cập).</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-goi/create</h3>
        <p>Tạo chi tiết gói.</p>
        <pre>{
  "id_goi": 1,
  "id_chuc_nang": 2,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-goi/update</h3>
        <p>Cập nhật chi tiết gói.</p>
        <pre>{
  "id": 1,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-goi/delete</h3>
        <p>Xóa chi tiết gói.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-goi/change-status</h3>
        <p>Thay đổi trạng thái chi tiết gói.</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>10. Phòng họp</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /phong-hop/data</h3>
        <p>Lấy danh sách phòng họp.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /phong-hop/create</h3>
        <p>Tạo phòng họp mới.</p>
        <pre>{
  "id_chu_phong": 1,
  "ma_phong": "PH-001",
  "ten_phong": "Phòng A",
  "so_nguoi_toi_da": 10,
  "thoi_gian_bat_dau": "2026-04-01T09:00:00",
  "thoi_gian_ket_thuc": "2026-04-01T11:00:00",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /phong-hop/update</h3>
        <p>Cập nhật phòng họp.</p>
        <pre>{
  "id": 1,
  "ten_phong": "Phòng A (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /phong-hop/delete</h3>
        <p>Xóa phòng họp.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /phong-hop/tim-kiem</h3>
        <p>Tìm kiếm phòng họp theo từ khóa.</p>
        <pre>{
  "term": "Phòng"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /phong-hop/change-status</h3>
        <p>Thay đổi trạng thái phòng họp.</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>11. Chi tiết phòng họp</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chi-tiet-phong-hop/data</h3>
        <p>Lấy danh sách chi tiết phòng họp (đăng ký phòng họp theo người dùng).</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phong-hop/create</h3>
        <p>Tạo chi tiết phòng họp.</p>
        <pre>{
  "id_phong_hop": 1,
  "id_nguoi_dung": 1,
  "thoi_gian_bat_dau": "2026-05-01T09:00:00",
  "thoi_gian_ket_thuc": "2026-05-01T10:00:00",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phong-hop/update</h3>
        <p>Cập nhật chi tiết phòng họp.</p>
        <pre>{
  "id": 1,
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phong-hop/delete</h3>
        <p>Xóa chi tiết phòng họp.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chi-tiet-phong-hop/change-status</h3>
        <p>Thay đổi trạng thái chi tiết phòng họp.</p>
        <pre>{
  "id": 1,
  "trang_thai": 0
}</pre>
    </div>

    <h2>12. Chat Room</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /chat-room/data</h3>
        <p>Lấy danh sách phòng chat (chat room).</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chat-room/create</h3>
        <p>Tạo chat room mới.</p>
        <pre>{
  "ten_phong": "Nhóm A",
  "mo_ta": "Phòng chat nhóm A",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chat-room/update</h3>
        <p>Cập nhật chat room.</p>
        <pre>{
  "id": 1,
  "ten_phong": "Nhóm A (cập nhật)",
  "trang_thai": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chat-room/delete</h3>
        <p>Xóa chat room.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /chat-room/tim-kiem</h3>
        <p>Tìm kiếm chat room theo từ khóa.</p>
        <pre>{
  "term": "Nhóm"
}</pre>
    </div>

    <h2>13. Hóa đơn</h2>
    <div class="endpoint">
        <h3><span class="badge badge-get">GET</span> /hoa-don/data</h3>
        <p>Lấy danh sách hoá đơn.</p>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /hoa-don/create</h3>
        <p>Tạo hoá đơn mới.</p>
        <pre>{
  "id_nguoi_dung": 1,
  "id_goi": 1,
  "so_tien": 1500000,
  "ma_giao_dich": "TXN-2026-0001",
  "phuong_thuc_thanh_toan": "credit_card",
  "trang_thai_thanh_toan": "pending"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /hoa-don/update</h3>
        <p>Cập nhật hoá đơn.</p>
        <pre>{
  "id": 1,
  "trang_thai_thanh_toan": "success"
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /hoa-don/delete</h3>
        <p>Xóa hoá đơn.</p>
        <pre>{
  "id": 1
}</pre>
    </div>
    <div class="endpoint">
        <h3><span class="badge badge-post">POST</span> /hoa-don/tim-kiem</h3>
        <p>Tìm kiếm hoá đơn theo từ khóa.</p>
        <pre>{
  "term": "TXN"
}</pre>
    </div>

    <hr />
    <p>Đây là tài liệu cơ bản nhất để frontend có thể triển khai nhanh. Nếu cần mở rộng (thêm endpoint chi tiết, phân trang, query params, cấu trúc response), cứ báo để bổ sung.</p>
</body>
</html>
