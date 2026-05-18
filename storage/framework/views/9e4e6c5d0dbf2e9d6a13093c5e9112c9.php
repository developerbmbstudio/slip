<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; padding: 8px 16px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; }
        h1 { color: #333; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/employees">Employees</a>
            <a href="/payslips">Payslips</a>
        </div>
        
        <h1>Add Employee</h1>
        
        <?php if($errors->any()): ?>
            <div class="error">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        
        <form action="/employees" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>Employee ID:</label>
                <input type="text" name="employee_id" required>
            </div>
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Bank Account:</label>
                <input type="text" name="bank_account" value="01-0123-0123456-012" required>
            </div>
            <div class="form-group">
                <label>Designation:</label>
                <input type="text" name="designation" required>
            </div>
            <div class="form-group">
                <label>Tax Code:</label>
                <input type="text" name="tax_code" value="XX" required>
            </div>
            <button type="submit">Save Employee</button>
            <a href="/employees">Cancel</a>
        </form>
    </div>
</body>
</html><?php /**PATH C:\Users\desig\payslip-system\resources\views/employees/create.blade.php ENDPATH**/ ?>