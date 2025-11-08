<?php

require_once 'conexao.php';


class dispositivosClass
{

  public function retornaDispositivo($codigo)
  {

    $DB = new Conexao();
    $conn = $DB->getConexao();

    $sql = "SELECT id, grupo FROM dispositivos WHERE codigo = :codigo LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->bindValue(':codigo', $codigo);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }


  public function retornaVideo($id_dispositivo)
  {

    $DB = new Conexao();
    $conn = $DB->getConexao();

    $sql = "SELECT v.url, D.grupo
            FROM dispositivo_video dv
            INNER JOIN videos v ON dv.id_video = v.id_video
            INNER JOIN dispositivos D ON D.id = dv.id_dispositivo
            WHERE dv.id_dispositivo = :id_dispositivo ";
            //LIMIT 1 ";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id_dispositivo', $id_dispositivo);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function retornaDispositivoVideo(){

    $DB = new Conexao();
    $conn = $DB->getConexao();

    $sql = "SELECT DV.*, D.codigo AS dispositivo, V.url AS video FROM dispositivo_video DV
            INNER JOIN dispositivos D ON D.id = DV.id_dispositivo
            INNER JOIN videos V ON V.id_video = DV.id_video";


      $stmt = $conn->prepare($sql);
      $stmt->execute();
      return $stmt->fetchAll(PDO::FETCH_ASSOC);

  }

  public function retornaVideos(){

    $DB = new Conexao();
    $conn = $DB->getConexao();

    $sql = "SELECT * FROM videos WHERE 1=1 ORDER BY id_video ASC";

    $stmt= $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

}