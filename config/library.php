<?php

return [

    'max_active_loans_per_member' => (int) env('LIBRARY_MAX_LOANS', 3),
    'loan_duration_days' => (int) env('LIBRARY_LOAN_DAYS', 7),
    'max_renewals' => (int) env('LIBRARY_MAX_RENEWALS', 2),
    'renewal_days' => (int) env('LIBRARY_RENEWAL_DAYS', 7),

    'fine_rate_per_day' => (int) env('LIBRARY_FINE_RATE_PER_DAY', 1000),
    'fine_max_cap' => (int) env('LIBRARY_FINE_MAX_CAP', 50000),
    'fine_exclude_holidays' => (bool) env('LIBRARY_FINE_EXCLUDE_HOLIDAYS', true),
    'block_borrow_on_unpaid_fine' => (bool) env('LIBRARY_BLOCK_BORROW_UNPAID_FINE', true),

    'reminder_days_before' => (int) env('LIBRARY_REMINDER_DAYS_BEFORE', 2),
    'reminder_overdue_interval_days' => (int) env('LIBRARY_REMINDER_OVERDUE_INTERVAL', 3),
    'reminder_send_time' => (string) env('LIBRARY_REMINDER_SEND_TIME', '08:00'),

    'qr_batch_limit' => (int) env('LIBRARY_QR_BATCH_LIMIT', 200),

    'whatsapp_driver' => (string) env('WHATSAPP_DRIVER', 'log'),
    'whatsapp_endpoint' => (string) env('WHATSAPP_HTTP_ENDPOINT', env('WHATSAPP_ENDPOINT', '')),
    'whatsapp_token' => (string) env('WHATSAPP_HTTP_TOKEN', env('WHATSAPP_TOKEN', '')),
];
