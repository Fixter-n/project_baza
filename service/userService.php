<?php
    require_once __DIR__.'/dbService.php';
    class UserService{

        public $checkFail;
        public $emailsFail;
        public $email;

        private $conn;

        public function __construct(){
            $dbService = new DbService();
            $this->conn = $dbService->conn;
        }


        public function checkUserRecord(){
            $this->checkFail = false;
            $this->emailsFail = false;

            

            if(isset($_POST['dodaj'])){
                $name = mysqli_real_escape_string($this->conn, $_POST['imie']);
                $sname = mysqli_real_escape_string($this->conn, $_POST['nazwisko']);
                $this->email = mysqli_real_escape_string($this->conn, $_POST['email']);
                if($name != '' && $sname != '' && $this->email != ''){
                $sql_check_email = "SELECT email FROM kursanci WHERE email = '$this->email'";
                $check_email = mysqli_query($this->conn, $sql_check_email);
                
                    if(mysqli_num_rows($check_email) > 0){
                        $this->emailsFail = true;
                    }
                    if(!$this->emailsFail){
                        $sql_add = "INSERT INTO kursanci (imie, nazwisko, email)
                        VALUES ('$name', '$sname', '$this->email')";
                        mysqli_query($this->conn, $sql_add);
                        header("Location: index.php");
                        exit();
                    }
                }else{
                    $this->checkFail = true;
                }
            }

        }

        public function addUserRecord(){
            if(isset($_POST['dodajZapis'])){
                $kursant = $_POST['kursant'];
                $szkolenie = $_POST['szkolenie'];
                mysqli_query($this->conn, "INSERT INTO zapisy (kursant_id, szkolenie_id) VALUES ($kursant, $szkolenie)");
                header("Location: index.php");
                exit();
            }
        }

        public function editUser($id, $eId, $n, $sn, $e){
            if(isset($_POST[$eId])){
                $secureN = htmlspecialchars($n);
                $secureSn = htmlspecialchars($sn);
                $secureE = htmlspecialchars($e);
                return "<tr><td id='edit' colspan='4'>
                <input type='hidden' value='$id' name='toEdit'>
                <input type='text' id='edit' name='eImie' maxlength='40' size='20' placeholder='Wpisz imię' value='$secureN'>
                <input type='text' id='edit' name='eNazwisko' maxlength='40' size='20' placeholder='Wpisz nazwisko' value='$secureSn'>
                <input type='email' id='edit' name='eEmail' placeholder='Wpisz e-mail' value='$secureE'>
                <button id='deleteUser' name='deleteUser'><b>Usuń kursanta</b></button>
                <button id='edit' name='acceptEdit'>OK</button>
                </td></tr>";
            }
        }

        public function deleteUser(){
            if(isset($_POST["deleteUser"])){
                $toEdit = $_POST['toEdit'];
                mysqli_query($this->conn, "DELETE FROM zapisy WHERE kursant_id = $toEdit");
                mysqli_query($this->conn, "DELETE FROM kursanci WHERE id = $toEdit");
                header("Location: index.php");
                exit();
            }
        }


        public function genList($result){
            while($row = mysqli_fetch_array($result)){
            $id = $row["id"];
            $name = $row['imie'];
            $sname = $row['nazwisko'];
            $email = $row['email'];
            echo
            "<form method='post'><tr><td><p><button name='edit$id'>Edytuj</button></p></td>
            <td>". htmlspecialchars($name) . "</td>
            <td>". htmlspecialchars($sname) . "</td>
            <td>". htmlspecialchars($email) . "</td>
            </tr>". $this->editUser($id, "edit$id", $name, $sname, $email). "</form>";
            $this->deleteUser();
            $this->acceptEdit();
            }
        }

        public function acceptEdit(){
            if(isset($_POST['acceptEdit'])){
                $toEdit = $_POST['toEdit'];
                $name = mysqli_real_escape_string($this->conn, $_POST['eImie']);
                $sname = mysqli_real_escape_string($this->conn, $_POST['eNazwisko']);
                $email = mysqli_real_escape_string($this->conn, $_POST['eEmail']);
                mysqli_query($this->conn, "UPDATE kursanci
                SET imie = '$name', nazwisko = '$sname', email = '$email'
                WHERE id = $toEdit");
                header("Location: index.php");
                exit();
            }
        }
    }
?>
