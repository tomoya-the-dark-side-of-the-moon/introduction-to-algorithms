<?php
function insertion_sort(array &$data): void
{
    for ($j = 1; $j < count($data); $j++) {
        $key = $data[$j];
        $i = $j - 1;
        while ($i >= 0 && $data[$i] > $key) {
            $data[$i + 1] = $data[$i];

            $i--;
        }

        $data[$i + 1] = $key;

        echo json_encode($data), PHP_EOL;
    }
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
insertion_sort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
