<?php
// Set content type to image
header('Content-Type: image/png');

// Create a 200x200 image
$image = imagecreatetruecolor(200, 200);

// Colors
$bg = imagecolorallocate($image, 238, 242, 246); // Light gray background
$text_color = imagecolorallocate($image, 102, 126, 234); // Purple text color

// Fill background
imagefilledrectangle($image, 0, 0, 200, 200, $bg);

// Add a circle
$circle_color = imagecolorallocate($image, 102, 126, 234); // Purple circle
imagefilledellipse($image, 100, 80, 80, 80, $circle_color);

// Add body shape
imagefilledrectangle($image, 60, 120, 140, 200, $circle_color);

// Output image
imagepng($image);
imagedestroy($image);
?>
