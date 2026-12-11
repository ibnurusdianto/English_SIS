<?php

return [
    'student_excel_import' => (bool) env('FEATURE_STUDENT_EXCEL_IMPORT', true),
    'editable_profile' => (bool) env('FEATURE_EDITABLE_PROFILE', true),
    'whatsapp_notifications' => (bool) env('FEATURE_WHATSAPP_NOTIFICATIONS', true),
    'activity_log_viewer' => (bool) env('FEATURE_ACTIVITY_LOG_VIEWER', true),

    'tutor_attendance' => (bool) env('FEATURE_TUTOR_ATTENDANCE', true),
    'qr_rfid_attendance' => (bool) env('FEATURE_QR_RFID_ATTENDANCE', true),
    'tutor_selfie_gps' => (bool) env('FEATURE_TUTOR_SELFIE_GPS', true),
    'billing_payments' => (bool) env('FEATURE_BILLING_PAYMENTS', true),
    'periodic_report_cards' => (bool) env('FEATURE_PERIODIC_REPORT_CARDS', true),
    'guardian_portal_extended' => (bool) env('FEATURE_GUARDIAN_PORTAL_EXTENDED', true),

    'rich_media_uploads' => (bool) env('FEATURE_RICH_MEDIA_UPLOADS', true),
    'course_discussions' => (bool) env('FEATURE_COURSE_DISCUSSIONS', true),
    'live_virtual_links' => (bool) env('FEATURE_LIVE_VIRTUAL_LINKS', true),
    'learning_analytics' => (bool) env('FEATURE_LEARNING_ANALYTICS', true),
    'announcements' => (bool) env('FEATURE_ANNOUNCEMENTS', true),
    'gamification' => (bool) env('FEATURE_GAMIFICATION', true),
    'leaderboard' => (bool) env('FEATURE_LEADERBOARD', true),
    'vocabulary_srs' => (bool) env('FEATURE_VOCABULARY_SRS', true),
    'speaking_recording' => (bool) env('FEATURE_SPEAKING_RECORDING', true),
    'ai_speaking_assessment' => (bool) env('FEATURE_AI_SPEAKING_ASSESSMENT', true),

    'library_fines' => (bool) env('FEATURE_LIBRARY_FINES', true),
    'library_qr_labels' => (bool) env('FEATURE_LIBRARY_QR_LABELS', true),
    'library_member_cards' => (bool) env('FEATURE_LIBRARY_MEMBER_CARDS', true),
    'library_public_catalog' => (bool) env('FEATURE_LIBRARY_PUBLIC_CATALOG', true),
    'library_reviews' => (bool) env('FEATURE_LIBRARY_REVIEWS', true),
    'library_due_reminders' => (bool) env('FEATURE_LIBRARY_DUE_REMINDERS', true),
    'library_acquisitions' => (bool) env('FEATURE_LIBRARY_ACQUISITIONS', true),
    'library_guestbook' => (bool) env('FEATURE_LIBRARY_GUESTBOOK', true),
    'library_weeding' => (bool) env('FEATURE_LIBRARY_WEEDING', true),
    'library_recommendations' => (bool) env('FEATURE_LIBRARY_RECOMMENDATIONS', true),
];
