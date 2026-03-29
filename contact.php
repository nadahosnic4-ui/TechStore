<?php include'config.php';$page_title='تواصل معنا';include'includes/header.php';?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white text-center py-4">
                    <h3><i class="fas fa-envelope me-3"></i>تواصل معنا</h3>
                    <p class="mb-0 opacity-90">لديك أسئلة؟ نحن هنا للمساعدة!</p>
                </div>
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <h5><i class="fas fa-map-marker-alt text-info me-2"></i>عنواننا</h5>
                            <p class="text-muted">شارع التكنولوجيا، مدينة المستقبل<br>القاهرة، مصر</p>
                            <h5 class="mt-4"><i class="fas fa-phone text-info me-2"></i>هاتف</h5>
                            <p><a href="tel:+20123456789" class="text-decoration-none">+20 123 456 789</a></p>
                            <h5 class="mt-4"><i class="fas fa-envelope text-info me-2"></i>بريد إلكتروني</h5>
                            <p><a href="mailto:info@techstore.com" class="text-decoration-none">info@techstore.com</a></p>
                        </div>
                        <div class="col-lg-6">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">الاسم الكامل</label>
                                    <input type="text" class="form-control" placeholder="اسمك الكامل">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" placeholder="your@email.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">الموضوع</label>
                                    <input type="text" class="form-control" placeholder="موضوع الرسالة">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">الرسالة</label>
                                    <textarea class="form-control" rows="5" placeholder="اكتب رسالتك هنا..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-info btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>