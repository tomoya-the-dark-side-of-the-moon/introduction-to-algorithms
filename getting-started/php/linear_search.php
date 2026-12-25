<?php
function linearSearch(array &$data, int $key): int
{
    for ($i = 0; $i < count($data); $i++) {
        if ($data[$i] == $key) {
            return $i;
        }
    }

    return -1;
}

$data = array_map(fn() => random_int(1, 20), range(1, 20));

echo "--- data ---\n";
echo json_encode($data), PHP_EOL;

echo "input key > ";
$key = (int) trim(fgets(STDIN));

$result = linearSearch($data, $key);
if ($result == -1) {
    echo "$key is not found.\n";
} else {
    echo "result = $result\n";
}
?>
