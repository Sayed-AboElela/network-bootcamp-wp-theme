<?php

$main_menu = array(
	'theme_location' => 'main-menu',
	'menu_id'        => 'mian_menu',
	'container'      => false,
	'menu_class'     => 'navbar-nav main-menu',
);
?>
<?php //wp_nav_menu( $main_menu ); ?>


<nav class="navbar navbar-expand-lg ">
    <div class="container">
        <div class="main-logo">
            <a class="navbar-brand" href="#"><img src="assets/images/nike-1.png" alt=""></a>
        </div>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">

<!--            <ul class="navbar-nav main-menu">-->
<!--                <li class="nav-item active">-->
<!--                    <a class="nav-link" href="#">الرئيسية <span class="sr-only">(current)</span></a>-->
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    <a class="nav-link" href="#">من نحن</a>-->
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    <a class="nav-link" href="#">كورسات</a>-->
<!--                </li>-->
<!--                <li class="nav-item dropdown">-->
<!--                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"-->
<!--                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
<!--                        انظمة غذائية-->
<!--                    </a>-->
<!--                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">-->
<!--                        <a class="dropdown-item" href="#">Action</a>-->
<!--                        <a class="dropdown-item" href="#">Another action</a>-->
<!--                        <a class="dropdown-item" href="#">Something else here</a>-->
<!--                    </div>-->
<!--                </li>-->
<!--            </ul>-->
	        <?php wp_nav_menu( $main_menu ); ?>
            <div class="user-info">
                <a class="user-register" href="#">
                    تسجيل حساب جديد
                </a>
            </div>
            <ul class="social-icons">
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class=" fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
            </ul>
        </div>

    </div>
</nav>