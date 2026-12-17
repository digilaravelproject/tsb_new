$c = Get-ChildItem "c:\xampp_old\htdocs\Digi_Laravel_Prrojects\tsb\storage\framework\views" | Sort-Object LastWriteTime -Descending | Select-Object -First 1
$f = $c.FullName
$lines = Get-Content $f
$i = 0
foreach ($line in $lines) {
    $i++
    if ($i -gt 370 -and $i -lt 400) { Write-Output "${i}: $line" }
}
Write-Output "FILE: $($c.Name)"
