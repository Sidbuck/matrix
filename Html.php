<?php
require_once "Helper.php";

class Html
{
    static function head()
    {
        echo "<!DOCTYPE html>
<html lang='hu'>
<head>
    <meta charset='UTF-8'>
    <title>Mátrix</title>
    <link rel='stylesheet' href='matrix.css'>
</head>
<body>";
    }

    static function footer()
    {
        echo "</body></html>";
    }

    static function table(array $matrix)
    {
        $flat = array_merge(...$matrix);
        $min = min($flat);
        $max = max($flat);

        $counts = array_count_values($flat);
        arsort($counts);
        $most = array_key_first($counts);

        echo "<table>";
        foreach ($matrix as $row) {
            echo "<tr>";
            foreach ($row as $value) {
                $class = "";
                if ($value == $min) $class = "min";
                else if ($value == $max) $class = "max";
                else if ($value == $most) $class = "most";
                else if (Helper::isEven($value)) $class = "even";
                else if (Helper::isPrime($value)) $class = "prime";

                echo "<td class='$class'>$value</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }

    static function rowStatistics(array $matrix)
    {
        echo "<table>
            <tr>
                <th>sor</th>
                <th>min</th>
                <th>max</th>
                <th>össz</th>
                <th>prím össz</th>
            </tr>";

        foreach ($matrix as $i => $row) {
            $sum = array_sum($row);
            $primeSum = array_sum(
                array_filter($row, fn($n) => Helper::isPrime($n))
            );

            echo "<tr>
                <td>" . ($i + 1) . ".</td>
                <td>" . min($row) . "</td>
                <td>" . max($row) . "</td>
                <td>$sum</td>
                <td>$primeSum</td>
            </tr>";
        }
        echo "</table>";
    }
}
