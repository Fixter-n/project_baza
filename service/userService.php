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

        public function checkUserRecords(){
            $this->checkFail = false;
            $this->emailsFail = false;
            $this->deleteUser();
            $this->acceptEdit();
            $this->deleteRecord();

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
                        $sql_add = "CALL addUser('$name', '$sname', '$this->email')";
                        mysqli_query($this->conn, $sql_add);
                        header("Location: index.php");
                        exit();
                    }
                }else{
                    $this->checkFail = true;
                }
            }

        }
        public function validationResult(){
            if($this->checkFail){
                echo "<b class='fails'>Wypełnij wszystkie pola!</b>";
            }
            if($this->emailsFail){
                echo "<b class='fails'>Kursant '$this->email' już istnieje!</b>";
            }
        }

        public function addUserRecord(){
            if(isset($_POST['dodajZapis'])){
                $kursant = $_POST['kursant'];
                $szkolenie = $_POST['szkolenie'];
                mysqli_query($this->conn, "CALL addUserRecord('$kursant', '$szkolenie')");
                header("Location: index.php");
                exit();
            }
        }

        public function editUser($id, $eId, $n, $sn, $e){
            if(isset($_POST[$eId])){
                $secureN = htmlspecialchars($n);
                $secureSn = htmlspecialchars($sn);
                $secureE = htmlspecialchars($e);
                return "<tr><td id='edit' colspan='5'>
                <input type='hidden' value='$id' name='toEdit'>
                <input type='text' id='edit' name='eImie' maxlength='40' size='20' placeholder='Wpisz imię' value='$secureN'>
                <input type='text' id='edit' name='eNazwisko' maxlength='40' size='20' placeholder='Wpisz nazwisko' value='$secureSn'>
                <input type='email' id='edit' name='eEmail' placeholder='Wpisz e-mail' value='$secureE'>
                <button id='deleteUser' name='deleteUser'><b>Usuń kursanta</b></button>
                <button id='edit' name='acceptEdit'>OK</button>
                </td></tr>";
            }
        }

        public function selectUser()
        {
            $result = mysqli_query($this->conn, "SELECT * FROM kursanci ORDER BY numer");
            while($row = mysqli_fetch_array($result)){
                echo "<option value='". $row['id'] ."'>(".$row['numer'].") ". htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</option>";
            }
        }
        public function selectTraining()
        {
            $result = mysqli_query($this->conn, "SELECT * FROM szkolenia ORDER BY nazwa");
            while($row = mysqli_fetch_array($result)){
                echo "<option value='". $row['id'] ."'>". htmlspecialchars($row['nazwa']) ."</option>";
            }
        }

        private function deleteUser(){
            if(isset($_POST["deleteUser"])){
                $toEdit = $_POST['toEdit'];
                mysqli_query($this->conn, "CALL deleteUser($toEdit)");
                header("Location: index.php");
                exit();
            }
        }
        private function deleteRecord()
        {
            if(isset($_POST["deleteRecord"])){
                $toDelete = $_POST['deleteRecord'];
                mysqli_query($this->conn, "DELETE FROM zapisy WHERE id=$toDelete");
                header("Location: index.php");
                exit();
            }
        }


        public function genUserList($result){
            $userNumber = 0;
            while($row = mysqli_fetch_array($result)){
            $id = $row["id"];
            $name = $row['imie'];
            $sname = $row['nazwisko'];
            $email = $row['email'];
            echo
            "<form method='post'><tr><td><p><button name='edit$id' value=".++$userNumber.">Edytuj</button></p></td>
            <td>". $userNumber. "</td>
            <td>". htmlspecialchars($name) . "</td>
            <td>". htmlspecialchars($sname) . "</td>
            <td>". htmlspecialchars($email) . "</td>
            </tr>". $this->editUser($id, "edit$id", $name, $sname, $email). "</form>";
            mysqli_query($this->conn, "UPDATE kursanci SET numer = $userNumber WHERE id=$id");
            }

        }
        public function genTrainingList()
        {
            $result = mysqli_query($this->conn, "CALL getTrainingList()");
            while($row = mysqli_fetch_array($result)){
                echo "<tr>
                <td>". htmlspecialchars($row['nazwa']) ."</td>
                <td>". htmlspecialchars($row['cena']) ." zł</td>
                <td>". htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</td>
                </tr>";
            }
            mysqli_next_result($this->conn);
        }
        public function genRecordList()
        {
            $result = mysqli_query($this->conn, "CALL getRecordList()");
            while($row = mysqli_fetch_array($result)){
                $deleteRecordId = $row['id'];
                echo "<form method='post'><tr><td><p><button name='deleteRecord' value='$deleteRecordId'>Usuń</button></p></td>
                <td>(".$row['numer'].") ".htmlspecialchars($row['imie']) ." ". htmlspecialchars($row['nazwisko']) ."</td>
                <td>". htmlspecialchars($row['nazwa']) ."</td>
                </tr></form>";
                mysqli_next_result($this->conn);
            }

        }

        private function acceptEdit(){
            if(isset($_POST['acceptEdit'])){
                $toEdit = $_POST['toEdit'];
                $name = mysqli_real_escape_string($this->conn, $_POST['eImie']);
                $sname = mysqli_real_escape_string($this->conn, $_POST['eNazwisko']);
                $email = mysqli_real_escape_string($this->conn, $_POST['eEmail']);
                mysqli_query($this->conn, "CALL updateUser('$toEdit', '$name', '$sname', '$email')");
                header("Location: index.php");
                exit();
            }
        }
    }
?>
