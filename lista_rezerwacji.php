<?php
$connect = mysqli_connect("localhost", "root", "", "wypozyczalnia");

$wynik = mysqli_query($connect, "SELECT rezerwacje.*, samochody.marka, samochody.model
FROM rezerwacje
JOIN samochody ON rezerwacje.samochod_id = samochody.id");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Lista rezerwacji</title>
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
    <h2>Lista rezerwacji</h2>

    <table>
        <tr>
            <th>Samochód</th>
            <th>Imię i nazwisko</th>
            <th>E-mail</th>
            <th>Telefon</th>
            <th>Data od</th>
            <th>Data do</th>
            <th>Koszt</th>
        </tr>

        <?php
        while ($rezerwacja = mysqli_fetch_assoc($wynik)) {
        ?>
            <tr>
                <td><?php echo $rezerwacja['marka'] . " " . $rezerwacja['model']; ?></td>
                <td><?php echo $rezerwacja['imie_nazwisko']; ?></td>
                <td><?php echo $rezerwacja['email']; ?></td>
                <td><?php echo $rezerwacja['telefon']; ?></td>
                <td><?php echo $rezerwacja['data_od']; ?></td>
                <td><?php echo $rezerwacja['data_do']; ?></td>
                <td><?php echo $rezerwacja['koszt']; ?> zł</td>
            </tr>
        <?php
        }
        ?>
    </table>
</main>

</body>
</html>
