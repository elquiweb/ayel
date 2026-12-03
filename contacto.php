<?php
// Formulario de contacto de ayel.cl: envía el mensaje al correo del centro.
$destino = 'ayelcentro@gmail.com';
$remitente = 'no-responder@ayel.cl'; // debe existir o ser del dominio para evitar spam

function volver($ok) {
    header('Location: /?enviado=' . ($ok ? '1' : '0') . '#contacto');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') volver(false);
if (!empty($_POST['sitio_web'])) volver(true); // trampa para bots

$limpiar = function ($v, $max) {
    $v = trim((string)($v ?? ''));
    $v = str_replace(["\r", "\n"], ' ', $v);
    return mb_substr($v, 0, $max);
};

$nombre  = $limpiar($_POST['nombre'] ?? '', 100);
$correo  = $limpiar($_POST['correo'] ?? '', 150);
$terapia = $limpiar($_POST['terapia'] ?? '', 60);
$mensaje = mb_substr(trim((string)($_POST['mensaje'] ?? '')), 0, 3000);

if ($nombre === '' || $mensaje === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) volver(false);

$asunto = '=?UTF-8?B?' . base64_encode('Nuevo mensaje desde ayel.cl: ' . $terapia) . '?=';
$cuerpo = "Nombre: $nombre\nCorreo: $correo\nTerapia: $terapia\n\nMensaje:\n$mensaje\n";
$cabeceras = "From: Ayel <$remitente>\r\nReply-To: $correo\r\nContent-Type: text/plain; charset=UTF-8\r\n";

volver(mail($destino, $asunto, $cuerpo, $cabeceras));
