<?php

class Product {
    public $name;
    public $price;
    public $brand;
    public $image;
    public $description;
    public $tax;
    public $discount;

    public function __construct($name, $price, $brand, $image, $description, $tax, $discount = 0) {
        $this->name = $name;
        $this->price = $price;
        $this->brand = $brand;
        $this->image = $image;
        $this->description = $description;
        $this->tax = $tax;
        $this->discount = ($discount >= 0 && $discount <= 100) ? $discount : 0;
    }

    public function getName() {
        return $this->name;
    }

    public function priceAfterDiscount() {
        return $this->price - ($this->price * $this->discount / 100);
    }

    public function getFinalPrice() {
        $priceAfterDiscount = $this->priceAfterDiscount();
        return $priceAfterDiscount + ($priceAfterDiscount * $this->tax / 100);
    }
}



$p1 = new Product("Phone", 1000, "iphone", "image/Apple-IPhone.jpeg", "Smart phone", 10, 5);
$p2 = new Product("Laptop", 2000, "HP", "image/laptop-hps.jpeg", "Powerful laptop", 15, 20);
$p3 = new Product("Headphones", 300, "Sony", "image/headphones.jpeg", "Noise cancelling", 5); 

$products = [$p1, $p2, $p3];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row">

        <?php foreach($products as $product): ?>

        <div class="col-md-4">
            <div class="card mb-4 shadow">
                <img src="<?= $product->image ?>" class="card-img-top  " style="width:200px;">

                <div class="card-body">
                    <h5 class="card-title"><?= $product->getName() ?></h5>

                    <p><?= $product->description ?></p>
                    <p><strong>Brand:</strong> <?= $product->brand ?></p>

                    <p><strong>Original Price:</strong> <?= $product->price ?></p>
                    <p><strong>Discount:</strong> <?= $product->discount ?>%</p>

                    <p><strong>After Discount:</strong> <?= $product->priceAfterDiscount() ?></p>
                    <p><strong>Final Price (with tax):</strong> <?= $product->getFinalPrice() ?></p>
                </div>
            </div>
        </div>

        <?php endforeach; ?>

    </div>
</div>

</body>
</html>
