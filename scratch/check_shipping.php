<?php

use App\Models\ShippingMethod;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$methods = ShippingMethod::all();
echo '=== Shipping Methods (count: '.$methods->count().") ===\n";
foreach ($methods as $m) {
    echo $m->id.' | '.$m->name.' | charge='.$m->charge
        .' | free_above='.($m->free_above_amount ?? 'NULL')
        .' | active='.($m->is_active ? 'Y' : 'N')."\n";
}

echo "\n=== Sample charge calc ===\n";
foreach ($methods as $m) {
    echo 'For subtotal 2000: '.$m->name.' => Rs.'.$m->calculateCharge(2000)."\n";
    echo 'For subtotal 10000: '.$m->name.' => Rs.'.$m->calculateCharge(10000)."\n";
}
