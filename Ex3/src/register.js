const { db } = require("./database");

function register({ name, email, password, confirmPassword }) {
  if (!name || !email || !password)
    return { success: false, message: "Thiếu thông tin" };

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email))
    return { success: false, message: "Email không hợp lệ" };

  if (password.length < 6)
    return { success: false, message: "Mật khẩu phải ≥ 6 ký tự" };

  if (password !== confirmPassword)
    return { success: false, message: "Mật khẩu không khớp" };

  if (db.customers.find(u => u.email === email))
    return { success: false, message: "Email đã tồn tại" };

  db.customers.push({ name, email, password });
  return { success: true, message: "Đăng ký thành công" };
}

module.exports = { register };
