<?php
require_once '../class/salvar_dadosClass.php';


if (isset($_POST['action'])) {

  if ($_POST['action'] == 'associar') {
    echo associarDispositivo();

  }

  if ($_POST['action'] == 'desassociar') {
    echo desassociarDispositivo();

  }

  if ($_POST['action'] == 'salvarVideo') {
    echo salvarVideo();

  }

  if ($_POST['action'] == 'excluirVideo') {
    echo excluirVideo();

  }

  if ($_POST['action'] == 'salvarDispositivo') {
    echo salvarDispositivo();

  }

  if ($_POST['action'] == 'excluir_dispositivo') {
    echo excluirDispositivo();

  }


} else {
  echo 0;
}


function associarDispositivo()
{

  $disp = new salvarDadosClass();

  $disp->setId_dispositivo($_POST['dispositivo']);
  $disp->setId_video($_POST['video']);

  $row = $disp->associar_dispositivo();

  return $row;
}

function desassociarDispositivo()
{
  $d = new salvarDadosClass();
  $d->setId_dispositivo($_POST["id_dispositivo"]);
  $d->setId_video($_POST["id_video"]);

  return $d->desassociar_dispositivo();
}

function salvarVideo()
{

  if (!isset($_FILES['arquivo'])) {
    echo json_encode(['success' => false, 'message' => 'Nenhum arquivo enviado']);
    exit;
  }

  $file = $_FILES['arquivo'];
  $targetDir = "../videos/";
  $targetFile = $targetDir . basename($file["name"]);

  if (move_uploaded_file($file["tmp_name"], $targetFile)) {

    // 🔹 Instancia sua classe de vídeo
    $video = new salvarDadosClass();
    $video->setVideo(basename($file["name"]));
    $resultado = $video->salvar_video();

    if ($resultado > 0) {
      echo json_encode(['success' => true, 'message' => 'Vídeo enviado e salvo no banco!']);
    } else {
      echo json_encode(['success' => false, 'message' => 'Upload ok, mas falha ao salvar no banco.']);
    }

  } else {
    echo json_encode(['success' => false, 'message' => 'Erro ao mover arquivo para o diretório.']);
  }


}

function excluirVideo()
{
  $d = new salvarDadosClass();
  $d->setId_video($_POST["id_video"]);

  $video = $_POST["video"];
  $filePath = "../videos/" . $video;

  $resultado = $d->excluir_video();

  if ($resultado > 0) {
    if (file_exists($filePath)) {
      unlink($filePath); // apaga o arquivo
    }
  }

  echo $resultado;
}

function salvarDispositivo()
{

  $disp = new salvarDadosClass();
  $disp->setDispositivo($_POST['dispositivo']);
  $disp->setGrupo($_POST['grupo']);

  $resultado = $disp->criar_dispositivo();

  return $resultado;
}

function excluirDispositivo(){
  $disp = new salvarDadosClass();
  $disp->setId_dispositivo($_POST['id_dispositivo']);

  $resultado = $disp->deletar_dispositivo();

  return $resultado;
}