<?php
$a = array("red","green","blue");

array_push($a,'white','black');

echo "<pre>";
print_r($a) ;
echo "</pre><br>";

array_pop($a);
print_r($a);

?>