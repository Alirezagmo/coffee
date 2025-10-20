<?php include __DIR__ . "/../layout/header.php"; ?>
<h2 class="mb-3">ورود</h2>
<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ایمیل</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">رمز عبور</label>
    <input type="password" name="password" class="form-control">
  </div>
  <div class="col-12">
    <button class="btn btn-primary">ورود</button>
    <a href="index.php?controller=auth&action=register" class="btn btn-link">حساب نداری؟ ثبت‌نام</a>
  </div>
</form>
<?php include __DIR__ . "/../layout/footer.php"; ?>