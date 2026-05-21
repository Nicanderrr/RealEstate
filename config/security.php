<?php

return [
    'jwt_secret' => env('JWT_SECRET'),
    'jwt_ttl' => env('JWT_TTL', 3600),
    'visit_grace_minutes' => env('VISIT_GRACE_MINUTES', 30),
];
