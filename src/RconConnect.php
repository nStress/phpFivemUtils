<?php

class RconConnect
{
    private $serverAddress;
    private $serverPort;
    private $rconPassword = false;
    private $socket;
    private $lastPing = false;

    public function __construct($address, $port, &$success = null, &$errorCode = null, &$errorMessage = null)
    {
        $this->serverAddress = $address;
        $this->serverPort = $port;

        $this->socket = @fsockopen("udp://$address", $port, $errorCode, $errorMessage, 5);
        if (!$this->socket) {
            $success = false;
        } else {
            $success = true;
        }
    }

    public function setRconPassword($password)
    {
        $this->rconPassword = $password;
    }

    public function rconCommand($command)
    {
        if (!$this->rconPassword) {
            return false;
        }
        $this->sendCommand("rcon " . $this->rconPassword . " $command");
        return $this->getResponse();
    }

    private function sendCommand($command)
    {
        fwrite($this->socket, "\xFF\xFF\xFF\xFF$command\x00");
    }

    private function getResponse()
    {
        stream_set_timeout($this->socket, 0, 700000);
        $response = '';
        $start = microtime(true);
        do {
            $read = fread($this->socket, 9999);
            $response .= substr($read, strpos($read, "\n") + 1);
            if (!isset($end)) {
                $end = microtime(true);
            }
            $info = stream_get_meta_data($this->socket);
        } while (!$info["timed_out"]);

        $this->lastPing = round(($end - $start) * 1000);

        return $response;
    }

    public function quit()
    {
        if (is_resource($this->socket)) {
            fclose($this->socket);
            return true;
        }
        return false;
    }

    public function reconnect()
    {
        $this->quit();
        $this->__construct($this->serverAddress, $this->serverPort);
    }

    public function getGameStatus()
    {
        $this->sendCommand("getstatus");
        $response = $this->getResponse();

        list($dvarsList, $playerList) = explode("\n", $response, 2);

        $dvarsList = explode("\\", $dvarsList);
        $dvars = array();
        for ($i = 1; $i < count($dvarsList); $i += 2) {
            $dvars[$dvarsList[$i]] = $dvarsList[$i + 1];
        }

        $playerList = explode("\n", $playerList);
        array_pop($playerList);
        $players = array();
        foreach ($playerList as $value) {
            list($score, $ping, $name) = explode(" ", $value, 3);
            $players[] = array(
                "name" => substr($name, 1, -1),
                "score" => $score,
                "ping" => $ping
            );
        }

        return array($dvars, $players);
    }

    public function getGameInfo()
    {
        $this->sendCommand("getinfo");
        $response = $this->getResponse();

        $dvarsList = explode("\\", $response);
        $dvars = array();
        for ($i = 1; $i < count($dvarsList); $i += 2) {
            $dvars[$dvarsList[$i]] = $dvarsList[$i + 1];
        }

        return $dvars;
    }

    public function getLastPing()
    {
        return $this->lastPing;
    }
}
