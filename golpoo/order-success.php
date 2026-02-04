<?php
/**
 * Golpoo - Order Success Page
 */

require_once __DIR__ . '/config/database.php';

$pageTitle = 'অর্ডার সফল';

if (!isset($_SESSION['order_success'])) {
    redirect(SITE_URL);
}

$order = $_SESSION['order_success'];
unset($_SESSION['order_success']);

$paymentMethods = [
    'cod' => 'ক্যাশ অন ডেলিভারি',
    'bkash' => 'বিকাশ',
    'nagad' => 'নগদ',
    'rocket' => 'রকেট'
];

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; text-align: center;">
            <div style="width: 100px; height: 100px; background: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                <i class="fas fa-check" style="font-size: 3rem; color: white;"></i>
            </div>

            <h1 style="font-size: 2rem; margin-bottom: 1rem; color: var(--success);">অর্ডার সফল হয়েছে!</h1>

            <p style="font-size: 1.125rem; color: var(--gray-600); margin-bottom: 2rem;">
                আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমরা শীঘ্রই আপনার সাথে যোগাযোগ করব।
            </p>

            <div style="background: var(--gray-100); padding: 2rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; text-align: left;">
                    <div>
                        <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.25rem;">অর্ডার নম্বর</p>
                        <p style="font-weight: 700; font-size: 1.25rem; color: var(--primary);"><?php echo $order['order_number']; ?></p>
                    </div>
                    <div>
                        <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.25rem;">মোট মূল্য</p>
                        <p style="font-weight: 700; font-size: 1.25rem;"><?php echo formatPrice($order['total']); ?></p>
                    </div>
                    <div>
                        <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.25rem;">পেমেন্ট পদ্ধতি</p>
                        <p style="font-weight: 600;"><?php echo $paymentMethods[$order['payment_method']] ?? $order['payment_method']; ?></p>
                    </div>
                    <div>
                        <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.25rem;">স্ট্যাটাস</p>
                        <p><span class="status-badge status-pending">পেন্ডিং</span></p>
                    </div>
                </div>
            </div>

            <?php if ($order['payment_method'] !== 'cod'): ?>
            <div style="background: #fff3cd; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; text-align: left;">
                <h4 style="margin-bottom: 0.75rem;"><i class="fas fa-info-circle"></i> পেমেন্ট নির্দেশনা</h4>
                <p style="margin-bottom: 0.5rem;">অনুগ্রহ করে নিচের নম্বরে <?php echo formatPrice($order['total']); ?> সেন্ড মানি করুন:</p>

                <?php if ($order['payment_method'] === 'bkash'): ?>
                    <p><strong>বিকাশ নম্বর:</strong> <?php echo getSetting('bkash_number', '01700000000'); ?></p>
                <?php elseif ($order['payment_method'] === 'nagad'): ?>
                    <p><strong>নগদ নম্বর:</strong> <?php echo getSetting('nagad_number', '01800000000'); ?></p>
                <?php elseif ($order['payment_method'] === 'rocket'): ?>
                    <p><strong>রকেট নম্বর:</strong> <?php echo getSetting('rocket_number', '01900000000'); ?></p>
                <?php endif; ?>

                <p style="margin-top: 0.75rem; font-size: 0.875rem;">
                    <strong>রেফারেন্স:</strong> অর্ডার নম্বর (<?php echo $order['order_number']; ?>) উল্লেখ করুন
                </p>
            </div>
            <?php endif; ?>

            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">
                    <i class="fas fa-home"></i> হোমে যান
                </a>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">
                    <i class="fas fa-shopping-bag"></i> আরো শপিং করুন
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
