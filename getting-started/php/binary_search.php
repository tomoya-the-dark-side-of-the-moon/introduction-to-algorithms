<?php
function binarySearch(array &$data, int $key): int
{
    $idxOfStart = 0;
    $idxOfEnd = count($data) - 1;

    while ($idxOfStart <= $idxOfEnd) {
        $idxOfMid = intdiv($idxOfStart + $idxOfEnd, 2);
        if ($data[$idxOfMid] == $key) {
            return $idxOfMid;
        } else if ($data[$idxOfMid] < $key) {
            $idxOfStart = $idxOfMid + 1;
        } else {
            $idxOfEnd = $idxOfMid - 1;
        }
    }

    return -1;
}

$data = range(1, 20);

echo "--- data ---\n";
echo json_encode($data), PHP_EOL;

echo "input key > ";
$key = (int) trim(fgets(STDIN));

$result = binarySearch($data, $key);
if ($result == -1) {
    echo "$key is not found.\n";
} else {
    echo "result = $result\n";
}
?>
