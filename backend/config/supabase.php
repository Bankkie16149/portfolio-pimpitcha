<?php

return [
    'url' => rtrim((string) env('SUPABASE_URL', ''), '/'),
    'service_role_key' => (string) env('SUPABASE_SERVICE_ROLE_KEY', ''),
    'storage_bucket' => (string) env('SUPABASE_STORAGE_BUCKET', 'portfolio-media'),
];
