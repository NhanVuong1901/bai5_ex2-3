const { db } = require("./database");

function searchProducts(query) {
  if (!query || query.trim() === "")
    return { results: [], message: "Vui lòng nhập từ khóa" };

  const q = query.toLowerCase();
  const results = db.products.filter(p => p.name.toLowerCase().includes(q));

  if (results.length === 0)
    return { results: [], message: "Không tìm thấy sản phẩm nào" };

  return { results, message: `${results.length} sản phẩm được tìm thấy` };
}

module.exports = { searchProducts };
