<?php
//how to print in the php 
//كيف تقوم بطباعة ف  اللغة 
// echo 'Hi Abed';

$x = 10;
// $y = "Abed";
// echo $x  .  " " . $y;
// var_dump($x); //لمعرفة نوع المتغير
// echo gettype($x);
// echo gettype([2, 3, 56]);  //print array
// echo gettype(null);
// print($x);
// echo("Hello");
// echo "<h1>PHP is Fun!</h1>";

// $txt = "Hi";
// echo $txt . " Hamoda";

// $name = 'Linus';
// echo '<h1>' . "Hello" . $name. '</h1>';
// echo "<h1>Hello $name</h1>";
// $name = "Abed";
// $lastName = "Sarsak";

// var_dump($name); //  هيرجع عدد او طول الحروف
// echo '<br>';
// var_dump($lastName);

// $x = 5985;
// var_dump($x);

// $x = true;
// var_dump($x);

// $name = "Abed";
// $name = 10;
// echo(gettype($name));
// $x = "John";
// echo "Hello $x";

// echo (strlen("Abed")); get the lenght of String بيجيب طول النص 
// echo strpos("Hello Bos world!", "world");
// $x = "Hello World!";
// echo strtoupper($x);
// $x = "Hello World!";
// echo str_replace("World", "Dolly", $x);

// $x = "Hello World!";
// echo strrev($x);

// $x = " Hello World! ";
// echo trim($x);

// $x = "Hello World!";
// $y = explode(" ", $x);
// print_r($y);
// $x = "Hello";
// $y = "World";
// $z = "$x $y";
// echo $z;
// $name = "Abed";
// $result = "Your Name is \"$name\" ";
// echo $result;

// $x ="Hello\rWorld";
// echo $x;
$c = "25"; // بيعتبرها رقم عادي مش نص 
// $x = -10;
// echo $c + $x;
// var_dump($c);
// $y = "Aned";
// echo is_int($y);
// echo (gettype($c));
// $x = 59.85;
// var_dump(is_int($c));
// $a = 5;    // Integer
// $a = (string) $a;
// var_dump($a);

// $name = "Abed";
// $name = (int) $name;
// var_dump($name);

// $name = 150;
// $name = (float) $name;
// echo gettype($name);
// $a = 2;       // Integer
// $a = (bool) $a;
// var_dump($a);
// echo(min(0, 150, 30, 20, -8, -200));
// echo(abs(-6.7));
// echo(sqrt(64));
// echo(round(0.60));
// echo(rand(10, 100));
// define("GREETING", "Welcome to W3Schools.com!");
// echo GREETING;

// echo __DIR__	;
// $txt1 = "Abed";
// $txt2 = "Anza";
// echo $txt1 .= $txt2;
// ----------------------------------------------------
// if else
// $name = 100;
// if (gettype($name) == "integer") {
//     echo 'The Name Is Integer';
// } else {
//     echo 'The Name Is Not String';
// }

// $x = 250;
// $y = 20;
// if ($x != $y) {
//     echo "$x is Greater Than $y";
// }else{
//     echo "$x is Lower Than $y";
// }
// echo ($x > $y) ? "Ok" : "Not Ok";

// if($x > $y):
// echo 'k';
// endif;
// --------------------------------------
// switch condtion

// $grade = 51;

// switch ($grade) {
//     case ($grade >= 80):
//         echo 'Very Good';
//         break;
//     case ($grade < 80):
//         echo 'Good';
//         break;
//     default:
//         echo 'Fail';
//         break;
// }
// -----------------------
// loop

// for ($i=0; $i < 10; $i++) { 
//     echo $i;
//     echo '<br>';
// }

// for ($i=0; $i < 10; $i++): 
//     echo $i;
//     echo '<br>';
// endfor;

// $i = 0;
// while ($i < 10) {
//     echo $i;
//     $i++;
//  echo '<hr>';
// }

// for ($i = 0; $i < 10; $i++) {
//     if ($i == 5) {
//         echo 'Abed';
//         echo '<hr>';
//     } else {
//         echo $i;
//         echo '<hr>';
//     }
// }

// for ($row = 1; $row < 6; $row++) {
//     echo "*";
//     for($col = 1; $col < $row; $col++){
//         echo "*";
//     }
//     echo '<br>';
// }
// --------------------------------------------
// php functions
// function sayHi(){
//     echo 'Hi';
// }
// sayHi();

// function getName($name){
//     echo $name;
// }
// getName("Abed");

// function number($n){
//     return $n;
// }

// echo 20 + number(10);

// function sum($x, $y)
// {
//     if (gettype($x) == "integer" && gettype($y) == "integer") {
//         echo $x + $y;
//     } else {
//         echo 'X and Y must Be Number !';
//     }
// }

// sum(10,"abed");

// function getTheLargNumber($nums){
//     return max($nums);
// }
// echo getTheLargNumber([10,20,50]);
// ----------------------------------------
// arrays
//0   
// $names = ["Abed","Ahmda","Sami"];
// print_r($names);
// echo $names[2];

// foreach($names as $index => $item){
//     echo $item . '<br>';
// }
// $lenght = count($names);
// for ($i=0; $i < $lenght; $i++) { 
//     echo $names[$i] . '<br>';
// }

// $names = ["name" => "Abed", "age" => 20, "gender" => "Male"];
// foreach ($names as $index => $item) {
//     echo $index .  ":" . $item . '<br>';
// }

// $user = [
//     ["name" => "Abed1", "age" => 20, "gender" => "Male"],//0
//     ["name" => "Abed2", "age" => 25, "gender" => "FMale"],//1
//     ["name" => "Abed3", "age" => 22, "gender" => "FeMale"],//2
// ];
// print_r($user[1]["name"]);

// foreach ($user as $key => $value) {
//     foreach ($value as $key => $item) {
//         echo $key .  ":" . $item . '<br>';
//     }
//      echo '<hr>';
// }

// $user  = array(
//     array("nmae" => "Abed1", "age" => 20, "gender" => "Male"),
//     array("name" => "Abed2", "age" => 22, "gender" => "FMale"),
// );
// foreach ($user as $key => $value) {
//     foreach ($value as $key => $item) {
//         echo $key .  ":" . $item . '<br>';
//     }
//      echo '<hr>';
// }

// $fruits = array("Apple", "Banana", "Cherry");

// // array_push($fruits,'bananas');
// // $fruits += ["Fresh" => true];
// $fruits[] = "Abed";
// print_r($fruits);

// $cars = array("Volvo", "BMW", "Toyota");
// unset($cars[2]);
// print_r($cars);
// ---------------------------------------------