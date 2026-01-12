<?php
session_start();
include 'config.php';

// Get all cars with images
$cars_query = "SELECT * FROM cars WHERE image_path IS NOT NULL AND image_path != ''";
$cars_result = mysqli_query($conn, $cars_query);
$cars = [];
if ($cars_result) {
    while ($row = mysqli_fetch_assoc($cars_result)) {
        $cars[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Mobil - Toyota Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php 
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['role'] == 'admin') {
            include 'admin_header.php';
        } else {
            include 'user_header.php';
        }
    } else {
        include 'header.php';
    }
    ?>
    
    <div class="container mx-auto px-4 py-8 mt-16">
        <h1 class="text-4xl font-bold text-gray-800 text-center mb-4">Galeri Mobil Toyota</h1>
        <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">
            Jelajahi koleksi lengkap mobil Toyota terbaru. Setiap model dirancang dengan teknologi canggih 
            dan kenyamanan terbaik untuk pengalaman berkendara yang tak terlupakan.
        </p>
        
        <!-- Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="filter-btn active px-6 py-2 rounded-full bg-blue-500 text-white" data-filter="all">
                Semua Model
            </button>
            <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300" data-filter="MPV">
                MPV
            </button>
            <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300" data-filter="SUV">
                SUV
            </button>
            <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300" data-filter="Sedan">
                Sedan
            </button>
            <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300" data-filter="Hatchback">
                Hatchback
            </button>
        </div>
        
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="galleryGrid">
            <?php foreach ($cars as $car): ?>
            <div class="gallery-item bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300" 
                 data-type="<?php echo $car['type']; ?>">
                <div class="relative overflow-hidden">
                    <img src="<?php echo $car['image_path']; ?>" 
                         alt="<?php echo $car['name']; ?>" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4">
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <?php echo $car['type']; ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo $car['name']; ?></h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        <?php echo $car['description']; ?>
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">
                            Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                        </span>
                        <button onclick="openModal(<?php echo $car['id']; ?>)" 
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-eye mr-2"></i>Detail
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($cars)): ?>
        <div class="text-center py-12">
            <i class="fas fa-car text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-500">Belum ada mobil di galeri</h3>
            <p class="text-gray-400">Mobil akan ditambahkan segera</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal for Car Details -->
    <div id="carModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" id="modalCarName">Car Name</h2>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <img id="modalCarImage" src="" alt="" class="w-full h-80 object-cover rounded-lg">
                    </div>
                    
                    <div>
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-3">Spesifikasi</h3>
                            <div id="modalCarSpecs" class="space-y-2 text-sm">
                                <!-- Specifications will be loaded here -->
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold mb-3">Fitur Utama</h3>
                            <div id="modalCarFeatures" class="space-y-2">
                                <!-- Features will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-3xl font-bold text-blue-600" id="modalCarPrice">-</span>
                            <p class="text-gray-500">Harga OTR Jakarta</p>
                        </div>
                        <div class="space-x-4">
                            <a href="test_drive.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg transition">
                                <i class="fas fa-calendar-check mr-2"></i>Test Drive
                            </a>
                            <a href="financing_calculator.php" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition">
                                <i class="fas fa-calculator mr-2"></i>Hitung Cicilan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active', 'bg-blue-500', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                });
                this.classList.add('active', 'bg-blue-500', 'text-white');
                this.classList.remove('bg-gray-200', 'text-gray-700');
                
                const filter = this.getAttribute('data-filter');
                const items = document.querySelectorAll('.gallery-item');
                
                items.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-type') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
        
        // Modal functionality
        function openModal(carId) {
            // In a real application, you would fetch car details via AJAX
            // For now, we'll use a simple example
            fetch('get_car_details.php?id=' + carId)
                .then(response => response.json())
                .then(car => {
                    document.getElementById('modalCarName').textContent = car.name;
                    document.getElementById('modalCarImage').src = car.image_path;
                    document.getElementById('modalCarPrice').textContent = 
                        'Rp ' + parseInt(car.price).toLocaleString('id-ID');
                    
                    // Load specifications
                    const specs = JSON.parse(car.specs || '{}');
                    const specsContainer = document.getElementById('modalCarSpecs');
                    specsContainer.innerHTML = '';
                    
                    for (const [key, value] of Object.entries(specs)) {
                        const div = document.createElement('div');
                        div.className = 'flex justify-between';
                        div.innerHTML = `
                            <span class="font-medium">${key}:</span>
                            <span>${value}</span>
                        `;
                        specsContainer.appendChild(div);
                    }
                    
                    // Load features
                    const features = JSON.parse(car.features || '[]');
                    const featuresContainer = document.getElementById('modalCarFeatures');
                    featuresContainer.innerHTML = '';
                    
                    features.forEach(feature => {
                        const div = document.createElement('div');
                        div.className = 'flex items-center text-sm';
                        div.innerHTML = `
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>${feature}</span>
                        `;
                        featuresContainer.appendChild(div);
                    });
                    
                    document.getElementById('carModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error loading car details:', error);
                });
        }
        
        function closeModal() {
            document.getElementById('carModal').classList.add('hidden');
        }
        
        // Close modal when clicking outside
        document.getElementById('carModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>