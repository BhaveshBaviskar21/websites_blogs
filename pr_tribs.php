<?php
    session_start();
    include "db_conn.php";
    if (!isset($_SESSION['id'])) {
        exit();
    }
    $id = $_SESSION['id'];
    $page = max(1, (int)($_POST['page_pr'] ?? 1));
    $limit = 5;
    $sub = ($page-1)*$limit;
    $result = db_query($conn, "SELECT pr_tribs.msgtext, pr_tribs.photo, userinfo.name, userinfo.id, userinfo.surname, userinfo.photo_user FROM pr_tribs JOIN friends ON pr_tribs.userid=friends.friendid JOIN userinfo ON userinfo.id=friends.friendid WHERE friends.userid=? ORDER BY pr_tribs.tstamp DESC, pr_tribs.msgid LIMIT ?, ?", "sii", $id, $sub, $limit);
    $data = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    foreach($data as $row){?>        
        <div class="pr_tribs_display_box">
            <div class="pr_tribs_header">
                <div class="user_photo">
                    <?php if(!$row['photo_user']){?>
                        <img src="def_prof.jpeg"/>
                    <?php } else{?>
                        <img src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row['photo_user']);?>" />
                    <?php }?>
                </div>
                <div class="username">
                    <a><?php echo e($row['name'])." ".e($row['surname']); ?></a>
                </div>
                <div class="show_more_info_pr_simple">
                    <form method="post" action="user_info_display.php">
                        <button type="submit" name="show_more" value="<?php echo e($row['id']); ?>">Show Profile</button>
                    </form>
                </div>
            </div>
            <div class="pr_tribs_text">
            <a><?php echo e($row['msgtext']); ?></a>
            </div>
            <div class="pb_trib_photo">
                <?php if($row['photo']){?>
                    <img src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row['photo']);?>" />
                <?php }?>
            </div>
        </div>
        <?php } ?>