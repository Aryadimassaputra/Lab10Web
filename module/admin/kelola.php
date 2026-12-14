<?php
// Akses sudah dibatasi di router (Auth::requireRole('admin')).
// Dipanggil lagi di sini sebagai lapisan pertahanan tambahan.
Auth::requireRole("admin");
?>
<h2>Kelola Pengguna (Admin)</h2>
<p>Halaman ini hanya dapat dibuka oleh role <strong>admin</strong>.</p>
<p>Login sebagai: <?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></p>
