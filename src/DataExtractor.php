<?php

class DataExtractor {
    private $dataString;

    public function __construct($dataString) {
        $this->dataString = $dataString;
    }

    public function extractIPAddress() {
        preg_match('/(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})/', $this->dataString, $matches);

        if (isset($matches[1])) {
            return $matches[1];
        }

        return false;
    }

    public function extractLastLogin() {
        preg_match('/(\d{2}\/\d{2}\/\d{4})/', $this->dataString, $matches);

        if (isset($matches[1])) {
            return $matches[1];
        }

        return false;
    }

    public function extractDateTime() {
        preg_match('/(\d{2}:\d{2}:\d{2})/', $this->dataString, $matches);

        if (isset($matches[1])) {
            return $matches[1];
        }

        return false;
    }
}
