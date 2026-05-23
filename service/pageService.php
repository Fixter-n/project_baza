<?php
require_once __DIR__.'/dbService.php';
require_once __DIR__.'/userService.php';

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
            $this->userService->genUserList($result);
        }else{
            if ($abc == 'Z-a'){
               $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY imie DESC");
               $this->userService->genUserList($result);
            }else{
               $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY imie");
               $this->userService->genUserList($result);
            }
        }
    }
    public function filterList(){
        if (!isset($_POST['acceptFilter'])){
            $sqlOutput = "CALL genUserList()";
            $result = mysqli_query($this->conn, $sqlOutput);
            $this->userService->genUserList($result);
            mysqli_next_result($this->conn);
        }else{
            $this->filterGen();
        }
    }
}
?>