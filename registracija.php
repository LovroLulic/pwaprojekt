<?php
session_start();
include 'connect.php';

$registriranKorisnik = false;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $username = $_POST['username'];
    $pass = $_POST['pass'];
    $passRep = $_POST['passRep'];

    if ($pass !== $passRep) {
        $msg = 'Lozinke se ne podudaraju!';
    } else {
        $hashed_password = password_hash($pass, PASSWORD_BCRYPT);
        $razina = 0;

        $sql = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime = ?";
        $stmt = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
        }

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = 'Korisničko ime već postoji!';
        } else {
            $sql = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_stmt_init($dbc);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hashed_password, $razina);
                mysqli_stmt_execute($stmt);
                $registriranKorisnik = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - HrVijesti</title>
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
        <div class="forma-wrapper">
            <h1 class="forma-naslov">Registracija korisnika</h1>

            <?php if ($registriranKorisnik) { ?>

                <div class="admin-poruka">Korisnik je uspješno registriran! Sada se možete <a href="administrator.php">prijaviti</a>.</div>

            <?php } else { ?>

                <?php if ($msg !== '') { ?>
                    <div class="greska-poruka"><?php echo htmlspecialchars($msg); ?></div>
                <?php } ?>

                <form action="registracija.php" method="POST" autocomplete="off">

                    <div class="form-item">
                        <label for="ime">Ime</label>
                        <div class="form-field">
                            <input type="text" name="ime" id="ime" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="prezime">Prezime</label>
                        <div class="form-field">
                            <input type="text" name="prezime" id="prezime" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="username">Korisničko ime</label>
                        <div class="form-field">
                            <input type="text" name="username" id="username" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="pass">Lozinka</label>
                        <div class="form-field">
                            <input type="password" name="pass" id="pass" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="passRep">Ponovite lozinku</label>
                        <div class="form-field">
                            <input type="password" name="passRep" id="passRep" class="form-field-textual" required>
                        </div>
                    </div>

                    <div class="form-item form-buttons">
                        <button type="reset" class="btn btn-reset">Poništi</button>
                        <button type="submit" class="btn btn-submit">Registriraj se</button>
                    </div>

                </form>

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
