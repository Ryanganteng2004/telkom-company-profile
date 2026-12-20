<?php
$pageTitle = 'Kontak Kami - Telkom University';
require 'includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width: 720px;">
        <div class="section-heading" style="margin-bottom: 32px;">
            <span class="badge">Hubungi Kami</span>
<<<<<<< HEAD
            <h1>Layanan Kontak Resmi</h1>
=======
            <h1>Hubungi Kami Sekarang</h1>
>>>>>>> conflict-demo
            <p>Punya pertanyaan, saran, atau masukan? Kirimkan pesan Anda melalui formulir di bawah ini.</p>
        </div>

        <!-- Notifikasi Status Pengiriman dari Backend -->
        <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
            <div class="card" style="background: #ecfdf5; border-color: #a7f3d0; color: var(--success); padding: 16px; margin-bottom: 24px; border-radius: 12px;">
                <strong>Berhasil!</strong> Terima kasih, pesan Anda telah berhasil dikirim ke sistem.
            </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
            <div class="card" style="background: #fef2f2; border-color: #fecaca; color: var(--primary); padding: 16px; margin-bottom: 24px; border-radius: 12px;">
                <strong>Perhatian:</strong> Gagal mengirim pesan. Pastikan semua kolom terisi dengan benar.
            </div>
        <?php endif; ?>

        <!-- Form mengarah ke process_contact.php dengan metode POST -->
        <form action="process_contact.php" method="POST" class="card" style="display: flex; flex-direction: column; gap: 18px;">
            <div>
                <label for="nama" style="display: block; margin-bottom: 6px; font-weight: bold; font-size: 0.9rem;">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; font-size: 1rem;">
            </div>

            <div>
                <label for="email" style="display: block; margin-bottom: 6px; font-weight: bold; font-size: 0.9rem;">Alamat Email</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; font-size: 1rem;">
            </div>

            <div>
                <label for="subjek" style="display: block; margin-bottom: 6px; font-weight: bold; font-size: 0.9rem;">Subjek Pesan</label>
                <input type="text" id="subjek" name="subjek" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; font-size: 1rem;">
            </div>

            <div>
                <label for="pesan" style="display: block; margin-bottom: 6px; font-weight: bold; font-size: 0.9rem;">Isi Pesan</label>
                <textarea id="pesan" name="pesan" rows="5" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; font-size: 1rem; font-family: inherit;"></textarea>
            </div>

            <button type="submit" style="background: var(--primary); color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; font-size: 1rem; cursor: pointer;">Kirim Pesan</button>
        </form>
    </div>
</section>

<?php require 'includes/footer.php'; ?>