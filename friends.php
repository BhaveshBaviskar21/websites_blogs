<?php
    include "index.php";
    if(!isset($_SESSION['id'])){
        redirect('main.php');
    } 
    else{
        $id = $_SESSION['id'];
        $result_small = db_query($conn, "SELECT * FROM userinfo WHERE id=?", "s", $id);
        $row_small = mysqli_fetch_assoc($result_small);
        if(!(mysqli_num_rows($result_small) > 0)){
            redirect('userform.php');
        } 
        else {
            $result = db_query($conn, "SELECT * from userinfo,friends where friends.userid=? and userinfo.id=friends.friendid", "s", $id);
        }
    }
?>
<html>
    <head>
        <title>Main page</title>
    </head>
    <body>
        <div id="main_div">
            <div id="left_nav">
                <div class="small_user_info_for_easy">
                    <div class="small_user_profile_photo">
                        <?php if(!$row_small['photo_user']){?>
                            <img src="def_prof.jpeg"/>
                        <?php } 
                            else{?>
                            <img src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row_small['photo_user']);?>" />
                        <?php }?>
                    </div>
                    <div class="small_user_profile_name_surname">
                        <a><?php echo e($row_small['name'])." ".e($row_small['surname']); ?></a>
                    </div>
                </div>
                <ul>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">home</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="home.php">Home</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">manage_search</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="manage.php">Manage trib</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">person</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="user.php">User</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">group</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="friends.php">Follow</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">edit_square</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="tribs_insert.php">Create trib</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                <li>
                    <div class="nav__box">
                        <div class="nav__iconBox">
                            <i class="material-symbols-outlined">logout</i>
                        </div>
                        <div class="nav__text_box">
                            <a href="logout.php">Log out</a>
                            </div>
    			        <div class="clr"></div>
                    </div>
                </li>
                </ul>
            </div>
            <div id="main">
            </div>
            <div id="right_nav">
                <?php 
                    if($result){
                        foreach($result as $row){?>
                            <div class="sear_display_box">
                                <div class="sear_user_photo">
                                    <?php if(!$row['photo_user']){?>
                                        <img src="def_prof.jpeg"/>
                                    <?php } 
                                        else{?>
                                        <img src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row['photo_user']);?>" />
                                    <?php }?>
                                </div>
                                <div class="sear_user_name">
                                    <a><?php echo e($row['name'])." ".e($row['surname']); ?></a>
                                </div>
                                <div class="sear_more_info">
                                    <form method="post" action="follow_user.php">
                                        <button type="submit" name="unfollow_user" value="<?php echo e($row['id']); ?>">Un-Follow</button>
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                    }
                ?>
            </div>
        </div>        
        <script src="scroll.js"></script>
    </body>
</html>