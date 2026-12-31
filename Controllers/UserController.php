<?php
include_once 'Models/User.php';
include_once 'CommonController.php';
class UserController
{
    private $db;
    private $user;


    public function __construct($db)
    {
        $this->db = $db;
        $this->user = new User($this->db);
    }

    public function privacy()
    {
        include 'Views/privacy.php';
    }

    public function fetch_users()
    {
        $profiles = $this->user->fetch_users();

        if ($_POST['filter']) {

            $profiles = $this->user->fetch_users_filter($_POST['filter']);

        }

        include 'Views/User/profile_list.php';
    }

    public function register()
    {
        if (CommonController::is_logged_in()) {
            header("Location: index.php");
            exit;
        }

        if ($_POST) {
            if ($this->user->register(trim($_POST['user_name']), trim($_POST['email']), $_POST['password'],$_POST['agreement'])) {
                header("Location: index.php?action=login");
                exit;
            }
            header("Location: index.php?action=register");
            exit;
        }

        include 'Views/User/register.php';
    }

    public function login()
    {
        if (CommonController::is_logged_in()) {
            header("Location: index.php");
            exit;
        }

        if ($_POST) {
            if ($this->user->login(trim($_POST['email']), $_POST['password'])) {
                header("Location: index.php?action=profile");
                exit;
            }
            header("Location: index.php?action=login");
            exit;
        }

        include 'Views/User/login.php';
    }

    public function profile(string $name)
    {
        if ($name == "none") {
            header("Location: index.php");
            exit;
        }

        if (isset($_SESSION['user_name']) && $name == $_SESSION['user_name']) {
            $info = $this->user->profile_get_info_self();

            if ($_POST) {
                $this->user->profile_update_info(trim($_POST['username']), $_POST['user_description'], $_POST['birth'],(string) $_POST['public']);
                if ($_POST['password']) {
                    if ($_POST['email']) {
                        $this->user->profile_update_email(trim($_POST['email']), $_POST['password']);
                    }
                    if ($_POST['new_password']) {
                        $this->user->profile_update_password($_POST['new_password'], $_POST['password']);
                    }
                }else {
                    header("Location: index.php?action=profile");
                    exit;
                }
            }
        } elseif (CommonController::is_logged_in() && isset($_SESSION['is_mod']) && $_SESSION['is_mod']) {
            $info = $this->user->profile_get_info_mod($name);
            if ($_POST) {
                $this->user->change_review_privilege($_POST['user_name'], $_POST['can_review']);
                header("Location: index.php?action=profile&user_name=" . $name);
                exit;
            }
        } else {
            $info = $this->user->profile_get_info($name);
        }

        include 'Views/User/profile.php';
    }

    public function logout()
    {
        if (CommonController::is_logged_in()) {
            $this->user->logout();
        }
        header("Location: index.php");
    }
}
