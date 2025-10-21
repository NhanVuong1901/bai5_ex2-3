const { db } = require("../src/database");
const { register } = require("../src/register");

beforeEach(() => {
  db.customers.length = 0;
});

test("Đăng ký thành công với dữ liệu hợp lệ", () => {
  const res = register({
    name: "Nguyễn Văn A",
    email: "a@gmail.com",
    password: "123456",
    confirmPassword: "123456"
  });
  expect(res.success).toBe(true);
  expect(db.customers.length).toBe(1);
});

test("Báo lỗi khi email đã tồn tại", () => {
  register({
    name: "Nguyễn Văn A",
    email: "a@gmail.com",
    password: "123456",
    confirmPassword: "123456"
  });
  const res = register({
    name: "Nguyễn Văn B",
    email: "a@gmail.com",
    password: "abcdef",
    confirmPassword: "abcdef"
  });
  expect(res.success).toBe(false);
  expect(res.message).toMatch(/đã tồn tại/);
});

test("Báo lỗi khi email sai định dạng", () => {
  const res = register({
    name: "Nguyễn Văn C",
    email: "abc123",
    password: "123456",
    confirmPassword: "123456"
  });
  expect(res.success).toBe(false);
  expect(res.message).toMatch(/Email không hợp lệ/);
});

test("Báo lỗi khi mật khẩu quá ngắn", () => {
  const res = register({
    name: "Nguyễn Văn D",
    email: "d@gmail.com",
    password: "123",
    confirmPassword: "123"
  });
  expect(res.success).toBe(false);
  expect(res.message).toMatch(/≥ 6 ký tự/);
});

test("Báo lỗi khi mật khẩu không khớp", () => {
  const res = register({
    name: "Nguyễn Văn E",
    email: "e@gmail.com",
    password: "123456",
    confirmPassword: "654321"
  });
  expect(res.success).toBe(false);
  expect(res.message).toMatch(/không khớp/);
});
