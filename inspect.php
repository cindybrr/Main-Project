<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
foreach (\App\Models\AssetRequest::with('investmentReport')->get() as $req) {
    echo "ID: {$req->id}, Code: {$req->request_code}, Expected: {$req->expected_cashflow}, Saved ROI: " . ($req->investmentReport->roi ?? 'none') . ", Saved Annual: " . ($req->investmentReport->annual_cashflow ?? 'none') . "\n";
}
