<?php 

class CommonController {

    static function is_logged_in(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            return true;
        }
        return false;
    }

}