<?php
$connect = mysqli_connect("localhost", "root", "", "wypozyczalnia");
$wynik = mysqli_query($connect, "SELECT * FROM samochody");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wypożyczalnia samochodów</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Wypożyczalnia samochodów</h1>
    <nav>
        <a href="index.php">STRONA GŁÓWNA</a>
        <a href="lista_rezerwacji.php">LISTA REZERWACJI</a>
    </nav>
</header>

<main>
    <h2>Katalog samochodów</h2>

    <div class="samochody">
        <?php
        while ($samochod = mysqli_fetch_assoc($wynik)) {
        ?>
            <div class="auto">
                <img src="<?php echo $samochod['zdjecie']; ?>" alt="Samochód">
                <h3><?php echo $samochod['marka'] . " " . $samochod['model']; ?></h3>
                <p>Cena za dobę: <?php echo $samochod['cena']; ?> zł</p>
                <a class="przycisk" href="rezerwacja.php?id=<?php echo $samochod['id']; ?>">Zarezerwuj</a>
            </div>
        <?php
        }
        ?>
    </div>
</main>

</body>
</html>
