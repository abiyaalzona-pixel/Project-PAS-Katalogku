<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KatalogKu</title>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; background: #f5f0e6; color: #222; }
nav, footer { background: #171717; color: white; padding: 20px 8%; }
nav { display: flex; justify-content: space-between; }
nav a { color: white; text-decoration: none; }
.hero { background: #242424; color: white; text-align: center; padding: 60px 10px; }
.catalog { padding: 35px 8%; }
h2 { text-align: center; margin-bottom: 25px; }
.products { display: grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap: 15px; }
.product, .cart { background: white; padding: 20px; border-radius: 10px; text-align: center; }
.emoji { font-size: 45px; }
.price { font-weight: bold; margin: 12px; }
button { background: #222; color: white; border: 0; padding: 10px 18px; border-radius: 6px; cursor: pointer; }
.cart { max-width: 600px; margin: auto; }
.cart-item { display: flex; justify-content: space-between; margin: 12px 0; }
#total { margin: 20px 0; font-weight: bold; }
footer { text-align: center; }
</style>
</head>

<body>

<nav>
    <h3>KatalogKu.</h3>
    <a href="#keranjang">Keranjang (<span id="jumlah">0</span>)</a>
</nav>

<section class="hero">
    <h1>Temukan Menu Favoritmu!</h1>
    <p>Berbagai makanan dan minuman tersedia di KatalogKu.</p>
</section>

<section class="catalog" id="katalog">
    <h2>Menu Kami</h2>
    <div class="products" id="produk"></div>
</section>

<section class="catalog" id="keranjang">
    <h2>Keranjang Belanja</h2>
    <div class="cart">
        <div id="daftar">Keranjang masih kosong.</div>
        <p id="total">Total: Rp0</p>
        <button onclick="kosongkan()">Kosongkan Keranjang</button>
    </div>
</section>

<footer>
    <p>&copy; 2026 KatalogKu. All Rights Reserved.</p>
</footer>

<script>
let menu = [
    ["🍔", "Beef Burger", 25000],
    ["🍟", "French Fries", 15000],
    ["🍗", "Fried Chicken", 20000],
    ["🥤", "Iced Coffee", 18000],
    ["🍦",  "Iced Cream", 15000],
    ["🌭",  "Hot Dog ", 20000],
    ["🍞",  "Toast", 30000],
    ["🧋",  "Iced Lychee Tea", 15000],
    ["🍋",  "Iced Lemon", 15000],
    ["🧋",  "Milk Tea",  18000],
    
];

let keranjang = [];

document.getElementById("produk").innerHTML = menu.map((item, i) => `
    <div class="product">
        <div class="emoji">${item[0]}</div>
        <h3>${item[1]}</h3>
        <p class="price">Rp${item[2].toLocaleString("id-ID")}</p>
        <button onclick="tambah(${i})">Tambah</button>
    </div>
`).join("");

function tambah(i) {
    keranjang.push(menu[i]);
    tampilkan();
}

function tampilkan() {
    let total = 0;
    let daftar = "";

    keranjang.forEach(item => {
        daftar += `<div class="cart-item">
            <span>${item[1]}</span>
            <span>Rp${item[2].toLocaleString("id-ID")}</span>
        </div>`;
        total += item[2];
    });

    document.getElementById("daftar").innerHTML =
        daftar || "Keranjang masih kosong.";

    document.getElementById("total").innerHTML =
        "Total: Rp" + total.toLocaleString("id-ID");

    document.getElementById("jumlah").innerHTML = keranjang.length;
}

function kosongkan() {
    keranjang = [];
    tampilkan();
}
</script>

</body>
</html>