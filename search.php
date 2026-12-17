<?php
    include "index.php";
    if (isset($_POST['submit']) && !empty($_POST['Search_bar_friends'])) {
        // "John" searches both name and surname; "John Smith" searches name=John, surname=Smith
        $parts = preg_split('/\s+/', trim($_POST['Search_bar_friends']), 2);
        $n_sear1 = $parts[0];
        $n_sear2 = $parts[1] ?? $parts[0];
        $result = db_query($conn, "SELECT * FROM userinfo WHERE name like ? or surname like ?", "ss", "%".$n_sear1."%", "%".$n_sear2."%");
    } else {
        redirect('main.php');
    }
?>
<html>
    <head>
        <title>Search page</title>
    </head>
    <body>
        <div id="main_div">
            <div id="left_nav">
                <?php if(isset($_SESSION['id'])) { 
                    $id = $_SESSION['id'];
                    $result_small = db_query($conn, "SELECT * FROM userinfo WHERE id=?", "s", $id);
                    if(!(mysqli_num_rows($result_small) > 0)){
                        redirect('userform.php');
                    } 
                    else {
                        $row_small = mysqli_fetch_assoc($result_small);
                    }?>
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
                <?php }?>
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
                <?php if (isset($_SESSION['id'])) { ?>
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
                <?php }?>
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
                <?php if (isset($_SESSION['id'])) { ?>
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
                <?php }?>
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
                                    <form method="post" action="user_info_display.php">
                                        <button type="submit" name="show_more" value="<?php echo e($row['id']); ?>">Show Profile</button>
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