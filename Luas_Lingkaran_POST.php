<h3>Hitung Luas Lingkaran</h3>
<form method="POST">
    <input type="text" name="luas" placeholder="luas"><br>
    <input type="text" name="jari" placeholder="jari"><br>
    <input type="text" name="3,14" placeholder="3,14"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $angka1 = $_POST['luas'];
    $angka2 = $_POST['jari'];
    $angka3 = $_POST['3,14'];
    //perkalian
    $hasil = $angka1 * $angka2 * $angka3;
    echo "luas lingkaran adalah $hasil";

}