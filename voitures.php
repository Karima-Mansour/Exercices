<?php
$voitures = [ 
[ 
"matricule"=>"123-A-45", 
"modele"=>"Clio", 
"marque"=>"Renault", 
"prixachat"=>120000, 
"photo"=>"clio.jpg" 
], 
[ 
"matricule"=>"456-B-78", 
"modele"=>"208", 
"marque"=>"Peugeot", 
"prixachat"=>135000, 
"photo"=>"208.jpg" 
], 
[ 
"matricule"=>"789-C-11", 
"modele"=>"Golf", 
"marque"=>"Volkswagen", 
"prixachat"=>220000, 
"photo"=>"golf.jpg" 
] 
]; 
foreach($voitures as $v)
{
    echo "<div style='border:1px solid black;width:200px;padding:10px;margin:10px;'>";
    echo "<img src='".$v["photo"]."' width='150'><br>";
    echo "Matricule : ".$v["matricule"]."<br>";
    echo "Modele : ".$v["modele"]."<br>";
    echo "Marque : ".$v["marque"]."<br>";
    echo "Prix : ".$v["prixachat"]." DH";
    echo "</div>";
}
echo "<br>Nombre total de voitures : ".count($voitures);
$somme = 0;
foreach($voitures as $v)
{
    $somme = $somme + $v["prixachat"];
}
$moyenne = $somme / count($voitures);
echo "<br>Prix moyen d’achat des voitures : ".$moyenne." DH";