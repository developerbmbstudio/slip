<!DOCTYPE html>
<html>
<head>
    <title>Payslip Details</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; padding: 8px 16px; }
        .btn { display: inline-block; padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
        .payslip { border: 2px solid #333; padding: 20px; margin-top: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; }
        .total { font-weight: bold; font-size: 18px; text-align: right; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/employees">Employees</a>
            <a href="/payslips">Payslips</a>
        </div>
        
        <div class="payslip">
            <div class="header">
                <h1>PAYSLIP</h1>
                <h3><?php echo e($payslip->employee->business_name ?? $payslip->employee->name); ?></h3>
                <p><?php echo e($payslip->employee->business_address ?? $payslip->employee->address); ?></p>
            </div>
            
            <div class="section">
                <h3>Employee Details</h3>
                <p><strong>Name:</strong> <?php echo e($payslip->employee->name); ?></p>
                <p><strong>Address:</strong> <?php echo e($payslip->employee->address); ?></p>
                <p><strong>Bank Account:</strong> <?php echo e($payslip->employee->bank_account); ?></p>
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
                    <strong>Total Amount: $<?php echo e(number_format($payslip->total_amount, 2)); ?></strong>
                </div>
            </div>
            
            <?php if($payslip->notes): ?>
            <div class="section">
                <h3>Notes</h3>
                <p><?php echo e($payslip->notes); ?></p>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="/payslips/<?php echo e($payslip->id); ?>/print" target="_blank" class="btn">Print Payslip</a>
            <a href="/payslips" class="btn">Back</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\desig\payslip-system\resources\views/payslips/show.blade.php ENDPATH**/ ?>