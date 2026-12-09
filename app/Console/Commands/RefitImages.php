<?php

namespace App\Console\Commands;

use App\Libraries\FileManager;
use App\Models\File;
use Illuminate\Console\Command;
use Intervention\Image\Facades\Image;

/**
 * Re-fits images that were uploaded into a size before small images were enlarged: those sit small
 * in the middle of a white canvas. Each original is copied to storage/app/image-backups first.
 */
class RefitImages extends Command
{
    protected $signature = 'images:refit {--size= : only files of this size id} {--dry-run : list the files without changing them}';

    protected $description = 'Make sized images (e.g. product photos) fill their frame again';

    public function handle()
    {
        $files = File::with('size')->where('type', 'IMAGE')->whereNotNull('size_id')
            ->when($this->option('size'), function ($query) { $query->where('size_id', $this->option('size')); })
            ->get()->filter(function ($file) { return $file->size && is_file(public_path('img/'.$file->url)); });

        $backupDir = storage_path('app/image-backups/'.now()->format('Y-m-d_His'));
        foreach ($files as $file) {
            $path = public_path('img/'.$file->url);
            $this->line($file->id.'  '.$file->url.'  ('.$file->size->width.'×'.$file->size->height.')');
            if ($this->option('dry-run'))
                continue;

            if (! is_dir($backupDir))
                mkdir($backupDir, 0775, true);
            copy($path, $backupDir.'/'.$file->url);

            $image = Image::make($path);
            FileManager::fit($image, $file->size)->save($path, 85);

            // resized copies made from the old picture (FileManager::resize)
            foreach (glob(public_path('img/resize/*/'.$file->url)) ?: [] as $copy)
                unlink($copy);
        }

        if ($this->option('dry-run'))
            $this->info($files->count().' files would be re-fitted.');
        else
            $this->info($files->count().' files re-fitted'.($files->isNotEmpty() ? '; originals in '.$backupDir : '').'.');
        return 0;
    }
}
