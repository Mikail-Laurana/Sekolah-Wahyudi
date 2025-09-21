<?php
session_start();
require_once 'config/functions.php';
require_once 'config/security.php';

$page_title = "Galeri";
$site_title = "SMA Negeri 1 Contoh";

// ambil data galeri
$gallery = getGalleryByCategory();
?>

<?php include 'components/header.php'; ?>

<div class="container">
    <h2>Galeri Sekolah</h2>
    <div class="gallery-grid">
        <?php if (!empty($gallery)): ?>
            <?php foreach ($gallery as $item): ?>
                <div class="gallery-item">
                    <img src="uploads/gallery/<?= htmlspecialchars($item['image']); ?>" 
                         alt="<?= htmlspecialchars($item['title']); ?>">
                    <p><?= htmlspecialchars($item['title']); ?><br>
                       <small><?= formatTanggal($item['created_at']); ?></small>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Belum ada foto galeri.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>
