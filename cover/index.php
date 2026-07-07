<?php 
$extensions = ['gif', 'jpg', 'png', 'jpeg'];
$img_array = [];

foreach ($extensions as $ext) {
    $img_array = array_merge($img_array, glob("gallery/*.$ext"));
}

$img = array_rand($img_array); 

$imgurl=$img_array[$img]; 

if($imgurl) { 
	header("Location: " . $imgurl);
	exit();
} else {
	exit('error');
}
?>
