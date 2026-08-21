<?php $__env->startSection('content'); ?>
    <div class="edit-wrapper">

        <!-- Back -->
        <div class="mb-3">

            <a href="<?php echo e(route('students.index')); ?>" class="page-back">

                <i class="bi bi-arrow-left me-1"></i>

                Back to Students

            </a>

        </div>


        <!-- Card -->
        <div class="edit-card">

            <!-- Header -->
            <div class="form-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="header-icon">

                        <i class="bi bi-person-gear"></i>

                    </div>

                    <div>

                        <h3 class="fw-bold mb-1">
                            Edit Student
                        </h3>

                        <p class="mb-0 opacity-75">
                            Update the student's information below
                        </p>

                    </div>

                </div>

            </div>


            <!-- Form Body -->
            <div class="form-body">


                <!-- Current Student -->
                <div class="student-preview">

                    <div class="d-flex align-items-center">

                        <?php if($student->image): ?>
                            <img src="<?php echo e(asset('uploads/students/' . $student->image)); ?>" alt="<?php echo e($student->name); ?>"
                                class="student-image me-3">
                        <?php else: ?>
                            <div class="default-avatar me-3">

                                <i class="bi bi-person-fill"></i>

                            </div>
                        <?php endif; ?>


                        <div>

                            <small class="text-muted">
                                Editing student
                            </small>

                            <h5 class="fw-bold mb-0">
                                <?php echo e($student->name); ?>

                            </h5>

                            <small class="text-muted">
                                Student ID #<?php echo e($student->id); ?>

                            </small>

                        </div>

                    </div>

                </div>


                <!-- Validation Errors -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger mb-4">

                        <div class="d-flex">

                            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>

                            <div>

                                <strong>
                                    Please check the following:
                                </strong>

                                <ul class="mb-0 mt-2">

                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <?php echo e($error); ?>

                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </ul>

                            </div>

                        </div>

                    </div>
                <?php endif; ?>


                <!-- Form -->
                <form action="<?php echo e(route('students.update', $student)); ?>" method="POST">

                    <?php echo csrf_field(); ?>

                    <?php echo method_field('PUT'); ?>


                    <div class="row g-4">


                        <!-- Name -->
                        <div class="col-12">

                            <label for="name" class="form-label">

                                Student Name

                                <span class="required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-person"></i>

                                </span>

                                <input type="text" id="name" name="name"
                                    class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    value="<?php echo e(old('name', $student->name)); ?>" placeholder="Enter student name">

                            </div>

                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    <?php echo e($message); ?>


                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>


                        <!-- Email -->
                        <div class="col-md-6">

                            <label for="email" class="form-label">

                                Email

                                <span class="required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope"></i>

                                </span>

                                <input type="email" id="email" name="email"
                                    class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    value="<?php echo e(old('email', $student->email)); ?>" placeholder="student@example.com">

                            </div>

                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    <?php echo e($message); ?>


                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>


                        <!-- Phone -->
                        <div class="col-md-6">

                            <label for="phone" class="form-label">

                                Phone Number

                                <span class="required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-telephone"></i>

                                </span>

                                <input type="text" id="phone" name="phone"
                                    class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    value="<?php echo e(old('phone', $student->phone)); ?>" placeholder="Enter phone number">

                            </div>

                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    <?php echo e($message); ?>


                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>


                    <!-- Divider -->
                    <hr class="my-4">


                    <!-- Buttons -->
                    <div
                        class="d-flex justify-content-between
                                align-items-center
                                button-group
                                gap-2">

                        <a href="<?php echo e(route('students.index')); ?>" class="btn btn-cancel btn-modern">

                            <i class="bi bi-x-lg me-1"></i>

                            Cancel

                        </a>


                        <button type="submit" class="btn btn-update btn-modern">

                            <i class="bi bi-check2-circle me-1"></i>

                            Update Student

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Desktop\tpp-batch12\resources\views/students/edit.blade.php ENDPATH**/ ?>