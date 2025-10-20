<?php include __DIR__ . "/../layout/header.php"; ?>
<div class="row">
  <div class="col-md-6">
  <img src="images/<?= htmlspecialchars($product['image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
  </div>
  <div class="col-md-6">
    <h2><?= htmlspecialchars($product['name']) ?></h2>
    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    <p class="text-success h5"><?= number_format($product['price']) ?> تومان</p>
    <a href="index.php?controller=cart&action=add&id=<?= $product['id'] ?>" class="btn btn-primary">افزودن به سبد</a>
  </div>
</div>
<?php include __DIR__ . "/../layout/footer.php"; ?>