<?php

namespace App\Helpers;

use App\Repositories\FileRepository;


class AttachmentHelper
{
    
    public static function prepareAttachments(array $selectedFiles, $userFiles)
    {
        if (empty($selectedFiles)) {
            return [];
        }
        
        $filesToProcess = $userFiles->filter(function($file) use ($selectedFiles) {
            return in_array($file->id, $selectedFiles);
        });

        $fileRepository = app(FileRepository::class);

        $attachments = [];
        foreach ($filesToProcess as $fileRecord) {
            try {
                $filename = $fileRecord->filename ?? '';
                $userId = $fileRecord->user_id ?? '';
                $fileId = $fileRecord->id ?? '';
                
                $filePath = 'users/' . $userId . '/' . $filename;

                $fileData = $fileRepository->fetchFileFromStorage(
                    $filePath,
                    1 // Private file
                );

                if (!empty($fileData['content'])) {
                    $attachments[] = [
                        'content' => $fileData['content'], // Raw content for attachData()
                        'filename' => $filename,
                        'mime_type' => $fileData['mime_type'] ?? 'application/octet-stream',
                        'size' => $fileData['size'] ?? strlen($fileData['content'])
                    ];
                }
            } catch (\Exception $e) {
                // Create a placeholder for failed files
                $placeholderContent = self::createPlaceholderPdf($filename ?? '', $fileId ?? '');
                if ($placeholderContent) {
                    $attachments[] = [
                        'content' => $placeholderContent,
                        'filename' => ($filename ?: 'placeholder') . '.pdf',
                        'mime_type' => 'application/pdf',
                        'size' => strlen($placeholderContent)
                    ];
                }
            }
        }
        
        return $attachments;
    }
    
    protected static function createPlaceholderPdf($filename, $fileId)
    {
        $pdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj 3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Resources<<>>/Contents 4 0 R/Parent 2 0 R>>endobj 4 0 obj<</Length 89>>stream\nBT\n/F1 12 Tf\n100 700 Td\n(Placeholder for file: " . $filename . ") Tj\n( ID: " . $fileId . ") Tj\nET\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f\n0000000010 00000 n\n0000000054 00000 n\n0000000107 00000 n\n0000000212 00000 n\ntrailer<</Size 5/Root 1 0 R>>\nstartxref\n350\n%%EOF";

        return $pdfContent;
    }
}