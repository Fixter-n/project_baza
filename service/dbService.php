<?php
require_once __DIR__.'/jsonService.php';
class DbService{
    public $conn;
    private $data;
    
    public function __construct(){
        $jsonService = new JsonService();
        $this->data = $jsonService->data;
        $this->conn = mysqli_connect($this->data['hosting'],$this->data['user'],$this->data['password'],$this->data['baza']);
        if(!$this->conn){
         die("Error: ". mysqli_connect_error());
        }
    }
    function dbClose(){
        mysqli_close($this->conn);
    }
}
?>