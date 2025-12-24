<html>
    <head>
    </head>
    <body>
    <form action="" method="post">
            Kontonummer: <input type="text" name="Kontonummer">
            <input type="submit" value="Prüfen">
        </form>
   </body>
</html>
 
<?php
$Kontonummer= "";
 
if (isset($_POST["Kontonummer"])) {
    $Kontonummer = $_POST["Kontonummer"];
        if (!empty($Kontonummer)) {
            echo "Zu prüfende Kontonummer: $Kontonummer <br>";   

            $sum = 0;
            $ohneLeer = "";
            $ziffernSindZahlen = true;
            $ziffern = "";
        
            //Leerzeichen entfernen
            for ($i = 0; $i < strlen($Kontonummer); $i++) {
                if ($Kontonummer[$i] !== ' ') {
                    $ohneLeer .= $Kontonummer[$i];
                }
            }
        
            echo "Kontonummer ohne Leerzeichen: $ohneLeer<br>";
            
            //Länge prüfen
            $length = strlen($ohneLeer);
            
            if ($length == 12) {
                echo "Länge korrekt: JA ($length Zeichen)<br>";
                $valid = true;
            }
            else {
                echo "Länge korrekt: NEIN ($length Zeichen)<br>";
                echo "Die Kontonummer ist UNGÜLTIG!";
                return;
            }
            
            //Buchstaben für Ländercode prüfen
            $code = $ohneLeer[0] . $ohneLeer[1];
            
            $zeichen1 = ord($ohneLeer[0]);
            $zeichen2 = ord($ohneLeer[1]);
            
            $istBuchstabe1 =
                ($zeichen1 >= ord('A') && $zeichen1 <= ord('Z')) ||
                ($zeichen1 >= ord('a') && $zeichen1 <= ord('z'));

            $istBuchstabe2 =
                ($zeichen2 >= ord('A') && $zeichen2 <= ord('Z')) ||
                ($zeichen2 >= ord('a') && $zeichen2 <= ord('z'));
            
            // Nur wenn beide Buchstaben sind, prüfen wir den Ländercode auf "DE"/"de"
            if ($istBuchstabe1 && $istBuchstabe2) {
                if ($code == "DE" || $code == "de") {
                    echo "Ländercode korrekt: JA ($code)<br>";
                }
                else {
                    echo "Ländercode korrekt: NEIN ($code)<br>";
                    echo "Die Kontonummer ist UNGÜLTIG!";
                    return;
                }
            }
            else {
                echo "Mindestens eines der Zeichen ist kein Buchstabe ($code)<br>";
                echo "Die Kontonummer ist UNGÜLTIG!";
                return;
            }
            
            
            //Prüfen, ob restliche Zeichen Zahlen sind
            for ($i = 2; $i < strlen($ohneLeer); $i++) {
                $zeichen = $ohneLeer[$i];
                if ($zeichen < '0' || $zeichen > '9') {
                    $ziffernSindZahlen = false;
                }
                $ziffern .= $zeichen;
            }
            
            if ($ziffernSindZahlen) {
                echo "Prüfziffer und Kontonummer sind Zahlen: JA ($ziffern)<br>";
            }
            else {
                echo "Prüfziffer und Kontonummer sind Zahlen: NEIN<br>";
                echo "Die Kontonummer ist UNGÜLTIG!";
                return;
            }
            
            //Summe der Ziffern berechnen
            for ($i = 0; $i < strlen($ziffern); $i++) {
                $sum += intval($ziffern[$i]);
            }
            
            echo "Summe der Ziffern: $sum<br>";
            
            //Teilbarkeit durch 9 prüfen
            if ($sum % 9 == 0) {
                echo "Teilbar durch 9: JA<br>";
            }
            else {
                echo "Teilbar durch 9: NEIN<br>";
                echo "Die Kontonummer ist UNGÜLTIG!";
                return;
            }
            //Ausgabe bei allen bestandenen Prüfungen
            echo "Die Kontonummer ist GÜLTIG!<br>";
        }
}
else {
    echo "Fügen Sie bitte eine Kontonummer hinzu.";
}

?>
 
 
 
 