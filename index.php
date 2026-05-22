<?php
require_once __DIR__.'/service/dbService.php';
require_once __DIR__.'/service/userService.php';
require_once __DIR__.'/service/pageService.php';

$dbService = new DbService();
$userService = new UserService();
$pageService = new PageService();

$conn = $dbService->conn;


$userService->checkUserRecord();
$userService->addUserRecord();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Firma szkoleniowa</title>
<link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/logo.png">
    <script defer src="js/scroll.js"></script>
</head>
<body>
<header>
<h1><img src="img/logo.png" height="200px" width="292px"></h1>
</header>
<main>
<section class="dodawanie">
<h2>Dodaj kursanta</h2>
<form method="post">
<input type="text" name="imie" maxlength="40" size="20" placeholder="Wpisz imię">
<input type="text" name="nazwisko" maxlength="40" size="20" placeholder="Wpisz nazwisko">
<input type="email" name="email" placeholder="Wpisz e-mail">
<p class="fails">
<?php
               if($userService->checkFail){
                   echo "<b class='fails'>Wypełnij wszystkie pola!</b>";
               }
               if($userService->emailsFail){
                   echo "<b class='fails'>Kursant '$userService->email' już istnieje!</b>";
               }
           ?>
</p>
<button type="submit" name="dodaj"><b>Dodaj</b></button>
</form>
</section>
<section class="filter">
<form method="post">
<label>Filtruj według:
<select name="abcFilter">
<option>A-z</option>
<option>Z-a</option>
</select>
</label>
<button name="acceptFilter" class="filterB">Filtruj</button>
<button name="clearFilter" class="filterB">Wyczyść</button>
</form>
</section>
<section>
<h2>Kursanci</h2>
<table>
<tr>
<th></th>
<th>Imię</th>
<th>Nazwisko</th>
<th>Email</th>
</tr>
<?php
       if (!isset($_POST['acceptFilter'])){
           $sqlOutput = "CALL genUserList()";
           $result = mysqli_query($conn, $sqlOutput);
           $userService->genList($result);
           mysqli_next_result($conn);
       }else{
           $pageService->filterGen();
       }
       ?>
</table>
</section>
<section>
<h2>Szkolenia</h2>
<table>
<tr>
<th>Nazwa</th>
<th>Cena</th>
<th>Trener</th>
</tr>
<?php
       $result = mysqli_query($conn, "SELECT szkolenia.nazwa, szkolenia.cena, trenerzy.imie, trenerzy.nazwisko
       FROM szkolenia
       JOIN trenerzy ON szkolenia.trener_id = trenerzy.id");
       while($row = mysqli_fetch_array($result)){
           echo "<tr>
<td>". htmlspecialchars($row['nazwa']) ."</td>
<td>". htmlspecialchars($row['cena']) ." zł</td>
<td>". htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</td>
</tr>";
       }
       ?>
</table>
</section>
<section class="dodawanie">
<h2>Dodaj zapis na szkolenie</h2>
<form method="post">
<select name="kursant">
<?php
           $result = mysqli_query($conn, "SELECT * FROM kursanci ORDER BY nazwisko");
           while($row = mysqli_fetch_array($result)){
               echo "<option value='". $row['id'] ."'>". htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</option>";
           }
           ?>
</select>
<select name="szkolenie">
<?php
           $result = mysqli_query($conn, "SELECT * FROM szkolenia ORDER BY nazwa");
           while($row = mysqli_fetch_array($result)){
               echo "<option value='". $row['id'] ."'>". htmlspecialchars($row['nazwa']) ."</option>";
           }
           ?>
</select>
<button name="dodajZapis"><b>Zapisz</b></button>
</form>
</section>
<section>
<h2>Lista zapisów</h2>
<table>
<tr>
<th>Kursant</th>
<th>Szkolenie</th>
</tr>
<?php
       $result = mysqli_query($conn, "SELECT kursanci.imie, kursanci.nazwisko, szkolenia.nazwa
       FROM zapisy
       JOIN kursanci ON zapisy.kursant_id = kursanci.id
       JOIN szkolenia ON zapisy.szkolenie_id = szkolenia.id
       ORDER BY kursanci.nazwisko");
       while($row = mysqli_fetch_array($result)){
           echo "<tr>
<td>". htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</td>
<td>". htmlspecialchars($row['nazwa']) ."</td>
</tr>";
       }
       ?>
</table>
</section>
</main><br>
<footer>
<p><i>Projekt bazy danych MySQL<i></p>
<p><i>Wykonał: 4D08</i></p>
</footer>
<?php
mysqli_close($conn);
?>
</body>
</html>