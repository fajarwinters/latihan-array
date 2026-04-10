<html>
<body>

<?php
// Array x
$x = array("one", "two", "three");

// Looping array x
foreach ($x as $value) {
    echo $value . "<br>";
}

// Array b (associative)
$b["sayur"] = "wortel";
$b["daging"] = "ayam";
$b["utama"] = "nasi";

// Hitung jumlah array b
$jumlah = sizeof($b);
echo "<br>Jumlah array b = $jumlah <br>";
?>

</body>
</html>