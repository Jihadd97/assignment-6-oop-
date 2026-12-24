<?php

require_once 'src/Square.php';
require_once 'src/Vehicle.php';
require_once 'src/BankAccount.php';
require_once 'src/Book.php';
require_once 'src/DVD.php';
require_once __DIR__ .'/src/File.php';
require_once 'src/Validation.php';
require_once 'src/Triangle.php';
require_once 'src/Rectangle.php';

//1. Square
$square = new Square(3);

echo "Original side: " . $square->getSide() . "<br>";
echo "Original Area: " . $square->getArea() . "<br>";

$square->resize(2);

echo "New side: " . $square->getSide() . "<br>";
echo "New Area: " . $square->getArea() . "<hr>";

//$square->resize(-2). "<hr>";

##############################################
//2. Vehicle

$car = new Vehicle("Toyota", "Corolla", 2022);
// $car = new Vehicle("BMW" , "X1" , 1800);

echo $car->getDetails() . "<hr>";

##############################################
//3. Bank Account

$account = new BankAccount("123458", 2000);
echo "The current balance = " . $account->getBalance() . "<br>";
$account->deposit(500);
echo "The new balance after deposit = " . $account->getBalance() . "<br>";
$account->withdraw(200);
echo "The new balance after withdraw = " . $account->getBalance() . "<hr>";

##############################################
//4. Library System

$book = new Book(1, "Utopia", 2008, "Ahmed Khaled Tawfik", 192);
$dvd = new DVD(2, "PHP Tutorial", 2020, 120, "Region2");
echo $book->getInfo() . "<br>";
echo $dvd->getInfo() . "<hr>";
##############################################
//5. File

$file1 = new File("file1.pdf", 10);
$file2 = new File("file1.pdf", 20);
$file3 = new File("file1.pdf", 30);

$files = [$file1, $file2, $file3];

echo "Total Files size = " . File::getTotalSize($files). "<hr>";

##############################################
//6. Validation

$email = "jihad@gmail";
$password = "12888888";
$name = "Jihad Ahmed";
$phone = "1235645";
var_dump(Validation::isValidEmail($email));
echo "<br>";
var_dump(Validation::isValidName($name));
echo "<br>";
var_dump(Validation::isValidPassword($password));
echo "<br>";
var_dump(Validation::isValidPhone($phone));
echo "<hr>";
##############################################
//7. Shapes

$triangle = new Triangle(10, 5);
$rectangle = new Rectangle(10, 5);
echo "Triangle Area =  " . $triangle->calculateArea() . "<br>";

echo "Rectangle Area =  " . $rectangle->calculateArea();
