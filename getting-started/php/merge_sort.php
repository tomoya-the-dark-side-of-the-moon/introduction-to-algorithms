<?php

function merge(int $idxOfStart, int $idxOfMid, int $idxOfEnd, array &$data): void
{
    $first = array_slice($data, $idxOfStart, $idxOfMid - $idxOfStart + 1);
    $second = array_slice($data, $idxOfMid + 1, $idxOfEnd - $idxOfMid);

    $i = $j = 0;
    for ($k = $idxOfStart; $k <= $idxOfEnd; $k++) {
        if ($i < count($first) && $j < count($second)) {
            if ($first[$i] < $second[$j]) {
                $data[$k] = $first[$i];
                $i++;
            } else {
                $data[$k] = $second[$j];
                $j++;
            }
        } else if ($i < count($first)) {
            $data[$k] = $first[$i];
            $i++;
        } else {
            $data[$k] = $second[$j];
            $j++;
        }
    }
}

function mergeSortInternal(int $idxOfStart, int $idxOfEnd, array &$data): void
{
    if ($idxOfStart < $idxOfEnd) {
        $idxOfMid = intdiv($idxOfStart + $idxOfEnd, 2);

        mergeSortInternal($idxOfStart, $idxOfMid, $data);
        mergeSortInternal($idxOfMid + 1, $idxOfEnd, $data);

        merge($idxOfStart, $idxOfMid, $idxOfEnd, $data);

        echo json_encode($data), PHP_EOL;
    }
}

function mergeSort(array &$data): void
{
    mergeSortInternal(0, count($data) - 1, $data);
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
mergeSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
