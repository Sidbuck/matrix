<?php

class Matrix
{
    function getSimpleArr($n, $m): array
    {
        $result = [];
        $k = 0;
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $result[$i][$j] = $k++;
            }
        }
        return $result;
    }

    function getRandomArr($n, $m): array
    {
        $result = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $result[$i][$j] = rand(0, 99);
            }
        }
        return $result;
    }

    function getUniqueRandomArr($n, $m): array
    {
        $numbers = range(0, 99);
        shuffle($numbers);

        $result = [];
        $k = 0;
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $result[$i][$j] = $numbers[$k++];
            }
        }
        return $result;
    }
}
