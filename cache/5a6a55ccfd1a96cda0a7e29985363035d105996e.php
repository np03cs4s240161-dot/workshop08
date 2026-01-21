

<?php $__env->startSection('title', 'Employee Database'); ?>

<?php $__env->startSection('content'); ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h3 style="font-weight: 600; color: var(--text-muted);">Current Staff</h3>
    <a href="index.php?action=create" class="btn-add">+ Add Employee</a>
</div>

<div class="employee-list">
    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="employee-card">
        <div class="employee-info">
            <strong><?php echo e($e['name']); ?></strong>
            <div class="employee-title"><?php echo e($e['title']); ?></div>
            
            <div class="skills-list">
                <?php $__currentLoopData = explode(',', $e['skills']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="skill-tag"><?php echo e(trim($skill)); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <div class="actions">
            <a href="index.php?action=edit&id=<?php echo e($e['id']); ?>">Edit Details</a>
            <a href="index.php?action=delete&id=<?php echo e($e['id']); ?>" class="delete-link" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if(empty($employees)): ?>
<div style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <p>No employees found. Start by adding one!</p>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Week8WorkshopFullStackDevelopment\app\views/employee/index.blade.php ENDPATH**/ ?>