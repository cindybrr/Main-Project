<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$r3 = \App\Models\AssetRequest::with('investmentReport')->find(3);
$r9 = \App\Models\AssetRequest::with('investmentReport')->find(9);

echo "Request 3: \n";
if ($r3) {
    print_r([
        'estimated_price' => $r3->estimated_price,
        'quantity' => $r3->quantity,
        'economic_life' => $r3->economic_life,
        'expected_cashflow' => $r3->expected_cashflow,
        'cost_breakdown' => $r3->cost_breakdown,
        'investment_report' => $r3->investmentReport ? $r3->investmentReport->toArray() : null
    ]);
} else {
    echo "Not found\n";
}

echo "\nRequest 9: \n";
if ($r9) {
    print_r([
        'estimated_price' => $r9->estimated_price,
        'quantity' => $r9->quantity,
        'economic_life' => $r9->economic_life,
        'expected_cashflow' => $r9->expected_cashflow,
        'cost_breakdown' => $r9->cost_breakdown,
        'investment_report' => $r9->investmentReport ? $r9->investmentReport->toArray() : null
    ]);
} else {
    echo "Not found\n";
}
