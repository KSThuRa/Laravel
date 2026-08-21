@extends('layouts.app')
@section('content')
   


    <!-- Instructor Card -->
    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7">

            <div class="card profile-card">

                <!-- Profile Header -->
                <div class="profile-header">

                    <div class="avatar">
                        {{ strtoupper(substr($instructor->name, 0, 1)) }}
                    </div>

                    <h2 class="fw-bold mb-1">
                        {{ $instructor->name }}
                    </h2>

                    <span class="badge bg-light text-primary">
                        Instructor
                    </span>

                </div>


                <!-- Instructor Information -->
                <div class="card-body p-0">

                    <!-- ID -->
                    <div class="info-item">

                        <div class="info-label">
                            Instructor ID
                        </div>

                        <div class="info-value">
                            <span class="id-badge">
                                #{{ $instructor->id }}
                            </span>
                        </div>

                    </div>


                    <!-- Name -->
                    <div class="info-item">

                        <div class="info-label">
                            Full Name
                        </div>

                        <div class="info-value">
                            {{ $instructor->name }}
                        </div>

                    </div>


                    <!-- Email -->
                    <div class="info-item">

                        <div class="info-label">
                            Email Address
                        </div>

                        <div class="info-value">

                            <a href="mailto:{{ $instructor->email }}" class="text-decoration-none">

                                {{ $instructor->email }}

                            </a>

                        </div>

                    </div>


                    <!-- Phone -->
                    <div class="info-item">

                        <div class="info-label">
                            Phone Number
                        </div>

                        <div class="info-value">

                            <a href="tel:{{ $instructor->phone }}" class="text-decoration-none">

                                {{ $instructor->phone }}

                            </a>

                        </div>

                    </div>

                </div>


                <!-- Card Footer -->
                <div class="card-footer bg-white border-0 p-4">

                    <div
                        class="d-flex flex-column flex-sm-row
                                justify-content-between gap-2">

                        <a href="{{ route('instructors.index') }}" class="btn btn-outline-secondary">

                            ← Back

                        </a>


                        <a href="{{ route('instructors.edit', $instructor->id) }}" class="btn btn-primary">

                            ✏️ Edit Instructor

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
