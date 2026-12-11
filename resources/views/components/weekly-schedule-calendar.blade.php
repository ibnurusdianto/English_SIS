@props([
    'events' => [],
    'id' => 'weekly-schedule-calendar',
])

<div class="calendar-responsive-wrap">
    <x-adminlte-calendar
        :id="$id"
        :events="$events"
        height="auto"
        :options="[
            'initialView' => 'timeGridWeek',
            'firstDay' => 1,
            'allDaySlot' => false,
            'slotMinTime' => '07:00:00',
            'slotMaxTime' => '21:00:00',
            'contentHeight' => 'auto',
            'expandRows' => true,
            'headerToolbar' => [
                'left' => 'prev,next today',
                'center' => 'title',
                'right' => 'timeGridWeek,dayGridMonth,listWeek',
            ],
            'buttonText' => [
                'today' => 'Hari Ini',
                'week' => 'Mingguan',
                'month' => 'Bulanan',
                'list' => 'Daftar',
            ],
        ]"
    />
</div>
