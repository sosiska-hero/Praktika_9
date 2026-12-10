<?php
declare(strict_types=1);//Для строгой типизации параметров и возвращаемых значений 

abstract class Figure {
    // Абстрактные методы, обязательные для реализации
    abstract public function area(): float;
    abstract public function perimeter(): float;

    // Конкретный метод с общей логикой
    public function info(): string {
        return sprintf("[%s]: S=%.2f, P=%.2f", static::class, $this->area(), $this->perimeter());
    }

    // Статический метод для сортировки по площади
    public static function compareByArea(Figure $a, Figure $b): int {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure {
    public function __construct(private float $side) {}
    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}

class Triangle extends Figure {
    public function __construct(private float $a, private float $b, private float $c) {}
    public function area(): float {
        // Формула Герона
        $p = ($this->a + $this->b + $this->c) / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
    public function perimeter(): float { return $this->a + $this->b + $this->c; }
}

class Circle extends Figure {
    public function __construct(private float $radius) {}
    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

// Демонстрация
$figures = [
    new Circle(5),
    new Square(4),
    new Triangle(3, 4, 5)
];

// Сортировка массива объектов через статический метод
usort($figures, [Figure::class, 'compareByArea']);

foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}
