
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <hr>

    <h2>Exercise 1: Indexed Arrays</h2>

    <?php
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }
    ?>

    <hr>

    <h2>Exercise 2: Associative Arrays</h2>

    <?php
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    ?>

    <hr>

    <h2>Exercise 3: Multi-dimensional Arrays</h2>

    <?php
    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "Laptop", "category" => "Laptops", "price" => 65000, "stock" => 5],
        ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 10],
        ["id" => 105, "name" => "Smartphone", "category" => "Phones", "price" => 35000, "stock" => 8]
    ];

    foreach ($products as $item) {
        echo "Product Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: Rs. " . $item["price"] . "<br>";
        echo "Stock: " . $item["stock"] . "<br>";
        echo "<br>";
    }
    ?>

    <hr>

</body>
</html>
