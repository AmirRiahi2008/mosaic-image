<?php
header('Content-Type: image/png');

$cellSize = isset($_GET['cell_size']) ? intval($_GET['cell_size']) : 50;
$imagePath = './assets/original.jpg';
if (!file_exists($imagePath))
    exit;

$extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
$originalImage = ($extension === 'png')
    ? imagecreatefrompng($imagePath)
    : imagecreatefromjpeg($imagePath);

$imageWidth = imagesx($originalImage);
$imageHeight = imagesy($originalImage);
$mosaicImage = imagecreatetruecolor($imageWidth, $imageHeight);

for ($cellY = 0; $cellY < $imageHeight; $cellY += $cellSize) {
    for ($cellX = 0; $cellX < $imageWidth; $cellX += $cellSize) {
        $totalRed = $totalGreen = $totalBlue = $pixelCount = 0;

        for ($y = $cellY; $y < $cellY + $cellSize && $y < $imageHeight; $y++) {
            for ($x = $cellX; $x < $cellX + $cellSize && $x < $imageWidth; $x++) {
                $rgb = imagecolorsforindex($originalImage, imagecolorat($originalImage, $x, $y));
                $totalRed += $rgb['red'];
                $totalGreen += $rgb['green'];
                $totalBlue += $rgb['blue'];
                $pixelCount++;
            }
        }

        $avgColor = imagecolorallocate(
            $mosaicImage,
            $totalRed / $pixelCount,
            $totalGreen / $pixelCount,
            $totalBlue / $pixelCount
        );
        imagefilledrectangle($mosaicImage, $cellX, $cellY, $cellX + $cellSize - 1, $cellY + $cellSize - 1, $avgColor);
    }
}


imagepng($mosaicImage);
imagedestroy($originalImage);
imagedestroy($mosaicImage);
