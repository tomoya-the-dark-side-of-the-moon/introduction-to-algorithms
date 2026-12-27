<?php
function bucketSort(array &$data): void
{
    $bucket = array_map(fn() => [], range(0, intdiv(max($data), 10)));

    for ($i = 0; $i < count($data); $i++) {
        $bucket[intdiv($data[$i], 10)][] = $data[$i];
    }

    echo "--- bucket before sorting ---\n";
    for ($i = 0; $i < count($bucket); $i++) {
        echo json_encode($bucket[$i]), PHP_EOL;
    }

    for ($i = 0; $i < count($bucket); $i++) {
        sort($bucket[$i]);
    }

    echo "--- bucket after sorting ---\n";
    for ($i = 0; $i < count($bucket); $i++) {
        echo json_encode($bucket[$i]), PHP_EOL;
    }

    $data = [];
    for ($i = 0; $i < count($bucket); $i++) {
        array_push($data, ...$bucket[$i]);
    }
}

$data = array_map(fn() => random_int(1, 100), range(1, 100));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
bucketSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
