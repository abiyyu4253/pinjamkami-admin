<?php
require_once 'config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// KONSTANTA
$ORG_NAME   = 'ADMIN pinjamkami.com';
$ORG_SUB    = 'KHUSUS ADMIN YANG HANYA BISA AKSES';
$FOOT_CODE  = '0001';
$AVATAR_SRC = 'images/avatar-default.png';

// PATH
$BASE  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$LOGIN = ($BASE ? $BASE : '') . '/login_multipage.php';
$DASH  = ($BASE ? $BASE : '') . '/dashboard_adminlte.php';

// LOGOUT
if (isset($_GET['act']) && $_GET['act'] === 'logout') {
    session_destroy();
    header("Location: $LOGIN");
    exit;
}

// CEK SUDAH LOGIN
if (isset($_SESSION['auth'])) {
    header("Location: $DASH");
    exit;
}

$error = '';

// PROSES LOGIN DATABASE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan Password wajib diisi';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_user, username, password, role FROM users WHERE username = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        if ($user) {
            if ($password === $user['password']) {

                session_regenerate_id(true);
                $_SESSION['auth'] = [
                    'id_user'  => $user['id_user'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'avatar'   => $AVATAR_SRC
                ];

                header("Location: $DASH");
                exit;

            } else {
                $error = 'Password salah';
            }
        } else {
            $error = 'Username tidak ditemukan';
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Login — <?= $ORG_NAME ?></title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root{
      --adm-bg:#f4f6f9;
      --adm-sidebar:#1f2937;
      --adm-green:#22c55e;
      --adm-green2:#16a34a;
      --adm-card:#ffffff;
      --adm-border:#e5e7eb;
      --adm-muted:#6b7280;
    }
  </style>
</head>

<body class="min-h-screen bg-[var(--adm-bg)]">
  <main class="mx-auto flex min-h-screen max-w-5xl items-center justify-center px-4 py-10">

    <div class="w-full overflow-hidden rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] shadow-xl">
      <div class="grid grid-cols-1 lg:grid-cols-2">

        <!-- PANEL KIRI -->
        <section class="hidden lg:flex items-center justify-center bg-white p-10">

          <div class="flex flex-col items-center text-center">
  <img 
  src="logopinjamkami.png"
  alt="pinjamkami.com"
  class="w-96 max-w-full mb-6"

  >

  <p class="text-sm text-gray-500">
    ADMIN PINJAMKAMI.COM
  </p>
</div>


          <div class="text-xs text-white/50">
            © <?= date('Y') ?> <?= $ORG_NAME ?>
          </div>
        </section>

        <!-- FORM LOGIN -->
        <section class="p-6 sm:p-10">
          <h2 class="text-2xl font-semibold"><?= $ORG_NAME ?></h2>
          <p class="text-sm text-[var(--adm-muted)]"><?= $ORG_SUB ?></p>

          <?php if ($error): ?>
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form method="post" class="mt-6 space-y-4">
            <div>
              <label class="block text-sm font-medium mb-1">Username</label>
              <input
                name="username"
                class="w-full rounded-xl border border-[var(--adm-border)] px-4 py-3 outline-none focus:border-[var(--adm-green)]"
                placeholder="Masukkan username"
              >
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Password</label>
              <input
                type="password"
                name="password"
                class="w-full rounded-xl border border-[var(--adm-border)] px-4 py-3 outline-none focus:border-[var(--adm-green)]"
                placeholder="Masukkan password"
              >
            </div>

            <button
              class="w-full rounded-xl bg-[var(--adm-green)] py-3 font-semibold text-white hover:bg-[var(--adm-green2)]"
            >
              SIGN IN
            </button>

            <p class="text-center text-xs text-[var(--adm-muted)] pt-2">
              © <?= date('Y') ?> — <?= $FOOT_CODE ?>
            </p>
          </form>
        </section>

      </div>
    </div>

  </main>
</body>
</html>
