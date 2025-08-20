<?php

include '../SvgToImage.php';

foreach (new DirectoryIterator('./SVG/basic-shapes') as $file) {
    if ($file->isFile() && $file->getExtension() === 'svg') {
        $svg = SvgToImage::load($file->getPathname());
        $svg->toImage('png', './generated/basic-shapes/'.$file->getFilename().'.png');
    }
}