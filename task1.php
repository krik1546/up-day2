<?php

class Fraction {
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть равен 0, установлено значение по умолчанию.<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        if ($name == 'decimal') {
            return $this->toDecimal();
        } elseif ($name == 'numerator') {
            return $this->numerator;
        } elseif ($name == 'denominator') {
            return $this->denominator;
        } else {
            return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
$f2 = new Fraction(10, 0);

echo "Дробь 1: " . $f1 . " (десятичная: " . $f1->decimal . ")<br>";
echo "Дробь 2: " . $f2 . " (десятичная: " . $f2->decimal . ")<br>";