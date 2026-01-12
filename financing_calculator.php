<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Include CSS
include 'config.php';

// Determine initial price from query (car_id or price)
$initialPrice = 300000000; // default fallback
try {
    if (isset($_GET['car_id'])) {
        $carId = (int) $_GET['car_id'];
        if ($carId > 0) {
            $res = mysqli_query($conn, "SELECT price FROM cars WHERE id = $carId LIMIT 1");
            if ($res && $row = mysqli_fetch_assoc($res)) {
                $p = (int) preg_replace('/[^0-9]/', '', (string)$row['price']);
                if ($p > 0) $initialPrice = $p;
            }
        }
    } elseif (isset($_GET['price'])) {
        $p = (int) preg_replace('/[^0-9]/', '', (string)$_GET['price']);
        if ($p > 0) $initialPrice = $p;
    }
} catch (Throwable $e) {
    // keep default on error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Pembiayaan - Toyota Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .calculator-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .calculator-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .calculator-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .calculator-header h1 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .calculator-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
        }
        
        .calculator-form {
            background: #f8fafc;
            padding: 2rem;
            border-radius: 10px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        
        .form-input-lg {
            font-size: 1.25rem;
            font-weight: 600;
            padding: 1rem;
        }
        
        .range-slider {
            width: 100%;
            height: 6px;
            border-radius: 3px;
            background: #e5e7eb;
            outline: none;
            margin: 1rem 0;
        }
        
        .range-labels {
            display: flex;
            justify-content: space-between;
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .calculate-btn {
            width: 100%;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .calculate-btn:hover {
            transform: translateY(-2px);
        }
        
        .results-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin: 1.5rem 0;
        }
        
        .result-item {
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
            background: #f8fafc;
        }
        
        .result-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1b1b1b;
        }
        
        .result-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }
        
        .chart-container {
            height: 300px;
            margin: 2rem 0;
        }
        
        .tips-section {
            background: #f0f9ff;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }
        
        .tips-list {
            list-style: none;
            padding: 0;
        }
        
        .tips-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e1f5fe;
        }
        
        .tips-list li:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .calculator-body {
                grid-template-columns: 1fr;
            }
            
            .results-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php 
    // Include header yang sesuai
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
    
    <div class="calculator-container">
        <div class="calculator-card">
            <div class="calculator-header">
                <h1>Kalkulator Pembiayaan</h1>
                <p>Hitung estimasi cicilan mobil impian Anda</p>
            </div>
            
            <div class="calculator-body">
                <!-- Form kalkulator -->
                <div class="calculator-form">
                    <form id="financingForm" class="space-y-6">
                        <div class="form-group">
                            <label class="form-label">Harga Kendaraan (Rp)</label>
                            <input type="number" id="vehiclePrice" value="<?php echo (int)$initialPrice; ?>" 
                                   class="form-input form-input-lg">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Uang Muka</label>
                            <input type="range" id="downPaymentPercent" min="10" max="50" value="20" 
                                   class="range-slider">
                            <div class="range-labels">
                                <span>10%</span>
                                <span id="downPaymentValue">20%</span>
                                <span>50%</span>
                            </div>
                            <input type="number" id="downPaymentAmount" class="form-input mt-2" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Jangka Waktu (Tahun)</label>
                            <select id="loanTerm" class="form-input">
                                <option value="1">1 Tahun</option>
                                <option value="2">2 Tahun</option>
                                <option value="3">3 Tahun</option>
                                <option value="4">4 Tahun</option>
                                <option value="5" selected>5 Tahun</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Suku Bunga (% per tahun)</label>
                            <input type="range" id="interestRate" min="5" max="15" step="0.1" value="8.5" 
                                   class="range-slider">
                            <div class="range-labels">
                                <span>5%</span>
                                <span id="interestRateValue">8.5%</span>
                                <span>15%</span>
                            </div>
                        </div>
                        
                        <button type="button" onclick="calculateFinancing()" class="calculate-btn">
                            <i class="fas fa-calculator"></i> Hitung Pembiayaan
                        </button>
                    </form>
                </div>
                
                <!-- Hasil kalkulasi -->
                <div class="results-section">
                    <h2 class="text-2xl font-bold mb-4">Hasil Perhitungan</h2>
                    
                    <div class="results-grid">
                        <div class="result-item">
                            <div class="result-value" id="monthlyPayment">Rp 0</div>
                            <div class="result-label">Cicilan Bulanan</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-value" id="totalPayment">Rp 0</div>
                            <div class="result-label">Total Pembayaran</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-value" id="totalInterest">Rp 0</div>
                            <div class="result-label">Total Bunga</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-value" id="loanAmount">Rp 0</div>
                            <div class="result-label">Jumlah Pinjaman</div>
                        </div>
                    </div>
                    
                    <!-- Diagram Pie Chart -->
                    <div class="chart-container">
                        <canvas id="financingChart"></canvas>
                    </div>
                    
                    <!-- Tips -->
                    <div class="tips-section">
                        <h3 class="font-bold mb-3">Tips Pembiayaan:</h3>
                        <ul class="tips-list">
                            <li>✅ Usahakan uang muka minimal 20% untuk cicilan lebih ringan</li>
                            <li>✅ Pilih jangka waktu sesuai kemampuan finansial</li>
                            <li>✅ Bandingkan suku bunga dari beberapa lembaga pembiayaan</li>
                            <li>✅ Pertimbangkan biaya administrasi dan asuransi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let financingChart = null;
        
        // Update slider values
        document.getElementById('downPaymentPercent').addEventListener('input', function() {
            const percent = this.value;
            document.getElementById('downPaymentValue').textContent = percent + '%';
            updateDownPaymentAmount();
        });
        
        document.getElementById('interestRate').addEventListener('input', function() {
            const rate = this.value;
            document.getElementById('interestRateValue').textContent = rate + '%';
        });
        
        function updateDownPaymentAmount() {
            const vehiclePrice = parseFloat(document.getElementById('vehiclePrice').value) || 0;
            const downPaymentPercent = parseFloat(document.getElementById('downPaymentPercent').value) || 0;
            const downPaymentAmount = (vehiclePrice * downPaymentPercent / 100);
            document.getElementById('downPaymentAmount').value = downPaymentAmount.toLocaleString('id-ID');
        }
        
        function calculateFinancing() {
            // Get input values
            const vehiclePrice = parseFloat(document.getElementById('vehiclePrice').value) || 0;
            const downPaymentPercent = parseFloat(document.getElementById('downPaymentPercent').value) || 0;
            const loanTerm = parseInt(document.getElementById('loanTerm').value) || 1;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            
            // Calculate financing
            const downPaymentAmount = vehiclePrice * downPaymentPercent / 100;
            const loanAmount = vehiclePrice - downPaymentAmount;
            const monthlyInterestRate = interestRate / 100 / 12;
            const numberOfPayments = loanTerm * 12;
            
            // Calculate monthly payment
            const monthlyPayment = loanAmount * 
                (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, numberOfPayments)) / 
                (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1);
            
            const totalPayment = monthlyPayment * numberOfPayments;
            const totalInterest = totalPayment - loanAmount;
            
            // Update results
            document.getElementById('monthlyPayment').textContent = 
                'Rp ' + Math.round(monthlyPayment).toLocaleString('id-ID');
            document.getElementById('totalPayment').textContent = 
                'Rp ' + Math.round(totalPayment).toLocaleString('id-ID');
            document.getElementById('totalInterest').textContent = 
                'Rp ' + Math.round(totalInterest).toLocaleString('id-ID');
            document.getElementById('loanAmount').textContent = 
                'Rp ' + Math.round(loanAmount).toLocaleString('id-ID');
            
            // Update chart
            updateChart(loanAmount, totalInterest, downPaymentAmount);
        }
        
        function updateChart(loanAmount, totalInterest, downPaymentAmount) {
            const ctx = document.getElementById('financingChart').getContext('2d');
            
            // Destroy previous chart if exists
            if (financingChart) {
                financingChart.destroy();
            }
            
            financingChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Pokok Pinjaman', 'Total Bunga', 'Uang Muka'],
                    datasets: [{
                        data: [loanAmount, totalInterest, downPaymentAmount],
                        backgroundColor: [
                            '#3b82f6', // Blue for loan amount
                            '#ef4444', // Red for interest
                            '#10b981'  // Green for down payment
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `Rp ${Math.round(value).toLocaleString('id-ID')} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Initialize calculator
        document.addEventListener('DOMContentLoaded', function() {
            updateDownPaymentAmount();
            calculateFinancing();
        });
    </script>
</body>
</html>