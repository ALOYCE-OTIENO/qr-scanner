<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Check Latest Attendance Record ===\n\n";

$attendance = \App\Models\Attendance::latest()->first();

if ($attendance) {
    echo "Date: " . $attendance->date . "\n";
    echo "Check-in Time: " . $attendance->check_in_time . "\n";
    echo "Check-out Time: " . ($attendance->check_out_time ?? 'N/A') . "\n";
    echo "Check-in Latitude: " . ($attendance->check_in_latitude ?? 'N/A') . "\n";
    echo "Check-in Longitude: " . ($attendance->check_in_longitude ?? 'N/A') . "\n";
    echo "Check-in Distance: " . ($attendance->check_in_distance ?? 'N/A') . " meters\n";
    echo "Check-out Latitude: " . ($attendance->check_out_latitude ?? 'N/A') . "\n";
    echo "Check-out Longitude: " . ($attendance->check_out_longitude ?? 'N/A') . "\n";
    echo "Check-out Distance: " . ($attendance->check_out_distance ?? 'N/A') . " meters\n";
    echo "Status: " . $attendance->status . "\n";
} else {
    echo "No attendance records found.\n";
}
