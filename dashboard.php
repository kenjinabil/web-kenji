<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Get all cars from database
$cars_query = "SELECT * FROM cars WHERE status = 'available' ORDER BY created_at DESC";
$cars_result = mysqli_query($conn, $cars_query);
$cars = [];
if ($cars_result) {
    while ($row = mysqli_fetch_assoc($cars_result)) {
        $cars[] = $row;
    }
}

$isAdmin = ($_SESSION['role'] == 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Dashboard - Toyota Indonesia</title>
</head>
<body>
   <style>
    body {
      background-color: #f5f5f5;
      scroll-behavior: smooth;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #1b1b1b;
      padding: 10px 30px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo-container img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      object-fit: cover;
    }

    .logo-container span {
      color: #fff;
      font-size: 1.3em;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .nav-links {
      display: flex;
      list-style: none;
    }

    .nav-links li {
      margin-left: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: #fff;
      font-size: 1em;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: #ffcc00;
    }

    .nav-links a.active {
      color: #ffcc00;
      font-weight: bold;
    }

    .user-btn {
      background-color: #ffcc00;
      border: none;
      color: #1b1b1b;
      padding: 8px 16px;
      border-radius: 25px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .user-btn:hover {
      background-color: #e6b800;
    }

    .menu-btn {
      display: none;
      font-size: 25px;
      color: white;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .menu-btn {
        display: block;
      }

      .nav-links {
        position: absolute;
        top: 70px;
        left: -100%;
        background-color: #1b1b1b;
        width: 100%;
        height: 100vh;
        flex-direction: column;
        align-items: center;
        transition: all 0.3s ease;
      }

      .nav-links.active {
        left: 0;
      }

      .nav-links li {
        margin: 20px 0;
      }

      .user-btn {
        margin-top: 20px;
      }
    }

    .search-container {
      position: relative;
      margin-left: 30px;
      display: flex;
      align-items: center;
    }

    .search-container input {
      padding: 8px 35px 8px 15px;
      border: none;
      border-radius: 25px;
      outline: none;
      font-size: 0.95em;
      transition: 0.3s;
      background-color: #fff;
      box-shadow: 0 0 0 2px transparent;
    }

    .search-container input:focus {
      box-shadow: 0 0 0 2px #ffcc00;
    }

    .search-icon {
      position: absolute;
      right: 12px;
      font-size: 16px;
      color: #888;
      pointer-events: none;
    }

    @media (max-width: 768px) {
      .search-container {
        display: none;
      }
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.8);
      overflow: auto;
    }

    .modal-content {
      background-color: #1b1b1b;
      margin: 2% auto;
      padding: 30px;
      border-radius: 15px;
      width: 90%;
      max-width: 800px;
      position: relative;
      animation: modalopen 0.4s;
      color: white;
      max-height: 90vh;
      overflow-y: auto;
    }

    @keyframes modalopen {
      from {opacity: 0; transform: translateY(-50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .close {
      color: #ffcc00;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
      position: absolute;
      right: 20px;
      top: 15px;
      z-index: 1001;
    }

    .close:hover {
      color: #fff;
    }

    .car-detail-image {
      width: 100%;
      max-height: 300px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 20px;
      border: 2px solid #ffcc00;
    }

    .feature-list {
      list-style-type: none;
      padding: 0;
    }

    .feature-list li {
      padding: 10px 0;
      border-bottom: 1px solid #333;
      color: #fff;
    }

    .feature-list li:last-child {
      border-bottom: none;
    }

    .specs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin: 20px 0;
    }

    .spec-item {
      background: #2d2d2d;
      padding: 15px;
      border-radius: 8px;
      border-left: 4px solid #ffcc00;
    }

    .contact-form input,
    .contact-form textarea,
    .contact-form select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #444;
      border-radius: 8px;
      background-color: #2d2d2d;
      color: white;
      font-size: 14px;
    }

    .contact-form input:focus,
    .contact-form textarea:focus,
    .contact-form select:focus {
      outline: none;
      border-color: #ffcc00;
    }

    .contact-form button {
      background-color: #ffcc00;
      color: #1b1b1b;
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
    }

    .contact-form button:hover {
      background-color: #e6b800;
    }

    .success-message {
      background: #d4edda;
      color: #155724;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
      text-align: center;
    }

    .message-preview {
      background: #2d2d2d;
      padding: 15px;
      border-radius: 8px;
      margin-top: 20px;
      border-left: 4px solid #ffcc00;
    }
  </style>

 <!-- Navigation -->
 <nav>
  <div class="logo-container">
    <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Logo Dealer">
    <span>TOYOTA</span>
  </div>

  <div class="search-container">
    <input type="text" id="searchInput" placeholder="Cari mobil impian kamu..." onkeyup="searchCars()" />
    <span class="search-icon">🔍</span>
  </div>

  <ul class="nav-links" id="navLinks">
    <li><a href="#beranda" class="nav-link active" onclick="setActiveNav(this)">Beranda</a></li>
    <li><a href="#daftar-mobil" class="nav-link" onclick="setActiveNav(this)">Daftar Mobil</a></li>
    <li><a href="#tentang-kami" class="nav-link" onclick="setActiveNav(this)">Tentang Kami</a></li>
    <li><a href="#kontak" class="nav-link" onclick="setActiveNav(this)">Kontak</a></li>

    <li>
      <a href="https://maps.app.goo.gl/vLEVQPkafmTJ9KHBA" target="_blank" title="Lihat Lokasi">
        📍 Lokasi Toyota
      </a>
    </li>

    <li>
      <?php if ($isAdmin): ?>
        <a href="admin_dashboard.php" class="user-btn" style="background-color: #dc2626;">
          <i class="fas fa-cog mr-1"></i>Admin Panel
        </a>
      <?php else: ?>
        <span style="color: #ffcc00; margin-right: 15px;">Halo, <?php echo $_SESSION['username']; ?>!</span>
      <?php endif; ?>
      <a href="logout.php" class="user-btn">Logout</a>
    </li>
  </ul>

  <div class="menu-btn" onclick="toggleMenu()">☰</div>
</nav>

<script>
  function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('active');
  }

  function setActiveNav(element) {
    document.querySelectorAll('.nav-link').forEach(link => {
      link.classList.remove('active');
    });
    element.classList.add('active');
    
    if (window.innerWidth <= 768) {
      toggleMenu();
    }
  }

  function searchCars() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const cars = document.getElementsByClassName('car-card');
    
    for (let i = 0; i < cars.length; i++) {
      const car = cars[i];
      const text = car.textContent || car.innerText;
      if (text.toLowerCase().indexOf(filter) > -1) {
        car.style.display = "";
      } else {
        car.style.display = "none";
      }
    }
  }

  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      closeModal();
    }
  });

  // Slider Banner Dashboard dengan Autoplay
  document.addEventListener('DOMContentLoaded', function() {
    const images = [
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/2QcW9WdRHIFMFYppdGvW7EYHpD6XMSESZYaRLDgC.jpg',
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/B1M3IYxj0CqN1mJr1bI1Y7YtY2T3xQp5c3W4Z6nM.jpg',
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/dvF3y9HcZqg1rE2vN6p0T7UjLmK8aS1bX2c4P5qR.jpg'
    ];
    images.forEach(src=>{const img=new Image();img.src=src;});
    let idx = 0;
    const hero = document.getElementById('heroBannerDash');
    const prev = document.getElementById('dashPrev');
    const next = document.getElementById('dashNext');
    const dots = document.getElementById('dashDots');
    let timer = null;

    function setSlide(i){
      if(!hero) return;
      hero.style.transition = 'opacity .35s ease';
      hero.style.opacity = '0';
      setTimeout(()=>{
        idx = (i + images.length) % images.length;
        hero.style.backgroundImage = `url('${images[idx]}')`;
        requestAnimationFrame(()=>{ hero.style.opacity = '1'; });
        updateDots();
      }, 150);
    }

    function updateDots(){
      if(!dots) return;
      dots.querySelectorAll('button').forEach((b,k)=>{
        b.style.background = k===idx ? '#ffd54a' : 'rgba(255,255,255,.6)';
        b.style.width = k===idx ? '10px' : '8px';
        b.style.height = k===idx ? '10px' : '8px';
      });
    }

    function startAuto(){
      stopAuto();
      timer = setInterval(()=> setSlide(idx+1), 5000);
    }
    function stopAuto(){ if(timer){ clearInterval(timer); timer=null; } }

    if (dots) {
      dots.innerHTML = '';
      images.forEach((_, k)=>{
        const dot = document.createElement('button');
        dot.setAttribute('aria-label','Slide '+(k+1));
        dot.style.cssText = 'width:8px;height:8px;border-radius:9999px;background:rgba(255,255,255,.6);border:none;cursor:pointer;transition:all .2s';
        dot.addEventListener('click', ()=>{ setSlide(k); startAuto(); });
        dots.appendChild(dot);
      });
    }

    if (hero) {
      hero.addEventListener('click', ()=>{ setSlide(idx+1); startAuto(); });
      hero.addEventListener('mouseenter', stopAuto);
      hero.addEventListener('mouseleave', startAuto);
    }
    if (prev) prev.addEventListener('click', (e)=>{ e.stopPropagation(); setSlide(idx-1); startAuto(); });
    if (next) next.addEventListener('click', (e)=>{ e.stopPropagation(); setSlide(idx+1); startAuto(); });

    updateDots();
    startAuto();
  });
</script>
<script>
// Toggle for price variants dropdown
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.price-toggle').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      const id = btn.getAttribute('data-target');
      const dd = document.getElementById(id);
      if (!dd) return;
      const isShown = dd.style.display === 'block';
      document.querySelectorAll('.price-dropdown').forEach(el=> el.style.display='none');
      dd.style.display = isShown ? 'none' : 'block';
    });
  });
  document.addEventListener('click', ()=>{
    document.querySelectorAll('.price-dropdown').forEach(el=> el.style.display='none');
  });
});
</script>

<!-- Beranda Section (Single Image, no script) -->
<section id="heroBannerDash" class="w-full" style="position:relative;background:#0b1220">
  <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/q7pfCZefC8VCnfpDCvdI4su0Ni0Lw1jAIPVo2ik5.webp" alt="Banner" style="width:100%;height:auto;display:block;object-fit:cover;max-height:560px" />
  
</section>

<!-- Daftar Mobil Section -->
<div class="bg-gray-900 py-24 sm:py-32" id="daftar-mobil">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl lg:mx-0 text-center lg:text-left">
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-white">
        Katalog Mobil Toyota
      </h2>
      <p class="mt-2 text-lg text-gray-300">Pilih mobil Toyota impian Anda dari koleksi kami</p>
    </div>

    <div
      class="mt-12 sm:mt-16 border-t border-gray-700 pt-10 sm:pt-16 grid gap-12 sm:grid-cols-2 lg:grid-cols-3"
      id="carContainer"
    >
      <?php if (!empty($cars)): ?>
        <?php foreach ($cars as $car): ?>
          <?php 
            $specsTmp = json_decode($car['specs'] ?? '{}', true);
            $priceVariants = is_array($specsTmp['price_variants'] ?? null) ? $specsTmp['price_variants'] : [];
          ?>
          <article
            class="flex flex-col justify-between bg-gray-800 p-6 rounded-lg shadow hover:shadow-xl transition-all duration-300 car-card"
          >
            <!-- Harga & Tipe -->
            <div class="flex items-center justify-between text-xs text-gray-400 mb-2" style="position: relative;">
              <div>
                <?php if (!empty($priceVariants)): ?>
                  <button type="button" class="price-toggle hover:opacity-90" data-target="pv-<?php echo $car['id']; ?>" style="display:flex;align-items:center;gap:6px;color:#e5e7eb;font-weight:600;">
                    <span>Mulai dari</span>
                    <span id="price-<?php echo $car['id']; ?>" style="color:#ffd54a">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></span>
                    <span style="font-size:12px;opacity:.8">▾</span>
                  </button>
                  <div id="pv-<?php echo $car['id']; ?>" class="price-dropdown" style="display:none;position:absolute;left:0;top:28px;background:#111827;border:1px solid #1f2937;border-radius:10px;min-width:260px;box-shadow:0 12px 30px rgba(0,0,0,.35);z-index:20;overflow:hidden;">
                    <?php foreach ($priceVariants as $pv): 
                      $pvName = is_array($pv) ? ($pv['name'] ?? '') : (string)$pv; 
                      $pvPriceVal = is_array($pv) ? ($pv['price'] ?? 0) : 0;
                      $pvPrice = (int)preg_replace('/[^0-9]/','',(string)$pvPriceVal);
                    ?>
                      <div style="padding:10px 12px;border-bottom:1px solid #1f2937;background:#0b1220;color:#e5e7eb">
                        <div style="font-weight:700;font-size:13px;line-height:1.4;"><?php echo htmlspecialchars($pvName ?: 'Varian'); ?></div>
                        <div style="color:#93c5fd;font-weight:700">Rp <?php echo number_format($pvPrice, 0, ',', '.'); ?></div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <span id="price-<?php echo $car['id']; ?>">
                    Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                  </span>
                <?php endif; ?>
              </div>
              <span
                id="type-<?php echo $car['id']; ?>"
                class="bg-gray-700 px-3 py-1.5 rounded-full font-medium text-gray-300"
              >
                <?php echo $car['type']; ?>
              </span>
            </div>

            <!-- Nama & Deskripsi -->
            <div class="group grow">
              <h3 class="mt-3 text-lg font-semibold text-white group-hover:text-gray-300">
                <?php echo $car['name']; ?>
              </h3>
              <p class="mt-4 text-sm text-gray-400"><?php echo $car['description']; ?></p>
            </div>

            <!-- Gambar Mobil -->
            <div class="mt-6 w-full aspect-[3/2] overflow-hidden rounded-lg bg-gray-900">
              <img
                id="img-<?php echo $car['id']; ?>"
                src="<?php echo $car['image_path'] ?: 'https://via.placeholder.com/400x300?text=No+Image'; ?>"
                alt="<?php echo $car['name']; ?>"
                class="w-full h-full object-contain transition-all duration-300"
              />
            </div>

            <!-- Tombol -->
            <div class="mt-6 flex gap-3">
              <button
                onclick="showCarDetail(<?php echo $car['id']; ?>, this)"
                class="flex-1 text-center bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700 hover:scale-105 transition duration-200"
              >
                Lihat Detail
              </button>

              <button
                onclick="gantiTipeMobil(<?php echo $car['id']; ?>)"
                class="flex-1 text-center bg-gray-600 text-white font-medium py-2 px-4 rounded hover:bg-gray-700 hover:scale-105 transition duration-200"
              >
                Ganti
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-span-3 text-center py-12">
          <i class="fas fa-car text-gray-400 text-6xl mb-4"></i>
          <h3 class="text-xl font-semibold text-gray-300">Belum ada mobil tersedia</h3>
          <p class="text-gray-400">Silakan hubungi admin untuk informasi lebih lanjut</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- POPUP DETAIL (legacy) dihapus: digantikan oleh carModal di bawah -->

<!-- SCRIPT -->
<script>
  const dataMobil = [
    { type: "MPV", img: "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png", price: 629000000 },
    { type: "SUV", img: "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png", price: 745000000 },
    { type: "Sedan", img: "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png", price: 680000000 },
    { type: "Hatchback", img: "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png", price: 345000000 },
    { type: "Pickup", img: "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png", price: 505000000 }
  ];
 
  const tipeIndex = {};
  const imagesByType = {
    MPV: [
      "https://i.pinimg.com/736x/46/e2/d6/46e2d645d15011ae9b267f2943e64f3b.jpg",
      "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png"
    ],
    SUV: [
      "https://i.pinimg.com/1200x/fa/36/06/fa360629703b7e229921308401547d68.jpg",
      "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png"
    ],
    Sedan: [
      "https://www.toyota.astra.co.id/sites/default/files/2022-03/camry.png",
      "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png"
    ],
    Hatchback: [
      "https://www.toyota.astra.co.id/sites/default/files/2021-07/yaris.png",
      "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png"
    ],
    Pickup: [
      "https://www.toyota.astra.co.id/sites/default/files/2022-06/hilux.png",
      "https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/8teZbTMNlWudocLIpZma1bLhMV0SwwQgZNJvLygh.png"
    ]
  };
  const imgIndex = {};
 
  function formatRupiah(number) {
    return "Rp " + number.toLocaleString("id-ID");
  }

  function gantiTipeMobil(id) {
    if (tipeIndex[id] === undefined) tipeIndex[id] = 0;
    tipeIndex[id] = (tipeIndex[id] + 1) % dataMobil.length;
    const newData = dataMobil[tipeIndex[id]];

    const typeEl = document.getElementById(`type-${id}`);
    const imgEl = document.getElementById(`img-${id}`);
    const priceEl = document.getElementById(`price-${id}`);

    if (typeEl) typeEl.textContent = newData.type;
    if (priceEl) priceEl.textContent = formatRupiah(newData.price);
  }

</script>
<!-- Tentang Kami Section -->
<div class="bg-white py-24 sm:py-32" id="tentang-kami">
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <div class="mx-auto max-w-2xl lg:text-center">
      <h2 class="text-base font-semibold leading-7 text-indigo-600">Tentang Kami</h2>
      <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Toyota Indonesia - Dealer Resmi</p>
      <p class="mt-6 text-lg leading-8 text-gray-600">
        Kami adalah dealer resmi Toyota Indonesia yang berkomitmen untuk memberikan pengalaman terbaik dalam kepemilikan kendaraan Toyota.
      </p>
    </div>
    <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-4xl">
      <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
        <div class="relative pl-16">
          <dt class="text-base font-semibold leading-7 text-gray-900">
            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
              <span class="text-white">🚗</span>
            </div>
            Kualitas Terjamin
          </dt>
          <dd class="mt-2 text-base leading-7 text-gray-600">
            Semua unit mobil kami adalah original dari pabrik dengan garansi resmi Toyota Indonesia.
          </dd>
        </div>
        <div class="relative pl-16">
          <dt class="text-base font-semibold leading-7 text-gray-900">
            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
              <span class="text-white">🔧</span>
            </div>
            Layanan Purna Jual
          </dt>
          <dd class="mt-2 text-base leading-7 text-gray-600">
            Service berkala dan spare parts original dengan teknisi berpengalaman dan bersertifikat.
          </dd>
        </div>
        <div class="relative pl-16">
          <dt class="text-base font-semibold leading-7 text-gray-900">
            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
              <span class="text-white">💰</span>
            </div>
            Kemudahan Pembiayaan
          </dt>
          <dd class="mt-2 text-base leading-7 text-gray-600">
            Bekerja sama dengan berbagai bank terkemuka untuk proses kredit yang cepat dan mudah.
          </dd>
        </div>
        <div class="relative pl-16">
          <dt class="text-base font-semibold leading-7 text-gray-900">
            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
              <span class="text-white">🏆</span>
            </div>
            Penghargaan
          </dt>
          <dd class="mt-2 text-base leading-7 text-gray-600">
            Dealer terpercaya dengan berbagai penghargaan dari Toyota Motor Indonesia.
          </dd>
        </div>
      </dl>
    </div>
  </div>
</div>

<!-- Kontak Section -->
<div class="bg-gray-900 py-24 sm:py-32" id="kontak">
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <div class="mx-auto max-w-2xl lg:text-center">
      <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Hubungi Kami</h2>
      <p class="mt-4 text-lg leading-8 text-gray-300">
        Untuk informasi lebih lanjut atau konsultasi kendaraan Toyota, silakan hubungi kami.
      </p>
    </div>
    
    <div class="mx-auto mt-16 max-w-2xl sm:mt-20">
      <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Contact Information -->
        <div>
          <h3 class="text-xl font-semibold text-white mb-6">Informasi Kontak</h3>
          <div class="space-y-4">
            <div class="flex items-center">
              <span class="text-yellow-400 mr-3">📞</span>
              <div>
                <p class="text-white font-medium">Telepon</p>
                <p class="text-gray-300">(021) 1234-5678</p>
              </div>
            </div>
            <div class="flex items-center">
              <span class="text-yellow-400 mr-3">📱</span>
              <div>
                <p class="text-white font-medium">WhatsApp</p>
                <p class="text-gray-300">0859-5928-1934</p>
              </div>
            </div>
            <div class="flex items-center">
              <span class="text-yellow-400 mr-3">📧</span>
              <div>
                <p class="text-white font-medium">Email</p>
                <p class="text-gray-300">info@toyotadealer.com</p>
              </div>
            </div>
            <div class="flex items-center">
              <span class="text-yellow-400 mr-3">📍</span>
              <div>
                <p class="text-white font-medium">Alamat</p>
                <p class="text-gray-300">Jl. Toyota No. 123, Jakarta Selatan</p>
              </div>
            </div>
            <div class="flex items-center">
              <span class="text-yellow-400 mr-3">🕒</span>
              <div>
                <p class="text-white font-medium">Jam Operasional</p>
                <p class="text-gray-300">Senin - Minggu: 08:00 - 17:00 WIB</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div>
          <h3 class="text-xl font-semibold text-white mb-6">Kirim Pesan</h3>
          <form class="space-y-4" method="POST" action="process_contact.php">
            <input type="hidden" name="contact_submit" value="1">
            
            <div>
              <input type="text" id="name" name="name" placeholder="Nama Lengkap *" 
                     class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-yellow-500"
                     required>
            </div>
            
            <div>
              <input type="email" id="email" name="email" placeholder="Email *" 
                     class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-yellow-500"
                     required>
            </div>
            
            <div>
              <input type="tel" id="phone" name="phone" placeholder="Nomor Telepon/WhatsApp *" 
                     class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-yellow-500"
                     required>
            </div>
            
            <div>
              <select id="subject" name="subject" 
                      class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-yellow-500"
                      required>
                <option value="">Pilih Subjek *</option>
                <option value="Test Drive">Test Drive</option>
                <option value="Konsultasi Kredit">Konsultasi Kredit</option>
                <option value="Service Kendaraan">Service Kendaraan</option>
                <option value="Informasi Produk">Informasi Produk</option>
                <option value="Keluhan">Keluhan</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            
            <div>
              <textarea id="message" name="message" rows="5" placeholder="Pesan Anda *" 
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-yellow-500"
                        required></textarea>
            </div>
            
            <button type="submit" 
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-4 rounded-lg transition duration-300">
              📧 Kirim Pesan Sekarang
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Car Details -->
<div id="carModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <div id="modalContent">
      <!-- Content will be inserted here by JavaScript -->
    </div>
  </div>
</div>

<script>
  // Function to show car details
  function showCarDetail(carId, btnEl) {
    // set loading state on button
    let originalHtml = '';
    if (btnEl) {
      originalHtml = btnEl.innerHTML;
      btnEl.disabled = true;
      btnEl.style.opacity = '0.8';
      btnEl.style.cursor = 'not-allowed';
      btnEl.innerHTML = '<span class="inline-flex items-center gap-2 justify-center"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-spin"><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/></svg> Memuat...</span>';
    }

    fetch('get_car_details.php?id=' + carId)
      .then(response => response.json())
      .then(car => {
        const specs = JSON.parse(car.specs || '{}');
        const features = JSON.parse(car.features || '[]');

        const name = car.name || '';
        const type = car.type || '';
        const price = car.price ? (parseInt(car.price).toLocaleString('id-ID')) : '0';
        const description = car.description || '';

        let featuresHTML = '';
        features.forEach(f => {
          featuresHTML += `
            <label class="flex items-center gap-2">
              <input type="checkbox" disabled ${f ? 'checked' : ''} />
              <span>${f}</span>
            </label>
          `;
        });

        const modalContent = document.getElementById('modalContent');
        modalContent.innerHTML = `
          <div style="display:flex;flex-direction:column;gap:18px">
            <div style="display:flex;gap:16px;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#0f172a,#111827);border:1px solid #334155;padding:16px 18px;border-radius:12px">
              <div style="display:flex;flex-direction:column;gap:6px">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                  <span style="background:#22c55e1a;color:#86efac;border:1px solid #14532d;padding:2px 10px;border-radius:9999px;font-size:12px">Tersedia</span>
                  <span style="background:#2563eb1a;color:#bfdbfe;border:1px solid #1e3a8a;padding:2px 10px;border-radius:9999px;font-size:12px">${type}</span>
                </div>
                <div style="font-size:20px;font-weight:800;color:#e5e7eb">${name}</div>
                <div style="font-size:18px;color:#60a5fa;font-weight:700">Rp ${price}</div>
              </div>
              <img src="${car.image_path || 'https://via.placeholder.com/400x300?text=No+Image'}" alt="${name}" style="width:240px;height:150px;object-fit:contain;border-radius:10px;background:#0b1220;border:1px solid #1f2937" />
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
              <div style="background:#0b1220;border:1px solid #1f2937;border-radius:10px;padding:12px">
                <div style="font-size:12px;color:#94a3b8">Mesin</div>
                <div style="font-weight:600;color:#e5e7eb">${(specs.engine || specs.mesin) || '-'}</div>
              </div>
              <div style="background:#0b1220;border:1px solid #1f2937;border-radius:10px;padding:12px">
                <div style="font-size:12px;color:#94a3b8">Transmisi</div>
                <div style="font-weight:600;color:#e5e7eb">${(specs.transmission || specs.transmisi) || '-'}</div>
              </div>
              <div style="background:#0b1220;border:1px solid #1f2937;border-radius:10px;padding:12px">
                <div style="font-size:12px;color:#94a3b8">Tenaga</div>
                <div style="font-weight:600;color:#e5e7eb">${(specs.power || specs.tenaga) || '-'}</div>
              </div>
              <div style="background:#0b1220;border:1px solid #1f2937;border-radius:10px;padding:12px">
                <div style="font-size:12px;color:#94a3b8">Bahan Bakar</div>
                <div style="font-weight:600;color:#e5e7eb">${(specs.fuel || specs.bahan_bakar) || '-'}</div>
              </div>
            </div>

            <div>
              <div style="font-size:12px;color:#94a3b8;margin-bottom:6px">Deskripsi</div>
              <div style="background:#0b1220;border:1px solid #1f2937;border-radius:10px;padding:12px;color:#e5e7eb;line-height:1.6">${description}</div>
            </div>

            ${featuresHTML ? `
            <div>
              <div style=\"font-size:12px;color:#94a3b8;margin-bottom:8px\">Fitur</div>
              <div style=\"display:flex;flex-wrap:wrap;gap:8px\">
                ${features.map(f=>`<span style=\"background:#111827;border:1px solid #1f2937;color:#e5e7eb;padding:6px 10px;border-radius:9999px;font-size:12px\">${f}</span>`).join('')}
              </div>
            </div>` : ''}

            <div style="display:flex;gap:10px">
              <a href="test_drive.php?car_id=${car.id}" style="flex:1;background:#16a34a;color:#fff;text-align:center;padding:12px;border-radius:10px;font-weight:700;box-shadow:0 8px 20px rgba(22,163,74,.25)">Test Drive</a>
              <a href="financing_calculator.php?car_id=${car.id}" style="flex:1;background:#2563eb;color:#fff;text-align:center;padding:12px;border-radius:10px;font-weight:700;box-shadow:0 8px 20px rgba(37,99,235,.25)">Konsultasi Kredit</a>
            </div>
          </div>
        `;

        const modal = document.getElementById('carModal');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        // simple fade-in
        const content = modal.querySelector('.modal-content');
        if (content) {
          content.style.opacity = '0';
          content.style.transition = 'opacity .25s ease, transform .25s ease';
          content.style.transform = 'translateY(8px)';
          requestAnimationFrame(()=>{
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
          });
        }
      })
      .catch(error => {
        console.error('Error loading car details:', error);
        alert('Error loading car details. Please try again.');
      })
      .finally(()=>{
        if (btnEl) {
          btnEl.disabled = false;
          btnEl.style.opacity = '';
          btnEl.style.cursor = '';
          btnEl.innerHTML = originalHtml || 'Lihat Detail';
        }
      });
  }

  function closeModal() {
    document.getElementById('carModal').style.display = 'none';
    document.body.style.overflow = 'auto';
  }

  window.onclick = function(event) {
    const modal = document.getElementById('carModal');
    if (event.target == modal) {
      closeModal();
    }
  }

  window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section, div[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    let current = '';
    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.clientHeight;
      if (scrollY >= (sectionTop - 100)) {
        current = section.getAttribute('id');
      }
    });

    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${current}`) {
        link.classList.add('active');
      }
    });
  });
</script>
    
</body>
</html>