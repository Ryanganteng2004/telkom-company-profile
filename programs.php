<?php
$pageTitle = 'Program Studi - Telkom University';
require 'config/db.php';
require 'includes/header.php';

// Ambil data program studi dari database
$sql = "SELECT * FROM program_studi ORDER BY jenjang ASC, nama ASC";
$result = $conn->query($sql);
?>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="badge">Akademik</span>
            <h1>Program Studi</h1>
            <p>Pilihan program studi unggulan untuk menyiapkan karir di industri masa depan.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <span class="badge"><?= htmlspecialchars($row['jenjang']) ?></span>
                        <h3 style="margin: 12px 0 8px; color: var(--primary-dark);"><?= htmlspecialchars($row['nama']) ?></h3>
                        <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Belum ada data program studi yang tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>