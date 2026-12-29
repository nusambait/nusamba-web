<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/** Admin roles, from most to least access. The values are stored in users.role; never rename one. */
enum Role: string implements HasColor, HasDescription, HasLabel
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Developer = 'developer';
    case Editor = 'editor';
    case Author = 'author';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Admin => 'Admin',
            self::Developer => 'Developer',
            self::Editor => 'Editor',
            self::Author => 'Penulis',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Semua, termasuk mengelola pengguna.',
            self::Admin => 'Semua konten, pesan, lamaran, laporan, Pengaturan Situs dan Pustaka Blok. Tidak mengelola pengguna.',
            self::Developer => 'Semua konten, ditambah menulis blok di Pustaka Blok. Tidak membuka pesan masuk.',
            self::Editor => 'Semua konten, menerbitkan, dan membaca pesan masuk tanpa menghapusnya.',
            self::Author => 'Menulis draf berita miliknya sendiri dan mengunggah gambar. Tidak menerbitkan atau menghapus.',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::SuperAdmin => 'danger',
            self::Admin => 'warning',
            self::Developer => 'success',
            self::Editor => 'info',
            self::Author => 'gray',
        };
    }

    /** Edit, publish and delete every kind of content. */
    public function managesContent(): bool
    {
        return $this !== self::Author;
    }

    public function readsMessages(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin, self::Editor], true);
    }

    /** Settings, applications, reports, and deleting messages. */
    public function managesSite(): bool
    {
        return $this === self::SuperAdmin || $this === self::Admin;
    }

    public function managesBlocks(): bool
    {
        return $this->managesSite() || $this === self::Developer;
    }

    public function managesUsers(): bool
    {
        return $this === self::SuperAdmin;
    }
}
