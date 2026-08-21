@extends('layouts.app')
@section('content')
    <div class="page-wrapper">


        <!-- Page Header -->

        <div class="page-header mb-4">

            <div
                class="d-flex
                        flex-column flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="header-icon">

                        <i class="bi bi-person-badge-fill"></i>

                    </div>

                    <div>

                        <h2 class="fw-bold mb-1">
                            Create Instructor
                        </h2>

                        <p class="mb-0 opacity-75">
                            Add a new instructor to your system
                        </p>

                    </div>

                </div>


                <a href="{{ route('instructors.index') }}" class="btn back-btn">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back to Instructors

                </a>

            </div>

        </div>


        <!-- Form Card -->

        <div class="form-card">


            <!-- Card Header -->

            <div class="form-card-header">

                <h5 class="fw-bold mb-1">

                    <i class="bi bi-person-vcard text-primary me-2"></i>

                    Instructor Information

                </h5>

                <small class="text-muted">

                    Enter the instructor's contact and profile information

                </small>

            </div>


            <!-- Form Body -->

            <div class="form-card-body">


                <!-- Validation Errors -->

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">

                        <div class="d-flex">

                            <i class="bi bi-exclamation-triangle-fill fs-5 me-2">
                            </i>

                            <div>

                                <strong>
                                    Please fix the following errors:
                                </strong>

                                <ul class="mb-0 mt-2">

                                    @foreach ($errors->all() as $error)
                                        <li>
                                            {{ $error }}
                                        </li>
                                    @endforeach

                                </ul>

                            </div>

                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>

                    </div>
                @endif


                <!-- Form -->

                <form action="{{ route('instructors.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf


                    <div class="row g-4">


                        <!-- Name -->

                        <div class="col-12">

                            <label for="name" class="form-label">

                                Instructor Name

                                <span class="required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-person"></i>

                                </span>

                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    placeholder="Enter instructor's full name">

                            </div>

                            @error('name')
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        <!-- Email -->

                        <div class="col-md-6">

                            <label for="email" class="form-label">

                                Email Address

                                <span class="required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope"></i>

                                </span>

                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    placeholder="instructor@example.com">

                            </div>

                            @error('email')
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    {{ $message }}

                                </div>
                            @enderror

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
                                    class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"
                                    placeholder="Enter phone number">

                            </div>

                            @error('phone')
                                <div class="text-danger small mt-1">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        <!-- Profile Image -->

                        <div class="col-12">

                            <label for="image" class="form-label">

                                Profile Image

                                <small class="text-muted fw-normal">
                                    (Optional)
                                </small>

                            </label>


                            <div class="upload-area">

                                <div class="upload-icon">

                                    <i class="bi bi-cloud-arrow-up"></i>

                                </div>

                                <h6 class="fw-bold mt-3 mb-1">

                                    Upload Instructor Photo

                                </h6>

                                <p class="text-muted small mb-3">

                                    PNG, JPG or JPEG · Recommended square image

                                </p>


                                <input type="file" id="image" name="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                    accept="image/png,image/jpeg,image/jpg" onchange="previewImage(event)">


                                <img id="imagePreview" class="image-preview" alt="Instructor Image Preview">

                            </div>


                            @error('image')
                                <div class="text-danger small mt-2">

                                    <i class="bi bi-exclamation-circle me-1"></i>

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>

                    </div>


                    <!-- Divider -->

                    <hr class="my-4">


                    <!-- Buttons -->

                    <div
                        class="d-flex
                                justify-content-end
                                button-group
                                gap-2">

                        <a href="{{ route('instructors.index') }}" class="btn btn-cancel btn-modern">

                            <i class="bi bi-x-lg me-1"></i>

                            Cancel

                        </a>


                        <button type="submit" class="btn btn-create btn-modern">

                            <i class="bi bi-person-plus-fill me-1"></i>

                            Create Instructor

                        </button>

                    </div>

                </form>

            </div>


            <!-- Footer -->

            <div class="form-footer">

                <div class="d-flex align-items-center text-muted small">

                    <i class="bi bi-shield-check text-success me-2"></i>

                    Instructor information will be securely saved to the system.

                </div>

            </div>

        </div>

    </div>

@endsection
