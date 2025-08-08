<?php

class MongoDBConnection {
    private $client;
    private $database;

    public function __construct($uri, $database) {
        $this->client = new MongoDB\Client($uri);
        $this->database = $this->client->selectDatabase($database);
    }

    public function executeQuery($collection, $filter = [], $options = []) {
        $cursor = $this->database->selectCollection($collection)->find($filter, $options);

        $data = [];
        foreach ($cursor as $document) {
            $data[] = $document;
        }

        return $data;
    }
}
