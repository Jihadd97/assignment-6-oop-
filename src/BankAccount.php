<?php

class BankAccount
{
    private string $accountNumber;
    private float $balance;

    public function __construct(string $accountNumber, float $balance)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Amount must be greater than 0");
        }
        $this->balance += $amount;
    }
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Amount must be greater than 0");
        }
        if ($amount > $this->balance) {
            throw new InvalidArgumentException("Insufficient balance");
        }
        $this->balance -=$amount;
    }
    public function getBalance(): float {
        return $this->balance;
    }
}
