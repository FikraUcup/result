<?php
$bgutama = imagecreatefromjpeg('image.jpg');
$watermark1 = imagecreatefrompng('logo1.png');
$watermark2 = imagecreatefrompng('logo2.png');

$wWidth = imagesx($watermark1);
$wHeight = imagesy($watermark1);

$wwWidth = imagesx($watermark2);
$wwHeight = imagesy($watermark2);

$imgBg = imagesx($bgutama);
$imgBg = imagesy($bgutama);

imagecopy(
    $bgutama, $watermark1, $wWidth + -250, 0, 0, 0, $wWidth, $wHeight
);
imagecopy(
    $bgutama, $watermark2, $wwWidth + 1000, 0, 0, 0, $wwWidth, $wwHeight
);

header("Content-Type: image/jpeg");
imagepng($bgutama);
imagedestroy($bgutama);