
</main>
</main>
<footer class="footer-navy">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <h5 class="fw-bold text-white mb-3">study online</h5>
        <p class="small">Online Magánóra Foglaló Rendszer. Foglalj órát a legjobb tanároktól másodpercek alatt.</p>
        <div class="footer-social-icons">
          <a href="#" class="social-circle"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-circle"><i class="bi bi-twitter"></i></a>
          <a href="#" class="social-circle"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-circle"><i class="bi bi-pinterest"></i></a>
        </div>
      </div>
      <div class="col-md-3">
        <h5>Company</h5>
        <ul>
          <li><a href="<?= url('/') ?>">Rólunk</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="<?= url('/teachers.php') ?>">Tanárok</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Help</h5>
        <ul>
          <li><a href="#">Contact us</a></li>
          <li><a href="#">Sitemap</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Language</h5>
        <div class="mb-2">
          <select class="form-select form-select-sm bg-dark border-secondary text-white" style="--bs-bg-opacity: .15;">
            <option>🇭🇺 Magyar</option>
            <option>🇺🇸 English</option>
          </select>
        </div>
        <h5>Currency</h5>
        <div>
          <select class="form-select form-select-sm bg-dark border-secondary text-white" style="--bs-bg-opacity: .15;">
            <option>Euro (€)</option>
            <option>RSD (din.)</option>
          </select>
        </div>
      </div>
    </div>
    <div class="footer-divider"></div>
    <div class="text-center small">
      Copyright &copy; <?= date('Y') ?>. All Rights Reserved.
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('/assets/js/main.js') ?>"></script>
</body>
</html>
