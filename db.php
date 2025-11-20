<?php
$conn = mysqli_connect('localhost', 'root', '', 'livraison_oran');
if (!$conn) {
    die('Erreur connexion base de données');
}
