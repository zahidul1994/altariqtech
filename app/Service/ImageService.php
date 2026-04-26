<?php

namespace App\Service;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{

  public static function uploadFileImage($photo)
  {
    try {

      if (!is_dir(storage_path() . "/app/public/uploads/")) {
        mkdir(storage_path() .  "/app/public/uploads/", 0777, true);
      }
      $avatar = $photo;
      $filename = time() . '.' . $avatar->getClientOriginalExtension();
      $image = Image::read($avatar);
      $image->save(storage_path('app/public/uploads/' . $filename));
      return  'uploads/' . $filename;
    } catch (Exception $e) {
      Log::error('Failed to upload image', ['error' => $e->getMessage()]);
      return false;
    }
  }
public static function ajaxImageStore(string $photo): ?string
{
    try {
        $disk = Storage::disk('public');
        $relativePath = 'files/shares/' . date('Y/m');

        if (!$disk->exists($relativePath)) {
            $disk->makeDirectory($relativePath);
        }

        $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $photo);
        $imageData = base64_decode($imageData);

        if (!$imageData) {
            Log::warning('Invalid image data provided for upload');
            return 'not-found.webp';
        }

        $filename = time() . '_' . Str::random(8) . '.webp';
        $fullPath = "{$relativePath}/{$filename}";

        $image = Image::read($imageData);
        $image->save(storage_path("app/public/{$fullPath}"));

        $disk->setVisibility($fullPath, 'public');

        return $disk->url($fullPath);
    } catch (Exception $e) {
        Log::error('Failed to upload image', ['error' => $e->getMessage()]);
        return null;
    }
}

  public static function deleteImage($photo)
  {
    try {
      if (File::exists($photo)) {
        File::delete($photo);
    
      } else {
        Log::warning('Image not found for deletion', ['path' => $photo]);
       
      }
    } catch (Exception $e) {
      Log::error('Failed to delete image', ['error' => $e->getMessage()]);
      return false;
    }
  }
}
