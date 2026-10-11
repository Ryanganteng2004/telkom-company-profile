<?php
require 'config/db.php';

// Ambil ID dari parameter URL dengan pengamanan standar
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    $id = 0;
}

// Ambil data berita berdasarkan ID menggunakan prepared statements
$stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

// Jika berita tidak ditemukan, kembalikan ke halaman berita
if (!$news) {
    header("Location: news.php");
    exit;
}

$pageTitle = htmlspecialchars($news['judul']) . ' - Telkom University';
require 'includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width: 800px;">
        <p style="margin-bottom: 8px;">
            <a href="news.php" style="color: var(--primary); text-decoration: none; font-weight: bold;">&larr; Kembali ke Berita</a>
        </p>
        <small style="color: var(--muted); display: block; margin-bottom: 12px;">Dipublikasikan pada <?= date('d F Y', strtotime($news['tanggal_publish'])) ?></small>
        
        <h1 style="font-size: 2.2rem; color: var(--ink); margin-bottom: 24px; line-height: 1.3;"><?= htmlspecialchars($news['judul']) ?></h1>
        
        <div class="card" style="padding: 32px; margin-bottom: 32px;">
            <p style="font-size: 1.1rem; font-weight: 500; color: var(--primary-dark); margin-bottom: 24px; line-height: 1.6;"><?= htmlspecialchars($news['ringkasan']) ?></p>
            <div style="color: var(--ink); line-height: 1.8; white-space: pre-line;">
                <?= nl2br(htmlspecialchars($news['isi'])) ?>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>