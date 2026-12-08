
@extends('layouts.app')

@section('title', $pageTitle)

@section('content')

    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white">
            <h4 class="mb-0">{{ $pageTitle }}</h4>
        </div>

        <div class="card-body">
            <table class="table">
                <tr>
                    <th>First Name</th>
                    <td>{{ $employee->firstname }}</td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td>{{ $employee->lastname }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $employee->email }}</td>
                </tr>
                <tr>
                    <th>Age</th>
                    <td>{{ $employee->age }}</td>
                </tr>
                <tr>
                    <th>Position</th>
                    <td>{{ $employee->position->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Curriculum Vitae</th>
                    <td>
                        @if ($employee->encrypted_filename)
                            <div class="mb-2">
                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                {{ $employee->original_filename }}
                            </div>

                            <a href="{{ route('employees.downloadFile', $employee->id) }}"
                               class="btn btn-success btn-sm">
                                <i class="bi bi-download"></i> Download CV
                            </a>
                        @else
                            <span class="text-muted">
                                CV belum diunggah
                            </span>
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('employees.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Employee List
            </a>
        </div>
    </div>

@endsection
