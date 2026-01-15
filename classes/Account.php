<?php
class Account {
    private $number;
    private $type;
    private $balance;

    public function __construct($number, $type, $balance) {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }

    public function getNumber() {
        return $this->number;
    }

    public function getType() {
        return $this->type;
    }

    public function getBalance() {
        return $this->balance;
    }
}
?>
