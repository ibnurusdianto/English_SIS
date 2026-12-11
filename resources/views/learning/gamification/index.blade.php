@extends('adminlte::page')

@section('title', 'Poin, Lencana & Misi')

@section('content_header')
    <x-page-header
        :title="$isElementary ? 'Lencana & Misi Belajarku' : 'Gamifikasi Pembelajaran'"
        :subtitle="$isElementary ? 'Kumpulkan poin dan buka lencana prestasi pribadi setiap kali menyelesaikan materi dan latihan' : 'Ringkasan poin, level, lencana, dan misi mingguan'"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Gamifikasi']]"
    >
        @if (! $isElementary)
            @feature('leaderboard')
                <x-slot:actions>
                    <a href="{{ route('learning.gamification.leaderboard') }}" class="btn btn-outline-warning text-dark btn-sm">
                        <i class="bi bi-award me-1" aria-hidden="true"></i> Lihat Leaderboard SMP/SMA
                    </a>
                </x-slot:actions>
            @endfeature
        @endif
    </x-page-header>
@endsection

@section('content')
    @if ($isManager)
        <x-adminlte-card title="Ringkasan Poin Siswa Aktif (Non-SD)" theme="primary" outline>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col">Siswa</th>
                        <th scope="col">Jenjang</th>
                        <th scope="col">Level</th>
                        <th scope="col">Total Poin</th>
                        <th scope="col">Streak Harian</th>
                    </tr>
                </x-slot:head>
                @forelse ($topProfiles as $prof)
                    <tr>
                        <td class="fw-semibold">{{ $prof->student->user->name }}</td>
                        <td><span class="badge text-bg-light border">{{ $prof->student->level->code }}</span></td>
                        <td>Level {{ $prof->level_number }}</td>
                        <td class="fw-bold text-primary">{{ $prof->total_points }} pts</td>
                        <td>{{ $prof->streak_days }} hari</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"><x-empty-state icon="bi-trophy" title="Belum ada poin gamifikasi tercatat" /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </x-adminlte-card>
    @else
        <div class="{{ $isElementary ? 'sd-friendly-ui' : '' }}">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <x-adminlte-small-box :title="(string) $profile->total_points" text="Total Poin Kamu" icon="bi bi-star-fill" theme="warning" />
                </div>
                <div class="col-12 col-md-4">
                    <x-adminlte-small-box :title="'Level ' . $profile->level_number" text="Level Belajar Saat Ini" icon="bi bi-lightning-fill" theme="primary" />
                </div>
                <div class="col-12 col-md-4">
                    <x-adminlte-small-box :title="$profile->streak_days . ' Hari'" text="Kebiasaan Belajar Beruntun" icon="bi bi-fire" theme="success" />
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <x-adminlte-card :title="$isElementary ? 'Koleksi Lencana Pribadi Kamu' : 'Lencana Capaian'" theme="warning" outline class="h-100">
                        @php($earnedIds = $earnedBadges->pluck('badge_id')->all())
                        <div class="row g-2">
                            @foreach ($allBadges as $badge)
                                @php($owned = in_array($badge->id, $earnedIds, true))
                                <div class="col-12 col-sm-6">
                                    <div class="border rounded-3 p-3 h-100 {{ $owned ? 'border-warning bg-warning-subtle' : 'opacity-50' }}">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="bi {{ $badge->icon }} fs-4 text-{{ $badge->color }}" aria-hidden="true"></i>
                                            <span class="fw-bold">{{ $badge->name }}</span>
                                        </div>
                                        <p class="small text-muted mb-1">{{ $badge->description }}</p>
                                        <x-status-badge :color="$owned ? 'success' : 'secondary'" :label="$owned ? 'Tercapai' : 'Butuh ' . $badge->points_required . ' pts'" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-adminlte-card>
                </div>

                <div class="col-12 col-lg-6">
                    <x-adminlte-card title="Misi Mingguan" theme="info" outline class="h-100">
                        @forelse ($missions as $item)
                            <div class="border rounded-3 p-3 mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">{{ $item['mission']->title }}</span>
                                    <span class="badge text-bg-light border">+{{ $item['mission']->reward_points }} pts</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $item['mission']->description }}</p>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Progres: {{ $item['current'] }} / {{ $item['target'] }}</span>
                                    <strong>{{ $item['percent'] }}%</strong>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    <div class="progress-bar bg-{{ $item['completed'] ? 'success' : 'info' }}" style="width: {{ $item['percent'] }}%"></div>
                                </div>
                            </div>
                        @empty
                            <x-empty-state icon="bi-flag" title="Belum ada misi mingguan aktif" />
                        @endforelse
                    </x-adminlte-card>
                </div>
            </div>
        </div>
    @endif
@endsection
