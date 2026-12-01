<?php
require_once "assets/functions.php";
header("Content-Type: application/json; charset=utf-8");
$restaurants = getRestaurants($restaurang);
echo json_encode($restaurants);

function getTables ($restaurang) {
    $sql = "SELECT * FROM bord";   
    $stmt = $restaurang->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}