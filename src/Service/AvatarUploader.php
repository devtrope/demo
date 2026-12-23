<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Utilisateur;
use InvalidArgumentException;

final class AvatarUploader
{
    private const int MAX_SIZE = 2_000_000;

    private const array TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    /**
     * @param array<string, mixed> $file entrée $_FILES
     * @return string chemin relatif du fichier publié
     */
    public function upload(array $file, Utilisateur $user): string
    {
        $tmpName = $file['tmp_name'] ?? null;
        if (!is_string($tmpName) || !is_uploaded_file($tmpName)) {
            throw new InvalidArgumentException('Aucun fichier reçu.');
        }

        $size = $file['size'] ?? null;
        if (is_numeric($size) && (int) $size > self::MAX_SIZE) {
            throw new InvalidArgumentException('Le fichier est trop lourd (2 Mo maximum).');
        }

        $mime = mime_content_type($tmpName);
        $extension = is_string($mime) ? (self::TYPES[$mime] ?? null) : null;
        if (null === $extension) {
            throw new InvalidArgumentException('Format non supporté (JPG, PNG, GIF ou WebP).');
        }

        $directory = dirname(__DIR__, 2) . '/public/avatars';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new InvalidArgumentException('Impossible de créer le dossier de destination.');
        }

        $filename = sprintf('%s_%s.%s', $user->getId() ?? '0', bin2hex(random_bytes(6)), $extension);
        if (!move_uploaded_file($tmpName, $directory . '/' . $filename)) {
            throw new InvalidArgumentException('Le transfert du fichier a échoué.');
        }

        return 'avatars/' . $filename;
    }
}
