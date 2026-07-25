<?php
require_once("../private/conexion.php");


class LoginController {

    private string $info_string;

    public function __construct() {
        // Is missing the right button to the registration.
        include '../private/conexion.php';

        // This part is not being used.
        if (isset($_GLOBALS)) {
            $this->info_string = $_GLOBALS['info_conexion'];
        }
    }

    public function prompt_out() {
        return '<form action="../models/MainProcess.php" method="POST"> 
                <h2>Loguin</h2>
                <!-- File action: comes from PHP.-->
                <label for="user_id" class="labe_container">
                    Username:
                    <input type="text" class="input_loguin" name="username" id="user_id">
                </label>

                <label for="user_pw" class="labe_container">
                    Password:
                    <input type="password" class="input_loguin" name="password" id="user_pw">
                </label>

                <input type="submit" class="submit_btn" value="Send"/>
                <input type="submit" class="register_btn" value="Register"/>
            </form>';
    }
}


?>