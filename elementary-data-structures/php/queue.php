<?php

class QueueEmptyException extends Exception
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

class Queue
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

    public function enqueue(Element $z): void {
        $this->size++;

        if ($this->head == null) {
            $this->head = $z;
        } else {
            $this->tail->next = $z;
        }

        $this->tail = $z;
    }

    public function dequeue(): int {
        if ($this->size == 0) {
            throw new QueueEmptyException();
        }

        $this->size--;
        $dequeued = $this->head;
        $result = $dequeued->data;
        $this->head = $dequeued->next;
        $dequeued = null;

        return $result;
    }

    public function printQueue(): void {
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

$queue = new Queue();

while (true) {
    echo "1:enqueue 2:dequeue 3:print > ";
    $op = (int) rtrim(fgets(STDIN), "\r\n");

    if ($op == 1) {
        echo "input data > ";
        $data = (int) rtrim(fgets(STDIN), "\r\n");

        $z = new Element($data);
        $queue->enqueue($z);
    } else if ($op == 2) {
        try {
            $dequeued = $queue->dequeue();
            echo "dequeued data = $dequeued", PHP_EOL;
        } catch (QueueEmptyException $e) {
            echo "queue is empty.", PHP_EOL;
        }
    } else if ($op == 3) {
        $queue->printQueue();
    } else {
        fwrite(STDERR, "invalid operation\n");
        exit(1);
    }
}

?>
