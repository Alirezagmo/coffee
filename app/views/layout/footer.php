</div> <!-- container -->
 
<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <h5 class="footer-title">قهوه‌خانه</h5>
                <p>ما با افتخار، بهترین قهوه‌های دنیا را با عشق برای شما سرو می‌کنیم.</p>
                <div class="footer-social">
                    <a href="#" aria-label="اینستاگرام"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="تلگرام"><i class="bi bi-telegram"></i></a>
                    <a href="#" aria-label="واتس‌اپ"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">دسترسی سریع</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-decoration-none text-muted">صفحه اصلی</a></li>
                    <li class="mb-2"><a href="index.php?controller=blog" class="text-decoration-none text-muted">وبلاگ</a></li>
                    <li class="mb-2"><a href="index.php?controller=contact" class="text-decoration-none text-muted">تماس با ما</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">ساعات کار</h5>
                <ul class="list-unstyled">
                    <li class="mb-2 text-muted">شنبه تا چهارشنبه: ۸ صبح تا ۹ شب</li>
                    <li class="mb-2 text-muted">پنجشنبه: ۹ صبح تا ۸ شب</li>
                    <li class="mb-2 text-muted">جمعه: ۱۰ صبح تا ۶ عصر</li>
                </ul>
            </div>
            
            <div class="col-lg-3">
                <h5 class="footer-title">خبرنامه</h5>
                <p class="text-muted">برای اطلاع از آخرین تخفیف‌ها عضو شوید</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="ایمیل شما">
                    <button class="btn btn-primary">عضویت</button>
                </div>
            </div>
        </div>
        
        <div class="border-top mt-5 pt-4 text-center">
            <p class="mb-0 text-muted">تمامی حقوق برای قهوه‌خانه محفوظ است &copy; <?= date('Y') ?></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
        document.querySelector('.navbar').classList.add('scrolled');
    } else {
        document.querySelector('.navbar').classList.remove('scrolled');
    }
});

// Initialize animations
function handleAnimations() {
    const elements = document.querySelectorAll('.animate-in:not(.shown)');
    elements.forEach(element => {
        if (element.getBoundingClientRect().top < window.innerHeight * 0.9) {
            element.classList.add('shown');
        }
    });
}

window.addEventListener('scroll', handleAnimations);
window.addEventListener('load', handleAnimations);
</script>
</body>
</html>