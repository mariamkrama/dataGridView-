<?php
class CreateConnection{
    private static $servername = "localhost";
    private static $username = "root";
    private static $password = "";
    public static $dbname = "";
    public static function CreateConnection(string $DbName=null) {
        if(empty($DbName)) {
            return new mysqli(self::$servername, self::$username, self::$password);

        }
        self::$dbname= $DbName;
        return  new mysqli(self::$servername, self::$username, self::$password, self::$dbname);
    }
//     public static function CheckConnection($conn) {
//         try{
            
//             // Check connection
//         if ($conn->connect_error) {
//           die("Connection failed: " . $conn->connect_error);}
//           //Note: this is not protected insertion ...
        
        
//         }catch(Exception $e){
//             echo "<p class='alert alert-danger'>". $e->getMessage()."</p>";
//         }

// }
}


?>