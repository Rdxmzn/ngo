<!-- NEWSLETTER SECTION -->

<section class="newsletter-section">

<div class="container">

<div class="newsletter-wrapper">

<div class="newsletter-content">

<h2>
Stay Connected With Us
</h2>

<p>
Get updates about our events, campaigns and activities.
</p>

</div>

<div class="newsletter-form">

<form action="#" method="post">
<?php wp_nonce_field("naari_newsletter","naari_nonce"); ?>

<input type="email"
placeholder="Enter Your Email">

<button type="submit">

Subscribe

</button>

</form>

</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="site-footer">

<div class="container">

<div class="footer-grid">

<!-- ABOUT -->

<div class="footer-column">

<h3>
Naari Shakti Ekta Samiti
</h3>

<p>

Empowering women through
education, healthcare,
skill development and social support.

</p>

</div>

<!-- QUICK LINKS -->

<div class="footer-column">

<h3>
Quick Links
</h3>

<?php

wp_nav_menu(array(
'theme_location'=>'footer-menu',
'container'=>false
));

?>

</div>

<!-- CONTACT -->

<div class="footer-column">

<h3>
Contact Us
</h3>

<p>
📍 Muzaffarnagar, Uttar Pradesh
</p>

<p>
📞 +91 9876543210
</p>

<p>
✉ info@naarishakti.org
</p>

<div class="footer-social">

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

</div>

</footer>

<!-- COPYRIGHT -->

<div class="copyright-area">

<div class="container">

<p>

© <?php echo date('Y'); ?>

<?php bloginfo('name'); ?>

All Rights Reserved.

</p>

</div>

</div>

<!-- WHATSAPP FLOATING BUTTON -->

<a href="https://wa.me/919876543210"
target="_blank"
class="whatsapp-btn">

💬

</a>

<?php wp_footer(); ?>

</body>
</html>
