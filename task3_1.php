<?php
declare(strict_types=1);

trait DiscountableTrait {
    protected float $discountPercent = 0.0;

    // Класс обязан реализовать этот метод
    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть в диапазоне от 0 до 90%");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string {
        $base = $this->getBasePrice();
        $final = $this->getFinalPrice();
        return sprintf("Скидка %.0f%%: %.2f руб. → %.2f руб.", $this->discountPercent, $base, $final);
    }
}

class Course {
    use DiscountableTrait;
    public function __construct(private float $price) {}
    public function getBasePrice(): float { return $this->price; }
}

class Subscription {
    use DiscountableTrait;
    public function __construct(private float $monthlyPrice, private int $months) {}
    public function getBasePrice(): float { return $this->monthlyPrice * $this->months; }
}


$course = new Course(1000.0);
$course->setDiscount(15);
echo $course->getDiscountInfo() . "\n";

$sub = new Subscription(500.0, 4);
$sub->setDiscount(20);
echo $sub->getDiscountInfo() . "\n";

// Обработка попытки установить недопустимую скидку
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}

// Проверка использования трейта через class_uses()
echo "Course использует трейты: " . implode(', ', array_keys(class_uses($course))) . "\n";
echo "Subscription использует трейты: " . implode(', ', array_keys(class_uses($sub))) . "\n";