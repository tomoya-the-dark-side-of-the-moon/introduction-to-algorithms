<?php

class StackEmptyException extends Exception
{
}

class Element
{

    public int $data;

    public ?Element $next;

    public function __construct(int $data)
    {
        $this->data = $data;
        $this->next = null;
    }

}

class Stack
{

    private int $size;

    private ?Element $head;

    public function __construct()
    {
        $this->size = 0;
        $this->head = null;
    }

    public function push(Element $z): void {
        $this->size++;

        $z->next = $this->head;
        $this->head = $z;
    }

    public function pop(): int {
        if ($this->size == 0) {
            throw new StackEmptyException();
        }

        $this->size--;

        $popped = $this->head;
        $result = $popped->data;
        $this->head = $popped->next;
        $popped = null;

        return $result;
    }

    public function printStack(): void {
        echo "size = $this->size: ";
        if ($this->size == 0) {
            echo PHP_EOL;

            return;
        }

        for ($p = $this->head; $p != null; $p = $p->next) {
            echo $p->data;
            if ($p->next != null) {
                echo " -> ";
            } else {
                echo PHP_EOL;
            }
        }
    }

}

$stack = new Stack();

while (true) {
    echo "1:push 2:pop 3:print > ";
    $op = (int) rtrim(fgets(STDIN), "\r\n");

    if ($op == 1) {
        echo "input data > ";
        $data = (int) rtrim(fgets(STDIN), "\r\n");

        $z = new Element($data);
        $stack->push($z);
    } else if ($op == 2) {
        try {
            $popped = $stack->pop();
            echo "popped data = $popped", PHP_EOL;
        } catch (StackEmptyException $e) {
            echo "stack is empty.", PHP_EOL;
        }
    } else if ($op == 3) {
        $stack->printStack();
    } else {
        fwrite(STDERR, "invalid operation\n");
        exit(1);
    }
}

?>
