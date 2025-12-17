<?php

namespace lab8;

use lab8\InvalidAmountException;
use lab8\InsufficientFundsException;

class BankAccount
{
    public float $balance;
    public function __construct(float $balance)
    {
        if ($balance < 0) {
            throw new InvalidAmountException("баланс не может быть отрицательным");
        }
        $this->balance = $balance;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("cума пополнения должна быть больше 0.");
        }
        $this->balance += $amount;
    }
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("cума снятия должна быть больше 0.");
        }
        if ($amount > $this->balance) {
            throw new InsufficientFundsException("недостаточно средств текущий баланс : {$this->balance}");
        }
        $this->balance -= $amount;
    }
}
