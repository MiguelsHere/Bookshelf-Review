<?php

class Common
{
    static function log_error(string $text, string $logArea): void
    {
        $path = "Logs/" . " " . date('d-m-Y') . " " . $logArea . ".txt";
        $info = "[" . date('H:i:s') . "] " . $text . "\n";
        error_log($info, 3, $path);
    }

    static function is_mod($conn): bool
    {
        if (isset($_SESSION['is_mod'])) {
            try {
                $query = "SELECT is_mod FROM user WHERE user_id = :user_id";

                $stmt = $conn->prepare($query);

                $stmt->bindParam(":user_id", $_SESSION['user_id']);

                $stmt->execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row && $row['is_mod'] == 1) {
                    return true;
                }
            } catch (PDOException $e) {
                self::log_error($e->getMessage(), 'Model-Common');
                return false;
            }
        }

        return false;
    }
}
