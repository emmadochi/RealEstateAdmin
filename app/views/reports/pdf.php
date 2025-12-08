<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reports - <?php echo htmlspecialchars($roleLabel); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .metric-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .metric-label {
            font-weight: bold;
        }
        .metric-value {
            color: #333;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reports - <?php echo htmlspecialchars($section); ?></h1>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($roleLabel); ?></p>
        <p><strong>Period:</strong> <?php echo date('F d, Y', strtotime($startDate)); ?> to <?php echo date('F d, Y', strtotime($endDate)); ?></p>
        <p><strong>Generated:</strong> <?php echo htmlspecialchars($generatedAt); ?></p>
    </div>

    <!-- Statistics Section -->
    <div class="section">
        <div class="section-title">Key Statistics</div>
        
        <?php if (isset($stats['totals'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['totals'] as $key => $value): ?>
                        <?php if (is_numeric($value)): ?>
                            <tr>
                                <td><?php echo ucwords(str_replace('_', ' ', $key)); ?></td>
                                <td><?php echo number_format($value); ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (isset($stats['financial'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Financial Metric</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['financial'] as $key => $value): ?>
                        <tr>
                            <td><?php echo ucwords(str_replace('_', ' ', $key)); ?></td>
                            <td>
                                <?php 
                                if (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || 
                                    strpos($key, 'invoiced') !== false || strpos($key, 'outstanding') !== false) {
                                    echo '₦' . number_format($value, 2);
                                } else {
                                    echo number_format($value);
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (isset($stats['status_breakdown'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['status_breakdown'] as $key => $value): ?>
                        <tr>
                            <td><?php echo ucwords(str_replace('_', ' ', $key)); ?></td>
                            <td><?php echo number_format($value); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (isset($stats['my_stats'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>My Statistics</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['my_stats'] as $key => $value): ?>
                        <tr>
                            <td><?php echo ucwords(str_replace('_', ' ', $key)); ?></td>
                            <td><?php echo number_format($value); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Trends Section -->
    <?php if (!empty($trends['months']) && !empty($trends['data'])): ?>
    <div class="section">
        <div class="section-title">6-Month Trends</div>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <?php 
                    $firstData = $trends['data'][0] ?? [];
                    foreach ($firstData as $key => $value): 
                    ?>
                        <th><?php echo ucwords(str_replace('_', ' ', $key)); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trends['months'] as $index => $month): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($month); ?></strong></td>
                        <?php foreach ($trends['data'][$index] ?? [] as $key => $value): ?>
                            <td>
                                <?php 
                                if (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || strpos($key, 'payments') !== false) {
                                    echo '₦' . number_format($value, 2);
                                } else {
                                    echo number_format($value);
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p>This report was generated automatically by the Real Estate Admin Portal</p>
        <p>Report Period: <?php echo date('F d, Y', strtotime($startDate)); ?> - <?php echo date('F d, Y', strtotime($endDate)); ?></p>
    </div>
</body>
</html>

