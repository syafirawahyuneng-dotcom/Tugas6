<h3>Hitung Luas Persegi</h3>
<form method="GET">
    <input type="text" name="luas" placeholder="luas"><br>
    <input type="text" name="sisi" placeholder="sisi"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $angka1 = $_GET['luas'];
    $angka2 = $_GET['sisi'];
    //perkalian
    $hasil = $angka1 * $angka2;
    echo "Luas persegi adalah $hasil";

}