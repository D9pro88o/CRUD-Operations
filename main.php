<?php
include 'connect.php';

$query = "SELECT product.p_id,product.p_name as ProductName ,categories.cat_name as CategoriesName FROM product LEFT JOIN categories ON product.cat_id = categories.cat_id";
$prepare = $PDO -> prepare($query); // preparing the data
$prepare -> execute();// excuting the query
$result = $prepare -> fetchAll();//get the data
// var_dump($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        font-size: 18px;
        display: flex;
        justify-content: center;
        align-items: center;  
        flex-direction: column;
    }
    table {
        border-collapse: collapse;
        text-align: center;
        margin: 20px auto;
    }
    th, td {
        border: 1px solid #333;
        padding: 8px 12px;
    }
    th {
        background-color: #f4f4f4;
    }

    a.action-link {
    padding: 4px 8px;
    margin: 0 3px;
    font-size: 14px;
    text-decoration: none;
    border: 1px solid #333;
    border-radius: 3px;
    color: #333;
    background: #f9f9f9;
    }
</style>
</head>
<body bgcolor="#ddd">

<h1>LIST</h1>
<p>
    <a href="create.php" style="display:inline-block; padding:8px 15px; background:#333; color:white; text-decoration:none; border-radius:5px;">
         Create New Product
    </a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
   <thead>
      <tr>
         <th>id</th>
         <th>ProductName</th>
         <th>CategoriesName</th>
         <th></th>
      </tr>
   </thead>
   <tbody>
        <?php foreach($result as $row){ ?>
         <tr>
            <td><?php echo $row['p_id']; ?></td>
            <td><?php echo $row['ProductName']; ?></td>
            <td><?php echo $row['CategoriesName']; ?></td>
            <td>
                <a href="Product.php?id=<?php echo $row['p_id']; ?>" class="action-link">Product</a> |
                <a href="Edit.php?id=<?php echo $row['p_id']; ?>" class="action-link">Edit</a> |
                <a href="Remove.php?id=<?php echo $row['p_id']; ?>" class="action-link">Remove</a>
            </td>
         </tr>
        <?php }?>
   </tbody>
</table>

</body>
</html>
