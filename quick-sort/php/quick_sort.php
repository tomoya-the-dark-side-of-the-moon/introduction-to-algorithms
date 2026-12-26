<?php
function quickSort(array &$data): void
{
    doQuickSort($data, 0, count($data) - 1);
}

function doQuickSort (array &$data, int $idxOfStart, int $idxOfEnd): void
{
    if ($idxOfStart < $idxOfEnd) {
        $idxOfPartition = partition($data, $idxOfStart, $idxOfEnd);

        doQuickSort($data, $idxOfStart, $idxOfPartition - 1);
        doQuickSort($data, $idxOfPartition + 1, $idxOfEnd);
    }
}

function partition(array &$data, int $idxOfStart, int $idxOfEnd): int
{
    $pivot = $data[$idxOfEnd];

    $i = $idxOfStart;
    for ($j = $idxOfStart; $j < $idxOfEnd; $j++) {
        if ($data[$j] < $pivot) {
            [$data[$i], $data[$j]] = [$data[$j], $data[$i]];
            $i++;
        }
    }

    [$data[$i], $data[$idxOfEnd]] = [$data[$idxOfEnd], $data[$i]];

    echo json_encode($data), PHP_EOL;

    return $i;
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
quickSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
