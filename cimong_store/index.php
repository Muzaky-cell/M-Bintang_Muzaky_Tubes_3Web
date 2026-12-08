<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $id        = $_POST['id'] ?? '';
    $judul     = trim($_POST['judul'] ?? '');
    $gambar    = trim($_POST['gambar'] ?? 'image/gskof.jpg');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($judul !== '' && $deskripsi !== '') {
        if ($id === '') {
            // CREATE
            $stmt = mysqli_prepare($conn, "INSERT INTO akun (judul, gambar, deskripsi) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $judul, $gambar, $deskripsi);
            mysqli_stmt_execute($stmt);
        } else {
            // UPDATE
            $idInt = (int) $id;
            $stmt = mysqli_prepare($conn, "UPDATE akun SET judul = ?, gambar = ?, deskripsi = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $judul, $gambar, $deskripsi, $idInt);
            mysqli_stmt_execute($stmt);
        }
    }
    header("Location: index.php");
    exit;
}


$editData = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM akun WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($res);
}


$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = mysqli_prepare($conn, "SELECT * FROM akun WHERE judul LIKE ? OR deskripsi LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $daftarAkun = mysqli_stmt_get_result($stmt);
} else {
    $daftarAkun = mysqli_query($conn, "SELECT * FROM akun ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cimong Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">
                <img src="image/logo.jpeg" alt="Logo toko">
            </a>

            <div class="menu">
                <a href="index.php">Home</a>
                <a href="#tentang">Tentang</a>
                <a href="#katalog">Katalog</a>
            </div>

            <form class="pencarian" action="index.php" method="get">
                <input type="text" id="search_input" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Cari akun, Rank, Harga" aria-label="Cari akun">
                <button type="submit">Cari</button>
            </form>

            <div class="nav-kanan">
                <a href="index.php" class="profil">
                    <img src="image/dela.jpg" alt="Foto profil">
                </a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </nav>
    </header>

    <div class="layout">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar">
            <a href="index.php" class="sidebar-link"><i class="fa-solid fa-house"></i>Home</a>
            <a href="#search_input" class="sidebar-link"><i class="fa-solid fa-magnifying-glass"></i>Search</a>
            <a href="#katalog" class="sidebar-link"><i class="fa-solid fa-book"></i>My Library</a>

            <p class="sidebar-judul">Akun Terbaik Juragan!!</p>

            <a href="#katalog" class="sidebar-link"><img src="image/gskof.jpg" alt="Akun Gusion KOF">Gusion (KOF)</a>
            <a href="#katalog" class="sidebar-link"><img src="image/gojo.jpg" alt="Akun Xavier Gojo">Xavier (Gojo)</a>
            <a href="#katalog" class="sidebar-link"><img src="image/megumi.jpg" alt="Akun Julian Megumi">Julian (Megumi)</a>
        </aside>

        <!-- ===== KONTEN UTAMA ===== -->
        <main class="konten">
            <h1>Hello, Juragann</h1>
            <h3>carii akun ya juragann?</h3>
            <p>Juragan nyari di tempat yang cocok nih, ada banyak pilihan akun di sini. Silakan dipilih dulu, Juragan.</p>

            <!-- ===== FORM CRUD (CREATE & UPDATE) ===== -->
            <section class="crud-box">
                <h4><?= $editData ? 'Edit Akun: ' . htmlspecialchars($editData['judul']) : 'Tambah Akun Baru' ?></h4>
                <form class="crud-form" method="post" action="index.php">
                    <input type="hidden" name="id" value="<?= $editData ? (int)$editData['id'] : '' ?>">
                    <input type="text" name="judul" placeholder="Nama Akun " value="<?= $editData ? htmlspecialchars($editData['judul']) : '' ?>" required>
                    <input type="text" name="gambar" placeholder="Path gambar " value="<?= $editData ? htmlspecialchars($editData['gambar']) : '' ?>" required>
                    <input type="text" name="deskripsi" placeholder="Deskripsi skin &amp; rank..." value="<?= $editData ? htmlspecialchars($editData['deskripsi']) : '' ?>" required>
                    <button type="submit" name="simpan"><?= $editData ? 'Update' : 'Tambah' ?></button>
                    <?php if ($editData): ?>
                        <a href="index.php" class="batal">Batal</a>
                    <?php endif; ?>
                </form>
            </section>

            <!-- ===== DAFTAR AKUN (READ, UPDATE, DELETE) ===== -->
            <section class="daftar-akun" id="katalog">
                <?php while ($row = mysqli_fetch_assoc($daftarAkun)): ?>
                    <div class="kartu-akun">
                        <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="Tampilan profil akun <?= htmlspecialchars($row['judul']) ?>">
                        <p><strong><?= htmlspecialchars($row['judul']) ?></strong> — <?= htmlspecialchars($row['deskripsi']) ?></p>
                        <span>Klik untuk melihat selengkapnya</span>
                        <div class="kartu-crud-aksi">
                            <a href="index.php?edit=<?= (int)$row['id'] ?>" class="edit">Edit</a>
                            <a href="hapus.php?id=<?= (int)$row['id'] ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus akun ini?')">Hapus</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </section>

            <p id="tentang">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Assumenda ipsa omnis earum facere est aliquid atque numquam voluptas nesciunt, aspernatur deserunt molestias nostrum fuga reprehenderit iste itaque, excepturi quod officiis?
            Ducimus est necessitatibus repudiandae ipsam nulla voluptate eveniet accusantium accusamus omnis delectus reiciendis voluptatibus ea ut, dolor perspiciatis possimus quo doloribus at nihil temporibus harum deserunt consectetur. Doloremque, tenetur aliquam.
            Aperiam odio eveniet unde rem quae consequuntur, repudiandae dolor vitae dignissimos! Asperiores neque minima quisquam quasi, adipisci assumenda fuga rerum iure ad accusantium dicta officiis corrupti, perferendis et! Doloribus, nobis.
            Natus atque animi optio, incidunt culpa pariatur. Eius, repudiandae suscipit vel laboriosam fugiat, distinctio magnam recusandae consectetur sapiente quibusdam laborum obcaecati vero modi explicabo molestias sed illo nihil delectus dolorum.
            Voluptatibus molestias obcaecati pariatur perferendis repellat! Voluptatum consequuntur numquam accusantium porro temporibus eos asperiores qui vero atque, voluptates aliquid nostrum, inventore delectus laboriosam soluta velit nisi! Consectetur reiciendis saepe obcaecati.
            Totam, facilis fuga dolore tempora temporibus vel maiores commodi harum voluptatem error ex dolores et, corporis dolorum officiis. Est quam, dolore veniam molestiae dicta facere consectetur explicabo obcaecati nostrum? Ducimus?
            Fugiat vitae accusantium sed perspiciatis asperiores pariatur quia in odit facere exercitationem blanditiis accusamus, veritatis nemo. Placeat quidem deleniti possimus accusantium magnam error. Repellendus sint, repudiandae porro aut rerum enim!
            Deleniti exercitationem quidem magnam, vel excepturi nisi et sint temporibus illum dignissimos, repudiandae optio! Eveniet ab quisquam illum voluptatem est esse ea, eos mollitia culpa, totam excepturi reprehenderit hic facere.
            Et blanditiis, nihil non aut minus consequuntur rem quisquam corporis nobis. Dolore odio aspernatur voluptatibus possimus alias totam, tempora cum? Voluptatem, nisi sint? Sapiente quae consectetur, rerum obcaecati provident reprehenderit.
            Repudiandae deleniti aliquid in atque, cum iure impedit officiis error eum aut aperiam tempore ea, magnam quam ex molestiae obcaecati corporis omnis ducimus id libero sint recusandae voluptatibus optio. Rerum.
            Beatae, sapiente necessitatibus minus iste adipisci, explicabo, rem molestiae eveniet rerum quae nihil nemo? Quibusdam a libero quisquam error eligendi quasi repudiandae eos? Placeat pariatur illo nihil, rem itaque repudiandae.
            Molestias hic minus a modi, consequatur unde repellat provident? Non placeat omnis modi illum, eos, nesciunt quas iste blanditiis in officia laboriosam tempora rerum excepturi doloremque quod dolore natus quos.
            Quo enim dignissimos aut quis dolore maiores ratione minima eum repudiandae vel tempore odit magni corporis fuga, laborum incidunt deleniti maxime, iure quas corrupti? Quos fugit laboriosam aut sequi eos.
            Eius incidunt enim ullam sapiente quas consequatur blanditiis recusandae, debitis labore sit? Itaque rerum eligendi iusto deserunt ipsum assumenda cupiditate culpa consectetur quos ullam harum maxime rem, dolor libero quas?
            Consequatur fugit, dolore at eum delectus culpa, voluptatem, iste veritatis ducimus quis officiis in repellendus quidem vel labore debitis dolor similique illo eius ex dignissimos amet officia porro recusandae! Provident.
            Voluptatum pariatur fuga mollitia neque aliquam doloribus, sint soluta quibusdam culpa. Repellat nesciunt cum, aspernatur in fugiat ducimus harum rerum magnam maiores eos assumenda, corrupti amet dolorum quas quis possimus.
            Nobis quidem commodi nam nihil quod, obcaecati nisi beatae. Recusandae ut quas corrupti a nulla illum unde. Ipsam, cumque temporibus necessitatibus dolorem enim labore eligendi aperiam tempore at eveniet quo!
            Eum odio harum dolore libero placeat veniam eos enim optio provident ea, tenetur, perspiciatis consectetur porro perferendis, quisquam aliquid. Obcaecati debitis aliquid cum quae consequuntur perferendis beatae impedit explicabo sequi!
            Minima, sequi eum saepe qui inventore explicabo dignissimos, voluptatum blanditiis quaerat at aut, adipisci eaque fuga dolores nesciunt. Laudantium adipisci ullam accusamus dicta accusantium placeat modi quo mollitia quaerat ipsum.
            Quo doloribus, enim consequatur porro repellendus ratione aperiam ab ex sed, reprehenderit soluta inventore pariatur eaque, earum modi laborum rerum aliquid! Neque earum ab vero rem quibusdam ea eaque culpa.</p>
        </main>

    </div>
    
     <button type="button" id="btnBackToTop" title="Kembali ke atas">
    <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
    const btnBackToTop = document.getElementById('btnBackToTop');

    // Munculkan tombol saat halaman di-scroll ke bawah lebih dari 200px
    window.addEventListener('scroll', function () {
        if (window.scrollY > 200) {
            btnBackToTop.style.display = 'flex';
        } else {
            btnBackToTop.style.display = 'none';
        }
    });

    // Kembali ke paling atas dengan animasi halus saat tombol diklik
    btnBackToTop.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
   
    <footer>
        <a href="index.php" class="logo-bawah">
            <img src="image/logo.jpeg" alt="Logo toko">
        </a>

        <nav class="menu-bawah">
            <a href="index.php">Home</a>
            <a href="#tentang">Tentang</a>
            <a href="#katalog">Katalog</a>
        </nav>

        <div class="instagram">
            <p>Follow My Instagram</p>
            <a href="https://www.instagram.com/mmuzekk/">@Muzzek</a>
        </div>
    </footer>


   
</body>
</html>
