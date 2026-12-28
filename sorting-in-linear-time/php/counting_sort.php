<?php
function countingSort(array &$data): void
{
    $countingTable = array_fill(0, max($data) + 1, 0);

    for ($i = 0; $i < count($data); $i++) {
        $countingTable[$data[$i]] += 1;
    }

    for ($i = 0; $i < count($countingTable) - 1; $i++) {
        $countingTable[$i + 1] += $countingTable[$i];
    }

    echo "--- counting table ---\n";
    echo json_encode($countingTable), PHP_EOL;

    $temp = array_fill(0, count($data), -1);
    for ($i = count($data) - 1; $i >= 0; $i--) {
        $idxOfInserted = $countingTable[$data[$i]] - 1;
        $temp[$idxOfInserted] = $data[$i];
        $countingTable[$data[$i]] -= 1;
    }

    $data = [];
    array_push($data, ...$temp);
}

$data = array_map(fn() => random_int(1, 20), range(1, 40));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
countingSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
