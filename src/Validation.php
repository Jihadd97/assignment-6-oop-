<?php

class Validation
{
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isValidPassword(string $password): bool
    {
        return preg_match('/^(?=.*[0-9]).{8,}$/', $password) === 1;
    }

    public static function isValidName(string $name): bool
    {
        return !empty(trim($name));
    }

    public static function isValidPhone(string $phone): bool
    {
        return preg_match('/^[0-9]{10,15}$/', $phone) === 1;
    }
}
