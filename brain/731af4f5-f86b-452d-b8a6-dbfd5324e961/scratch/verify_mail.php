<?php
require 'C:/xampp/htdocs/linhanweb/vendor/autoload.php';
$app = require_once 'C:/xampp/htdocs/linhanweb/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Bill;
use App\Mail\OrderStatusUpdated;
use Illuminate\Support\Facades\Mail;

$bill = Bill::latest()->first();
if ($bill) {
    Mail::to($bill->customer->email)->send(new OrderStatusUpdated($bill));
    echo "Status email logged successfully for Bill #{$bill->id}\n";
} else {
    echo "No bills found\n";
}
