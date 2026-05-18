<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; padding: 8px 16px; }
        .nav a:hover { background: #555; border-radius: 4px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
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
        
        <h1>Edit Employee</h1>
        
        <form action="/employees/<?php echo e($employee->id); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="form-group">
                <label>Employee ID:</label>
                <input type="text" name="employee_id" value="<?php echo e($employee->employee_id); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo e($employee->name); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" rows="3" required><?php echo e($employee->address); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Bank Account:</label>
                <input type="text" name="bank_account" value="<?php echo e($employee->bank_account); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Designation:</label>
                <input type="text" name="designation" value="<?php echo e($employee->designation); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Tax Code:</label>
                <input type="text" name="tax_code" value="<?php echo e($employee->tax_code); ?>" required>
            </div>
            
            <button type="submit">Update Employee</button>
            <a href="/employees" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html><?php /**PATH C:\Users\desig\payslip-system\resources\views/employees/edit.blade.php ENDPATH**/ ?>