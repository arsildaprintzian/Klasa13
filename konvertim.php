<?php
// Marrja e të dhënave nga formulari
$euro = (float)$_POST['euro'];
$koeficienti = (float)$_POST['koeficienti'];

// Llogaritja e shumës në Lek
$lek = $euro * $koeficienti;

// Shfaqja e rezultatit
echo "<h2>Rezultati i kursit te Këmbimit valutore</h2>";
echo "<p>Vlera në dollar: €$euro</p>";
echo "<p>Koeficienti i këmbimit: $koeficienti</p>";
echo "<p><strong>Shuma në Lek: $lek ALL</strong></p>";
?>
