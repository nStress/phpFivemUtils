<?php

class DaysCalculator {
    private $dateString;

    public function __construct($dateString) {
        $this->dateString = $dateString;
    }

    public function calculateDaysPassed() {
        $currentDate = new DateTime();
        $specifiedDate = DateTime::createFromFormat('d/m/Y', $this->dateString);

        if (!$specifiedDate) {
            return false;
        }

        $interval = $currentDate->diff($specifiedDate);
        $daysPassed = $interval->format('%a');

        // Verificati daca exista litere în data specificata
        if (preg_match('/[a-zA-Z]/', $this->dateString)) {
            return 0;
        }

        return $daysPassed;
    }

    public function calculateMonthsPassed() {
        $currentDate = new DateTime();
        $specifiedDate = DateTime::createFromFormat('d/m/Y', $this->dateString);

        if (!$specifiedDate) {
            return false;
        }

        $interval = $currentDate->diff($specifiedDate);
        $monthsPassed = ($interval->format('%y') * 12) + $interval->format('%m');

        // Verificati daca exista litere in data specificata
        if (preg_match('/[a-zA-Z]/', $this->dateString)) {
            return 0;
        }

        return $monthsPassed;
    }
}
