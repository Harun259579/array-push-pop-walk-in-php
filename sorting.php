<?php

$a = array("a"=>"red","b"=>"green","c"=>"blue");
sort($a); // normal sort choto theke boro
echo"<br>";
/*rsort($a);// normal sort boro theke choto
echo"<br>";

ksort($a); // normal sort choto theke boro but index soho
echo"<br>";

krsort($a); // normal sort boro theke choto but index soho
echo"<br>";

asort($a); //sorting jokon hoy valu and index soho sort hoy
echo"<br>";*/

/*foreach ($a as $key => $value) {
	echo "<pre>";
echo"$key = $value";
echo "</pre><br>";

}*/

echo "<pre>";
print_r($a) ;
echo "</pre><br>";


?>

<?php
//multi sorting..................multi array ar modde individual array sort kre

$arr=array(
	array(
		"country"=>"Bangladesh",
		"Capital"=>"Dhaka"


	),
	array(
		"country"=>"India",
		"Capital"=>"Delhi"
	),
	array(
		"country"=>"USA",
		"Capital"=>"Washington"
	),
);
$capitals = array();
foreach ($arr as $key => $value) {
	$capitals[$key] = $value['country'];
}
array_multisort($capitals,SORT_DESC,$arr);

echo "<pre>";
print_r($arr) ;
echo "</pre><br>";
?>