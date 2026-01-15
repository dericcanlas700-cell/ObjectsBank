<?php
class Customer {
    private $firstname;
    private $lastname;
    private $accounts;

    public function __construct($firstname, $lastname, $accounts) {
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->accounts = $accounts;
    }

    public function getFullName() {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getAccounts() {
        return $this->accounts;
    }
}
?>
