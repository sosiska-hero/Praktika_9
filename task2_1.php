<?php
declare(strict_types=1);

interface NotificationInterface {
    public const MAX_LENGTH = 250;
    
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface {//чтобы подключить интерфейс к классу implements
    public function getChannelName(): string {
        return "Email";
    }

    public function send(string $recipient, string $message): bool {
        if (!str_contains($recipient, '@')) {
            throw new InvalidArgumentException("Некорректный email адрес");
        }
        if (strlen($message) > self::MAX_LENGTH) {
            throw new InvalidArgumentException("Сообщение превышает лимит длины");
        }
        return true;
    }
}

// Класс SmsNotification
class SmsNotification implements NotificationInterface {
    public function getChannelName(): string {
        return "SMS";
    }

    public function send(string $recipient, string $message): bool {
        if (!str_starts_with($recipient, '+')) {
            throw new InvalidArgumentException("Номер телефона должен начинаться с '+'");
        }
        if (strlen($message) > 70) {
            throw new InvalidArgumentException("SMS сообщение слишком длинное (макс 70 символов)");
        }
        return true;
    }
}

class PushNotification implements NotificationInterface {
    public function getChannelName(): string {
        return "Push";
    }

    public function send(string $recipient, string $message): bool {
        // Обрезка сообщения до максимальной длины
        $safeMessage = substr($message, 0, self::MAX_LENGTH);
        return true;
    }
}

class NotificationService {
    public function sendAll(array $channels, string $recipient, string $message): void {
        echo "Рассылка уведомления\n";
        foreach ($channels as $channel) {
            try {
                $channel->send($recipient, $message);
                echo "[{$channel->getChannelName()}]: успешно\n";
            } catch (InvalidArgumentException $e) {
                echo "[{$channel->getChannelName()}]: ошибка - {$e->getMessage()}\n";
            }
        }
    }
}

$service = new NotificationService();
$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification()
];

echo "Тест 1 (Короткое сообщение):\n";
$service->sendAll($channels, "+79001234567", "Ваш код: 1234");

echo "\nТест 2 (Длинное сообщение и неверный email):\n";
$longMsg = str_repeat("a", 300);
$service->sendAll($channels, "invalid-email", $longMsg);