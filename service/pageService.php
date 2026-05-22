<?php
require_once 'service/dbService.php';
require_once 'service/userService.php';

class PageService{
    private $conn;
    private $userService;

    public function __construct(){
        $dbService = new DbService();
        $this->userService = new UserService();
        $this->conn = $dbService->conn;
    }

    public function filterGen(){
        $abc = $_POST['abcFilter'];
        if(isset($_POST['clearFilter'])){
            $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY nazwisko");
            $this->userService->genList($result);
   }else{
       if ($abc == 'Z-a'){
           $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY imie DESC");
           $this->userService->genList($result);
       }else{
           $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY imie");
           $this->userService->genList($result);
       }
   }
}
    }
?>