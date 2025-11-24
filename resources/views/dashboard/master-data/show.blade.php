@extends('dashboard.layouts.app')
@section('title', __('Details') . ': ' . ucfirst($key))
@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.master-data.index', $key) }}">{{ ucfirst($key) }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">{{ __('Details') }}: {{ ucfirst($key) }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.master-data.edit', [$key, $masterData]) }}"
                            class="btn btn-primary btn-sm">
                            <i class="bx bx-edit me-1"></i>{{ __('Edit') }}
                        </a>
                        <a href="{{ route('dashboard.master-data.index', $key) }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-4">
                                @if ($masterData->value && Storage::disk('public')->exists($masterData->value))
                                    <img src="{{ Storage::url($masterData->value) }}" alt="{{ $masterData->name }}"
                                        style="max-width: 300px; max-height: 300px; object-fit: cover;"
                                        class="img-thumbnail">
                                @else
                                    <div class="avatar avatar-xl mx-auto mb-3">
                                        <span class="avatar-initial rounded-circle bg-label-primary"
                                            style="font-size: 2rem;">
                                            {{ substr($masterData->name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif
                                <h5 class="mb-0">{{ $masterData->name }}</h5>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium">{{ __('Name') }}:</td>
                                            <td>{{ $masterData->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Description') }}:</td>
                                            <td>{{ $masterData->description ?? __('N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Key') }}:</td>
                                            <td><span class="badge bg-info">{{ $masterData->key }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Value') }}:</td>
                                            <td>{{ $masterData->value ?? __('N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Status') }}:</td>
                                            <td>
                                                @if ($masterData->is_active)
                                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if ($masterData->files->count() > 0)
                                            <tr>
                                                <td class="fw-medium">{{ __('Files') }}:</td>
                                                <td>
                                                    @foreach ($masterData->files as $file)
                                                        <div class="mb-2">
                                                            <a href="{{ $file->url }}" target="_blank"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-file me-1"></i>{{ $file->original_name }}
                                                            </a>
                                                            <small class="text-muted d-block">
                                                                {{ __('Size') }}:
                                                                {{ number_format($file->meta['size'] ?? 0 / 1024, 2) }} KB
                                                            </small>
                                                        </div>
                                                    @endforeach
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="fw-medium">{{ __('Created At') }}:</td>
                                            <td>{{ $masterData->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Updated At') }}:</td>
                                            <td>{{ $masterData->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
