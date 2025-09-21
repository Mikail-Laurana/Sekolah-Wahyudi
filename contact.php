<?php
session_start();
require_once 'config/functions.php';
require_once 'config/security.php';

$page_title = "Kontak";
$site_title = "SMA Negeri 1 Contoh";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $message = "CSRF token tidak valid!";
    } elseif (!checkRateLimit("contact_form", 3, 300)) {
        $message = "Terlalu banyak percobaan. Coba lagi nanti.";
    } else {
        $nama  = cleanInput($_POST['nama']);
        $email = cleanInput($_POST['email']);
        $pesan = cleanInput($_POST['pesan']);

        if (!$nama || !$email || !$pesan) {
            $message = "Semua field wajib diisi.";
        } elseif (!validateEmail($email)) {
            $message = "Format email tidak valid.";
        } else {
            try {
                $conn = getConnection();
                $query = "INSERT INTO contact (nama, email, pesan, created_at) 
                          VALUES (:nama, :email, :pesan, NOW())";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':nama', $nama);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':pesan', $pesan);
                $stmt->execute();

                logActivity("contact_form", "Pesan dari $nama ($email)");
                $message = "Pesan berhasil dikirim!";
            } catch (PDOException $e) {
                $message = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
    }
}
?>

<?php include 'components/header.php'; ?>

<div class="container">
    <h2>Hubungi Kami</h2>

    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <form method="post" action="contact.php">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken(); ?>">

        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Pesan</label><br>
        <textarea name="pesan" rows="5" required></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
</div>

<?php include 'components/footer.php'; ?>
