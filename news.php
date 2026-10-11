<?php
$pageTitle = 'Berita & Artikel - Telkom University';
require 'config/db.php';
require 'includes/header.php';

// Ambil semua berita dari database diurutkan dari yang terbaru
$sql = "SELECT * FROM berita ORDER BY tanggal_publish DESC";
$result = $conn->query($sql);
?>

<section class="section">
    <div class="container">
        <div class="section-heading" style="margin-bottom: 32px;">
            <span class="badge">Informasi Kampus</span>
            <h1>Berita & Artikel Terbaru</h1>
            <p>Ikuti perkembangan, pengumuman, dan kegiatan akademik terbaru di Telkom University.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <small style="color: var(--muted);"><?= date('d M Y', strtotime($row['tanggal_publish'])) ?></small>
                            <h3 style="margin: 8px 0 12px; font-size: 1.25rem; color: var(--ink);">
                                <a href="news_detail.php?id=<?= $row['id'] ?>" style="text-decoration: none; color: inherit;"><?= htmlspecialchars($row['judul']) ?></a>
                            </h3>
                            <p style="color: var(--muted); font-size: 0.95rem; margin-bottom: 20px;"><?= htmlspecialchars($row['ringkasan']) ?></p>
                        </div>
                        <div>
                            <a href="news_detail.php?id=<?= $row['id'] ?>" style="display: inline-block; padding: 8px 16px; background: var(--soft); color: var(--primary); text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 0.9rem;">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Belum ada berita yang tersedia saat ini.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>