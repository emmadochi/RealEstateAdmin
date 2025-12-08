<?php
$payment = $payment ?? [];
$invoiceNumber = htmlspecialchars($payment['invoice_number'] ?? '');
$clientName = htmlspecialchars($payment['client_name'] ?? '');
$clientEmail = htmlspecialchars($payment['client_email'] ?? '');
$clientPhone = htmlspecialchars($payment['client_phone'] ?? '');
$paymentDate = !empty($payment['payment_date']) ? date('M d, Y', strtotime($payment['payment_date'])) : '';
$amount = number_format((float) ($payment['amount'] ?? 0), 2);
$method = strtoupper(str_replace('_', ' ', $payment['method'] ?? ''));
$recordedBy = htmlspecialchars($payment['recorded_by_name'] ?? '');
$generatedAt = date('M d, Y H:i');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt <?php echo $invoiceNumber; ?></title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .section { margin-bottom: 16px; }
        .section h3 { margin-bottom: 8px; font-size: 14px; border-bottom: 1px solid #e5e5e5; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 6px 0; }
        .summary { background: #f6f6f6; padding: 12px; border-radius: 4px; }
        .summary strong { font-size: 16px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payment Receipt</h1>
        <p>Invoice #: <?php echo $invoiceNumber; ?></p>
    </div>

    <div class="section">
        <h3>Client Information</h3>
        <table>
            <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo $clientName; ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo $clientEmail; ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?php echo $clientPhone; ?></td>
            </tr>
        </table>
    </div>

    <div class="section summary">
        <table>
            <tr>
                <td><strong>Amount Paid:</strong></td>
                <td><strong>₦<?php echo $amount; ?></strong></td>
            </tr>
            <tr>
                <td>Payment Date:</td>
                <td><?php echo $paymentDate; ?></td>
            </tr>
            <tr>
                <td>Method:</td>
                <td><?php echo $method; ?></td>
            </tr>
            <?php if (!empty($payment['reference_number'])): ?>
            <tr>
                <td>Reference:</td>
                <td><?php echo htmlspecialchars($payment['reference_number']); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="section">
        <h3>Recorded By</h3>
        <p><?php echo $recordedBy; ?></p>
    </div>

    <p style="font-size: 10px; color: #777;">
        Generated on <?php echo $generatedAt; ?>. Thank you for your business.
    </p>
</body>
</html>




























