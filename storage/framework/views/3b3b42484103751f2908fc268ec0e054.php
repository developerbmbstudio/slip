<!DOCTYPE html>
<html>
<head>
    <title>Print Payslip</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .payslip { max-width: 800px; margin: 0 auto; border: 2px solid #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; }
        .total { font-weight: bold; font-size: 18px; text-align: right; margin-top: 20px; }
        @media print {
            .no-print { display: none; }
            .payslip { border: none; }
        }
    </style>
</head>
<body>
    <div class="payslip">
        <div class="header">
            <h1>PAYSLIP</h1>
            <h3><?php echo e($payslip->employee->business_name ?? $payslip->employee->name); ?></h3>
            <p><?php echo e($payslip->employee->business_address ?? $payslip->employee->address); ?></p>
        </div>
        
        <div class="section">
            <h3>Employee Details</h3>
            <p><strong>Name:</strong> <?php echo e($payslip->employee->name); ?></p>
            <p><strong>Designation:</strong> <?php echo e($payslip->employee->designation); ?></p>
            <p><strong>Tax Code:</strong> <?php echo e($payslip->employee->tax_code); ?></p>
            <p><strong>Period End:</strong> <?php echo e(date('d/m/Y', strtotime($payslip->period_end))); ?></p>
        </div>
        
        <div class="section">
            <h3>Payments</h3>
            <table border="1" cellpadding="10" cellspacing="0">
                <tr style="background: #f0f0f0;">
                    <th>Type</th>
                    <th>Rate</th>
                    <th>Hours</th>
                    <th>Amount</th>
                </tr>
                <tr>
                    <td><?php echo e($payslip->payment_type); ?></td>
                    <td>$<?php echo e(number_format($payslip->rate, 2)); ?></td>
                    <td><?php echo e(number_format($payslip->hours, 2)); ?></td>
                    <td>$<?php echo e(number_format($payslip->ordinary_pay, 2)); ?></td>
                </tr>
            </table>
            <div class="total">
                <strong>Total Ordinary Payment: $<?php echo e(number_format($payslip->total_amount, 2)); ?></strong>
            </div>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print();">Print / Save as PDF</button>
        <button onclick="window.close();">Close</button>
    </div>
    
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
<?php /**PATH C:\Users\desig\payslip-system\resources\views/payslips/print.blade.php ENDPATH**/ ?>