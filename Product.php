<?php
include 'connect.php';

if(!isset($_GET['id']) || !preg_match('/^[0-9]+$/', $_GET['id'])){
    echo 'The id is not valid';
    exit;
}


$proID = $_GET['id'];
$query = "SELECT * , categories.cat_name as CategoriesName FROM product LEFT JOIN categories ON product.cat_id = categories.cat_id WHERE p_id = :id";
$prep = $PDO->prepare($query);
$prep->execute([
    ":id"=> $proID
]);
$result = $prep->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            background: #ddd;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            background: #fff;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            width: 150px;
        }

        h1 {
            margin-top: 20px;
        }

        a.back-btn {
            display: inline-block;
            margin: 15px 0;
            padding: 6px 12px;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }

        .product-img {
            margin: 15px 0;
            max-width: 250px;
            border: 1px solid #333;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>Product Details</h1>

<table>
    <tr>
        <th>ID</th>
        <td><?= $result['p_id'] ?></td>
    </tr>
    <tr>
        <th>Name</th>
        <td><?= $result['p_name'] ?></td>
    </tr>
    <tr>
        <th>Price</th>
        <td><?= $result['price'] ?>$</td>
    </tr>
    <tr>
        <th>Category</th>
        <td><?= $result['CategoriesName'] ?></td>
    </tr>
    <tr>
        <th>Image</th>
        <td>
            <?php if($result['image']): ?>
                <img src="uploads/<?= $result['image'] ?>" class="product-img">
            <?php else: ?>
                No image available
            <?php endif; ?>
        </td>
    </tr>
</table>

<a href="main.php" class="back-btn">Return</a>

</body>
</html>