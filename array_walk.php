<?php
// value spraade korar jonno
function arraywalk($value,$key)
{
	echo "The key is $key and the value is $value <br>";
}


$a = array("a"=>"red","b"=>"green","c"=>"blue");
array_walk($a,"arraywalk");

echo "<br>";





function mmm($value,$key,$p)
{
echo "<pre>";
echo "$key $p $value" ;
echo "</pre>";


}
$emp = ["abrar","Rayhan","Mohim"];

array_walk($emp,"mmm","Employee Name is ");

?>