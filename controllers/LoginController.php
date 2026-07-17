<?php
require_once("../private/conexion.php");


class LoginController {

    private string $info_string;

    public function __construct() {
        include '../private/conexion.php';

        $this->info_string = $_GLOBALS['info_conexion'];
    }

    public function prompt_out() {
        return '<form action="" method="POST"> 
                <!-- File action: comes from PHP.-->
                <label for="user_id" class="labe_container">
                    Username:
                    <input type="text" name="username" id="user_id">
                </label>

                <label for="user_pw" class="labe_container">
                    <input type="password" name="username" id="user_pw">
                </label>

                <input type="submit" class="submit_btn" value="Send"/>
            </form>';
    }
}


?>