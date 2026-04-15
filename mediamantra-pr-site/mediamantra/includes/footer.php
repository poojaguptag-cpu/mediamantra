<?php
/**
 * footer.php — Site Footer
 * Include at the bottom of every page, before </body>.
 */
?>

<!-- ── Site Footer ── -->
<footer class="site-footer" id="footer">
  <div class="container">

    <!-- Footer Top -->
    <div class="footer-top">

      <!-- Brand -->
      <div class="footer-brand">
        <a href="index.php" class="nav-logo" aria-label="Media Mantra Home">
          <div class="logo-mark">M</div>
          <span class="logo-text">Media <span>Mantra</span></span>
        </a>
        <p>India's most strategic corporate communications partner — shaping perceptions, driving narratives, and building legacies since 2005.</p>
        <div class="footer-socials">
          <a href="#" class="social-link" aria-label="LinkedIn">in</a>
          <a href="#" class="social-link" aria-label="Twitter">𝕏</a>
          <a href="#" class="social-link" aria-label="Instagram">ig</a>
          <a href="#" class="social-link" aria-label="YouTube">▶</a>
          <a href="#" class="social-link" aria-label="Facebook">f</a>
        </div>
      </div>

      <!-- Services Links -->
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="#services">Corporate Communications</a></li>
          <li><a href="#services">Media Relations</a></li>
          <li><a href="#services">Crisis Management</a></li>
          <li><a href="#services">Digital PR &amp; SEO</a></li>
          <li><a href="#services">Brand Strategy</a></li>
          <li><a href="#services">Event Management</a></li>
        </ul>
      </div>

      <!-- Company Links -->
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#about">About Us</a></li>
          <li><a href="#highlights">Case Studies</a></li>
          <li><a href="#testimonials">Testimonials</a></li>
          <li><a href="#">Newsroom</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="footer-col">
        <h4>PR Insights</h4>
        <p style="font-size:0.82rem;color:rgba(255,255,255,0.45);margin-bottom:16px;line-height:1.6;">
          Get our monthly PR & communications digest — strategy, trends, and real-world insights.
        </p>
        <div class="footer-newsletter">
          <input type="email" placeholder="your@email.com" aria-label="Email for newsletter" />
          <button type="button">Subscribe</button>
        </div>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Media Mantra Communications Pvt. Ltd. All rights reserved.</p>
      <div class="footer-bottom-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Cookie Policy</a>
      </div>
    </div>

  </div>
</footer>

<!-- Scroll-to-top -->
<button id="scroll-top" aria-label="Scroll to top">&#8593;</button>

<!-- Scripts -->
<script src="assets/js/main.js"></script>
</body>
</html>
