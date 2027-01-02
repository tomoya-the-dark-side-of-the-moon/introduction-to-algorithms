<?php

enum Color: string
{

    case Red = "red";
    case Black = "black";

}

class Entry
{

    public int $key;

    public Color $color;

    public ?Entry $left;

    public ?Entry $right;

    public ?Entry $parent;

    public function __construct(int $key, Color $color = Color::Red)
    {
        $this->key = $key;
        $this->color = $color;
        $this->left = null;
        $this->right = null;
        $this->parent = null;
    }

    public function __toString(): string
    {
        return "$this->key ({$this->color->value})";
    }

}

$sentinel = null;

function nil(): Entry
{
    global $sentinel;

    if ($sentinel == null) {
        $sentinel = new Entry(key: -1, color: Color::Black);
    }

    return $sentinel;
}

class Tree
{

    private int $size;

    private Entry $root;

    public function __construct()
    {
        $this->size = 0;
        $this->root = nil();
    }

    public function put(Entry $z): void
    {
        $this->size++;

        $p = $this->root;
        $q = nil();
        while ($p != nil()) {
            $q = $p;
            if ($z->key < $p->key) {
                $p = $p->left;
            } else {
                $p = $p->right;
            }
        }

        $z->left = nil();
        $z->right = nil();
        $z->parent = $q;
        if ($q == nil()) {
            $this->root = $z;
        } else {
            if ($z->key < $q->key) {
                $q->left = $z;
            } else {
                $q->right = $z;
            }
        }

        $this->fixAfterInsertion($z);
    }

    private function fixAfterInsertion(Entry $z): void
    {
        while ($z->parent->color == Color::Red) {
            if ($z->parent == $z->parent->parent->left) {
                $y = $z->parent->parent->right;
                if ($y->color == Color::Red) {
                    // case 1
                    $z->parent->color = Color::Black;
                    $z->parent->parent->color = Color::Red;
                    $y->color = Color::Black;
                    $z = $z->parent->parent;
                } else {
                    if ($z == $z->parent->right) {
                        // case 2
                        $z = $z->parent;
                        $this->rotateLeft($z);
                    }

                    // case 3
                    $z->parent->color = Color::Black;
                    $z->parent->parent->color = Color::Red;
                    $this->rotateRight($z->parent->parent);
                }
            } else {
                $y = $z->parent->parent->left;
                if ($y->color == Color::Red) {
                    // case 1
                    $z->parent->color = Color::Black;
                    $z->parent->parent->color = Color::Red;
                    $y->color = Color::Black;
                    $z = $z->parent->parent;
                } else {
                    if ($z == $z->parent->left) {
                        // case 2
                        $z = $z->parent;
                        $this->rotateRight($z);
                    }

                    // case 3
                    $z->parent->color = Color::Black;
                    $z->parent->parent->color = Color::Red;
                    $this->rotateLeft($z->parent->parent);
                }
            }
        }

        $this->root->color = Color::Black;
    }

    public function getEntry(int $key): Entry
    {
        $p = $this->root;
        while ($p != nil() && $p->key != $key) {
            $p = $key < $p->key ? $p->left : $p->right;
        }

        return $p;
    }

    public function successor(Entry $z): Entry
    {
        if ($z->right != nil()) {
            $p = $z->right;
            while ($p->left != nil()) {
                $p = $p->left;
            }

            return $p;
        } else {
            $p = $z;
            $q = $p->parent;
            while ($q != nil() && $p == $q->right) {
                $p = $q;
                $q = $q->parent;
            }

            return $q;
        }
    }

    public function remove(Entry $z): void
    {
        $this->size--;

        $y = $z;
        $colorOfY = $y->color;
        $x = null;

        if ($z->left == nil()) {
            $x = $z->right;
            $this->transplant($z, $z->right);
        } else if ($z->right == nil()) {
            $x = $z->left;
            $this->transplant($z, $z->left);
        } else {
            $y = $this->successor($z);
            $colorOfY = $y->color;
            $x = $y->right;

            if ($y != $z->right) {
                $this->transplant($y, $y->right);
                $y->right = $z->right;
                $y->right->parent = $y;
            } else {
                $x->parent = $y;
            }

            $this->transplant($z, $y);
            $y->left = $z->left;
            $y->left->parent = $y;
            $y->color = $z->color;
         }

         if ($colorOfY == Color::Black) {
             $this->fixAfterDeletion($x);
         }

        $z = null;
    }

    private function fixAfterDeletion(Entry $x): void
    {
        while ($x != $this->root && $x->color == Color::Black) {
            if ($x == $x->parent->left) {
                $w = $x->parent->right;
                if ($w->color == Color::Red) {
                    // case 1
                    $x->parent->color = Color::Red;
                    $w->color = Color::Black;
                    $this->rotateLeft($x->parent);
                    $w = $x->parent->right;
                }

                if ($w->left->color == Color::Black && $w->right->color == Color::Black) {
                    // case 2
                    $w->color = Color::Red;
                    $x = $x->parent;
                } else {
                    if ($w->right->color == Color::Black) {
                        // case 3
                        $w->left->color = Color::Black;
                        $w->color = Color::Red;
                        $this->rotateRight($w);
                        $w = $x->parent->right;
                    }

                    // case 4
                    $w->color = $x->parent->color;
                    $x->parent->color = Color::Black;
                    $w->right->color = Color::Black;
                    $this->rotateLeft($x->parent);
                    $x = $this->root;
                }
            } else {
                $w = $x->parent->left;
                if ($w->color == Color::Red) {
                    // case 1
                    $x->parent->color = Color::Red;
                    $w->color = Color::Black;
                    $this->rotateRight($x->parent);
                    $w = $x->parent->left;
                }

                if ($w->right->color == Color::Black && $w->left->color == Color::Black) {
                    // case 2
                    $w->color = Color::Red;
                    $x = $x->parent;
                } else {
                    if ($w->left->color == Color::Black) {
                        // case 3
                        $w->right->color = Color::Black;
                        $w->color = Color::Red;
                        $this->rotateLeft($w);
                        $w = $x->parent->left;
                    }

                    // case 4
                    $w->color = $x->parent->color;
                    $x->parent->color = Color::Black;
                    $w->left->color = Color::Black;
                    $this->rotateRight($x->parent);
                    $x = $this->root;
                }
            }
        }

        $x->color = Color::Black;
    }

    private function transplant(Entry $x, Entry $y): void
    {
        if ($x->parent == nil()) {
            $this->root = $y;
        } else if ($x == $x->parent->left) {
            $x->parent->left = $y;
        } else {
            $x->parent->right = $y;
        }

        $y->parent = $x->parent;
    }

    public function printTree(): void
    {
        $height = $this->getHeight();
        echo "size = $this->size, height = $height", PHP_EOL;

        if ($this->root != nil()) {
            $this->printTreeInternal($this->root);
        }
    }

    private function printTreeInternal(Entry $r, int $spaceSize = 0): void
    {
        if ($r->left != nil()) {
            $this->printTreeInternal($r->left, $spaceSize + 1);
        }

        for ($i = 1; $i <= $spaceSize; $i++) {
            echo "    ";
        }
        echo $r, PHP_EOL;

        if ($r->right != nil()) {
            $this->printTreeInternal($r->right, $spaceSize + 1);
        }
    }

    private function getHeight(): int
    {
        if ($this->root == nil()) {
            return 0;
        }

        return $this->getHeightInternal($this->root);
    }

    private function getHeightInternal(Entry $r): int
    {
        if ($r == nil()) {
            return -1;
        }

        $heightOfLeft = $this->getHeightInternal($r->left);
        $heightOfRight = $this->getHeightInternal($r->right);

        return ($heightOfLeft > $heightOfRight) ? $heightOfLeft + 1 : $heightOfRight + 1;
    }

    private function rotateLeft(Entry $x): void
    {
        $y = $x->right;

        $x->right = $y->left;
        if ($y->left != nil()) {
            $y->left->parent = $x;
        }

        $y->parent = $x->parent;
        if ($x->parent == nil()) {
            $this->root = $y;
        } else if ($x == $x->parent->left) {
            $x->parent->left = $y;
        } else {
            $x->parent->right = $y;
        }

        $y->left = $x;
        $x->parent = $y;
    }

    private function rotateRight(Entry $x): void
    {
        $y = $x->left;

        $x->left = $y->right;
        if ($y->right != nil()) {
            $y->right->parent = $x;
        }

        $y->parent = $x->parent;
        if ($x->parent == nil()) {
            $this->root = $y;
        } else if ($x == $x->parent->left) {
            $x->parent->left = $y;
        } else {
            $x->parent->right = $y;
        }

        $y->right = $x;
        $x->parent = $y;
    }

}

$t = new Tree();

// reference: https://pages.cs.wisc.edu/~tomer/
$t->put(new Entry(2));
$t->put(new Entry(1));
$t->put(new Entry(4));
$t->put(new Entry(5));
$t->put(new Entry(9));
$t->put(new Entry(3));
$t->put(new Entry(6));
$t->put(new Entry(7));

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
        if ($z == nil()) {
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
        if ($z == nil()) {
            echo "$key is not found in the tree.", PHP_EOL;
        } else {
            $succ = $t->successor($z);
            if ($succ == nil()) {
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
