<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
$conn = getPDO();

$userId = isset($_GET['id']) ? $_GET['id'] : null;

if (!$userId) {
    throw new Exception("User ID is required");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    throw new Exception("User not found");
}

// Fetch user's orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
$stmt->execute([':user_id' => $userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CasawiTech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            bg: '#ffffff',
                            text: '#111111',
                            accent: '#ff0033',
                            light: '#f5f5f5',
                            gray: '#888888'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #111111;
            background-image: radial-gradient(#ff003311 1px, transparent 1px);
            background-size: 40px 40px;
            background-position: -19px -19px;
        }
        .profile-card {
            opacity: 0;
            transform: translateY(20px);
        }
        .stat-card {
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .order-item {
            opacity: 0;
            transform: translateY(10px);
        }
        .chart-container {
            opacity: 0;
            transform: scale(0.95);
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .badge {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-primary-bg border-b border-primary-light sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="text-3xl font-bold text-primary-accent">
                    CasawiTech
                </a>
                <div class="flex items-center space-x-6">
                    <a href="products.php" class="text-primary-gray hover:text-primary-accent transition-colors duration-250">
                        <i class="fas fa-store mr-2"></i>
                        Store
                    </a>
                    <a href="cart.php" class="text-primary-gray hover:text-primary-accent transition-colors duration-250">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Cart
                    </a>
                    <a href="logout.php" class="text-primary-gray hover:text-primary-accent transition-colors duration-250">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Information -->
            <div class="lg:col-span-1">
                <div class="profile-card bg-primary-bg rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-8">
                        <div class="text-center">
                            <div class="w-32 h-32 mx-auto bg-primary-light rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-user-circle text-6xl text-primary-accent"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-primary-text"><?php echo htmlspecialchars($user['username']); ?></h2>
                            <p class="text-primary-gray mt-2"><?php echo htmlspecialchars($user['email']); ?></p>
                            <p class="text-primary-gray mt-1">Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                        </div>

                        <div class="mt-8 space-y-4">
                            <div class="flex items-center justify-between p-4 bg-primary-light rounded-lg">
                                <span class="text-primary-gray">Total Orders</span>
                                <span class="text-xl font-bold text-primary-text"><?php echo $total_orders; ?></span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-primary-light rounded-lg">
                                <span class="text-primary-gray">Total Spent</span>
                                <span class="text-xl font-bold text-primary-accent"><?php echo number_format($total_spent, 2); ?> DHs</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-primary-light rounded-lg">
                                <span class="text-primary-gray">Reward Points</span>
                                <span class="text-xl font-bold text-primary-text"><?php echo $reward_points; ?></span>
                            </div>
                        </div>

                        <div class="mt-8">
                            <button onclick="location.href='edit_profile.php'" 
                                    class="w-full bg-primary-accent hover:bg-opacity-90 text-white py-3 px-4 rounded-lg transition-colors duration-250">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="stat-card bg-primary-bg rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-primary-gray">Active Orders</p>
                                <h3 class="text-2xl font-bold text-primary-text mt-2"><?php echo $active_orders; ?></h3>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-shipping-fast text-blue-500"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card bg-primary-bg rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-primary-gray">Wishlist Items</p>
                                <h3 class="text-2xl font-bold text-primary-text mt-2"><?php echo $wishlist_count; ?></h3>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-heart text-primary-accent"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card bg-primary-bg rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-primary-gray">Reviews</p>
                                <h3 class="text-2xl font-bold text-primary-text mt-2"><?php echo $reviews_count; ?></h3>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-star text-yellow-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Spending Chart -->
                <div class="profile-card bg-primary-bg rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-primary-text mb-6">Spending History</h3>
                    <div class="chart-container h-64">
                        <canvas id="spendingChart"></canvas>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="profile-card bg-primary-bg rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-primary-light">
                        <h3 class="text-xl font-bold text-primary-text">Recent Orders</h3>
                    </div>
                    <div class="divide-y divide-primary-light">
                        <?php foreach ($recent_orders as $order): ?>
                            <div class="order-item p-6 hover:bg-primary-light transition-colors duration-250">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-primary-text">Order #<?php echo $order['id']; ?></p>
                                        <p class="text-sm text-primary-gray mt-1"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-primary-accent"><?php echo number_format($order['total_amount'], 2); ?> DHs</p>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php 
                                            echo match($order['status']) {
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'shipped' => 'bg-blue-100 text-blue-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                default => 'bg-primary-light text-primary-gray'
                                            };
                                        ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <a href="track_order.php?id=<?php echo $order['id']; ?>" 
                                       class="text-primary-accent hover:text-primary-accent/80 text-sm font-medium">
                                        Track Order <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Initialize GSAP
        gsap.registerPlugin(ScrollTrigger);

        // Profile card animation
        gsap.to('.profile-card', {
            opacity: 1,
            y: 0,
            duration: 0.8,
            stagger: 0.2,
            ease: 'power3.out'
        });

        // Stat cards animation
        gsap.to('.stat-card', {
            opacity: 1,
            x: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: 'power3.out'
        });

        // Order items animation
        gsap.to('.order-item', {
            opacity: 1,
            y: 0,
            duration: 0.6,
            stagger: 0.1,
            scrollTrigger: {
                trigger: '.order-item',
                start: 'top bottom-=100',
                toggleActions: 'play none none reverse'
            }
        });

        // Chart animation
        gsap.to('.chart-container', {
            opacity: 1,
            scale: 1,
            duration: 0.8,
            ease: 'power3.out'
        });

        // Initialize spending chart
        const ctx = document.getElementById('spendingChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_keys($spending_history)); ?>,
                datasets: [{
                    label: 'Monthly Spending',
                    data: <?php echo json_encode(array_values($spending_history)); ?>,
                    borderColor: '#ff0033',
                    backgroundColor: 'rgba(255, 0, 51, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(136, 136, 136, 0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value + ' DHs';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>

