<?php
/**
 * Shopping Cart View
 * 
 * Displays the contents of the user's shopping cart including:
 * - List of items with quantities
 * - Item prices and totals
 * - Controls for updating quantities
 * - Empty cart message
 */

include __DIR__ . "/../layout/header.php"; 
?>

<h2 class="mb-3">سبد خرید</h2>

<?php if (empty($items)): ?>
    <div class="alert alert-info">سبد شما خالی است.</div>
<?php else: ?>
    <!-- Shopping Cart Table -->
    <table class="table">
        <thead>
            <tr>
                <th>محصول</th>
                <th>قیمت</th>
                <th>تعداد</th>
                <th>جمع</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Calculate totals while iterating
            $total = 0; 
            foreach ($items as $it): 
                $sum = $it['price'] * $it['quantity']; 
                $total += $sum; 
            ?>
                <tr>
                    <!-- Product Information -->
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="/images/<?= htmlspecialchars($it['image']) ?>" 
                                 alt="<?= htmlspecialchars($it['name']) ?>" 
                                 width="50" 
                                 class="rounded">
                            <div>
                                <div class="fw-bold"><?= htmlspecialchars($it['name']) ?></div>
                            </div>
                        </div>
                    </td>
                    
                    <!-- Unit Price -->
                    <td><?= number_format($it['price']) ?> تومان</td>
                    
                    <!-- Quantity Controls -->
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-outline-secondary" 
                               href="index.php?controller=cart&action=decrease&id=<?= $it['id'] ?>"
                               title="کاهش تعداد">-</a>
                            <span class="mx-2"><?= (int)$it['quantity'] ?></span>
                            <a class="btn btn-sm btn-outline-secondary" 
                               href="index.php?controller=cart&action=increase&id=<?= $it['id'] ?>"
                               title="افزایش تعداد">+</a>
                        </div>
                    </td>
                    
                    <!-- Line Total -->
                    <td class="text-success"><?= number_format($sum) ?> تومان</td>
                    
                    <!-- Item Actions -->
                    <td>
                        <a class="btn btn-sm btn-danger" 
                           href="index.php?controller=cart&action=remove&id=<?= $it['id'] ?>"
                           title="حذف از سبد">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">مجموع کل</th>
                <th class="text-success"><?= number_format($total) ?> تومان</th>
                <th>
                    <!-- Clear Cart Button -->
                    <a class="btn btn-sm btn-outline-danger" 
                       href="index.php?controller=cart&action=clear"
                       title="پاک‌سازی کامل سبد خرید"
                       onclick="return confirm('آیا از پاک کردن سبد خرید مطمئن هستید؟');">پاک‌سازی سبد</a>
                </th>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>
<?php include __DIR__ . "/../layout/footer.php"; ?>