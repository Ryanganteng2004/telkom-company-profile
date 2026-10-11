<?php
$pageTitle = 'Beranda - Telkom University';
require 'config/db.php';
require 'includes/header.php';

// Ambil 3 berita terbaru dari database untuk ditampilkan di beranda
$sql_berita = "SELECT * FROM berita ORDER BY tanggal_publish DESC LIMIT 3";
$result_berita = $conn->query($sql_berita);
?>

<!-- Bagian Banner / Hero Section -->
<section style="background: linear-gradient(135deg, var(--primary-dark), var(--primary)); color: white; padding: 80px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 16px;">Selamat Datang di Telkom University</h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 24px; color: #f2f4f7;">
            Pusat unggulan pendidikan tinggi berbasis teknologi informasi dan komunikasi untuk masa depan bangsa.
        </p>
        <a href="programs.php" style="background: white; color: var(--primary); padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block;">Lihat Program Studi</a>
    </div>
</section>

<!-- Bagian Beranda Dinamis: Berita Terbaru dari Database -->
<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
            <div>
                <span class="badge">Informasi Terkini</span>
                <h2>Berita Terbaru</h2>
            </div>
            <a href="news.php" style="color: var(--primary); text-decoration: none; font-weight: bold;">Lihat Semua &rarr;</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
            <?php if ($result_berita && $result_berita->num_rows > 0): ?>
                <?php while ($row = $result_berita->fetch_assoc()): ?>
                    <div class="card">
                        <small style="color: var(--muted);"><?= date('d M Y', strtotime($row['tanggal_publish'])) ?></small>
                        <h3 style="margin: 8px 0 12px; font-size: 1.2rem; color: var(--ink);"><?= htmlspecialchars($row['judul']) ?></h3>
                        <p style="color: var(--muted); font-size: 0.95rem;"><?= htmlspecialchars($row['ringkasan']) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Belum ada berita terbaru yang dipublikasikan.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>