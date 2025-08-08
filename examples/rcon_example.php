 <?php
require_once __DIR__ . '/../vendor/autoload.php';
$config = require_once __DIR__ . '/../config/config.php';

$rconConfig = $config['rcon'];

 //Crează o instanta a clasei rconConnect
$server = new RconConnect($rconConfig['ip'], $rconConfig['port']);
$server->setRconpassword($rconConfig['password']); // seteaza parola rcon (in cazul serverelor de fivem adaugati rcon_password = "parolarcon" in server.cfg)
// Trimite o comandă RCON

$response = $server->rcon('restart vrp');

if ($response === false) {
    echo "Nu s-a putut trimite comanda RCON.";
} else {
    echo "Comanda RCON a fost trimisă cu succes.";
}




// Deconectează de la server
$server->quit();

?>