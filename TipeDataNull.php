<?php

$name = "steve jobs";
$name = null;

$age = null;

echo "Name : ";
echo $name;
echo "\n";

echo "Age : ";
echo $age;
echo "\n";

echo "Is Name Null? : ";
var_dump(is_null($name));
echo "\n";

$steve = "steve jobs";
unset($steve);

$steve = "steve jobs";
$steve = null;
echo "Is steve Set? : ";
var_dump(isset($steve));

?>