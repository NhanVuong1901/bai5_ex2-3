const { db } = require("../src/database");
const { searchProducts } = require("../src/search");

test("Tìm kiếm sản phẩm có chứa từ khóa", () => {
  const res = searchProducts("apple");
  expect(res.results.length).toBe(1);
  expect(res.results[0].name).toBe("Apple iPhone");
});

test("Không tìm thấy sản phẩm khi từ khóa không khớp", () => {
  const res = searchProducts("tablet");
  expect(res.results.length).toBe(0);
  expect(res.message).toMatch(/Không tìm thấy/);
});

test("Tìm kiếm không phân biệt chữ hoa thường", () => {
  const res = searchProducts("SONY");
  expect(res.results.length).toBe(1);
  expect(res.results[0].name).toMatch(/Sony/);
});

test("Tìm kiếm theo từ khóa một phần", () => {
  db.products.push({ id: 5, name: "Logitech Wireless Mouse" });
  const res = searchProducts("wireless");
  expect(res.results.length).toBe(1);
});

test("Xử lý khi người dùng không nhập gì", () => {
  const res = searchProducts("");
  expect(res.results.length).toBe(0);
  expect(res.message).toMatch(/Vui lòng nhập/);
});
