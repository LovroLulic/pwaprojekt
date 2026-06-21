<?php
session_start();
include 'connect.php';
define('UPLPATH', 'images/');

$kategorija = isset($_GET['kategorija']) ? $_GET['kategorija'] : '';

$sql = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC";
$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 's', $kategorija);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($kategorija); ?> - HrVijesti</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <header id="zaglavlje">
        <div class="header-inner">
            <div class="logo">
                <a href="index.php">Hr<span>Vijesti</span></a>
            </div>
            <div class="header-datum"><?php echo date('j. F Y.'); ?></div>
        </div>
        <nav id="navigacija">
            <ul>
                <li><a href="index.php">Početna</a></li>
                <li><a href="kategorija.php?kategorija=Sport" <?php if($kategorija=='Sport') echo 'class="aktivan"'; ?>>Sport</a></li>
                <li><a href="kategorija.php?kategorija=Kultura" <?php if($kategorija=='Kultura') echo 'class="aktivan"'; ?>>Kultura</a></li>
                <li><a href="kategorija.php?kategorija=Tehnologija" <?php if($kategorija=='Tehnologija') echo 'class="aktivan"'; ?>>Tehnologija</a></li>
                <li><a href="kategorija.php?kategorija=Ekonomija" <?php if($kategorija=='Ekonomija') echo 'class="aktivan"'; ?>>Ekonomija</a></li>
                <li><a href="kategorija.php?kategorija=Aktualno" <?php if($kategorija=='Aktualno') echo 'class="aktivan"'; ?>>Aktualno</a></li>
                <li><a href="unos.php" class="nav-unos">+ Dodaj vijest</a></li>
                <li><a href="administrator.php" class="nav-admin"><?php echo (isset($_SESSION['username'])) ? htmlspecialchars($_SESSION['username']) : 'Prijava'; ?></a></li>
            </ul>
        </nav>
    </header>

    <main id="sadrzaj">

        <section class="sekcija">
            <h2 class="sekcija-naslov"><?php echo htmlspecialchars($kategorija); ?></h2>

            <?php if (mysqli_num_rows($result) == 0) { ?>
                <p style="color:#888; font-family:Arial,sans-serif; padding:20px 0;">Nema vijesti u ovoj kategoriji.</p>
            <?php } else { ?>

            <div class="clanci-grid">
            <?php while ($row = mysqli_fetch_array($result)) {
                $slika = ($row['slika'] != '') ? UPLPATH . $row['slika'] : 'https://picsum.photos/400/250?random=' . $row['id'];
            ?>
                <article class="clanak">
                    <a href="clanak.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $slika; ?>" alt="<?php echo htmlspecialchars($row['naslov']); ?>">
                        <div class="clanak-tekst">
                            <span class="kategorija"><?php echo htmlspecialchars($row['kategorija']); ?></span>
                            <h3><?php echo htmlspecialchars($row['naslov']); ?></h3>
                            <p><?php echo htmlspecialchars($row['sazetak']); ?></p>
                            <span class="datum"><?php echo $row['datum']; ?></span>
                        </div>
                    </a>
                </article>
            <?php } ?>
            </div>

            <?php } ?>
        </section>

    </main>

    <footer id="podnozje">
        <div class="footer-inner">
            <div class="footer-info">
                <p class="footer-logo">Hr<span>Vijesti</span></p>
                <p>Vaš izvor pouzdanih vijesti iz Hrvatske i svijeta.</p>
            </div>
            <div class="footer-nav">
                <h4>Kategorije</h4>
                <ul>
                    <li><a href="kategorija.php?kategorija=Sport">Sport</a></li>
                    <li><a href="kategorija.php?kategorija=Kultura">Kultura</a></li>
                    <li><a href="kategorija.php?kategorija=Tehnologija">Tehnologija</a></li>
                    <li><a href="kategorija.php?kategorija=Ekonomija">Ekonomija</a></li>
                </ul>
            </div>
            <div class="footer-kontakt">
                <h4>Kontakt</h4>
                <p>Autor: Lovro Lulić</p>
                <p>Email: <a href="mailto:llulic@tvz.hr">llulic@tvz.hr</a></p>
            </div>
        </div>
        <div class="footer-copyright">
            <p>&copy; 2026 HrVijesti. Sva prava pridržana.</p>
        </div>
    </footer>

<?php mysqli_close($dbc); ?>
</body>
</html>
