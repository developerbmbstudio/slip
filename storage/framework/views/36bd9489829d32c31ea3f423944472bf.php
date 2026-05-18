<!DOCTYPE html>
<html>
<head>
    <title>Generate Payslip</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; padding: 8px 16px; }
        .nav a:hover { background: #555; border-radius: 4px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #45a049; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/employees">Employees</a>
            <a href="/payslips">Payslips</a>
        </div>
        
        <h1>Generate Payslip</h1>
        
        <form action="/payslips" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="form-group">
                <label>Select Employee:</label>
                <select name="employee_id" required>
                    <option value="">Select an employee...</option>
                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php echo e(isset($selectedEmployee) && $selectedEmployee->id == $emp->id ? 'selected' : ''); ?>>
                            <?php echo e($emp->employee_id); ?> - <?php echo e($emp->name); ?> (<?php echo e($emp->designation); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Period End Date:</label>
                <input type="date" name="period_end" value="<?php echo e(date('Y-m-d')); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Payment Type:</label>
                <input type="text" name="payment_type" value="Salary" required>
            </div>
            
            <div class="form-group">
                <label>Rate ($ per hour):</label>
                <input type="number" step="0.01" name="rate" value="25.00" required>
            </div>
            
            <div class="form-group">
                <label>Hours Worked:</label>
                <input type="number" step="0.01" name="hours" value="80" required>
            </div>
            
            <div class="form-group">
                <label>Ordinary Pay (Total Amount):</label>
                <input type="number" step="0.01" name="ordinary_pay" value="2000.00" required>
            </div>
            
            <div class="form-group">
                <label>Notes (Optional):</label>
                <textarea name="notes" rows="3" placeholder="Any additional notes..."></textarea>
            </div>
            
            <button type="submit">Generate Payslip</button>
            <a href="/payslips" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\Users\desig\payslip-system\resources\views/payslips/create.blade.php ENDPATH**/ ?>