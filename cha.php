<?php

//Cha

/* 
Name: Charmine Anne G. Apondar
Age: 20
Address: Santa Maria Bulacan
Course: Bachelor of Science in Information Systems
School: Bulacan Polytechnic College
*/


$me = [
    "name" => "Charmine Anne G. Apondar",
    "age" => 20,
    "address" => "Santa Maria Bulacan",
     "hobbies" => "Watching movies/series and nonstop music listening",
      "dreamjob" => "Undecided",
    "course" => "Bachelor of Science in Information Systems",
    "school" => "Bulacan Polytechnic College",

];

echo "<hr>";
echo "<h1>My Basic Information</h1>";
echo "<hr>";

echo "<br>";
echo "<p><b>Name: </b>" . $me["name"] . "</p>";
echo "<p><b>Age: </b>" . $me["age"] . "</p>";
echo "<p><b>Address: </b>" . $me["address"] . "</p>";
echo "<p><b>Hobbies: </b>" . $me["hobbies"] . "</p>";
echo "<p><b>Dream Job: </b>" . $me["dreamjob"] . "</p>";
echo "<p><b>Course: </b>" . $me["course"] . "</p>";
echo "<p><b>School: </b>" . $me["school"] . "</p>"; 
echo "<br>";

echo "<hr>";
echo "<br>";
print "Hi! I'm " . $me["name"] . ", currently studying " .  $me["course"] . " at " . $me["school"] . ".";

echo "<br>";
echo "<hr>";






?>