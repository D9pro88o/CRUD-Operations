<?php
include 'connect.php';
$errors = [];

$creaQuery = "SELECT * FROM categories";
$creaPre = $PDO->prepare($creaQuery);
$creaPre->execute();
$creaResult = $creaPre->fetchAll();

if($_SERVER['REQUEST_METHOD'] == "POST") {
    #For Name
    $proName = htmlspecialchars(trim($_POST["p_name"]));
    if (empty($proName)) {
        $errors[] = "Product name is required";
    }
    $NameQuery = "SELECT * FROM product WHERE p_name = :p_name";
    $NamePre = $PDO->prepare($NameQuery);
    $NamePre->execute([
        ":p_name" => $proName
    ]);
    // var_dump($NamePre->rowCount());
    if ($NamePre->rowCount() > 0) {
        $errors[] = "This Product is already in the store";
    }


    #  For Price
    $proPrice = htmlspecialchars(trim($_POST["price"]));
    if (empty($proPrice)) {
        $errors[] = "Product's price is required";
    }


    # For Image
    $proImage = $_FILES['image'];
    if ($proImage['name']) {
        $allowedExt = ['png', 'jpg', 'jpeg', 'gif'];
        $imageName = rand(1, 100) . $proImage['name'];
        $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) {
            $errors[] = 'Not Allowed extention';
        }
    }
    if (empty($proImage['name'])) {
        $errors[] = 'Image is required';
    }

    #For The Catagory
    $proCat = $_POST['cat_id'];

    #For the errors
    if (empty($errors)) {
        $query = "INSERT INTO product (`p_name`,`price`,`image`,`cat_id`) VALUES (:p_name , :price , :p_image , :cat_id)";
        $Pre = $PDO->prepare($query);
        $Data = $Pre->execute([
            ":p_name" => $proName,
            ":price" => $proPrice,
            ":p_image" => $imageName,
            ":cat_id" => $proCat
        ]);
        if ($Data && $imageName) {
            move_uploaded_file($proImage['tmp_name'], "uploads/$imageName");
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .product-form {
            width: 350px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #333;
            border-radius: 6px;
            background-color: #f9f9f9;
        }

        .form-row {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .input-field {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #999;
            border-radius: 4px;
        }

        .input-field:focus {
            border-color: #333;
            outline: none;
        }

        .submit-btn {
            background-color: #333;
            color: white;
            padding: 10px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .success {
            width: 60%;
            display: block;
            background-color: green;
            margin: auto;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }

        .error {
            width: 60%;
            display: block;
            background-color: red;
            margin: auto;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }

        .error ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
    </style>
</head>

<body bgcolor="#ddd">
    <?php if ($_SERVER['REQUEST_METHOD'] == "POST") { ?>
        <?php if (empty($errors) && $Data) { ?>
            <div class="success">The Product is added</div>
        <?php } ?>



        <?php if (!empty($errors)) { ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= $error ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    <?php } ?>

    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" class="product-form"
        enctype="multipart/form-data" novalidate>
        <div class="form-row">
            <input type="text" name="p_name" class="input-field" placeholder="Product Name">
        </div>
        <div class="form-row">
            <input type="number" name="price" class="input-field" placeholder="Product Price">
        </div>
        <div class="form-row">
            <input type="file" name="image" class="input-field">
        </div>
        <div class="form-row">
            <select name="cat_id" class="input-field">
                <?php foreach ($creaResult as $selectBox) { ?>
                    <option value="<?= $selectBox['cat_id'] ?>"><?= $selectBox['cat_name'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-row">
            <input type="submit" name="save" value="Save Product" class="submit-btn">
        </div>
    </form>
    <div class="form-row">
        <a href="main.php" class="submit-btn" style="text-decoration:none; display:inline-block; text-align:center; width:20%; margin: auto;">
            Return
        </a>
    </div>
          
</body>

</html>