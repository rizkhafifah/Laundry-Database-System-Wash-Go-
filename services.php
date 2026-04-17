<?php
require 'koneksi.php';
$services = mysqli_query($conn, "SELECT * FROM services");
include 'header.php';
?>

<div class="max-w-7xl mx-auto pt-32 px-6">
        <header class="text-center mb-16">
            <h1 class="text-4xl font-black mb-4">Services & Pricing</h1>
            <p class="text-slate-400">Choose the best package for your favorite clothes.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php while($s = mysqli_fetch_assoc($services)): ?>
                <div class="glass p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-blue-600/10 rounded-2xl flex items-center justify-center text-blue-500 mb-6">
                        <i data-lucide="package" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2"><?= $s['name'] ?></h3>
                    <p class="text-2xl font-black text-blue-400 mb-4 italic">Rp <?= number_format($s['price_per_kg'], 0, ',', '.') ?><span class="text-xs text-slate-500 not-italic font-normal"> /Kg</span></p>
                    <p class="text-slate-400 text-sm mb-8 flex-grow"><?= $s['description'] ?></p>
                    <a href="track.php" class="w-full py-3 glass border border-white/10 rounded-xl font-bold hover:bg-white/5 transition-all">Order Now</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php include 'footer.php'; ?>
