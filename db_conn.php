<?php
    // Database settings can be overridden with environment variables.
    $dbhost = getenv("DB_HOST") ?: "172.17.0.3";
    $dbname = getenv("DB_NAME") ?: "trib_db";
    $dbuser = getenv("DB_USER") ?: "root";
    $dbpass = getenv("DB_PASS") !== false ? getenv("DB_PASS") : "root";

    // Return false on errors (the pages check results) instead of throwing.
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
    if(!$conn){
        die("could not connect:".mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");

    if (!function_exists('db_query')) {
        /**
         * Run a prepared statement.
         * Returns a mysqli_result for SELECT queries, true for successful writes, false on error.
         * Example: db_query($conn, "SELECT * FROM users WHERE id=?", "s", $id)
         */
        function db_query($conn, $sql, $types = "", ...$params) {
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                return false;
            }
            if ($types !== "") {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }
            if (!mysqli_stmt_execute($stmt)) {
                return false;
            }
            $result = mysqli_stmt_get_result($stmt);
            if ($result === false) {
                return mysqli_stmt_errno($stmt) === 0;
            }
            return $result;
        }

        /** Escape a value for safe output in HTML. */
        function e($value) {
            return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        }

        /** Redirect with JavaScript and stop running the page. */
        function redirect($url) {
            echo "<script>window.location.href ='" . e($url) . "'</script>";
            exit();
        }
    }
?>
