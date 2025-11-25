<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Reservations table columns:\n";
$columns = \Schema::getColumnListing('reservations');
foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\nReservations with time data:\n";
$reservations = \App\Models\Reservation::select('id', 'date', 'time', 'approval_status')->get();

foreach ($reservations as $r) {
    echo "ID: {$r->id}, Date: {$r->date}, Time: {$r->time}, Status: {$r->approval_status}\n";
}

echo "\nApproved reservations count: " . \App\Models\Reservation::where('approval_status', 'approved')->count() . "\n";
