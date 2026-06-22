
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">


<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!-- TOP BAR -->

<div class="topbar">

<div class="container">

<div class="topbar-left">

<span>
📞 +91 9876543210
</span>

<span>
✉ info@naarishakti.org
</span>

</div>

<div class="topbar-right">

<a href="#">
Facebook
</a>

<a href="#">
Instagram
</a>

<a href="#">
YouTube
</a>

</div>

</div>

</div>

<!-- HEADER -->

<header class="site-header">

<div class="container">

<div class="header-wrapper">

<!-- LOGO -->

<div class="logo-area">

<?php

if(has_custom_logo()){

the_custom_logo();

}else{

?>

<a href="<?php echo esc_url(home_url()); ?>">

<?php bloginfo('name'); ?>

</a>

<?php } ?>

</div>

<!-- MOBILE TOGGLE -->

<button class="mobile-menu-btn"
id="mobile-menu-btn">

☰

</button>

<!-- NAVIGATION -->

<nav class="main-navigation"
id="main-navigation">

<?php

wp_nav_menu(array(

'theme_location' => 'primary-menu',

'container'      => false,

'menu_class'     => 'main-menu',

'fallback_cb'    => false

));

?>

</nav>

<!-- DONATE BUTTON -->

<div class="header-btn">

<a href="<?php echo esc_url(home_url('/donate')); ?>"

class="btn-primary">

Donate Now

</a>

</div>

</div>

</div>

</header>

