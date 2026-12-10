<?php
declare(strict_types=1);

interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface {
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function __construct(private int $min) {}
    public function getName(): string { return "MinLengthValidator"; }
    
    public function validate(mixed $value): bool {
        // Строгая проверка на строку во избежание ошибок преобразования типов
        if (!is_string($value) || strlen($value) < $this->min) {
            $this->error = "Значение должно быть строкой длиной не менее {$this->min} символов";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
}

class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function __construct(private float $min, private float $max) {}
    public function getName(): string { return "RangeValidator"; }
    
    public function validate(mixed $value): bool {
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->error = "Значение должно быть числом в диапазоне [{$this->min}, {$this->max}]";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
}

class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $error = "";
    public function getName(): string { return "EmailValidator"; }
    
    public function validate(mixed $value): bool {
        if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->error = "Некорректный формат email";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
}

// Функция прогона значения через цепочку валидаторов
function runValidation(array $validators, mixed $value): bool {
    $displayValue = is_string($value) || is_numeric($value) ? var_export($value, true) : gettype($value);
    echo "Проверка значения: {$displayValue}\n";
    
    $allValid = true;
    foreach ($validators as $validator) {
        if (!$validator->validate($value)) {
            echo "  [{$validator->getName()}]: ОШИБКА - {$validator->getErrorMessage()}\n";
            $allValid = false;
        } else {
            echo "  [{$validator->getName()}]: ОК\n";
        }
    }
    return $allValid;
}

// проверка логина, возраста и почты на корректных и некорректных данных
echo " Проверка логина (мин. 5 символов) \n";
runValidation([new MinLengthValidator(5)], "ad");       
runValidation([new MinLengthValidator(5)], "admin_user"); 

echo "\n Проверка возраста (диапазон 18–99) \n";
runValidation([new RangeValidator(18, 99)], 15);     
runValidation([new RangeValidator(18, 99)], 25);        

echo "\nПроверка адреса почты \n";
runValidation([new EmailValidator()], "bad-email");          
runValidation([new EmailValidator()], "test@example.com");    