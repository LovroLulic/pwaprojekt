<?php
session_start();
include 'connect.php';
define('UPLPATH', 'images/');

$uspjesnaPrijava = false;
$admin = false;
$imeKorisnika = '';

if (isset($_POST['prijava'])) {
    $prijavaImeKorisnika = $_POST['username'];
    $prijavaLozinkaKorisnika = $_POST['lozinka'];

    $sql = "SELECT korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $prijavaImeKorisnika);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
    }

    mysqli_stmt_bind_result($stmt, $imeKorisnika, $lozinkaKorisnika, $levelKorisnika);
    mysqli_stmt_fetch($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0 && password_verify($prijavaLozinkaKorisnika, $lozinkaKorisnika)) {
        $uspjesnaPrijava = true;
        $admin = ($levelKorisnika == 1);

        $_SESSION['username'] = $imeKorisnika;
        $_SESSION['level'] = $levelKorisnika;
    } else {
        $uspjesnaPrijava = false;
    }
}

if (isset($_POST['odjava'])) {
    session_unset();
    session_destroy();
    header('Location: administrator.php');
    exit();
}

$prijavljen = isset($_SESSION['username']);
$jeAdmin = $prijavljen && $_SESSION['level'] == 1;

if ($prijavljen && $jeAdmin) {

    if (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $sql = "DELETE FROM vijesti WHERE id = ?";
        $stmt = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
        }
        header('Location: administrator.php?poruka=obrisano');
        exit();
    }

    if (isset($_POST['update'])) {
        $id       = (int)$_POST['id'];
        $title    = $_POST['title'];
        $about    = $_POST['about'];
        $content  = $_POST['content'];
        $category = $_POST['category'];
        $archive  = isset($_POST['archive']) ? 1 : 0;

        if (isset($_FILES['pphoto']) && $_FILES['pphoto']['error'] === UPLOAD_ERR_OK && $_FILES['pphoto']['size'] > 0) {
            $picture = basename($_FILES['pphoto']['name']);
            $target = UPLPATH . $picture;
            move_uploaded_file($_FILES['pphoto']['tmp_name'], $target);

            $sql = "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, slika=?, kategorija=?, arhiva=? WHERE id=?";
            $stmt = mysqli_stmt_init($dbc);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, 'sssssii', $title, $about, $content, $picture, $category, $archive, $id);
                mysqli_stmt_execute($stmt);
            }
        } else {
            $sql = "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, kategorija=?, arhiva=? WHERE id=?";
            $stmt = mysqli_stmt_init($dbc);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, 'ssssii', $title, $about, $content, $category, $archive, $id);
                mysqli_stmt_execute($stmt);
            }
        }
        header('Location: administrator.php?poruka=izmijenjeno');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracija - HrVijesti</title>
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
                <li><a href="administrator.php" class="nav-admin aktivan"><?php echo (isset($_SESSION['username'])) ? htmlspecialchars($_SESSION['username']) : 'Prijava'; ?></a></li>
            </ul>
        </nav>
    </header>

    <main id="sadrzaj">
        <div class="admin-wrapper">

        <?php if ($prijavljen && $jeAdmin) { ?>

            <div class="admin-topbar">
                <h1 class="forma-naslov">Administracija vijesti</h1>
                <form action="administrator.php" method="POST">
                    <button type="submit" name="odjava" class="btn btn-reset">Odjava (<?php echo htmlspecialchars($_SESSION['username']); ?>)</button>
                </form>
            </div>

            <?php
            $poruka = '';
            if (isset($_GET['poruka'])) {
                if ($_GET['poruka'] === 'obrisano') $poruka = 'Vijest je uspješno obrisana.';
                if ($_GET['poruka'] === 'izmijenjeno') $poruka = 'Vijest je uspješno izmijenjena.';
            }
            ?>

            <?php if ($poruka !== '') { ?>
                <div class="admin-poruka"><?php echo $poruka; ?></div>
            <?php } ?>

            <?php
            $query_sve = "SELECT * FROM vijesti ORDER BY id DESC";
            $result_sve = mysqli_query($dbc, $query_sve);
            ?>

            <p class="admin-info">Ukupno vijesti: <strong><?php echo mysqli_num_rows($result_sve); ?></strong></p>

            <?php while ($row = mysqli_fetch_array($result_sve)) {
                $slika_preview = ($row['slika'] != '') ? UPLPATH . $row['slika'] : 'https://picsum.photos/100/70?random=' . $row['id'];
            ?>

            <div class="admin-clanak">
                <div class="admin-clanak-header">
                    <span class="kategorija"><?php echo htmlspecialchars($row['kategorija']); ?></span>
                    <span class="datum"><?php echo $row['datum']; ?></span>
                    <?php if ($row['arhiva'] == 1) { ?>
                        <span class="arhiv-oznaka">Arhivirano</span>
                    <?php } ?>
                    <a href="clanak.php?id=<?php echo $row['id']; ?>" class="admin-pogledaj" target="_blank">Pogledaj</a>
                </div>

                <form enctype="multipart/form-data" action="administrator.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="form-item">
                        <label>Naslov vijesti</label>
                        <div class="form-field">
                            <input type="text" name="title" class="form-field-textual" value="<?php echo htmlspecialchars($row['naslov']); ?>">
                        </div>
                    </div>

                    <div class="form-item">
                        <label>Kratki sažetak</label>
                        <div class="form-field">
                            <textarea name="about" cols="30" rows="3" class="form-field-textual"><?php echo htmlspecialchars($row['sazetak']); ?></textarea>
                        </div>
                    </div>

                    <div class="form-item">
                        <label>Sadržaj vijesti</label>
                        <div class="form-field">
                            <textarea name="content" cols="30" rows="6" class="form-field-textual"><?php echo htmlspecialchars($row['tekst']); ?></textarea>
                        </div>
                    </div>

                    <div class="form-item">
                        <label>Slika</label>
                        <div class="form-field admin-slika-row">
                            <img src="<?php echo $slika_preview; ?>" alt="Trenutna slika" class="admin-thumb">
                            <input type="file" accept="image/jpg,image/jpeg,image/png,image/gif" name="pphoto" class="input-file">
                        </div>
                    </div>

                    <div class="form-item">
                        <label>Kategorija</label>
                        <div class="form-field">
                            <select name="category" class="form-field-textual">
                                <?php
                                $kategorije_opt = ['Aktualno', 'Sport', 'Kultura', 'Tehnologija', 'Ekonomija', 'Svijet'];
                                foreach ($kategorije_opt as $k) {
                                    $sel = ($row['kategorija'] === $k) ? 'selected' : '';
                                    echo "<option value=\"$k\" $sel>$k</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-item form-item-checkbox">
                        <label class="label-checkbox">
                            <input type="checkbox" name="archive" <?php if ($row['arhiva'] == 1) echo 'checked'; ?>>
                            Arhivirano (ne prikazuje se na naslovnici)
                        </label>
                    </div>

                    <div class="form-item form-buttons">
                        <button type="reset" class="btn btn-reset">Poništi</button>
                        <button type="submit" name="update" class="btn btn-submit">Izmjeni</button>
                        <button type="submit" name="delete" class="btn btn-delete" onclick="return confirm('Jeste li sigurni da želite obrisati ovu vijest?')">Obriši</button>
                    </div>

                </form>
            </div>

            <?php } ?>

        <?php } else if ($uspjesnaPrijava == true && $admin == false) { ?>

            <div class="greska-wrapper">
                <h2>Pristup odbijen</h2>
                <p>Bok <?php echo htmlspecialchars($imeKorisnika); ?>! Uspješno ste prijavljeni, ali nemate dovoljna prava za pristup ovoj stranici.</p>
            </div>

        <?php } else { ?>

            <div class="forma-wrapper">
                <h1 class="forma-naslov">Prijava administratora</h1>

                <?php if (isset($_POST['prijava']) && $uspjesnaPrijava == false) { ?>
                    <div class="greska-poruka">
                        Pogrešno korisničko ime ili lozinka. Ukoliko nemate korisnički račun, potrebno je prvo se
                        <a href="registracija.php">registrirati</a>.
                    </div>
                <?php } ?>

                <form action="administrator.php" method="POST" autocomplete="off">
                    <div class="form-item">
                        <label for="username">Korisničko ime</label>
                        <div class="form-field">
                            <input type="text" name="username" id="username" class="form-field-textual" autofocus required>
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="lozinka">Lozinka</label>
                        <div class="form-field">
                            <input type="password" name="lozinka" id="lozinka" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item form-buttons">
                        <button type="submit" name="prijava" class="btn btn-submit">Prijava</button>
                    </div>
                </form>

                <p class="admin-info">Nemate račun? <a href="registracija.php">Registrirajte se ovdje</a>.</p>
            </div>

        <?php } ?>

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
