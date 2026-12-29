<?php

class Element
{

    public int $data;

    public ?Element $next;

    public ?Element $prev;

    public function __construct(int $data)
    {
        $this->data = $data;
        $this->next = null;
        $this->prev = null;
    }

}

class LinkedList
{

    private int $size;

    private ?Element $head;

    private ?Element $tail;

    public function __construct()
    {
        $this->size = 0;
        $this->head = null;
        $this->tail = null;
    }

    public function append(Element $z): void
    {
        $this->size++;

        if ($this->head == null) {
            $this->head = $z;
        } else {
            $this->tail->next = $z;
        }

        $z->prev = $this->tail;
        $this->tail = $z;
    }

    public function getElement(int $data): ?Element {
        for ($p = $this->head; $p != null; $p = $p->next) {
            if ($p->data == $data) {
                return $p;
            }
        }

        return null;
    }

    public function remove(Element $z): void {
        $this->size--;

        if ($z->next != null) {
            $z->next->prev = $z->prev;
        } else {
            $this->tail = $z->prev;
        }
        if ($z->prev != null) {
            $z->prev->next = $z->next;
        } else {
            $this->head = $z->next;
        }

        $z = null;
    }

    public function printList(): void
    {
        echo "size = $this->size\n";

        if ($this->size == 0) {
            return;
        }

        echo "--- from head to tail ---\n";
        for ($p = $this->head; $p != null; $p = $p->next) {
            echo $p->data;
            if ($p->next != null) {
                echo " -> ";
            } else {
                echo "\n";
            }
        }

        echo "--- from tail to head ---\n";
        for ($p = $this->tail; $p != null; $p = $p->prev) {
            echo $p->data;
            if ($p->prev != null) {
                echo " <- ";
            } else {
                echo "\n";
            }
        }
    }

}

$list = new LinkedList();

while (true) {
    echo "1:append 2:remove 3:print > ";
    $op = (int) rtrim(fgets(STDIN), "\r\n");

    if ($op == 1) {
        echo "input data > ";
        $data = (int) rtrim(fgets(STDIN), "\r\n");

        $z = new Element($data);
        $list->append($z);
    } else if ($op == 2) {
        echo "input data > ";
        $data = (int) rtrim(fgets(STDIN), "\r\n");

        $z = $list->getElement($data);
        if ($z == null) {
            fwrite(STDERR, "$data is not found in the list.\n");
        } else {
            $list->remove($z);
        }
    } else if ($op == 3) {
        $list->printList();
    } else {
        fwrite(STDERR, "invalid operation\n");
        exit(1);
    }
}

?>
