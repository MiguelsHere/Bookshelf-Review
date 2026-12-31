<?php
session_start();

include_once 'Config/Database.php';

include_once 'Controllers/UserController.php';
include_once 'Controllers/BookController.php';
include_once 'Controllers/ShelfController.php';

$database = new Database();
$db = $database->getConnection();

$userController = new UserController($db);
$bookController = new BookController($db);
$shelfController = new ShelfController($db);

$action = $_GET['action'] ?? "home";

if (isset($_SESSION['user_name'])) {
    $name = $_GET['user_name'] ?? $_SESSION['user_name'];
} else {
    $name = $_GET['user_name'] ?? "none";
}

$id = $_GET['id'] ?? "0";

$shelf = $_GET['shelf'] ?? "0";

switch ($action) {
    case "delete-review":
        $shelfController->delete_review_mod($shelf);
        break;
    case "see-review":
        $shelfController->see_review($shelf);
        break;
    case "review-list":
        $shelfController->list_reviews($id);
        break;
    case "my-shelf":
        $shelfController->my_shelf();
        break;
    case "review-book":
        $shelfController->review_book($id);
        break;
    case "book-list":
        $bookController->fetch_books();
        break;
    case "book":
        $bookController->edit_book($id);
        break;
    case "book-insert":
        $bookController->insert_book();
        break;
    case "profile-list":
        $userController->fetch_users();
        break;
    case "profile":
        $userController->profile($name);
        break;
    case "logout":
        $userController->logout();
        break;
    case "login":
        $userController->login();
        break;
    case "register":
        $userController->register();
        break;
    case "privacy":
        $userController->privacy();
        break;
    default:
    case "home":
        $shelfController->list_most_liked();
        break;
}
