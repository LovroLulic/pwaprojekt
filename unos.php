<?php
session_start();
include 'connect.php';

$prijavljen = isset($_SESSION['username']);
$jeAdmin = $prijavljen && $_SESSION['level'] == 1;

if (!$jeAdmin) {
    header('Location: administrator.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = $_POST['title'];
    $about    = $_POST['about'];
    $content  = $_POST['content'];
    $category = $_POST['category'];
    $datum    = date('d.m.Y.');

    if (isset($_POST['archive'])) {
        $archive = 1;
    } else {
        $archive = 0;
    }

    $picture = '';
    if (isset($_FILES['pphoto']) && $_FILES['pphoto']['error'] === UPLOAD_ERR_OK) {
        $picture    = basename($_FILES['pphoto']['name']);
        $target_dir = 'images/' . $picture;
        move_uploaded_file($_FILES['pphoto']['tmp_name'], $target_dir);
    }

    $sql = "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssssi', $datum, $title, $about, $content, $picture, $category, $archive);
    mysqli_stmt_execute($stmt);

    $new_id = mysqli_insert_id($dbc);
    mysqli_close($dbc);

    header('Location: clanak.php?id=' . $new_id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj vijest - HrVijesti</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <header id="zaglavlje">
        <div class="header-inner">
            <div class="logo">
                <a href="index.php">Hr<span>Vijesti</span></a>
            </div>
            <div class="header-datum">Utorak, 16. lipnja 2026.</div>
        </div>
        <nav id="navigacija">
            <ul>
                <li><a href="index.php">Početna</a></li>
                <li><a href="kategorija.php?kategorija=Sport">Sport</a></li>
                <li><a href="kategorija.php?kategorija=Kultura">Kultura</a></li>
                <li><a href="kategorija.php?kategorija=Tehnologija">Tehnologija</a></li>
                <li><a href="kategorija.php?kategorija=Ekonomija">Ekonomija</a></li>
                <li><a href="kategorija.php?kategorija=Aktualno">Aktualno</a></li>
                <li><a href="unos.php" class="nav-unos aktivan">+ Dodaj vijest</a></li>
                <li><a href="administrator.php" class="nav-admin"><?php echo (isset($_SESSION['username'])) ? htmlspecialchars($_SESSION['username']) : 'Prijava'; ?></a></li>
            </ul>
        </nav>
    </header>

    <main id="sadrzaj">
        <div class="forma-wrapper">
            <h1 class="forma-naslov">Dodavanje nove vijesti</h1>

            <form name="unos_vijesti" action="unos.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                <div class="form-item">
                    <label for="title">Naslov vijesti</label>
                    <div class="form-field">
                        <input type="text" name="title" id="title" class="form-field-textual" placeholder="Unesite naslov vijesti..." autofocus required>
                    </div>
                </div>

                <div class="form-item">
                    <label for="about">Kratki sažetak vijesti <span class="form-hint">(do 200 znakova)</span></label>
                    <div class="form-field">
                        <textarea name="about" id="about" cols="30" rows="4" class="form-field-textual" placeholder="Kratki opis vijesti koji se prikazuje na naslovnici..."></textarea>
                    </div>
                </div>

                <div class="form-item">
                    <label for="content">Sadržaj vijesti</label>
                    <div class="form-field">
                        <textarea name="content" id="content" cols="30" rows="12" class="form-field-textual" placeholder="Unesite potpuni tekst vijesti..."></textarea>
                    </div>
                </div>

                <div class="form-item">
                    <label for="pphoto">Naslovna slika</label>
                    <div class="form-field">
                        <input type="file" accept="image/jpg,image/jpeg,image/png,image/gif" name="pphoto" id="pphoto" class="input-file">
                        <span class="form-hint">Prihvaćeni formati: JPG, PNG, GIF</span>
                    </div>
                </div>

                <div class="form-item">
                    <label for="category">Kategorija vijesti</label>
                    <div class="form-field">
                        <select name="category" id="category" class="form-field-textual">
                            <option value="">-- Odaberite kategoriju --</option>
                            <option value="Aktualno">Aktualno</option>
                            <option value="Sport">Sport</option>
                            <option value="Kultura">Kultura</option>
                            <option value="Tehnologija">Tehnologija</option>
                            <option value="Ekonomija">Ekonomija</option>
                            <option value="Svijet">Svijet</option>
                        </select>
                    </div>
                </div>

                <div class="form-item form-item-checkbox">
                    <label for="archive" class="label-checkbox">
                        <input type="checkbox" name="archive" id="archive" value="da">
                        Spremi vijest u arhivu
                    </label>
                </div>

                <div class="form-item form-buttons">
                    <button type="reset" class="btn btn-reset">Poništi</button>
                    <button type="submit" class="btn btn-submit">Objavi vijest</button>
                </div>

            </form>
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

</body>
</html>
