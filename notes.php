<?php
$notes = [12, 15, 9, 17, 14, 10, 13, 16]; 
echo "<h3>Liste des notes :</h3>";
foreach ($notes as $index => $note) {
    echo "Note " . ($index + 1) . " : $note <br>";
}
$max = $notes[0];
$min = $notes[0];
$somme = 0;
foreach ($notes as $note) {
    if ($note > $max) $max = $note;
    if ($note < $min) $min = $note;
    $somme += $note;
}
$moyenne = $somme/count($notes);
echo "<br>Note maximale : $max";
echo "<br>Note minimale : $min";
echo "<br>Moyenne des notes : $moyenne <br>";

$noteHasard = $notes[array_rand($notes)];
echo "<br>Note tirée au hasard : $noteHasard";
?>