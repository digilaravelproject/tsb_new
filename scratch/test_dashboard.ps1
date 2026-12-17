$ErrorActionPreference = 'Stop'
try {
    $r = Invoke-WebRequest -Uri "http://127.0.0.1:8090/admin" -UseBasicParsing -TimeoutSec 30
    Write-Output ("STATUS: " + $r.StatusCode)
    $c = $r.Content
    $needles = @("Sales Overview", "Order Status", "Quick Actions", "Top Products", "Low Stock", "Recent Orders", "salesChart", "statusChart", "chart.js", "KPI", "Today", "New Product")
    foreach ($n in $needles) {
        if ($c.Contains($n)) { Write-Output ("OK: " + $n) } else { Write-Output ("MISSING: " + $n) }
    }
    if ($c.Contains('Products') -and $c.Contains('Catalog')) { Write-Output "NOTE: Catalog text still present" }
} catch {
    Write-Output ("ERR: " + $_.Exception.Message)
}
