<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if (isset($_POST['title'])) { echo htmlspecialchars($_POST['title']); } else { echo "Vijest"; } ?> - HrVijesti</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <header id="zaglavlje">
        <div class="header-inner">
            <div class="logo">
                <a href="index.html">Hr<span>Vijesti</span></a>
            </div>
            <div class="header-datum">Utorak, 16. lipnja 2026.</div>
        </div>
        <nav id="navigacija">
            <ul>
                <li><a href="index.html">Početna</a></li>
                <li><a href="#">Sport</a></li>
                <li><a href="#">Kultura</a></li>
                <li><a href="#">Tehnologija</a></li>
                <li><a href="#">Ekonomija</a></li>
                <li><a href="#">Svijet</a></li>
                <li><a href="unos.html" class="nav-unos">+ Dodaj vijest</a></li>
            </ul>
        </nav>
    </header>

    <main id="sadrzaj">
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['title'])) {
        $title = $_POST['title'];
    } else {
        $title = '';
    }

    if (isset($_POST['about'])) {
        $about = $_POST['about'];
    } else {
        $about = '';
    }

    if (isset($_POST['content'])) {
        $content = $_POST['content'];
    } else {
        $content = '';
    }

    if (isset($_POST['category'])) {
        $category = $_POST['category'];
    } else {
        $category = '';
    }

    if (isset($_POST['archive'])) {
        $archive = $_POST['archive'];
    } else {
        $archive = 'ne';
    }

    $ima_sliku = false;
    $image = '';
    if (isset($_FILES['pphoto']) && $_FILES['pphoto']['error'] === UPLOAD_ERR_OK) {
        $ime_datoteke = basename($_FILES['pphoto']['name']);
        $odrediste = 'images/' . $ime_datoteke;
        if (move_uploaded_file($_FILES['pphoto']['tmp_name'], $odrediste)) {
            $image = $ime_datoteke;
            $ima_sliku = true;
        }
    }

    $datum = date('j. F Y.', time());

?>

        <div class="vijest-wrapper">

            <article class="vijest-clanak">

                <div class="vijest-meta">
                    <?php if ($category !== '') { ?>
                        <span class="kategorija"><?php echo htmlspecialchars($category); ?></span>
                    <?php } ?>
                    <span class="datum"><?php echo $datum; ?></span>
                    <?php if ($archive === 'da') { ?>
                        <span class="arhiv-oznaka">&#128190; Arhivirano</span>
                    <?php } ?>
                </div>

                <h1 class="vijest-naslov"><?php echo htmlspecialchars($title); ?></h1>

                <p class="vijest-meta-info">AUTOR: Lovro Lulić</p>
                <p class="vijest-meta-info">OBJAVLJENO: <?php echo $datum; ?></p>

                <?php if ($about !== '') { ?>
                    <p class="vijest-uvod"><?php echo nl2br(htmlspecialchars($about)); ?></p>
                <?php } ?>

                <?php if ($ima_sliku) { ?>
                    <figure class="vijest-slika">
                        <img src="images/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($title); ?>">
                        <figcaption>Foto: HrVijesti</figcaption>
                    </figure>
                <?php } else { ?>
                    <figure class="vijest-slika">
                        <img src="https://picsum.photos/860/420?random=99" alt="<?php echo htmlspecialchars($title); ?>">
                        <figcaption>Foto: HrVijesti</figcaption>
                    </figure>
                <?php } ?>

                <div class="vijest-sadrzaj">
                    <?php
                    $odlomci = explode("\n", trim($content));
                    foreach ($odlomci as $odlomak) {
                        $odlomak = trim($odlomak);
                        if ($odlomak !== '') {
                            echo '<p>' . htmlspecialchars($odlomak) . '</p>';
                        }
                    }
                    ?>
                </div>

                <div class="vijest-povratak">
                    <a href="index.html" class="btn-povratak">&larr; Povratak na naslovnicu</a>
                    <a href="unos.html" class="btn-povratak">+ Dodaj novu vijest</a>
                </div>

            </article>

            
            <aside id="bocna-traka">
                <div class="sidebar-blok">
                    <h3>Detalji objave</h3>
                    <ul class="objava-detalji">
                        <li><strong>Kategorija:</strong> <?php echo htmlspecialchars($category !== '' ? $category : 'Nije odabrana'); ?></li>
                        <li><strong>Datum:</strong> <?php echo $datum; ?></li>
                        <li><strong>Autor:</strong> Lovro Lulić</li>
                        <li><strong>Arhivirano:</strong> <?php echo ($archive === 'da') ? 'Da' : 'Ne'; ?></li>
                    </ul>
                </div>
                <div class="sidebar-blok">
                    <h3>Akcije</h3>
                    <ul class="sidebar-akcije">
                        <li><a href="unos.html">&#43; Dodaj novu vijest</a></li>
                        <li><a href="index.html">&#8592; Naslovnica</a></li>
                    </ul>
                </div>
            </aside>

        </div>

<?php

} else {
    echo '<div class="greska-wrapper">';
    echo '<h2>Greška</h2>';
    echo '<p>Nema podataka za prikaz. Molimo ispunite <a href="unos.html">formu za unos vijesti</a>.</p>';
    echo '</div>';
}

?>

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
                    <li><a href="#">Sport</a></li>
                    <li><a href="#">Kultura</a></li>
                    <li><a href="#">Tehnologija</a></li>
                    <li><a href="#">Ekonomija</a></li>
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
