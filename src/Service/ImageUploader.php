<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class ImageUploader
{
    public function __construct(private string $targetDirectory)
    {
    }

    /** Déplace le fichier et retourne son nouveau nom (aléatoire). */
    public function upload(UploadedFile $file): string
    {
        // Extension déduite du contenu réel du fichier, pas du nom envoyé par le client
        $extension = $file->guessExtension() ?: 'bin';
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        $file->move($this->targetDirectory, $filename);

        return $filename;
    }

    /** Supprime un fichier du dossier d'upload (sans erreur s'il n'existe pas). */
    public function delete(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $path = $this->targetDirectory . '/' . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }
}