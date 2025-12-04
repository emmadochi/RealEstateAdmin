<?php
$pageTitle = 'Accounting Dashboard';
$pageSubtitle = 'Financial overview and payment tracking';
?>

<!-- Statistics Widgets -->
<div class="row clearfix">
    <?php
    partial('components/cards/widget-card', [
        'title' => 'Total Invoices',
        'value' => $stats['total_invoices'] ?? 0,
        'subtitle' => 'All invoices generated',
        'progress' => null,
        'progressColor' => 'blue',
        'link' => '/accounting/invoices'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Pending Payments',
        'value' => $stats['pending_payments'] ?? 0,
        'subtitle' => 'Awaiting payment',
        'progress' => null,
        'progressColor' => 'amber',
        'link' => '/accounting/invoices?status=pending'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Total Revenue',
        'value' => '₦' . number_format($stats['total_revenue'] ?? 0, 2),
        'subtitle' => 'Total revenue collected',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/accounting/payments'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Overdue Invoices',
        'value' => $stats['overdue_invoices'] ?? 0,
        'subtitle' => 'Past due date',
        'progress' => null,
        'progressColor' => 'parpl',
        'link' => '/accounting/invoices?status=overdue'
    ]);
    ?>
</div>

