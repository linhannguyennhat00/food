<?php $__env->startSection('content'); ?>
<div class="container section" style="max-width: 600px;">
    <h2>Thêm sản phẩm mới</h2>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('food.store')); ?>" class="food-form">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label>Tên sản phẩm *</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control <?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>">
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label>Danh mục *</label>
            <select name="category" class="form-control <?php echo e($errors->has('category') ? 'is-invalid' : ''); ?>">
                <option value="">-- Chọn danh mục --</option>
                <option value="Hoa quả" <?php echo e(old('category') == 'Hoa quả' ? 'selected' : ''); ?>>Hoa quả</option>
                <option value="Rau hữu cơ" <?php echo e(old('category') == 'Rau hữu cơ' ? 'selected' : ''); ?>>Rau hữu cơ</option>
                <option value="Thực phẩm khô" <?php echo e(old('category') == 'Thực phẩm khô' ? 'selected' : ''); ?>>Thực phẩm khô</option>
                <option value="Sản phẩm nổi bật" <?php echo e(old('category') == 'Sản phẩm nổi bật' ? 'selected' : ''); ?>>Sản phẩm nổi bật</option>
            </select>
            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label>Giá mới (VNĐ) *</label>
            <input type="text" name="price" value="<?php echo e(old('price')); ?>" class="form-control <?php echo e($errors->has('price') ? 'is-invalid' : ''); ?>">
            <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label>Giá cũ (VNĐ)</label>
            <input type="text" name="old_price" value="<?php echo e(old('old_price')); ?>" class="form-control <?php echo e($errors->has('old_price') ? 'is-invalid' : ''); ?>">
        </div>

        <div class="form-group">
            <label>Sodium</label>
            <input type="text" name="sodium" value="<?php echo e(old('sodium')); ?>" class="form-control" placeholder="10mg Sodium">
        </div>

        <div class="form-group">
            <label>Fiber</label>
            <input type="text" name="fiber" value="<?php echo e(old('fiber')); ?>" class="form-control" placeholder="2g Fiber">
        </div>

        <div class="form-group">
            <label>Vitamin C</label>
            <input type="text" name="vitamin_c" value="<?php echo e(old('vitamin_c')); ?>" class="form-control" placeholder="17mg Vitamin C">
        </div>

        <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image" value="<?php echo e(old('image')); ?>" class="form-control <?php echo e($errors->has('image') ? 'is-invalid' : ''); ?>">
        </div>

        <div class="form-group">
            <label>Mô tả *</label>
            <textarea name="description" class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>" rows="4"><?php echo e(old('description')); ?></textarea>
            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
        <a href="<?php echo e(route('food.index')); ?>" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.food', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/food/create.blade.php ENDPATH**/ ?>