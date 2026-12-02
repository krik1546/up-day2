<?php

class Product {
    public $name;
    public $price;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "Чек:<br>";
        foreach ($this->items as $item) {
            echo "{$item->name} — {$item->price} руб.<br>";
        }
        echo "Количество товаров: " . $this->getCount() . "<br>";
        $total = $this->getTotal();
        if ($total > 10000) {
            $discount = round($total * 0.05, 2);
            $finalTotal = $total - $discount;
            echo "Скидка 5%: {$discount} руб.<br>";
            echo "Итоговая сумма: {$finalTotal} руб.<br>";
        } else {
            echo "Итоговая сумма: {$total} руб.<br>";
        }
    }
}

$p1 = new Product("Ноутбук", 45000);
$p2 = new Product("Мышь", 1500);
$p3 = new Product("Клавиатура", 3500);

$cart = new Cart();
$cart->addProduct($p1);
$cart->addProduct($p2);
$cart->addProduct($p3);

$cart->printReceipt();
echo "Всего создано корзин: " . Cart::$totalCarts;