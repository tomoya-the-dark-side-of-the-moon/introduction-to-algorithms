<?php

class Entry
{

    public int $key;

    public ?Entry $left;

    public ?Entry $right;

    public ?Entry $parent;

    public function __construct(int $key)
    {
        $this->key = $key;
        $this->left = null;
        $this->right = null;
        $this->parent = null;
    }

}

class Tree
{

    private int $size;

    private ?Entry $root;

    public function __construct()
    {
        $this->size = 0;
        $this->root = null;
    }

    public function put(Entry $z): void
    {
        $this->size++;

        $p = $this->root;
        $q = null;
        while ($p != null) {
            $q = $p;
            if ($z->key < $p->key) {
                $p = $p->left;
            } else {
                $p = $p->right;
            }
        }

        $z->parent = $q;
        if ($q == null) {
            $this->root = $z;
        } else {
            if ($z->key < $q->key) {
                $q->left = $z;
            } else {
                $q->right = $z;
            }
        }
    }

    public function getEntry(int $key): ?Entry
    {
        $p = $this->root;
        while ($p != null && $p->key != $key) {
            $p = $key < $p->key ? $p->left : $p->right;
        }

        return $p;
    }

    public function successor(Entry $z): ?Entry
    {
        if ($z->right != null) {
            $p = $z->right;
            while ($p->left != null) {
                $p = $p->left;
            }

            return $p;
        } else {
            $p = $z;
            $q = $p->parent;
            while ($q != null && $p == $q->right) {
                $p = $q;
                $q = $q->parent;
            }

            return $q;
        }
    }

    public function remove(Entry $z): void
    {
        $this->size--;

        if ($z->left == null) {
            $this->transplant($z, $z->right);
        } else if ($z->right == null) {
            $this->transplant($z, $z->left);
        } else {
            $y = $this->successor($z);
            if ($y->parent != $z) {
                $this->transplant($y, $y->right);
                $y->right = $z->right;
                $y->right->parent = $y;
            }

            $this->transplant($z, $y);
            $y->left = $z->left;
            $y->left->parent = $y;
         }

        $z = null;
    }

    private function transplant(?Entry $x, ?Entry $y): void
    {
        if ($x->parent == null) {
            $this->root = $y;
        } else if ($x == $x->parent->left) {
            $x->parent->left = $y;
        } else {
            $x->parent->right = $y;
        }

        if ($y != null) {
            $y->parent = $x->parent;
        }
    }

    public function printTree(): void
    {
        $height = $this->getHeight();
        echo "size = $this->size, height = $height", PHP_EOL;

        if ($this->root != null) {
            $this->printTreeInternal($this->root);
        }
    }

    private function printTreeInternal(Entry $r, int $spaceSize = 0): void
    {
        if ($r->left != null) {
            $this->printTreeInternal($r->left, $spaceSize + 1);
        }

        for ($i = 1; $i <= $spaceSize; $i++) {
            echo "    ";
        }
        echo $r->key, PHP_EOL;

        if ($r->right != null) {
            $this->printTreeInternal($r->right, $spaceSize + 1);
        }
    }

    private function getHeight(): int
    {
        if ($this->root == null) {
            return 0;
        }

        return $this->getHeightInternal($this->root);
    }

    private function getHeightInternal(?Entry $r): int
    {
        if ($r == null) {
            return -1;
        }

        $heightOfLeft = $this->getHeightInternal($r->left);
        $heightOfRight = $this->getHeightInternal($r->right);

        return ($heightOfLeft > $heightOfRight) ? $heightOfLeft + 1 : $heightOfRight + 1;
    }

}

$t = new Tree();

// reference: https://en.wikipedia.org/wiki/Binary_search_tree
$t->put(new Entry(8));
$t->put(new Entry(3));
$t->put(new Entry(10));
$t->put(new Entry(1));
$t->put(new Entry(6));
$t->put(new Entry(14));
$t->put(new Entry(4));
$t->put(new Entry(7));
$t->put(new Entry(13));

while (true) {
    echo "1:put 2:remove 3:print 4:successor > ";
    $op = (int) rtrim(fgets(STDIN), "\r\n");

    if ($op == 1) {
        echo "input key > ";
        $key = (int) rtrim(fgets(STDIN), "\r\n");

        $t->put(new Entry($key));
    } else if ($op == 2) {
        echo "input key > ";
        $key = (int) rtrim(fgets(STDIN), "\r\n");

        $z = $t->getEntry($key);
        if ($z == null) {
            echo "$key is not found in the tree.", PHP_EOL;
        } else {
            $t->remove($z);
        }
    } else if ($op == 3) {
        $t->printTree();
    } else if ($op == 4) {
        echo "input key > ";
        $key = (int) rtrim(fgets(STDIN), "\r\n");

        $z = $t->getEntry($key);
        if ($z == null) {
            echo "$key is not found in the tree.", PHP_EOL;
        } else {
            $succ = $t->successor($z);
            if ($succ == null) {
                echo "successor is null.", PHP_EOL;
            } else {
                echo "successor = $succ->key", PHP_EOL;
            }
        }
    } else {
        fwrite(STDERR, "invalid operation\n");
        exit(1);
    }
}

?>
