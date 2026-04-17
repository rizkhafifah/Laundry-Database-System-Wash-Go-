<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit;
}

// Fetch Stats
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));

// Self-healing migration for English ENUMs
$check_column = mysqli_fetch_assoc(mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'status'"));
if (strpos($check_column['Type'], 'Di Proses') !== false) {
    mysqli_query($conn, "ALTER TABLE orders MODIFY COLUMN status ENUM('Pending', 'Processing', 'Completed', 'Picked Up') DEFAULT 'Pending'");
    mysqli_query($conn, "ALTER TABLE orders MODIFY COLUMN payment_status ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid'");
    mysqli_query($conn, "UPDATE orders SET status = 'Processing' WHERE status = 'Di Proses'");
    mysqli_query($conn, "UPDATE orders SET status = 'Completed' WHERE status = 'Selesai'");
    mysqli_query($conn, "UPDATE orders SET status = 'Picked Up' WHERE status = 'Di Ambil'");
    mysqli_query($conn, "UPDATE orders SET payment_status = 'Paid' WHERE payment_status = 'Lunas'");
    mysqli_query($conn, "UPDATE orders SET payment_status = 'Unpaid' WHERE payment_status = 'Belum Lunas'");
}

$pending_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE status='Pending'"));
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders"))['total'] ?? 0;

// Removed mappings as DB now uses English

// Handle Status Update
if (isset($_POST['update_status'])) {
    $oid = mysqli_real_escape_string($conn, $_POST['order_id']);
    $nstatus = mysqli_real_escape_string($conn, $_POST['new_status']);
    mysqli_query($conn, "UPDATE orders SET status='$nstatus' WHERE id='$oid'");
    header("Location: dashboard.php");
    exit;
}

// Handle Add Order
if (isset($_POST['add_order'])) {
    $cname = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $cphone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $sid = $_POST['service_id'];
    $weight = $_POST['weight'];
    
    // Get Service Price
    $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price_per_kg FROM services WHERE id=$sid"));
    $total = $s['price_per_kg'] * $weight;
    
    // Create Customer
    mysqli_query($conn, "INSERT INTO customers (name, phone) VALUES ('$cname', '$cphone')");
    $cid = mysqli_insert_id($conn);
    
    // Create Order
    $oid = "LX-" . rand(1000, 9999) . "-" . date('is');
    $uid = $_SESSION['admin_id'];
    mysqli_query($conn, "INSERT INTO orders (id, customer_id, user_id, service_id, weight, total_price) 
                         VALUES ('$oid', $cid, $uid, $sid, $weight, $total)");
    
    header("Location: dashboard.php");
    exit;
}

$orders = mysqli_query($conn, "SELECT orders.*, customers.name as cname, services.name as sname 
                              FROM orders 
                              JOIN customers ON orders.customer_id = customers.id 
                              JOIN services ON orders.service_id = services.id 
                              ORDER BY created_at DESC");

$services = mysqli_query($conn, "SELECT * FROM services");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Wash & Go</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background-color: #020617; color: white; }
        .glass { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="p-6 md:p-12">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
            <div>
                <h1 class="text-3xl font-black mb-1">Laundry Management</h1>
                <p class="text-slate-500">Admin Logged in: <span class="text-blue-400"><?= $_SESSION['admin_user'] ?></span></p>
            </div>
            <div class="flex items-center gap-4">
                <a href="../index.php" class="px-6 py-3 glass border border-white/10 rounded-xl font-bold flex items-center gap-2 hover:bg-white/5 transition-all text-sm">
                    <i data-lucide="home" class="w-4 h-4 text-blue-400"></i> Home
                </a>
                <button onclick="document.getElementById('modalOrder').classList.remove('hidden')" class="px-6 py-3 bg-blue-600 rounded-xl font-bold flex items-center gap-2 hover:bg-blue-700 transition-all text-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> New Order
                </button>
                <a href="logout.php" title="Logout" class="p-3 bg-red-500/10 text-red-400 rounded-xl hover:bg-red-500/20 transition-all">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="glass p-8 rounded-3xl">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Total Orders</p>
                <p class="text-3xl font-black"><?= $total_orders ?></p>
            </div>
            <div class="glass p-8 rounded-3xl border-l-4 border-yellow-500">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Pending</p>
                <p class="text-3xl font-black"><?= $pending_orders ?></p>
            </div>
            <div class="glass p-8 rounded-3xl border-l-4 border-blue-500">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Revenue</p>
                <p class="text-3xl font-black">Rp <?= number_format($revenue, 0, ',', '.') ?></p>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="glass rounded-3xl overflow-hidden border border-white/5">
            <div class="p-6 bg-white/5 border-b border-white/5 font-bold">Recent Orders List</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs text-slate-500 uppercase border-b border-white/5">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Customer Name</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Service</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php while($row = mysqli_fetch_assoc($orders)): ?>
                        <tr class="border-b border-white/5 hover:bg-white/5">
                            <td class="px-6 py-4 font-bold text-blue-400"><?= $row['id'] ?></td>
                            <td class="px-6 py-4"><?= $row['cname'] ?></td>
                            <td class="px-6 py-4">
                                <form action="" method="POST" class="flex items-center">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="new_status" onchange="this.form.submit()" class="bg-slate-800 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] font-black uppercase cursor-pointer outline-none hover:border-blue-500/50 transition-all select-status <?= $row['status'] == 'Completed' ? 'text-green-400' : 'text-blue-400' ?>">
                                        <?php 
                                        $statuses = ['Pending', 'Processing', 'Completed', 'Picked Up'];
                                        foreach($statuses as $st): ?>
                                            <option value="<?= $st ?>" class="bg-slate-900" <?= $row['status'] == $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td class="px-6 py-4 text-slate-400"><?= $row['sname'] ?></td>
                            <td class="px-6 py-4 font-bold">Rp <?= number_format($row['total_price'],0,',','.') ?></td>
                            <td class="px-6 py-4"><i data-lucide="more-horizontal" class="w-4 h-4 text-slate-600"></i></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Order -->
    <div id="modalOrder" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6 backdrop-blur-md bg-slate-950/80">
        <div class="glass w-full max-w-lg p-10 rounded-3xl relative">
            <button onclick="document.getElementById('modalOrder').classList.add('hidden')" class="absolute top-6 right-6 text-slate-500 hover:text-white"><i data-lucide="x"></i></button>
            <h2 class="text-2xl font-black mb-8">Add New Order</h2>
            <form action="" method="POST" class="space-y-6">
                <input type="text" name="customer_name" placeholder="Customer Name" required class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none">
                <input type="text" name="customer_phone" placeholder="Phone Number" required class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none">
                <select name="service_id" required class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none">
                    <option value="">Choose Service</option>
                    <?php mysqli_data_seek($services, 0); while($s = mysqli_fetch_assoc($services)): ?>
                        <option value="<?= $s['id'] ?>"><?= $s['name'] ?> - (Rp <?= number_format($s['price_per_kg'],0,',','.') ?>/kg)</option>
                    <?php endwhile; ?>
                </select>
                <input type="number" step="0.1" name="weight" placeholder="Weight (Kg)" required class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none">
                <button type="submit" name="add_order" class="w-full py-4 bg-blue-600 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-xl">Save Transaction</button>
            </form>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
