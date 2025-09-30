<?php

//    i. Electric bill calculation (For first 50 units – 3.50 tk/unit For next 100 units – 4.00
// tk/unit For next 100 units – 5.20 tk/unit For units above 250 – 6.50 tk/unit)


   $unit = 200;
   $bull = 0;
   if ($unit <= 50 ){
         $bull = $unit * 3.50;
   }elseif($unit > 50 && $unit <=150 ){
      $bull = (50*3.50) +(($unit -50) *4.00 );
   }elseif($unit > 150 && $unit <= 250 ){
      $bull = (50 * 3.50) + (100 * 4)+(($unit -150) *5.20 );
   }elseif($unit > 250){
      $bull = (50 * 3.50) + (100 * 4) + (100 * 5.20) + (($unit -250) * 6.50);
   }
      echo $bull;

 echo "<br>";
 echo "<br>";

   // ii. A PHP calculator using switch case (Addition, Subtraction, Multiplication, Division)
    
    $perator = "+";
    $num1 = 30;
    $num2 = 15;
    switch($perator){
      case "+";
      echo  $num1 + $num2;
      break;
      case "-";
      echo  $num1 - $num2;
      break;
      case "*";
      echo  $num1 * $num2;
      break;
      case "/";
      echo  $num1 / $num2;
      break;
    }
    echo '<br>';
    echo '<br>';


   //  iii. Check if a person is eligible to vote by age
   
   $age = 15;
   if ($age >= 18) {
      echo "Yes your eligible to vote ";
   }else{
      echo "Your not eligible to vote ";
   }
    echo "<br>";
    echo "<br>";

   // iv. Check if a person is eligible for marriage in BD by gender.

  $gender = "female";
   $age = 19;

   if ($gender == "male" && $age >= 21){
     echo 'Eligible for marriage';
   }else if($gender == 'female' && $age >= 18 ){
        echo 'Eligible for marriage';
   }else{
    echo 'Not eligible for marriage';
   }
    echo "<br>";
    echo "<br>";
     
   // v. Check if number is positive or negetive
   
   $num3 =  -2;
   if ($num3 > 0) {
      echo "This number is positive ";
   }elseif ($num3 < 0){
      echo "This number is negetive";
   }
    echo "<br>";
    echo "<br>";

   // vi. Check if number is odd or even

   $num4 = 35;
    if($num4 % 2 == 0){
        echo "number is  even ";
     }elseif($num4 % 2 != 0){
          echo "number is odd";
    }
     echo "<br>";
     echo "<br>";

   // vii. Check if data is integer or string

   $data = "11" ;
     if(is_string($data) ){
      echo 'data is string';
     }elseif(is_int($data)){
         echo "data is integer";
     }

?>