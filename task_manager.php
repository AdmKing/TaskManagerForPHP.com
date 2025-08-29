<?php

  <!-- This is code written to practice how to take in input -->
  echo "What is your name?".PHP_EOL;
  $name = trim(fgets(STDIN));

  echo "And what's your favourtite food?".PHP_EOL;
  $food = trim(fgets(STDIN));

  echo "Hello $name, nice to meet you. I heard your favouritie food is $food"
?>