<?php
include 'connect.php';

if(!isset($_GET['id']) || !preg_match('/^[0-9]+$/', $_GET['id'])){
    echo 'The id is not valid';
    exit;
}


$proID = $_GET['id'];
$imageQuery = "SELECT `image` FROM product WHERE p_id = :id";
$imagePrep = $PDO->prepare($imageQuery);
$imagePrep->execute([
    ":id"=> $proID
]);
$ProductImage = $imagePrep->fetch();
$image = $ProductImage['image'];



$query = "DELETE FROM product WHERE p_id = :id";
$prep = $PDO->prepare($query);
$result=$prep->execute([
    ":id"=>$proID
]);

if($result){
    unlink("uploads/{$image}");
    header("location: main.php");
}
?>