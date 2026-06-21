<?php
session_start();
include 'connect.php';
define('UPLPATH', 'images/');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM vijesti WHERE id = ?";
$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($result);

if (!$row) {
    header('Location: index.php');
    exit();
}

$slika = ($row['slika'] != '') ? UPLPATH . $row['slika'] : 'https://picsum.photos/860/420?random=' . $id;

$kategorija_row = $row['kategorija'];
$sql_vezane = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija=? AND id!=? ORDER BY id DESC LIMIT 4";
$stmt_vezane = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt_vezane, $sql_vezane);
mysqli_stmt_bind_param($stmt_vezane, 'si', $kategorija_row, $id);
mysqli_stmt_execute($stmt_vezane);
$result_vezane = mysqli_stmt_get_result($stmt_vezane);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['naslov']); ?> - HrVijesti</title>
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
                <li><a href="kategorija.php?kategorija=Sport">Sport</a></li>
                <li><a href="kategorija.php?kategorija=Kultura">Kultura</a></li>
                <li><a href="kategorija.php?kategorija=Tehnologija">Tehnologija</a></li>
                <li><a href="kategorija.php?kategorija=Ekonomija">Ekonomija</a></li>
                <li><a href="kategorija.php?kategorija=Aktualno">Aktualno</a></li>
                <li><a href="unos.php" class="nav-unos">+ Dodaj vijest</a></li>
                <li><a href="administrator.php" class="nav-admin"><?php echo (isset($_SESSION['username'])) ? htmlspecialchars($_SESSION['username']) : 'Prijava'; ?></a></li>
            </ul>
        </nav>
    </header>

    <main id="sadrzaj">
        <div class="vijest-wrapper">

            <article class="vijest-clanak">

                <div class="vijest-meta">
                    <span class="kategorija"><?php echo htmlspecialchars($row['kategorija']); ?></span>
                    <span class="datum"><?php echo $row['datum']; ?></span>
                </div>

                <h1 class="vijest-naslov"><?php echo htmlspecialchars($row['naslov']); ?></h1>

                <p class="vijest-meta-info">AUTOR: Lovro Lulić</p>
                <p class="vijest-meta-info">OBJAVLJENO: <?php echo $row['datum']; ?></p>

                <?php if ($row['sazetak'] != '') { ?>
                    <p class="vijest-uvod"><?php echo nl2br(htmlspecialchars($row['sazetak'])); ?></p>
                <?php } ?>

                <figure class="vijest-slika">
                    <img src="<?php echo $slika; ?>" alt="<?php echo htmlspecialchars($row['naslov']); ?>">
                    <figcaption>Foto: HrVijesti</figcaption>
                </figure>

                <div class="vijest-sadrzaj">
                    <?php
                    $odlomci = explode("\n", trim($row['tekst']));
                    foreach ($odlomci as $odlomak) {
                        $odlomak = trim($odlomak);
                        if ($odlomak !== '') {
                            echo '<p>' . htmlspecialchars($odlomak) . '</p>';
                        }
                    }
                    ?>
                </div>

                <div class="vijest-povratak">
                    <a href="index.php" class="btn-povratak">&larr; Povratak na naslovnicu</a>
                    <a href="kategorija.php?kategorija=<?php echo urlencode($row['kategorija']); ?>" class="btn-povratak"><?php echo htmlspecialchars($row['kategorija']); ?> &rarr;</a>
                </div>

            </article>

            <aside id="bocna-traka">
                <div class="sidebar-blok">
                    <h3>Vezane vijesti</h3>
                    <ul class="vezane-vijesti">
                    <?php
                    $ima_vezanih = false;
                    while ($vez = mysqli_fetch_array($result_vezane)) {
                        $ima_vezanih = true;
                        $vez_slika = ($vez['slika'] != '') ? UPLPATH . $vez['slika'] : 'https://picsum.photos/80/60?random=' . $vez['id'];
                    ?>
                        <li>
                            <a href="clanak.php?id=<?php echo $vez['id']; ?>">
                                <img src="<?php echo $vez_slika; ?>" alt="<?php echo htmlspecialchars($vez['naslov']); ?>">
                                <span><?php echo htmlspecialchars($vez['naslov']); ?></span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if (!$ima_vezanih) { ?>
                        <li><p style="color:#888; font-size:0.85rem; font-family:Arial,sans-serif;">Nema vezanih vijesti.</p></li>
                    <?php } ?>
                    </ul>
                </div>

                <div class="sidebar-blok">
                    <h3>Detalji</h3>
                    <ul class="objava-detalji">
                        <li><strong>Kategorija:</strong> <?php echo htmlspecialchars($row['kategorija']); ?></li>
                        <li><strong>Datum:</strong> <?php echo $row['datum']; ?></li>
                        <li><strong>Autor:</strong> Lovro Lulić</li>
                    </ul>
                </div>
            </aside>

        </div>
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
