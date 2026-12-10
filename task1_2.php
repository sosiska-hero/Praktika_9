<?php
declare(strict_types=1);

abstract class Product {
    // Защищённые свойства
    public function __construct(protected string $title, protected float $price) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float {
        return $this->price + $this->getDeliveryCost();
    }

    // Геттеры для доступа к защищенным свойствам извне
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
}

// Класс Book (Книга)
class Book extends Product {
    public function getCategory(): string {
        return "Книги";
    }

    public function getDeliveryCost(): float {
        // Бесплатно от 1000 руб, иначе 300 руб
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

// Класс Appliance (Бытовая техника)
class Appliance extends Product {
    public function getCategory(): string {
        return "Бытовая техника";
    }

    public function getDeliveryCost(): float {
        // 5% от цены, но не менее 500 руб
        $cost = $this->price * 0.05;
        return $cost < 500 ? 500.0 : $cost;
    }
}

// Класс DigitalProduct (Цифровой товар)
class DigitalProduct extends Product {
    public function getCategory(): string {
        return "Цифровой товар";
    }

    public function getDeliveryCost(): float {
        return 0.0;
    }
}

// Функция вывода корзины
function printCart(array $products): void {
    $totalSum = 0.0;
    echo " Корзина товаров\n";
    
    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $total = $product->getTotalPrice();
        $totalSum += $total;
        
        printf("- %s (%s): Цена=%.2f, Доставка=%.2f, Итого=%.2f\n", 
            $product->getTitle(), 
            $product->getCategory(), 
            $product->getPrice(), 
            $delivery, 
            $total
        );
    }
    
    printf("Общая сумма корзины: %.2f руб.\n", $totalSum);
}

// Демонстрация
$cart = [
    new Book("Изучаем PHP", 1200.0),
    new Appliance("Чайник", 2500.0),
    new DigitalProduct("Электронная книга", 500.0)
];

printCart($cart);