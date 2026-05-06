<?php

function Matricules($matricule){

global $conn;
$requete = $conn->prepare("SELECT Matricules FROM inscription where Matricules=?");

$requete -> execute(array($matricule));

return  $requete->rowcount();
}

?>