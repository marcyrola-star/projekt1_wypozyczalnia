
<?php
$connect = mysqli_connect("localhost", "root", "", "wypozyczalnia");

$id = (int)$_GET['id'];

$wynik = mysqli_query($connect, "SELECT * FROM samochody WHERE id = $id");
$samochod = mysqli_fetch_assoc($wynik);

$komunikat = "";

if (isset($_POST['rezerwuj'])) {
    $imie = $_POST['imie'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $data_od = $_POST['data_od'];
    $data_do = $_POST['data_do'];

    if ($imie == "" || $email == "" || $telefon == "" || $data_od == "" || $data_do == "") {
        $komunikat = "Uzupelnij wszystkie pola.";
    } else {

        if ($data_do <= $data_od) {
            $komunikat = "Data zakonczenia musi byc pozniejsza niz data rozpoczecia.";
        } else {

            $sprawdzenie = mysqli_query($connect, "SELECT * FROM rezerwacje
            WHERE samochod_id = $id
            AND data_od < '$data_do'
            AND data_do > '$data_od'");

            if (mysqli_num_rows($sprawdzenie) > 0) {
                $komunikat = "Samochod jest juz zarezerwowany w tym terminie.";
            } else {
                $dni = (strtotime($data_do) - strtotime($data_od)) / 86400;
                $koszt = $dni * $samochod['cena'];

                $dodaj = mysqli_query($connect, "INSERT INTO rezerwacje
                (samochod_id, imie_nazwisko, email, telefon, data_od, data_do, koszt)
                VALUES
                ($id, '$imie', '$email', '$telefon', '$data_od', '$data_do', $koszt)");

                if ($dodaj) {
                    $komunikat = "Rezerwacja zapisana! Samochod: " . $samochod['marka'] . " " . $samochod['model'] .
                    ", termin: " . $data_od . " - " . $data_do . ", koszt: " . $koszt . " zl.";
                } else {
                    $komunikat = "Blad zapisu rezerwacji.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rezerwacja</title>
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

<main class="formularz">
    <h2>Rezerwacja samochodu</h2>

    <img class="zdjecie-formularza" src="<?php echo $samochod['zdjecie']; ?>" alt="Samochód">
    <h3><?php echo $samochod['marka'] . " " . $samochod['model']; ?></h3>
    <p>Cena za dobę: <?php echo $samochod['cena']; ?> zł</p>

    <?php
    if ($komunikat != "") {
        echo "<p class='komunikat'>$komunikat</p>";
    }
    ?>

    <form method="POST">
        <label>Imię i nazwisko:</label>
        <input type="text" name="imie">

        <label>Adres e-mail:</label>
        <input type="email" name="email">

        <label>Numer telefonu:</label>
        <input type="text" name="telefon">

        <label>Data rozpoczęcia:</label>
        <input type="date" name="data_od">

        <label>Data zakończenia:</label>
        <input type="date" name="data_do">

        <input type="submit" name="rezerwuj" value="Zarezerwuj">
    </form>
</main>

</body>
</html>

