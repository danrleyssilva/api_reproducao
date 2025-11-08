<?php
require_once 'conexao.php';



class salvarDadosClass{

  private $dispositivo;
  private $id_dispositivo;
  private $id_video;
  private $video;
  private $grupo;

  public function criar_dispositivo(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "INSERT INTO dispositivos (codigo, grupo) VALUES (:dispositivo, :grupo)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':dispositivo', $this->dispositivo);
    $stmt->bindParam(':grupo', $this->grupo);

    if ($stmt->execute()) {
      return $conn->lastInsertId();
    } else {
      return 0;
    }

  }

  public function associar_dispositivo(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "INSERT INTO dispositivo_video (id_dispositivo, id_video) VALUES (:id_dispositivo, :id_video)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_dispositivo', $this->id_dispositivo);
    $stmt->bindParam(':id_video', $this->id_video);

    if ($stmt->execute()) {
      return $stmt->rowCount();
    } else {
      return 0;
    }

  }

  public function desassociar_dispositivo(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "DELETE FROM dispositivos WHERE id = :id_dispositivo AND id_video = :id_video";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_dispositivo', $this->id_dispositivo);
    $stmt->bindParam(':id_video', $this->id_video);

    if ($stmt->execute()) {
      return $stmt->rowCount();
    } else {
      return 0;
    }

  }


  public function salvar_video(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "INSERT INTO videos (url) values (:video)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':video', $this->video);

    if ($stmt->execute()) {
      return $stmt->rowCount();
    } else {
      return 0;
    }

  }

  public function excluir_video(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "DELETE FROM videos where id_video  = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $this->id_video);

    if ($stmt->execute()) {
      return $stmt->rowCount();
    } else {
      return 0;
    }

  }

  public function retornarDispositivos(){

    $DB = new Conexao();
    $conn = $DB->getConexao();

    $sql = "SELECT * FROM dispositivos WHERE 1=1 ORDER BY id ASC";

    $stmt= $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

  }

  public function deletar_dispositivo(){

    $con = new Conexao();
    $conn = $con->getConexao();

    $sql = "DELETE FROM dispositivos WHERE id = :id_dispositivo ";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_dispositivo', $this->id_dispositivo);

    if ($stmt->execute()) {
      return $stmt->rowCount();
    } else {
      return 0;
    }

  }

  /**
   * Get the value of dispositivo
   */
  public function getDispositivo()
  {
    return $this->dispositivo;
  }

  /**
   * Set the value of dispositivo
   *
   * @return  self
   */
  public function setDispositivo($dispositivo)
  {
    $this->dispositivo = $dispositivo;

    return $this;
  }

  /**
   * Get the value of id_dispositivo
   */
  public function getId_dispositivo()
  {
    return $this->id_dispositivo;
  }

  /**
   * Set the value of id_dispositivo
   *
   * @return  self
   */
  public function setId_dispositivo($id_dispositivo)
  {
    $this->id_dispositivo = $id_dispositivo;

    return $this;
  }

  /**
   * Get the value of id_video
   */
  public function getId_video()
  {
    return $this->id_video;
  }

  /**
   * Set the value of id_video
   *
   * @return  self
   */
  public function setId_video($id_video)
  {
    $this->id_video = $id_video;

    return $this;
  }

  /**
   * Get the value of video
   */
  public function getVideo()
  {
    return $this->video;
  }

  /**
   * Set the value of video
   *
   * @return  self
   */
  public function setVideo($video)
  {
    $this->video = $video;

    return $this;
  }

  /**
   * Get the value of grupo
   */
  public function getGrupo()
  {
    return $this->grupo;
  }

  /**
   * Set the value of grupo
   *
   * @return  self
   */
  public function setGrupo($grupo)
  {
    $this->grupo = $grupo;

    return $this;
  }
}