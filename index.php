<?php session_start(); include 'connect.php'; define('UPLPATH', 'images/'); ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HrVijesti - Najnovije vijesti iz Hrvatske i svijeta</title>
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
                <li><a href="index.php" class="aktivan">Početna</a></li>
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

        <?php
        $query_istaknuto = "SELECT * FROM vijesti WHERE arhiva=0 ORDER BY id DESC LIMIT 1";
        $result_istaknuto = mysqli_query($dbc, $query_istaknuto);
        if ($row_ist = mysqli_fetch_array($result_istaknuto)) {
            $slika_ist = ($row_ist['slika'] != '') ? UPLPATH . $row_ist['slika'] : 'https://picsum.photos/900/400?random=' . $row_ist['id'];
        ?>
        <section class="istaknuto">
            <article class="clanak-istaknuto">
                <a href="clanak.php?id=<?php echo $row_ist['id']; ?>">
                    <img src="<?php echo $slika_ist; ?>" alt="<?php echo htmlspecialchars($row_ist['naslov']); ?>">
                    <div class="istaknuto-tekst">
                        <span class="kategorija"><?php echo htmlspecialchars($row_ist['kategorija']); ?></span>
                        <h1><?php echo htmlspecialchars($row_ist['naslov']); ?></h1>
                        <p><?php echo htmlspecialchars($row_ist['sazetak']); ?></p>
                    </div>
                </a>
            </article>
        </section>
        <?php } ?>

        <?php
        $kategorije = ['Aktualno', 'Sport', 'Kultura', 'Tehnologija', 'Ekonomija'];

        foreach ($kategorije as $kat) {
            $sql_provjera = "SELECT COUNT(*) as broj FROM vijesti WHERE arhiva=0 AND kategorija=?";
            $stmt_provjera = mysqli_stmt_init($dbc);
            mysqli_stmt_prepare($stmt_provjera, $sql_provjera);
            mysqli_stmt_bind_param($stmt_provjera, 's', $kat);
            mysqli_stmt_execute($stmt_provjera);
            $res_provjera = mysqli_stmt_get_result($stmt_provjera);
            $row_provjera = mysqli_fetch_array($res_provjera);
            if ($row_provjera['broj'] == 0) continue;
        ?>

        <section class="sekcija">
            <h2 class="sekcija-naslov">
                <?php echo $kat; ?>
                <a href="kategorija.php?kategorija=<?php echo urlencode($kat); ?>" class="sekcija-vise">Sve vijesti &rarr;</a>
            </h2>
            <div class="clanci-grid">
            <?php
            $sql = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC LIMIT 3";
            $stmt = mysqli_stmt_init($dbc);
            mysqli_stmt_prepare($stmt, $sql);
            mysqli_stmt_bind_param($stmt, 's', $kat);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            while ($row = mysqli_fetch_array($result)) {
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
        </section>

        <?php } ?>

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
