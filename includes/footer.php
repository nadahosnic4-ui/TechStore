    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-store text-warning me-2"></i>TechStore
                    </h5>
                    <p class="text-light opacity-75">
                        أفضل المنتجات التقنية بأحدث الأسعار. نحن هنا لنقدم لك أفضل تجربة تسوق.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f fs-4"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram fs-4"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter fs-4"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-whatsapp fs-4"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning">روابط سريعة</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none opacity-75">الرئيسية</a></li>
                        <li><a href="products.php" class="text-light text-decoration-none opacity-75">المنتجات</a></li>
                        <li><a href="cart.php" class="text-light text-decoration-none opacity-75">سلة المشتريات</a></li>
                        <li><a href="about.php" class="text-light text-decoration-none opacity-75">من نحن</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning">خدماتنا</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-shipping-fast text-warning me-2"></i>
                            <span class="text-light opacity-75">شحن مجاني</span>
                        </li>
                        <li><i class="fas fa-undo text-warning me-2"></i>
                            <span class="text-light opacity-75">إرجاع 30 يوم</span>
                        </li>
                        <li><i class="fas fa-headset text-warning me-2"></i>
                            <span class="text-light opacity-75">دعم 24/7</span>
                        </li>
                        <li><i class="fas fa-credit-card text-warning me-2"></i>
                            <span class="text-light opacity-75">دفع آمن</span>
                        </li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning">تواصل معنا</h6>
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt text-warning me-2"></i>
                        <span class="text-light opacity-75">القاهرة، مصر</span>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-phone text-warning me-2"></i>
                        <span class="text-light opacity-75">+20 123 456 7890</span>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-envelope text-warning me-2"></i>
                        <span class="text-light opacity-75">info@techstore.com</span>
                    </div>
                </div>
            </div>

            <hr class="my-4 opacity-25">

            <!-- Copyright -->
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light opacity-75">
                        © 2024 TechStore. جميع الحقوق محفوظة.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <img src="https://img.icons8.com/color/96/000000/visa.png" alt="طرق الدفع" height="30" class="img-fluid">
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Smooth scrolling للروابط
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
    </body>

    </html>