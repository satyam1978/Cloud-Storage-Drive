<?php
// For generating password hashes

$pattern = "!#$%&'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\]^_`abcdefghijklmnopqrstuvwxyz{|}~
"; // password pattern

$length = strlen($pattern)-1;
$password=[];

for($i=0;$i<8;$i++){
  $index = rand(0, $length);
  $password[] = $pattern[$index];
}

echo implode("", $password);

?>