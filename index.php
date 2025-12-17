<?php
require_once ('vendor/autoload.php');
use lab8\BankAccount;
use lab8\InsufficientFundsException;
use lab8\InvalidAmountException;

try {
    $MyAcount = new BankAccount(-100.0);
} catch (InvalidAmountException $ex) {
    echo "Ошибка сумы: " . $ex->getMessage() . PHP_EOL;
} catch (InsufficientFundsException $e) {
    echo "Ошибка средств: " . $ex->getMessage() . PHP_EOL;
} catch (Exception $ex) {
    echo "Общая ошибка: " . $ex->getMessage() . PHP_EOL;
}
