@extends('layouts.app')
@section('content')
    {{-- Page Header --}}
    <div class="page-header">

        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="d-flex align-items-center gap-3">

                    <div class="bg-primary text-white rounded-3 p-3">
                        <i class="bi bi-person-workspace fs-4"></i>
                    </div>

                    <div>
                        <h3 class="mb-1 fw-bold">
                            Instructors
                        </h3>

                        <p class="text-muted mb-0">
                            Manage your instructors and their information.
                        </p>
                    </div>

                </div>

            </div>

            <div class="col-md-6 mt-3 mt-md-0">

                <div class="d-flex justify-content-md-end gap-2">

                    <div class="input-group search-box">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text" id="searchInstructor" class="form-control" placeholder="Search instructor...">

                    </div>

                    <a href="{{ route('instructors.create') }}" class="btn btn-primary d-flex align-items-center gap-2">

                        <i class="bi bi-plus-lg"></i>

                        Add Instructor

                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>
    @endif


    {{-- Instructor Table --}}
    <div class="table-card">

        <div class="table-responsive">

            <table class="table align-middle" id="instructorTable">

                <thead>

                    <tr>

                        <th>Instructor</th>

                        <th>ID</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($instructors as $instructor)
                        <tr>

                            {{-- Instructor --}}
                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    @if ($instructor->image)
                                        <img src="{{ asset('uploads/instructors/' . $instructor->image) }}"
                                            alt="{{ $instructor->name }}" class="instructor-avatar">
                                    @else
                                        <div class="no-image">

                                            <i class="bi bi-person"></i>

                                        </div>
                                    @endif


                                    <div>

                                        <div class="instructor-name">
                                            {{ $instructor->name }}
                                        </div>

                                        <small class="text-muted">
                                            Instructor
                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- ID --}}
                            <td>

                                <span class="badge bg-light text-dark border">
                                    #{{ $instructor->id }}
                                </span>

                            </td>


                            {{-- Email --}}
                            <td>

                                <span class="email-text">

                                    <i class="bi bi-envelope me-1 text-primary"></i>

                                    {{ $instructor->email }}

                                </span>

                            </td>


                            {{-- Phone --}}
                            <td>

                                <span class="phone-text">

                                    <i class="bi bi-telephone me-1 text-success"></i>

                                    {{ $instructor->phone }}

                                </span>

                            </td>


                            {{-- Actions --}}
                            <td class="text-center">

                                <a href="{{ route('instructors.edit', $instructor->id) }}"
                                    class="btn btn-outline-warning action-btn me-1" title="Edit">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <a href="{{ route('instructors.show', $instructor->id) }}"
                                    class="btn btn-outline-primary action-btn" title="View">

                                    <i class="bi bi-eye"></i>

                                </a>


                                <form action="{{ route('instructors.destroy', $instructor->id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this instructor?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger action-btn" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="empty-state">

                                    <i class="bi bi-people"></i>

                                    <h5 class="mt-3">
                                        No Instructors Found
                                    </h5>

                                    <p class="text-muted">
                                        Start by adding your first instructor.
                                    </p>

                                    <a href="{{ route('instructors.create') }}" class="btn btn-primary">

                                        <i class="bi bi-plus-lg me-1"></i>

                                        Add Instructor

                                    </a>

                                </div>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
@endsection
