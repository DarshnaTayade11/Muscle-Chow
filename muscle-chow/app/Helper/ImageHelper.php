<?php

namespace App\Helper;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class ImageHelper
{
    public function resizeAndSaveImage($file, $oldImagePath = null, $uploadPath = '', $filenamePrefix = 'image', $width = 676, $height = 944)
    {
        $manager = new ImageManager(new GdDriver());

        // Create new unique filename
        $extension = $file->getClientOriginalExtension();
        $filename = $filenamePrefix . '_' . time() . '.' . $extension;

        // Resize and crop image to exact dimensions
        $image = $manager->read($file->getPathname());
        $image->resize($width, $height);
        $image->toPng()->save(public_path($uploadPath . $filename));

        // Delete old image if exists
        if ($oldImagePath && file_exists(public_path($uploadPath . $oldImagePath))) {
            unlink(public_path($uploadPath . $oldImagePath));
        }

        return $filename;
    }
}
