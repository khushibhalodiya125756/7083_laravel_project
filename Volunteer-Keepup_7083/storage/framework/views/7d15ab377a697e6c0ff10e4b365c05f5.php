<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($subject ?? 'Volunteer Keepup Notification'); ?></title>
</head>
<body style="margin:0;padding:24px;background-color:#0b1120;color:#e2e8f0;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#111827;border:1px solid #1e293b;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="padding:20px 24px;background:linear-gradient(135deg,#0891b2,#059669);color:#ffffff;">
                <h1 style="margin:0;font-size:20px;">Volunteer Keepup</h1>
                <p style="margin:4px 0 0;font-size:12px;opacity:0.9;">Volunteer Operations &amp; Community Network</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;line-height:1.6;font-size:14px;">
                <?php echo $__env->yieldContent('content'); ?>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 24px;background:#0f172a;color:#94a3b8;font-size:12px;border-top:1px solid #1e293b;">
                This automated notification was sent by Volunteer Keepup.
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/emails/layout.blade.php ENDPATH**/ ?>