<?php

return [
    'ip' => ['minute' => 10, 'hour' => 60, 'day' => 300],
    'email' => ['minute' => 5, 'hour' => 15, 'day' => 50],
    'duplicate_minutes' => 10,
    'receipt_cleanup_limit' => 100,
    'images' => ['max_dimension' => 8000, 'max_pixels' => 24000000],
    'docx' => ['max_entries' => 1000, 'max_expanded_bytes' => 25 * 1024 * 1024, 'max_document_xml_bytes' => 4 * 1024 * 1024],
    'notifications' => ['stale_minutes' => 5, 'check_seconds' => 60, 'alert_minutes' => 60],
];
