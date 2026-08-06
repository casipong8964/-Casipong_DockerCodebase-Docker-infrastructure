<?php
/**
 * fetch_api.php — System Integration
 *
 * Calls the Microservice System's API (System 2, port 81) to get the
 * list of employees used to populate the "Assigned Staff" dropdown
 * on the CREATE and UPDATE forms.
 *
 * Inside the docker network, containers reach each other by service
 * name, so we call the nginx service on port 81 (the microservice's
 * server block) rather than "localhost".
 */

function fetchEmployeesFromMicroservice(): array
{
    $apiUrl = 'http://nginx:81/api.php';

    $context = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => 5,
        ],
    ]);

    $response = @file_get_contents($apiUrl, false, $context);

    if ($response === false) {
        // Microservice unreachable — fail gracefully, dropdown will be empty
        return [];
    }

    $employees = json_decode($response, true);

    return is_array($employees) ? $employees : [];
}
