<?php

namespace App\Services;

use App\Enums\MemberType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrLabelAndCardService
{
    public function prepareBookLabels(Collection $books, int $copiesPerBook = 1): array
    {
        $maxBatch = (int) config('library.qr_batch_limit', 200);
        $copies = max(1, $copiesPerBook);
        $totalExpected = $books->count() * $copies;

        if ($totalExpected === 0) {
            throw ValidationException::withMessages([
                'book_ids' => 'Pilih minimal satu buku untuk mencetak label QR.',
            ]);
        }

        if ($totalExpected > $maxBatch) {
            throw ValidationException::withMessages([
                'book_ids' => "Jumlah label per batch maksimal {$maxBatch} stiker (saat ini {$totalExpected}). Kurangi jumlah buku atau salinan.",
            ]);
        }

        $labels = [];
        foreach ($books->chunk(50) as $chunk) {
            foreach ($chunk as $book) {
                $payload = route('public.catalog.show', ['book' => $book->id], true);
                $qrSvg = QrCode::format('svg')->size(120)->margin(1)->generate($payload);
                $qrBase64 = 'data:image/svg+xml;base64,'.base64_encode((string) $qrSvg);

                for ($i = 0; $i < $copies; $i++) {
                    $labels[] = [
                        'book_id' => $book->id,
                        'code' => $book->code,
                        'title' => $book->title,
                        'author' => $book->author,
                        'location' => $book->location,
                        'qr_base64' => $qrBase64,
                    ];
                }
            }
        }

        return $labels;
    }

    public function prepareMemberCards(Collection $members): array
    {
        $maxBatch = (int) config('library.qr_batch_limit', 200);
        if ($members->isEmpty()) {
            throw ValidationException::withMessages([
                'member_ids' => 'Pilih minimal satu anggota untuk mencetak kartu.',
            ]);
        }

        if ($members->count() > $maxBatch) {
            throw ValidationException::withMessages([
                'member_ids' => "Jumlah kartu anggota per batch maksimal {$maxBatch}.",
            ]);
        }

        $cards = [];
        foreach ($members->chunk(50) as $chunk) {
            foreach ($chunk as $member) {
                $member->loadMissing(['user', 'student.level', 'tutor']);
                $qrSvg = QrCode::format('svg')->size(110)->margin(1)->generate($member->member_code);
                $qrBase64 = 'data:image/svg+xml;base64,'.base64_encode((string) $qrSvg);

                $detailLabel = match ($member->member_type) {
                    MemberType::Siswa => 'Siswa'.($member->student?->level ? ' - '.$member->student->level->name : ''),
                    MemberType::Tutor => 'Tutor Bahasa Inggris',
                };

                $photoBase64 = $this->resolveAvatarBase64($member->user?->avatar_path);

                $cards[] = [
                    'member_id' => $member->id,
                    'member_code' => $member->member_code,
                    'name' => $member->user?->name ?? '-',
                    'member_type' => $member->member_type->label(),
                    'detail_label' => $detailLabel,
                    'joined_at' => $member->joined_at?->format('d/m/Y') ?? '-',
                    'valid_until' => ($member->joined_at ?? now('Asia/Jakarta'))->copy()->addYear()->format('d/m/Y'),
                    'photo_base64' => $photoBase64,
                    'qr_base64' => $qrBase64,
                ];
            }
        }

        return $cards;
    }

    private function resolveAvatarBase64(?string $avatarPath): ?string
    {
        if (! $avatarPath) {
            return null;
        }

        $disk = Storage::disk('local')->exists($avatarPath)
            ? Storage::disk('local')
            : (Storage::disk('public')->exists($avatarPath) ? Storage::disk('public') : null);

        if ($disk === null) {
            return null;
        }

        $contents = $disk->get($avatarPath);
        if ($contents === null) {
            return null;
        }

        $mime = str_ends_with(strtolower($avatarPath), '.png') ? 'image/png' : 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }
}
