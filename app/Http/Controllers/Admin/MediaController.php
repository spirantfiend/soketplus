<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Automatically sync the filesystem with the media table
     */
    private function syncMedia()
    {
        $baseImagesDir = public_path('images');
        $folders = ['products', 'brands', 'uploads'];
        
        $allPaths = [];
        foreach ($folders as $folder) {
            $dir = $baseImagesDir . '/' . $folder;
            if (File::exists($dir)) {
                $files = File::files($dir);
                foreach ($files as $file) {
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                        $relativePath = 'images/' . $folder . '/' . $file->getFilename();
                        $allPaths[] = $relativePath;
                        
                        $media = Media::where('file_path', $relativePath)->first();
                        if (!$media) {
                            $size = $file->getSize();
                            $dimensions = @getimagesize($file->getPathname());
                            
                            Media::create([
                                'file_name' => $file->getFilename(),
                                'file_path' => $relativePath,
                                'folder' => $folder,
                                'mime_type' => $dimensions['mime'] ?? 'image/'.$ext,
                                'size' => $size,
                                'width' => $dimensions[0] ?? null,
                                'height' => $dimensions[1] ?? null,
                            ]);
                        }
                    }
                }
            }
        }
        
        // Remove DB entries where file no longer exists
        $dbMedia = Media::all();
        foreach ($dbMedia as $m) {
            if (!File::exists(public_path($m->file_path))) {
                $m->delete();
            }
        }
    }

    public function index(Request $request)
    {
        $this->syncMedia();
        
        $folder = $request->get('folder', 'all');
        $search = $request->get('search');
        
        $query = Media::query();
        
        if ($folder !== 'all') {
            $query->where('folder', $folder);
        }
        if ($search) {
            $query->where('file_name', 'like', "%{$search}%");
        }
        
        $allFiles = $query->latest()->get()->map(function($m) {
            return [
                'id' => $m->id,
                'name' => $m->file_name,
                'folder' => $m->folder,
                'relative_path' => $m->file_path,
                'url' => asset($m->file_path),
                'size' => round($m->size / 1024, 1),
                'width' => $m->width,
                'height' => $m->height,
                'alt_text' => $m->alt_text,
                'extension' => pathinfo($m->file_path, PATHINFO_EXTENSION),
                'is_image' => true,
                'modified_at' => $m->updated_at->format('M d, Y H:i'),
            ];
        })->toArray();
        
        $stats = [
            'total_files' => count($allFiles),
            'total_size_mb' => round(array_sum(array_column($allFiles, 'size')) / 1024, 2),
        ];

        return view('admin.media.index', compact('allFiles', 'folder', 'stats'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'media_file' => 'required|file|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'target_folder' => 'required|in:uploads,products,brands',
            'convert_to_webp' => 'nullable|boolean'
        ]);

        $file = $request->file('media_file');
        $targetFolder = $request->target_folder;
        $targetDir = public_path('images/' . $targetFolder);

        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugName = Str::slug($originalName);
        $extension = strtolower($file->getClientOriginalExtension());
        
        // Simple WebP conversion using GD (if enabled/requested and it's a JPG/PNG)
        $shouldConvert = $request->has('convert_to_webp') && in_array($extension, ['jpg', 'jpeg', 'png']) && function_exists('imagecreatefromjpeg');
        
        if ($shouldConvert) {
            $filename = $slugName . '-' . time() . '.webp';
            $image = null;
            if (in_array($extension, ['jpg', 'jpeg'])) {
                $image = @imagecreatefromjpeg($file->getPathname());
            } elseif ($extension == 'png') {
                $image = @imagecreatefrompng($file->getPathname());
                if ($image) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
            }
            if ($image) {
                imagewebp($image, $targetDir . '/' . $filename, 85);
                imagedestroy($image);
            } else {
                $filename = $slugName . '-' . time() . '.' . $extension;
                $file->move($targetDir, $filename);
            }
        } else {
            $filename = $slugName . '-' . time() . '.' . $extension;
            $file->move($targetDir, $filename);
        }

        return back()->with('success', "Asset '{$filename}' uploaded successfully.");
    }
    
    public function updateMetadata(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:media,id',
            'alt_text' => 'nullable|string|max:255',
        ]);
        
        $media = Media::find($request->id);
        $media->alt_text = $request->alt_text;
        $media->save();
        
        return back()->with('success', 'Metadata updated.');
    }
    
    public function rename(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:media,id',
            'new_name' => 'required|string|max:255',
        ]);
        
        $media = Media::find($request->id);
        
        // Ensure extension is kept
        $ext = pathinfo($media->file_path, PATHINFO_EXTENSION);
        $newName = Str::slug(pathinfo($request->new_name, PATHINFO_FILENAME)) . '.' . $ext;
        
        $oldPath = public_path($media->file_path);
        $newRelativePath = 'images/' . $media->folder . '/' . $newName;
        $newPath = public_path($newRelativePath);
        
        if (!File::exists($newPath) && File::exists($oldPath)) {
            File::move($oldPath, $newPath);
            $media->file_name = $newName;
            $media->file_path = $newRelativePath;
            $media->save();
            return back()->with('success', 'File renamed successfully.');
        }
        
        return back()->with('error', 'Could not rename file (name might exist).');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $cleanPath = ltrim(str_replace('\\', '/', $request->path), '/');
        
        if (str_contains($cleanPath, '..') || !str_starts_with($cleanPath, 'images/')) {
            return back()->with('error', 'Invalid media file path.');
        }

        if (in_array($cleanPath, ['images/brands/logo.png', 'images/brands/favicon.png', 'images/logo.png'])) {
            return back()->with('error', 'Core assets are protected.');
        }

        $fullPath = public_path($cleanPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
        
        Media::where('file_path', $cleanPath)->delete();

        return back()->with('success', 'File deleted successfully.');
    }
}
