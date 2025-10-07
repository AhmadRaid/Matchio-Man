<?php
namespace App\Http\Traits;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use File;
trait UploadImageTrait {

     public $public_path = "/public/uploadedImages/";
    public $storage_path = "/storage/uploadedImages/";

    public function storeFile( $file, $folderPath,$path, $width=null, $height=null ) : string
    {
       if ( $file ) {

           $extension       = $file->getClientOriginalExtension();
           $file_name       = $path.'-'.time().'.'.$extension;
           $url             = $file->storeAs($folderPath,$file_name);
           $public_path     = public_path($folderPath.$file_name);
           // $img             = Image::make($public_path);
           $url             = preg_replace( "/public/", "", $url );
           return  $url ;
       }
    }
    
    public function uploadImg( $file, $path, $width=null, $height=null ) : string
    {
       if ( $file ) {

           $extension       = $file->getClientOriginalExtension();
           $file_name       = $path.'-'.time().'.'.$extension;
           $url             = $file->storeAs($this->public_path,$file_name);
           $public_path     = public_path($this->storage_path.$file_name);
           // $img             = Image::make($public_path);
           $url             = preg_replace( "/public/", "", $url );
           return  $url ;
       }
    }
    // public function convertImageToWebp($filePath, $varCreated ,$inputName, $folderName){
    //     $destinationPath = 'images';
    //     $extension = $filePath->getClientOriginalExtension();
    //     $file_name = $inputName. '-' . time() . '.' . $extension;
    //     $imagePath= $filePath->move(public_path($destinationPath), $file_name);
    // $ext = ['image/png','image/jpg','image/jpeg','image/webp','image/svg+xml'];
    // if( in_array($filePath->getClientMimeType(), $ext)){
    //     if($filePath->getClientMimeType() == 'image/png'){
    //     $im = imagecreatefromstring(file_get_contents(($imagePath)));
    //     $newImagePath = str_replace("png", "webp", $imagePath);

    //     }elseif($filePath->getClientMimeType() == 'image/jpg'){
    //         $im = imagecreatefromjpeg($imagePath);
    //     //The path that we want to save our webp file to.
    //     $newImagePath = str_replace("jpg", "webp", $imagePath);
    //     }elseif($filePath->getClientMimeType() == 'image/jpeg'){
    //         $im = imagecreatefromjpeg($imagePath);
    //     //The path that we want to save our webp file to.
    //     $newImagePath = str_replace("jpeg", "webp", $imagePath);
    //     }elseif($filePath->getClientMimeType() == 'image/webp'){
    //         // $im = imagecreatefromwebp($imagePath);
    //         $im = imagecreatefromstring(file_get_contents(($imagePath)));
    //     //The path that we want to save our webp file to.
    //     $newImagePath = str_replace("webp", "webp", $imagePath);
    //     }else{
    //         $newImagePath = $imagePath;
    //     }
    //     if($filePath->getClientMimeType() != 'image/svg+xml'){
    //     //Quality of the new webp image. 1-100.
    //     //Reduce this to decrease the file size.
    //     $quality = 75;
    //     imagepalettetotruecolor($im);
    //     //Create the webp image.
    //     $x =imagewebp($im, $newImagePath, $quality);      
    //     }      
    //     $varCreated->addMedia($newImagePath)->toMediaCollection($inputName, $folderName);
    //     File::delete($imagePath);
    // }
    // else{
    //     return false;
    // }
    // }


public function convertImageToWebp($filePath, $varCreated, $inputName, $folderName, $quality = 75)
{
    $destinationPath = public_path('images');
    $extension       = strtolower($filePath->getClientOriginalExtension());
    $fileName        = $inputName . '-' . time() . '.' . $extension;
    $imagePath       = $filePath->move($destinationPath, $fileName);
$mimeType = mime_content_type($imagePath->getPathname());

    $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg', 'image/webp', 'image/svg+xml'];

    if (!in_array($mimeType, $allowedTypes)) {
        return ['status' => false, 'message' => 'نوع الملف غير صالح كصورة.'];
    }

    try {
        $im            = null;
        $newImagePath  = preg_replace('/\.[^.]+$/', '.webp', $imagePath);

        switch ($mimeType) {
            case 'image/png':
            case 'image/webp':
                $im = \imagecreatefromstring(file_get_contents($imagePath));
                break;

            case 'image/jpeg':
            case 'image/jpg':
                if (!@exif_imagetype($imagePath)) {
                    throw new \Exception("Invalid JPEG image.");
                }
                $im = \imagecreatefromjpeg($imagePath);
                break;

            case 'image/svg+xml':
                // SVG won't be converted, just reuse the same path
                $newImagePath = $imagePath;
                break;
        }

        if ($mimeType !== 'image/svg+xml' && $im) {
            // Convert palette images to truecolor for better quality
            if (!\imagepalettetotruecolor($im)) {
                throw new \Exception("Failed to convert image to truecolor.");
            }

            if (!\imagewebp($im, $newImagePath, $quality)) {
                throw new \Exception("Failed to save image as WebP.");
            }

            \imagedestroy($im);

            // Delete original file after conversion
            \File::delete($imagePath);
        }

        // Attach to media library
        $varCreated->addMedia($newImagePath)->toMediaCollection($inputName, $folderName);

        return ['status' => true, 'path' => $newImagePath];

    } catch (\Exception $e) {
        \Log::error("Image conversion error: " . $e->getMessage());
        return ['status' => false, 'message' => 'حدث خطأ أثناء معالجة الصورة. يرجى تجربة صورة أخرى.'];
    }
}


    public function uploadVideo( $file, $path) : string
    {
       if ( $file ) {

           $extension       = $file->getClientOriginalExtension();
           $file_name       = $path.'-'.time().'.'.$extension;
           $url             = $file->storeAs($this->public_path,$file_name);
           $public_path     = public_path($this->storage_path.$file_name);
           $url             = '/uploadedImages/';
           // dd($url);
           return $file->move($url, $file_name);
       }
    }
}