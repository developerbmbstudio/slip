<!DOCTYPE html>
<html>
<head>
    <title>Payslips</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; padding: 8px 16px; }
        .btn { display: inline-block; padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
        .btn-blue { background: #2196F3; }
        .btn-red { background: #f44336; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2196F3; color: white; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/employees">Employees</a>
            <a href="/payslips">Payslips</a>
        </div>
        
        <h1>Payslips</h1>
        
        <?php if(session('success')): ?>
            <div class="success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        
        <a href="/payslips/create" class="btn">+ Generate New Payslip</a>
        
        <?php if(count($payslips) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Period End</th>
                    <th>Payment Type</th>
                    <th>Hours</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payslips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payslip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($payslip->employee->name); ?></td>
                    <td><?php echo e(date('d/m/Y', strtotime($payslip->period_end))); ?></td>
                    <td><?php echo e($payslip->payment_type); ?></td>
                    <td><?php echo e(number_format($payslip->hours, 2)); ?></td>
                    <td>$<?php echo e(number_format($payslip->total_amount, 2)); ?></td>
                    <td>
                        <a href="/payslips/<?php echo e($payslip->id); ?>" class="btn-blue" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="/payslips/<?php echo e($payslip->id); ?>/print" target="_blank" class="btn" style="padding: 5px 10px; font-size: 12px;">Print</a>
                        <form action="/payslips/<?php echo e($payslip->id); ?>" method="POST" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-red" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Delete this payslip?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No payslips found. Generate one!</p>
        <?php endif; ?>
    </div>
</body>
</html><?php /**PATH C:\Users\desig\payslip-system\resources\views/payslips/index.blade.php ENDPATH**/ ?>