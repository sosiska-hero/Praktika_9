<?php
declare(strict_types=1);

trait HtmlRenderTrait {
    public function render(array $data): string {
        $items = array_map(fn($item) => "<p>{$item}</p>", $data);
        return implode("\n", $items);
    }
    public function getFormat(): string { return "HTML"; }
}

trait PlainRenderTrait {
    public function render(array $data): string {
        return implode("\n", $data);
    }
    public function getFormat(): string { return "Plain text"; }
}

trait IdentifiableTrait {
    // Трейт требует от класса реализации этого метода
    abstract public function getId(): int;
    
    public function getLabel(): string {
        return "Объект#" . $this->getId();
    }
}

class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // 1.Разрешение конфликта render(): основной HTML, текстовый как renderPlain
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        // 2.Рзрешение конфликта getFormat(): основной HTML, текстовый как getPlainFormat
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // 3.Изменение видимости  getLabel() на private
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    // 4.Реализация требуемого трейтом абстрактного метода
    public function getId(): int {
        return $this->id;
    }

    // Публичный метод-обертка для вызова приватного getLabel()
    public function printLabel(): string {
        return $this->getLabel();
    }
}

$doc = new Document(42);
$data = ["Строка 1", "Строка 2"];

echo "Render (HTML): \n" . $doc->render($data) . "\n\n";
echo "Render (Plain): \n" . $doc->renderPlain($data) . "\n\n";
echo "Format: " . $doc->getFormat() . "\n";
echo "Plain Format: " . $doc->getPlainFormat() . "\n";
echo "Label: " . $doc->printLabel() . "\n";

/*
 ответы на вопросы:
1. Почему без insteadof код не скомпилируется?
Если два подключенных трейта имеют методы с одинаковыми именами (render, getFormat), 
PHP не может автоматически определить, какой из них использовать в классе. 
Это вызывает фатальную ошибку конфликта методов. Оператор insteadof явно указывает приоритет.

2. Почему трейт может объявлять абстрактный метод, хотя сам не является классом?
Трейт не инстанцируется самостоятельно, но он может требовать от использующего его 
 класса реализации определенного метода. Это позволяет трейту оставаться универсальным 
и опираться на специфические данные класса (например, getId()), не зная их внутренней 
структуры заранее, обеспечивая необходимый контракт.
*/