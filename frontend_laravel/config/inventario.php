<?php

return [
    // Dirección de la computadora que ejecuta FastAPI en la LAN.
    // Se define en .env, por ejemplo: API_URL=http://192.168.1.50:8000
    'api_url' => rtrim(env('API_URL', 'http://127.0.0.1:8000'), '/'),

    // Segundos máximos de espera por cada petición a la API.
    'timeout' => (int) env('API_TIMEOUT', 5),
];
