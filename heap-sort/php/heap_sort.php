<?php
function heapSort(array &$data): void
{
    buildMaxHeap($data);

    echo json_encode($data), PHP_EOL;

    for ($i = count($data) - 1; $i > 0; $i--) {
        [$data[0], $data[$i]] = [$data[$i], $data[0]];

        maxHeapify($data, 0, $i - 1);

        echo json_encode($data), PHP_EOL;
    }
}

function buildMaxHeap(array &$data): void
{
    for ($i = intdiv(count($data), 2); $i >= 0; $i--) {
        maxHeapify($data, $i, count($data) - 1);
    }
}

function maxHeapify(array &$data, int $idxOfTarget, int $idxOfHeap): void
{
    $idxOfLargest= $idxOfTarget;

    $idxOfLeft = 2 * $idxOfTarget + 1;
    if ($idxOfLeft <= $idxOfHeap && $data[$idxOfLeft] > $data[$idxOfLargest]) {
        $idxOfLargest = $idxOfLeft;
    }
    $idxOfRight = 2 * ($idxOfTarget + 1);
    if ($idxOfRight <= $idxOfHeap && $data[$idxOfRight] > $data[$idxOfLargest]) {
        $idxOfLargest = $idxOfRight;
    }

    if ($idxOfLargest != $idxOfTarget) {
        [$data[$idxOfTarget], $data[$idxOfLargest]] = [$data[$idxOfLargest], $data[$idxOfTarget]];

        maxHeapify($data, $idxOfLargest, $idxOfHeap);
    }
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- before ---\n";
echo json_encode($data), PHP_EOL;

echo "--- sort ---\n";
heapSort($data);

echo "--- after ---\n";
echo json_encode($data), PHP_EOL;
?>
