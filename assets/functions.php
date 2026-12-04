<?php
require_once "db.php";
function getRestaurants($restaurang) {
$sql = "SELECT * FROM restaurang";   
$stmt = $restaurang->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}   


function getTables ($restaurang) {
    $sql = "SELECT * FROM bord";   
    $stmt = $restaurang->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



