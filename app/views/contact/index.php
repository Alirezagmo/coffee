<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="hero text-center">
    <div class="container">
        <h1 class="mb-4 animate-in">تماس با ما</h1>
        <p class="lead mb-0 animate-in">ما مشتاقانه منتظر شنیدن نظرات شما هستیم</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-hover p-4">
                <form method="post" action="index.php?controller=contact" class="animate-in">
                    <div class="mb-4">
                        <label for="name" class="form-label">نام شما</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="email" class="form-label">ایمیل</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="message" class="form-label">پیام شما</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-5">ارسال پیام</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="row mt-5 pt-5 text-center">
        <div class="col-md-4 mb-4">
            <div class="p-4 shadow-hover rounded-3 animate-in">
                <i class="bi bi-geo-alt text-brand" style="font-size: 2rem;"></i>
                <h4 class="mt-3">آدرس</h4>
                <p class="text-muted">تهران، خیابان ولیعصر، پلاک ۱۲۳</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="p-4 shadow-hover rounded-3 animate-in">
                <i class="bi bi-telephone text-brand" style="font-size: 2rem;"></i>
                <h4 class="mt-3">تلفن</h4>
                <p class="text-muted">۰۲۱-۱۲۳۴۵۶۷۸</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="p-4 shadow-hover rounded-3 animate-in">
                <i class="bi bi-envelope text-brand" style="font-size: 2rem;"></i>
                <h4 class="mt-3">ایمیل</h4>
                <p class="text-muted">info@coffeeshop.com</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>