<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConvertedImage;

class ImageConverterController extends Controller
{
    public function index()
    {
        return view('image_converter');
    }
    public function convert(Request $request)
    {
        $request->validate([
            'image'       => 'required|file|mimes:jpeg,jpg,png,gif,webp,bmp',
            'format'      => 'required|string|in:jpeg,jpg,png,gif,webp,bmp',
            'quality'     => 'nullable|integer|min:10|max:100',
            'width'       => 'nullable|integer|min:10',
            'height'      => 'nullable|integer|min:10',
            'target_size' => 'nullable|integer|min:5', // KB
        ]);

        // $image     = $request->file('image');
        // $format    = strtolower($request->format);
        // $quality   = $request->input('quality', 90);
        // $targetKB  = $request->input('target_size'); // e.g. 10 KB

        $image     = $request->file('image');
        $format    = strtolower($request->input('format'));
        $quality   = $request->input('quality', 90);
        $targetKB  = $request->input('target_size');


        $fileName  = time() . '.' . $format;
        $directory = public_path('converted');
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $savePath = $directory . '/' . $fileName;

        // ✅ Load GD resource
        $mime = $image->getMimeType();
        switch ($mime) {
            case 'image/jpeg':
                $src = \imagecreatefromjpeg($image->getPathname());
                break;
            case 'image/png':
                $src = \imagecreatefrompng($image->getPathname());
                break;
            case 'image/gif':
                $src = \imagecreatefromgif($image->getPathname());
                break;
            case 'image/webp':
                $src = \imagecreatefromwebp($image->getPathname());
                break;
            case 'image/bmp':
                $src = \imagecreatefrombmp($image->getPathname());
                break;
            default:
                return back()->with('error', 'Unsupported input format.');
        }

        if (!$src) {
            return back()->with('error', 'Failed to process image.');
        }

        // ✅ Resize if width + height given
        $width  = $request->input('width');
        $height = $request->input('height');
        if ($width && $height) {
            $resized = \imagecreatetruecolor($width, $height);
            \imagecopyresampled($resized, $src, 0, 0, 0, 0, $width, $height, \imagesx($src), \imagesy($src));
            \imagedestroy($src);
            $src = $resized;
        }

        // ✅ Binary Search Compression (nearest safe approximation)
        if ($targetKB) {
            $low = 10;
            $high = 100;
            $bestQuality = 75; // start point

            while ($low <= $high) {
                $mid = (int)(($low + $high) / 2);

                // Save temporary file
                switch ($format) {
                    case 'jpeg':
                    case 'jpg':
                        \imagejpeg($src, $savePath, $mid);
                        break;
                    case 'png':
                        $pngQuality = (int) round((100 - $mid) / 10);
                        \imagepng($src, $savePath, $pngQuality);
                        break;
                    case 'webp':
                        \imagewebp($src, $savePath, $mid);
                        break;
                    case 'gif':
                        \imagegif($src, $savePath);
                        break;
                    case 'bmp':
                        \imagebmp($src, $savePath);
                        break;
                }

                $fileSizeKB = filesize($savePath) / 1024;

                if ($fileSizeKB > $targetKB) {
                    $high = $mid - 1; // compress more
                } else {
                    $bestQuality = $mid; // good candidate
                    $low = $mid + 1;    // try better quality
                }
            }

            // ✅ Final save with bestQuality
            switch ($format) {
                case 'jpeg':
                case 'jpg':
                    \imagejpeg($src, $savePath, $bestQuality);
                    break;
                case 'png':
                    $pngQuality = (int) round((100 - $bestQuality) / 10);
                    \imagepng($src, $savePath, $pngQuality);
                    break;
                case 'webp':
                    \imagewebp($src, $savePath, $bestQuality);
                    break;
                case 'gif':
                    \imagegif($src, $savePath);
                    break;
                case 'bmp':
                    \imagebmp($src, $savePath);
                    break;
            }
        } else {
            // ✅ Normal save (if no target size)
            switch ($format) {
                case 'jpeg':
                case 'jpg':
                    \imagejpeg($src, $savePath, $quality);
                    break;
                case 'png':
                    $pngQuality = (int) round((100 - $quality) / 10);
                    \imagepng($src, $savePath, $pngQuality);
                    break;
                case 'gif':
                    \imagegif($src, $savePath);
                    break;
                case 'webp':
                    \imagewebp($src, $savePath, $quality);
                    break;
                case 'bmp':
                    \imagebmp($src, $savePath);
                    break;
            }
        }

        \imagedestroy($src);

        // ✅ Save DB record
        ConvertedImage::create([
            'original_name'   => $image->getClientOriginalName(),
            'original_path'   => $image->getPathname(),
            'converted_name'  => $fileName,
            'converted_path'  => 'converted/' . $fileName,
            'format'          => $format,
            'size'            => filesize($savePath) / 1024,
        ]);

        return redirect()
            ->route('converter.index')
            ->with('success', 'Image converted successfully!')
            ->with('download', asset('converted/' . $fileName));
    }
}
