<?php
require_once __DIR__ . '/../config/secret.php';

function base64urlEncode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64urlDecode($data)
{
    return base64_decode(strtr($data, '-_', '+/'));
}

function refuser_acces()
{
    header('Location: ../auth/page_connexion.php');
    exit();
}

// Crée le token et le dépose dans le cookie "tokenJWT"
function create_Token($id_utili, $pseudo)
{
    date_default_timezone_set('Europe/Paris');
    $expire = time() + 3600 + 900;

    $header = base64urlEncode(json_encode([
        "alg" => "HS256",
        "typ" => "JWT"
    ]));

    $payload = base64urlEncode(json_encode([
        "id_utili" => (int)$id_utili,
        "pseudo"   => $pseudo,
        "exp"      => $expire
    ]));

    $signature = base64urlEncode(hash_hmac("sha256", $header . "." . $payload, $GLOBALS['sel'], true));

    $dataToken = $header . "." . $payload . "." . $signature;

    setcookie("tokenJWT", $dataToken, [
        'expires'  => $expire,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Vérifie le token : renvoie le payload s'il est valide, sinon renvoie vers la connexion
function verif_token()
{
    if (!isset($_COOKIE['tokenJWT'])) {
        refuser_acces();
    }

    $tokenJWT = $_COOKIE['tokenJWT'];

    $part = explode(".", $tokenJWT);

    if (count($part) !== 3) {
        refuser_acces();
    }

    $header  = json_decode(base64urlDecode($part[0]), true);
    $payload = json_decode(base64urlDecode($part[1]), true);

    if (!$header || !$payload) {
        refuser_acces();
    }

    if (($header['alg'] ?? '') !== 'HS256') {
        refuser_acces();
    }

    $secret = $GLOBALS['sel'];

    $signature = base64urlEncode(hash_hmac('sha256', $part[0] . "." . $part[1], $secret, true));

    if (!hash_equals($signature, $part[2])) {
        refuser_acces();
    }

    if (!isset($payload['exp'], $payload['id_utili']) || $payload['exp'] < time()) {
        refuser_acces();
    }

    return $payload;
}
?>
