<?php
function bubbleSort(array &$data): void
{
    for ($i = count($data) - 1; $i > 0; $i--) {
        $swapped = false;
        for ($j = 0; $j < $i; $j++) {
            if ($data[$j + 1] < $data[$j]) {
                $swapped = true;
                [$data[$j], $data[$j + 1]] = [$data[$j + 1], $data[$j]];
            }
        }

        if (!$swapped) {
            break;
        }

        echo json_encode($data), PHP_EOL;
    }
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
bubbleSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
