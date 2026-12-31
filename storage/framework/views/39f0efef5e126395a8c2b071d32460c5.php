<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Holidays <?php echo e($year); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .holiday-table { width: 100%; border-collapse: collapse; }
        .holiday-table th, .holiday-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .holiday-table th { background-color: #f2f2f2; font-weight: bold; }
        .category { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .category-national { background-color: #e3f2fd; color: #1976d2; }
        .category-religious { background-color: #f3e5f5; color: #7b1fa2; }
        .category-company-specific { background-color: #e8f5e8; color: #388e3c; }
        .category-regional { background-color: #fff3e0; color: #f57c00; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Company Holidays - <?php echo e($year); ?></h1>
        <p>Generated on <?php echo e(date('F j, Y')); ?></p>
    </div>

    <table class="holiday-table">
        <thead>
            <tr>
                <th>Holiday Name</th>
                <th>Date</th>
                <th>Category</th>
                <th>Type</th>
                <th>Branches</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $holidays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $holiday): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($holiday->name); ?></td>
                <td>
                    <?php if($holiday->end_date && $holiday->start_date !== $holiday->end_date): ?>
                        <?php echo e(\Carbon\Carbon::parse($holiday->start_date)->format('M j, Y')); ?> - 
                        <?php echo e(\Carbon\Carbon::parse($holiday->end_date)->format('M j, Y')); ?>

                    <?php else: ?>
                        <?php echo e(\Carbon\Carbon::parse($holiday->start_date)->format('M j, Y')); ?>

                    <?php endif; ?>
                </td>
                <td>
                    <span class="category category-<?php echo e($holiday->category); ?>">
                        <?php echo e(ucfirst(str_replace('-', ' ', $holiday->category))); ?>

                    </span>
                </td>
                <td>
                    <?php if($holiday->is_half_day): ?> Half Day, <?php endif; ?>
                    <?php echo e($holiday->is_paid ? 'Paid' : 'Unpaid'); ?>

                    <?php if($holiday->is_recurring): ?>, Recurring <?php endif; ?>
                </td>
                <td>
                    <?php if($holiday->branches->count() > 0): ?>
                        <?php echo e($holiday->branches->pluck('name')->join(', ')); ?>

                    <?php else: ?>
                        All Branches
                    <?php endif; ?>
                </td>
                <td><?php echo e($holiday->description ?: '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php if($holidays->count() === 0): ?>
        <p style="text-align: center; margin-top: 50px; color: #666;">No holidays found for <?php echo e($year); ?>.</p>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\Users\Saubhagya\OneDrive\Desktop\OptiServe\HRM\resources\views/exports/holidays-pdf.blade.php ENDPATH**/ ?>