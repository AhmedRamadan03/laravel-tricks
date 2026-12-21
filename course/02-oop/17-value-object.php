<?php

declare(strict_types=1);

final class Money
{
    private function __construct(
        public readonly int $amount,
        public readonly string $currency,
    ) {}

    public static function egp(int $amount): self { return new self($amount, 'EGP'); }

    public function add(Money $other): self
    {
        if ($other->currency !== $this->currency) {
            throw new InvalidArgumentException('العملتين مش زي بعض');
        }

        return new self($this->amount + $other->amount, $this->currency);
    }

    public function format(): string { return number_format($this->amount) . ' ' . $this->currency; }
}

$a = Money::egp(1500);
$b = Money::egp(499);

echo $a->add($b)->format(), "\n";
echo $a->format(), "\n";
