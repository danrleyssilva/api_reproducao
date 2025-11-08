<?php
header('Content-Type: application/json');
require_once 'class/dispositivosClass.php';
require './vendor/autoload.php';
use WebSocket\Client;


if (isset($_GET['refresh']) && $_GET['refresh'] == 'true') {
  $grupo = 'GRUPOGSP';
  sendRefreshCommand($grupo);
  echo json_encode(['status' => 'Refresh enviado para o grupo ' . $grupo]);
  exit;
}

if (!isset($_GET['codigo'])) {
  echo json_encode(['error' => 'Código do dispositivo não informado']);
  exit;
}

$codigo = $_GET['codigo'];
$ipLocal = $_SERVER['SERVER_ADDR'];

try {
  $dispositivo = (new dispositivosClass())->retornaDispositivo($codigo);

  if (!$dispositivo) {
    echo json_encode(['error' => 'Dispositivo não encontrado']);
    exit;
  }

  $id_dispositivo = $dispositivo['id'];
  $videos = (new dispositivosClass())->retornaVideo($id_dispositivo);

  if (!$videos || count($videos) === 0) {
    echo json_encode(['error' => 'Nenhum vídeo associado']);
    exit;
  }

  foreach ($videos as &$v) {
    $v['url'] = str_replace('localhost', $ipLocal, $v['url']);
  }

  // // Se passar get_video.php?codigo=disp_01&refresh=true, reinicia o app
  // if (isset($_GET['refresh']) && $_GET['refresh'] == 'true') {
  //   $grupo = 'GRUPOGSP';
  //   sendRefreshCommand($grupo);
  // }

  echo json_encode([
    'videos' => $videos,
    'ip_ws' => $ipLocal,
    'grupo' => $dispositivo['grupo'],

  ]);

} catch (PDOException $ex) {
  echo json_encode(['error' => $ex->getMessage()]);
}

// enviar refresh ws
function sendRefreshCommand($grupo)
{
  try {
    $client = new Client("ws://{$_SERVER['SERVER_ADDR']}:8080"); // ip do servidor ws
    $msg = json_encode(['command' => 'updatePlaylist', 'grupo' => $grupo]);
    $client->send($msg);
    $client->close();
  } catch (\Exception $e) {
    error_log("Erro ao enviar refresh para grupo $grupo: " . $e->getMessage());
  }
}
