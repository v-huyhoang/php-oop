<?php

class Bank
{
    private $balance = 100;

    public function deposit($amount)
    {
        if ($amount > 0) {
            $this->balance += $amount;
            return $this->balance;
        }
    }

    public function withDraw($amount)
    {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return $this->balance;
        }
    }

    public function getBalance()
    {
        return $this->balance;
    }
}

$bank = new Bank();

$bank->deposit(100);

$bank->withDraw(50);

echo 'Current balance: ' . $bank->getBalance() . "\n";
