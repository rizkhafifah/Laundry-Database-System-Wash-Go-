<?php
session_start();
require '../koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_user'] = $user['username'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_id']   = $user['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Wash & Go</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background-color: #020617; color: white; }
        .glass { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <a href="../index.php" class="inline-flex items-center gap-2 text-slate-500 hover:text-white transition-colors mb-6 font-bold text-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
        </a>
        <div class="glass p-10 rounded-3xl shadow-2xl border border-white/5">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black mb-2">Staff Portal</h1>
            <p class="text-slate-500 text-sm">Sign in to manage customer laundry.</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="mb-6 bg-red-500/10 border border-red-500/50 p-4 rounded-xl text-red-400 text-sm text-center">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full bg-slate-900 border border-slate-800 rounded-xl py-4 px-6 focus:border-blue-500 outline-none transition-all">
            </div>
            <button type="submit" name="login" class="w-full py-4 bg-blue-600 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-xl shadow-blue-600/20">
                Login Now
            </button>
        </form>
        <p class="mt-8 text-center text-slate-600 text-[10px] uppercase font-bold tracking-widest">Secure Access Protocol</p>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
