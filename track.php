<?php
require 'koneksi.php';

$order = null;
$error = "";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT orders.*, customers.name as customer_name, services.name as service_name 
              FROM orders 
              JOIN customers ON orders.customer_id = customers.id
              JOIN services ON orders.service_id = services.id
              WHERE orders.id = '$id'";
    
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $order = mysqli_fetch_assoc($result);
    } else {
        $error = "Order ID not found.";
    }
}

// Removed mappings as DB now uses English

include 'header.php';
?>

<div class="max-w-4xl mx-auto pt-32 pb-20 px-6">
        <header class="text-center mb-16">
            <h1 class="text-4xl font-extrabold mb-4">Track Laundry</h1>
            <p class="text-slate-400">Monitor your laundry process in detail.</p>
        </header>

        <form action="" method="GET" class="mb-12">
            <div class="relative">
                <input type="text" name="id" placeholder="Enter Order ID (e.g., LX-XXXX)" 
                       value="<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>"
                       class="w-full bg-slate-900 border-2 border-slate-800 rounded-2xl py-6 px-10 text-xl focus:border-blue-500 outline-none transition-all">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 bg-blue-600 p-4 rounded-xl hover:bg-blue-700 transition-all">
                    <i data-lucide="search" class="w-6 h-6"></i>
                </button>
            </div>
            <?php if($error): ?>
                <p class="text-red-400 mt-4 text-center font-medium"><?= $error ?></p>
            <?php endif; ?>
        </form>

        <?php if($order): ?>
            <div class="glass p-10 rounded-3xl border border-white/10 shadow-2xl">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
                    <div>
                        <h2 class="text-2xl font-bold mb-1">Order Status</h2>
                        <p class="text-sm text-slate-500">ID: <?= $order['id'] ?></p>
                    </div>
                    <div class="text-right">
                        <span class="px-6 py-2 bg-blue-600/20 text-blue-400 rounded-full text-xs font-black uppercase tracking-widest border border-blue-600/30">
                            <?= $order['status'] ?>
                        </span>
                        <p class="text-xs text-slate-500 mt-3 italic">Update: <?= date('d M Y, H:i', strtotime($order['updated_at'])) ?></p>
                    </div>
                </div>

                <!-- Visual Tracker -->
                <div class="relative py-10 mb-10">
                    <div class="progress-bar">
                        <?php
                        $steps = ['Pending', 'Processing', 'Completed', 'Picked Up'];
                        $idx = array_search($order['status'], $steps);
                        $percent = ($idx / 3) * 100;
                        ?>
                        <div class="progress-fill" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="flex justify-between items-center absolute w-full top-1/2 -translate-y-1/2 px-1">
                        <?php foreach($steps as $i => $step): ?>
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full border-4 border-slate-950 flex items-center justify-center transition-all <?= $idx >= $i ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-500' ?>">
                                    <i data-lucide="<?= ['package', 'clock', 'check-circle-2', 'truck'][$i] ?>" class="w-4 h-4"></i>
                                </div>
                                <span class="text-[10px] mt-2 font-bold uppercase tracking-tighter text-slate-500"><?= $step ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-sm pt-8 border-t border-white/5">
                    <div class="space-y-4">
                        <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-bold"><?= $order['customer_name'] ?></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Service</span><span class="font-bold"><?= $order['service_name'] ?></span></div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between"><span class="text-slate-500">Weight</span><span class="font-bold"><?= $order['weight'] ?> Kg</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Payment Status</span><span class="font-bold <?= $order['payment_status'] == 'Paid' ? 'text-green-400' : 'text-red-400' ?>"><?= $order['payment_status'] ?></span></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php include 'footer.php'; ?>
