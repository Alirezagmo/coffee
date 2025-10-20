<?php include __DIR__ . "/../layout/header.php"; ?>
<h2 class="mb-3">ثبت‌ نام</h2>
<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">نام</label>
    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">ایمیل</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">رمز عبور</label>
    <input type="password" name="password" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">تکرار رمز عبور</label>
    <input type="password" name="confirm" class="form-control">
  </div>
  <div class="col-12">
    <button class="btn btn-success">ایجاد حساب</button>
    <a href="index.php?controller=auth&action=login" class="btn btn-link">حساب داری؟ ورود</a>
  </div>
</form>
<?php include __DIR__ . "/../layout/footer.php"; ?>