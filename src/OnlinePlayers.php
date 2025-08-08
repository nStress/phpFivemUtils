<?php

class OnlinePlayers
{
    private $serverIP;
    private $serverPort;

    public function __construct($serverIP, $serverPort)
    {
        $this->serverIP = $serverIP;
        $this->serverPort = $serverPort;
    }

    public function getPlayers()
    {
        $url = "http://{$this->serverIP}:{$this->serverPort}/players.json";
        $playersData = @file_get_contents($url);
        if ($playersData === false) {
            return false;
        }
        $players = json_decode($playersData, true);

        return $players ? $players : false;
    }

    public function getUsernames()
    {
        $players = $this->getPlayers();

        if ($players === false) {
            return false;
        }

        $usernames = array();

        foreach ($players as $player) {
            $usernames[] = $player['name'];
        }

        return $usernames;
    }

    public function getIdentifiers()
    {
        $players = $this->getPlayers();

        if ($players === false) {
            return false;
        }

        $identifiers = array();

        foreach ($players as $player) {
            if(isset($player['identifiers'][0])) {
                $identifiers[] = $player['identifiers'][0];
            }
        }

        return $identifiers;
    }
}
