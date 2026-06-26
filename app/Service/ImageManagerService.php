<?php

namespace App\Service;

use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

class ImageManagerService
{
    protected $manager;

    protected $image;

    public function __construct(ImageManager $manager)
    {
        $this->manager = $manager;
    }

    public function read($imagePath)
    {
        $this->image = $this->manager->read($imagePath);

        return $this;
    }

    /*
     * @param \Illuminate\Http\UploadedFile $uploadedImage
     * @param string $disk
     * @param int $filename
     * @return $filename
     */
    public function store(?string $disk, string $filename)
    {
        umask(0002);

        $disk = $disk ?? Image::DISK;

        Storage::disk($disk)->put($filename, $this->image);

        return $filename;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function __call($method, $arguments)
    {
        if (method_exists($this->image, $method)) {
            $this->image = call_user_func_array([$this->image, $method], $arguments);

            return $this;
        }

        throw new \BadMethodCallException("Method [$method] does not exist.");
    }
}
