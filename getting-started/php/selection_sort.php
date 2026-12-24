<?php
function selectionSort(array &$data): void
{
    for ($i = 0; $i < count($data) - 1; $i++) {
        $idxOfMin = $i;
        for ($j = $i + 1; $j < count($data); $j++) {
            if ($data[$j] < $data[$idxOfMin]) {
                $idxOfMin = $j;
            }
        }

        if ($idxOfMin != $i) {
            [$data[$idxOfMin], $data[$i]] = [$data[$i], $data[$idxOfMin]];
        }

        echo json_encode($data), PHP_EOL;
    }
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
selectionSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
