<?php
class JsonService{

    public $data;

    public function __construct(){

        $filename = 'dane.json';
        $filepath = 'config/'.$filename;
        
        if (file_exists($filepath)) {
            $jsonData = file_get_contents($filepath);
            $this->data = json_decode($jsonData, true);
            
        } else {
        die("<br>Błąd: Plik <em><b>$filename</b></em> nie istnieje.<br><br>
        Proszę utworzyć plik <em><b>dane.json</b></em> w katalogu <em><b>projekt_baza/config</b></em> oraz wkleić ten standardowy schemat:<br><br>
        <em>
        {<br>
        \"hosting\":\"localhost\",<br>
        \"user\": \"root\",<br>
        \"password\":\"\",<br>
        \"baza\": \"firma_szkoleniowa\"<br>
        }<br></em>");
}

}
    
}
?>

