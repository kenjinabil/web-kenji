<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Toyota Indonesia - Dealer Resmi</title>
</head>
<body>
   <style>
    body {
      background-color: #f5f5f5;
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

    /* ===== Logo ===== */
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

    /* ===== Menu ===== */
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

    /* ===== Tombol Login ===== */
    .login-btn {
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

    .login-btn:hover {
      background-color: #e6b800;
    }

    /* ===== Menu Button (Mobile) ===== */
    .menu-btn {
      display: none;
      font-size: 25px;
      color: white;
      cursor: pointer;
    }

    /* ===== Responsif ===== */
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

      .login-btn {
        margin-top: 20px;
      }
    }
    /* ===== Search Bar ===== */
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

    /* Icon Search */
    .search-icon {
      position: absolute;
      right: 12px;
      font-size: 16px;
      color: #888;
      pointer-events: none;
    }

    /* Responsive: Hide on mobile */
    @media (max-width: 768px) {
      .search-container {
        display: none;
      }
    }
  </style>

 <nav>
  <div class="logo-container">
    <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Logo Dealer">
    <span>TOYOTA</span>
  </div>

  <!-- Search Bar -->
  <div class="search-container">
    <input type="text" placeholder="Cari mobil impian kamu..." />
    <span class="search-icon">🔍</span>
  </div>

  <!-- Nav Links -->
  <ul class="nav-links" id="navLinks">
    <li><a href="#">Beranda</a></li>
    <li><a href="#">Daftar Mobil</a></li>
    <li><a href="#">Tentang Kami</a></li>
    <li><a href="#">Kontak</a></li>

    <!-- Icon Maps -->
    <li>
      <a href="https://www.google.com/maps" target="_blank" title="Lihat Lokasi">
        📍
      </a>
    </li>

    <!-- TOMBOL LOGIN YANG BERFUNGSI -->
    <li><a href="login.php" class="login-btn">Login</a></li>
  </ul>

  <div class="menu-btn" onclick="toggleMenu()">☰</div>
</nav>

<script>
  function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('active');
  }

  function showLoginPrompt() {
    if (document.getElementById('loginPromptOverlay')) return (document.getElementById('loginPromptOverlay').style.display = 'flex');
    const overlay = document.createElement('div');
    overlay.id = 'loginPromptOverlay';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;z-index:9999;backdrop-filter:blur(2px)';
    const card = document.createElement('div');
    card.style.cssText = 'width:min(92%,420px);background:#111827;color:#e5e7eb;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,.35);overflow:hidden;transform:translateY(10px);opacity:0;transition:all .25s ease';
    card.innerHTML = `
      <div style="padding:20px 22px;background:linear-gradient(135deg,#1f2937,#0b1220);display:flex;gap:12px;align-items:center;">
        <div style="width:44px;height:44px;border-radius:12px;background:#2563eb;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px rgba(37,99,235,.35)">🔒</div>
        <div>
          <div style="font-weight:700;font-size:18px;color:#fff">Login Diperlukan</div>
          <div style="font-size:13px;color:#cbd5e1;margin-top:2px">Silakan login untuk melihat detail mobil pilihan Anda.</div>
        </div>
      </div>
      <div style="padding:18px 22px">
        <div style="display:flex;gap:12px;justify-content:flex-end">
          <button id="btnLater" style="padding:10px 14px;border-radius:10px;background:#1f2937;color:#e5e7eb;border:1px solid #334155">Nanti Saja</button>
          <a id="btnLogin" href="login.php" style="padding:10px 16px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;font-weight:600;box-shadow:0 8px 20px rgba(37,99,235,.35)">Login Sekarang</a>
        </div>
      </div>`;
    overlay.appendChild(card);
    document.body.appendChild(overlay);
    requestAnimationFrame(()=>{card.style.transform='translateY(0)';card.style.opacity='1';});
    overlay.addEventListener('click',e=>{if(e.target===overlay){overlay.style.display='none';}});
    card.querySelector('#btnLater').addEventListener('click',()=>{overlay.style.display='none';});
  }

  document.addEventListener('DOMContentLoaded', function() {
    const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    document.querySelectorAll('a').forEach(function(el){
      if (el.textContent.trim() === 'Lihat Detail') {
        el.addEventListener('click', function(e){
          if (!isLoggedIn) {
            e.preventDefault();
            showLoginPrompt();
          }
        });
      }
    });

    const contactForm = document.querySelector('form[action="process_contact.php"]');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e){
        if (!isLoggedIn) {
          e.preventDefault();
          showLoginPrompt();
        }
      });
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.addEventListener('click', function(e){
          if (!isLoggedIn) {
            e.preventDefault();
            showLoginPrompt();
          }
        });
      }
    }

    const bannerImages = [
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/2QcW9WdRHIFMFYppdGvW7EYHpD6XMSESZYaRLDgC.jpg',
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/B1M3IYxj0CqN1mJr1bI1Y7YtY2T3xQp5c3W4Z6nM.jpg',
      'https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/dvF3y9HcZqg1rE2vN6p0T7UjLmK8aS1bX2c4P5qR.jpg'
    ];
    bannerImages.forEach(src=>{const img=new Image();img.src=src;});
    let bannerIndex = 0;
    const hero = document.getElementById('heroBanner');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    const dotsWrap = document.getElementById('heroDots');

    function setBanner(idx){
      if(!hero) return;
      hero.style.opacity = '0';
      setTimeout(()=>{
        bannerIndex = (idx + bannerImages.length) % bannerImages.length;
        hero.style.backgroundImage = `url('${bannerImages[bannerIndex]}')`;
        requestAnimationFrame(()=>{ hero.style.opacity = '1'; });
        updateDots();
      }, 150);
    }

    function updateDots(){
      if(!dotsWrap) return;
      dotsWrap.querySelectorAll('button').forEach((b,i)=>{
        b.style.background = i===bannerIndex ? '#ffd54a' : 'rgba(255,255,255,.6)';
        b.style.width = i===bannerIndex ? '10px' : '8px';
        b.style.height = i===bannerIndex ? '10px' : '8px';
      });
    }

    if (dotsWrap) {
      dotsWrap.innerHTML = '';
      bannerImages.forEach((_, i)=>{
        const dot = document.createElement('button');
        dot.setAttribute('aria-label', 'Slide ' + (i+1));
        dot.style.cssText = 'width:8px;height:8px;border-radius:9999px;background:rgba(255,255,255,.6);border:none;cursor:pointer;transition:all .2s';
        dot.addEventListener('click', ()=> setBanner(i));
        dotsWrap.appendChild(dot);
      });
    }

    if (hero) {
      hero.style.transition = 'opacity .35s ease';
      hero.addEventListener('click', ()=> setBanner(bannerIndex+1));
    }
    if (prevBtn) prevBtn.addEventListener('click', e=>{ e.stopPropagation(); setBanner(bannerIndex-1); });
    if (nextBtn) nextBtn.addEventListener('click', e=>{ e.stopPropagation(); setBanner(bannerIndex+1); });

    // Set initial state
    updateDots();
  });
</script>

    <!--end beranda-->

 <!--buat banner-->
 <section id="heroBanner" class="w-full" style="position:relative;background:#0b1220">
   <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_image/banner/q7pfCZefC8VCnfpDCvdI4su0Ni0Lw1jAIPVo2ik5.webp" alt="Banner" style="width:100%;height:auto;display:block;object-fit:cover;max-height:560px" />
 </section>
  <!--buat banner end-->

  <!--apa ge-->
<style>
    body {
      font-family: 'Arial', sans-serif;
    }
    .price-text {
      font-size: 20px;
      font-weight: bold;
      color: #000;
    }
    .car-card img {
      max-height: 220px;
      object-fit: contain;
    }
    .car-card {
      border: none;
      background: #fff;
      transition: transform 0.3s ease;
    }
    .car-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .features li {
      margin-bottom: 6px;
    }
    .features li::marker {
      color: red;
    }
    .tab-menu {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .tab-menu a {
      margin: 0 15px;
      font-weight: 500;
      text-decoration: none;
      color: #333;
      position: relative;
    }
    .tab-menu a.active {
      color: #000;
    }
    .tab-menu a.active::after {
      content: "";
      position: absolute;
      width: 100%;
      height: 2px;
      background: #000;
      bottom: -5px;
      left: 0;
    }
  </style>

<div class="container py-4">
<!--navabr bawah-->


<!--navabr bawah end-->
 <div class="bg-gray-900 py-24 sm:py-32">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl lg:mx-0 text-center lg:text-left">
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-white">Katalog Mobil Toyota</h2>
      <p class="mt-2 text-lg text-gray-300">Pilih mobil Toyota impian Anda dari koleksi kami</p>
    </div>

    <div class="mt-12 sm:mt-16 border-t border-gray-700 pt-10 sm:pt-16 grid gap-12 sm:grid-cols-2 lg:grid-cols-3">
      
      <!-- Item 1 -->
      <article class="flex flex-col justify-between bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-all duration-300">
        <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
          <span>Starting from Rp297.200.000</span>
          <span class="bg-gray-700 px-3 py-1.5 rounded-full font-medium text-gray-300">M/T Type</span>
        </div>

        <div class="group grow">
          <h3 class="mt-3 text-lg font-semibold text-white group-hover:text-gray-300">
            Boost your conversion rate
          </h3>
          <p class="mt-4 text-sm text-gray-400">Illo sint voluptas. Error voluptates culpa eligendi. Hic vel totam vitae illo.</p>
        </div>

        <!-- Gambar mobil -->
        <div class="mt-6 w-full aspect-[3/2] overflow-hidden rounded-lg bg-gray-900">
          <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/IrKBl63ofnnMjkrJAUn7P9JC9XyuLO4xyJrYGodV.png" alt="M/T Type" class="w-full h-full object-contain" />
        </div>

        <!-- Tombol -->
        <div class="mt-6">
          <a href="login.php" class="inline-block w-full text-center bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
            Lihat Detail
          </a>
        </div>
      </article>

      <!-- Item 2 -->
      <article class="flex flex-col justify-between bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-all duration-300">
        <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
          <span>Starting from Rp313.200.000</span>
          <span class="bg-gray-700 px-3 py-1.5 rounded-full font-medium text-gray-300">CVT Type</span>
        </div>

        <div class="group grow">
          <h3 class="mt-3 text-lg font-semibold text-white group-hover:text-gray-300">
            How to use search engine optimization to drive sales
          </h3>
          <p class="mt-4 text-sm text-gray-400">Optio cum necessitatibus dolor voluptatum provident commodi et.</p>
        </div>

        <!-- Gambar mobil -->
        <div class="mt-6 w-full aspect-[3/2] overflow-hidden rounded-lg bg-gray-900">
          <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/TsmG5vlpC4cZdFgRtGW06zHSNhczQdAgddjwXv0d.png" alt="CVT Type" class="w-full h-full object-contain" />
        </div>

        <!-- Tombol -->
        <div class="mt-6">
          <a href="login.php" class="inline-block w-full text-center bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
            Lihat Detail
          </a>
        </div>
      </article>

      <!-- Item 3 -->
      <article class="flex flex-col justify-between bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-all duration-300">
        <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
          <span>Starting from Rp322.400.000</span>
          <span class="bg-gray-700 px-3 py-1.5 rounded-full font-medium text-gray-300">Q CVT Type</span>
        </div>

        <div class="group grow">
          <h3 class="mt-3 text-lg font-semibold text-white group-hover:text-gray-300">
            Improve your customer experience
          </h3>
          <p class="mt-4 text-sm text-gray-400">Cupiditate maiores ullam eveniet adipisci in doloribus nulla minus.</p>
        </div>

        <!-- Gambar mobil -->
        <div class="mt-6 w-full aspect-[3/2] overflow-hidden rounded-lg bg-gray-900">
          <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/FBZdBwTJsLAezBCTXQSeYOSZjweGFHOu6Sc47L4k.png" alt="Q CVT Type" class="w-full h-full object-contain" />
        </div>

        <!-- Tombol -->
        <div class="mt-6">
          <a href="#" class="inline-block w-full text-center bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
            Lihat Detail
          </a>
        </div>
      </article>

    </div>
  </div>
</div>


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


  <!--apap  ge end-->



  <!---banner-->

  <!--end banner-->
    
</body>
</html>