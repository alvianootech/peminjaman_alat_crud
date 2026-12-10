<?php
require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['user'])) go('/');

// Nomor WhatsApp CS (ganti sesuai kebutuhan)
$nomorWA = '6282143384522';
$pesanWA = 'Halo CS, saya lupa password akun Peminjaman Alat.';
$urlWA = 'https://wa.me/' . $nomorWA . '?text=' . urlencode($pesanWA);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Password - Peminjaman Alat</title>
  <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body class="login-page">
  <div class="login-wrap">
    <div class="login-card">
      <div class="login-brand">
        <h1>Lupa Password</h1>
        <p>Hubungi Customer Service untuk reset akun</p>
      </div>
      <div class="login-form">
        <div class="forgot-password-info">
          <p>Lengkapi data di bawah ini untuk memudahkan CS membantu Anda reset password.</p>
        </div>
        
        <form id="lupaForm">
          <label for="username">Username</label>
          <input type="text" id="username" placeholder="Masukkan username Anda" required>
          
          <label for="kontak">Email/No. HP (Jika terdaftar)</label>
          <input type="text" id="kontak" placeholder="Masukkan email atau nomor HP" required>
          
          <a href="#" id="btnWa" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="margin-right: 8px;">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
            Chat CS via WhatsApp
          </a>
        </form>

        <div class="login-register">
          <a href="<?= BASE ?>/auth/login.php">← Kembali ke Login</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    const btnWa = document.getElementById('btnWa');
    const inputUser = document.getElementById('username');
    const inputKontak = document.getElementById('kontak');
    const nomorWa = '<?= $nomorWA ?>';

    function updateUrl() {
      const user = inputUser.value || '...';
      const kontak = inputKontak.value || '...';
      const pesan = `Halo CS, saya lupa password akun Peminjaman Alat.\n\nUsername : ${user}\nEmail/No. HP (Jika terdaftar) : ${kontak}`;
      btnWa.href = `https://wa.me/${nomorWa}?text=${encodeURIComponent(pesan)}`;
    }

    inputUser.addEventListener('input', updateUrl);
    inputKontak.addEventListener('input', updateUrl);
    updateUrl();
  </script>
  <script defer src="<?= BASE ?>/assets/js/app.js?v=<?= filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>
</body>
</html>
