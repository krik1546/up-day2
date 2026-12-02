<?php

trait Formatter {
    public static $uppercase = true;

    public function format($text) {
        if (self::$uppercase) {
            $text = mb_strtoupper($text, "UTF-8");
        }
        return "[" . date("d.m.Y H:i") . "] " . $text;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    public function log($message) {
        echo "Лог [" . $this->getChannel() . " -> {$this->recipient}]: " . $this->format($message) . "<br><br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification {
    public function getChannel() {
        return "Email";
    }

    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: {$message}<br>";
    }
}

class SmsNotification extends Notification {
    public function getChannel() {
        return "SMS";
    }

    public function send($message) {
        echo "SMS на номер {$this->recipient}: {$message}<br>";
    }
}

class PushNotification extends Notification {
    public function getChannel() {
        return "Push";
    }

    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: {$message}<br>";
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        if ($channel instanceof Notifiable) {
            $channel->send($message);
            if ($channel instanceof Notification) {
                $channel->log($message);
            }
        }
    }
}

$channels = [
    new EmailNotification("student@example.ru"),
    new SmsNotification("+79991234567"),
    new PushNotification("user_42")
];

notifyAll($channels, "Завтра переносится пара по информатике");