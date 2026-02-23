<?php

namespace App\Helpers;

use App\Jobs\FileUploadJob;
use App\Jobs\FileDeleteJob;
use Storage;

class FileHelper
{
    private static function getDriver($disk = null) {
        $disk = $disk ?: config('filesystems.default');
        return Storage::disk($disk);
    }

    public static function seed($uploadPath, $type = 1) {
        // get drivers
        $localDriver = Self::getDriver('local');

        // choose file type
        if ($type == 1) {
            $fileName = 'image.png';
        } else if ($type == 2) {
            $fileName = 'video.mp4';
        } else if ($type == 3) {
            $fileName = 'word.docx';
        }

        // upload file
        $tempLocalPath = $fileName;
        FileUploadJob::dispatch($uploadPath, $tempLocalPath, 'seed', FALSE);
    }

    // retrieve everything
    public static function retrieve($path, $includeNestedFolders = FALSE) {
        // get disk & driver
        $remoteDriver = Self::getDriver();
        $currentDisk = config('filesystems.default');

        // prepare functions
        $fetchFile = function ($file) use ($currentDisk, $remoteDriver) {
            return [
                'name' => basename($file),
                'url' => $currentDisk == 's3' ? $remoteDriver->temporaryUrl($file, now()->addMinutes(60)) : $remoteDriver->url($file)
            ];
        };

        // check if path is a file or folder
        if ($remoteDriver->fileExists($path)) { // path is a file
            return $fetchFile($path);
        } else if ($remoteDriver->directoryExists($path)) { // path is a folder
            // get files from the folder
            $files = $includeNestedFolders ? $remoteDriver->allFiles($path) : $remoteDriver->files($path);

            // return blank if no files found
            if (empty($files)) {
                return '';
            }

            if ($includeNestedFolders) {
                // Group files by their folder name
                $groupedFiles = [];
                foreach ($files as $file) {
                    $folderName = basename(dirname($file)); // Get the folder name
                    $groupedFiles[$folderName][] = $fetchFile($file); // Group files by folder name
                }
                return $groupedFiles;
            } else {
                // fetch file info without grouping
                $fileInfo = array_map($fetchFile, $files);
                return count($fileInfo) > 1 ? $fileInfo : $fileInfo[0];
            }
        } else {
            return '';
        }
    }

    public static function create($uploadPath, $files, $deleteOldFiles = FALSE) {
        // delete old files
        if ($deleteOldFiles) {
            Self::deleteFolder($uploadPath);
        }

        // upload new files
        collect(is_array($files) ? $files : [$files])->each(function ($file) use ($uploadPath) {
            // temporarily store the file in local
            $tempLocalPath = $file->store($uploadPath, 'public');

            // upload file 
            FileUploadJob::dispatch($uploadPath, $tempLocalPath);
        });
    }

    // delete all matching remote files
    public static function deleteFileByName($folderPath, $filesToDelete = null) {
        // get drivers
        $remoteDriver = Self::getDriver();

        // get all files within the folder
        $files = $remoteDriver->files($folderPath);

        // delete files by matching name
        if (!$filesToDelete) {
            Self::deleteFile($files);
        } else {
            foreach ($files as $file) {
                // fetch from file
                $fileName = pathinfo($file, PATHINFO_BASENAME);

                // check file is in delete list or not
                if (in_array($fileName, $filesToDelete)) {
                    // delete the file
                    Self::deleteFile($file);
                }
            }
        }
    }

    // delete both local & remote folders
    public static function deleteFolder($folderPaths) {
        // get drivers
        $localDriver = Self::getDriver('public');
        $remoteDriver = Self::getDriver();

        // convert folderPath to an array if it's not already
        $folderPaths = is_array($folderPaths) ? $folderPaths : [$folderPaths];

        // loop folder paths
        foreach ($folderPaths as $path) {
            // delete local folder
            $localDriver->deleteDirectory($path);

            // delete remote folder
            $remoteDriver->deleteDirectory($path);
        }
    }

    // delete both local & remote files with timer
    public static function deleteFile($files, $deleteTimer = 0) {
        if ($deleteTimer) {
            FileDeleteJob::dispatch($files)->delay(now()->addMinutes($deleteTimer));
        } else {
            FileDeleteJob::dispatch($files);
        }
    }
}