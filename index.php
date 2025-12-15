<?php
require_once "Helper.php";
require_once "Html.php";
require_once "Matrix.php";

Html::head();

echo "<h1>Szántó Dávid (12.I)</h1>";

$matrixObj = new Matrix();
$matrix = $matrixObj->getRandomArr(10, 10);
Html::table($matrix);

$flat = array_merge(...$matrix);

$totalSum = array_sum($flat);
$div3Sum = array_sum(array_filter($flat, fn($n) => $n % 3 === 0));
$primeCount = count(array_filter($flat, fn($n) => Helper::isPrime($n)));

$counts = array_count_values($flat);
arsort($counts);
$most = array_key_first($counts);
$mostCount = reset($counts);

$missing = array_diff(range(0, 99), array_keys($counts));

$unique = array_unique($flat);
sort($unique);

$secondMin = $unique[1] ?? null;
$secondMax = $unique[count($unique) - 2] ?? null;

echo "<p><b>Számok összege: </b> $totalSum</p>";
echo "<p><b>3-mal osztható számok összege: </b> $div3Sum</p>";
echo "<p><b>Prím számok száma: </b> $primeCount</p>";
echo "<p><b>Legtöbbször előforduló szám: </b> $most $mostCount x fordul elő</p>";

echo "<p><b>Hiányzó számok:</b><br>" .
     (empty($missing) ? "Nincs hiányzó szám" : implode(", ", $missing)) .
     "</p>";

echo "<p>
    <b>Második legkisebb szám:</b> $secondMin<br>
    <b>Második legnagyobb szám:</b> $secondMax
</p>";
echo "<h2>Soronként</h2>";
Html::rowStatistics($matrix);

Html::footer();
