<?php

return [
    'rate_limit_per_minute' => (int) env('RATE_LIMITING_REQUESTS_PER_MINUTE', 60),
];
