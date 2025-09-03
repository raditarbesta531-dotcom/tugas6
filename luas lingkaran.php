<h3>Hitung luas lingkaran</h3>
<form> method="POST">
    <input type="text" name="jari-jari" placeholder="jari-jari"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jari = $_POST['jari-jari'];
     //perkalian
    $hasil = 3.14 * $angka;
    echo "luas lingkaran adalah $hasil";

}