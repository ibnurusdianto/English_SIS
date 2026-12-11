<?php

namespace App\Enums;

enum MaterialType: string
{
    case Text = 'text';
    case Link = 'link';
    case File = 'file';
    case Audio = 'audio';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teks / Artikel',
            self::Link => 'Tautan Eksternal',
            self::File => 'Lampiran Berkas',
            self::Audio => 'Audio Listening',
            self::Video => 'Video YouTube (Unlisted)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Text => 'primary',
            self::Link => 'info',
            self::File => 'secondary',
            self::Audio => 'success',
            self::Video => 'danger',
        };
    }
}
