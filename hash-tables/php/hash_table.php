<?php

class Entry
{

    public int $key;

    public ?Entry $next;

    public ?Entry $prev;

    public function __construct(int $key)
    {
        $this->key = $key;
        $this->next = null;
        $this->prev = null;
    }

}

class Hashtable
{

    private int $bucketSize;

    private array $table;

    public function __construct(int $bucketSize = 13)
    {
        $this->bucketSize = $bucketSize;
        $this->table = array_fill(0, $bucketSize, null);
    }

    public function put(Entry $z): void
    {
        $hashValue = $this->calculateHashValue($z->key);

        if ($this->table[$hashValue] != null) {
            $this->table[$hashValue]->prev = $z;
        }
        $z->next = $this->table[$hashValue];
        $this->table[$hashValue] = $z;
    }

    public function get(int $key): ?Entry
    {
        $hashValue = $this->calculateHashValue($key);

        for ($p = $this->table[$hashValue]; $p != null; $p = $p->next) {
            if ($p->key == $key) {
                return $p;
            }
        }

        return null;
    }

    public function remove(Entry $z): void
    {
        $hashValue = $this->calculateHashValue($z->key);

        if ($z->next != null) {
            $z->next->prev = $z->prev;
        }
        if ($z->prev != null) {
            $z->prev->next = $z->next;
        } else {
            $this->table[$hashValue] = $z->next;
        }

        $z = null;
    }

    public function printHashTable(): void
    {
        for ($i = 0; $i < $this->bucketSize; $i++) {
            echo "$i: ";

            for ($p = $this->table[$i]; $p != null; $p = $p->next) {
                echo "$p->key";
                if ($p->next != null) {
                    echo " -> ";
                } else {
                    echo PHP_EOL;
                }
            }
        }
    }

    private function calculateHashValue(int $key): int
    {
        return $key % $this->bucketSize;
    }

}

$ht = new Hashtable();

for ($i = 0; $i <= 100; $i++) {
    $ht->put(new Entry($i));
}

while (true) {
    echo "1:put 2:remove 3:print > ";
    $op = (int) rtrim(fgets(STDIN), "\r\n");

    if ($op == 1) {
        echo "input key > ";
        $key = (int) rtrim(fgets(STDIN), "\r\n");

        $ht->put(new Entry($key));
    } else if ($op == 2) {
        echo "input key > ";
        $key = (int) rtrim(fgets(STDIN), "\r\n");

        $z = $ht->get($key);
        if ($z == null) {
            echo "$key is not found in the hash table.", PHP_EOL;
        } else {
            $ht->remove($z);
        }
    } else if ($op == 3) {
        $ht->printHashTable();
    } else {
        fwrite(STDERR, "invalid operation\n");
        exit(1);
    }
}

?>
