<?php
    session_start();
    include "db_conn.php";
    if (!isset($_SESSION['id'])) {
        redirect('login.php');
    }
    $user_id = $_SESSION['id'];
    if (isset($_POST['follow_user'])) {
        $friend_id = $_POST['follow_user'];
        if ($friend_id === $user_id) {
            echo "<script>alert('You cannot follow yourself')</script>";
            redirect('home.php');
        }
        // INSERT IGNORE + unique key on (userid, friendid) prevents duplicate follows
        $result = db_query($conn, "INSERT IGNORE INTO friends (userid, friendid) SELECT ?, id FROM users WHERE id=?", "ss", $user_id, $friend_id);
        if ($result) {
            redirect('home.php');
        }
        else {
            echo "some problem while following this user";
        }
    }
    if (isset($_POST['unfollow_user'])) {
        $friend_id = $_POST['unfollow_user'];
        $result = db_query($conn, "DELETE FROM `friends` WHERE userid=? and friendid=?", "ss", $user_id, $friend_id);
        if ($result) {
            redirect('home.php');
        }
        else {
            echo "some problem while unfollowing this user";
        }
    }
?>
