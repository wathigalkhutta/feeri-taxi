@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-sliders-h me-2"></i>
                    <span data-i18n="settings.settings">{{ __('settings.settings') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-cog me-1"></i>{{ __('settings.settings') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" id="resetBtn">
                    <i class="fas fa-undo-alt me-2"></i>{{ __('settings.reset_defaults') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Settings Form -->
<div class="row g-4">
    <!-- Main Settings Card -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                        <i class="fas fa-gear text-primary fa-fw"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">{{ __('settings.general_settings') }}</h5>
                </div>
                <p class="text-muted small mt-2 mb-0">{{ __('settings.general_settings_desc') }}</p>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data" id="settingsForm">
                    @csrf
                    @method('PUT')

                    <!-- App Name & Logo Row -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-7">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-tag me-1 text-primary"></i>
                                    {{ __('settings.app_name') }}
                                </label>
                                <input type="text"
                                    class="form-control form-control-lg rounded-3 border-0 bg-light"
                                    name="app_name"
                                    value="{{ $settings['app_name'] ?? config('app.name') }}"
                                    placeholder="{{ __('settings.enter_app_name') }}">
                                <small class="text-muted">{{ __('settings.app_name_hint') }}</small>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-image me-1 text-primary"></i>
                                    {{ __('settings.app_logo') }}
                                </label>
                                <div class="logo-upload-wrapper">
                                    <input type="file"
                                        class="form-control rounded-3"
                                        name="app_logo"
                                        accept="image/*"
                                        id="logoInput">
                                    <div class="logo-preview mt-2 text-center">
                                        <img id="logoPreview"
                                            src="{{ asset($settings['app_logo'] ?? 'images/default-logo.png') }}"
                                            alt="Logo Preview"
                                            class="rounded-3 shadow-sm"
                                            style="max-height: 80px; width: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Currency & Commission Row -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-money-bill-wave me-1 text-primary"></i>
                                    {{ __('settings.currency') }}
                                </label>
                                <select class="form-select rounded-3 border-0 bg-light" name="currency">
                                    <option value="SAR" {{ ($settings['currency'] ?? 'SAR') === 'SAR' ? 'selected' : '' }}>
                                        🇸🇦 SAR - {{ __('settings.saudi_riyal') }}
                                    </option>
                                    <option value="USD" {{ ($settings['currency'] ?? 'SAR') === 'USD' ? 'selected' : '' }}>
                                        💵 USD - {{ __('settings.us_dollar') }}
                                    </option>
                                    <option value="EUR" {{ ($settings['currency'] ?? 'SAR') === 'EUR' ? 'selected' : '' }}>
                                        💶 EUR - {{ __('settings.euro') }}
                                    </option>
                                    <option value="AED" {{ ($settings['currency'] ?? 'SAR') === 'AED' ? 'selected' : '' }}>
                                        🇦🇪 AED - {{ __('settings.uae_dirham') }}
                                    </option>
                                    <option value="GBP" {{ ($settings['currency'] ?? 'SAR') === 'GBP' ? 'selected' : '' }}>
                                        💷 GBP - {{ __('settings.british_pound') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-percent me-1 text-primary"></i>
                                    {{ __('settings.commission_rate') }}
                                </label>
                                <div class="input-group">
                                    <input type="number"
                                        class="form-control rounded-3 border-0 bg-light"
                                        name="commission_rate"
                                        value="{{ $settings['commission_rate'] ?? 10 }}"
                                        step="0.01"
                                        min="0"
                                        max="100">
                                    <span class="input-group-text bg-light border-0 rounded-3">%</span>
                                </div>
                                <small class="text-muted">{{ __('settings.commission_hint') }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Country & Timezone Row -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-globe me-1 text-primary"></i>
                                    {{ __('settings.country') }}
                                </label>
                                <select class="form-select rounded-3 border-0 bg-light" name="country">
                                    <option value="SA" {{ ($settings['country'] ?? 'SA') === 'SA' ? 'selected' : '' }}>
                                        🇸🇦 {{ __('settings.saudi_arabia') }}
                                    </option>
                                    <option value="US" {{ ($settings['country'] ?? 'SA') === 'US' ? 'selected' : '' }}>
                                        🇺🇸 {{ __('settings.united_states') }}
                                    </option>
                                    <option value="AE" {{ ($settings['country'] ?? 'SA') === 'AE' ? 'selected' : '' }}>
                                        🇦🇪 {{ __('settings.uae') }}
                                    </option>
                                    <option value="UK" {{ ($settings['country'] ?? 'SA') === 'UK' ? 'selected' : '' }}>
                                        🇬🇧 {{ __('settings.united_kingdom') }}
                                    </option>
                                    <option value="EG" {{ ($settings['country'] ?? 'SA') === 'EG' ? 'selected' : '' }}>
                                        🇪🇬 {{ __('settings.egypt') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-clock me-1 text-primary"></i>
                                    {{ __('settings.timezone') }}
                                </label>
                                <select class="form-select rounded-3 border-0 bg-light" name="timezone">
                                    <option value="UTC" {{ ($settings['timezone'] ?? 'Asia/Riyadh') === 'UTC' ? 'selected' : '' }}>
                                        UTC
                                    </option>

                                    <option value="Asia/Riyadh" {{ ($settings['timezone'] ?? 'Asia/Riyadh') === 'Asia/Riyadh' ? 'selected' : '' }}>
                                        🇸🇦 {{ __('settings.riyadh_time') }}
                                    </option>

                                    <option value="America/New_York" {{ ($settings['timezone'] ?? 'Asia/Riyadh') === 'America/New_York' ? 'selected' : '' }}>
                                        🇺🇸 {{ __('settings.eastern_time') }}
                                    </option>

                                    <option value="Asia/Dubai" {{ ($settings['timezone'] ?? 'Asia/Riyadh') === 'Asia/Dubai' ? 'selected' : '' }}>
                                        🇦🇪 {{ __('settings.dubai_time') }}
                                    </option>

                                    <option value="Europe/London" {{ ($settings['timezone'] ?? 'Asia/Riyadh') === 'Europe/London' ? 'selected' : '' }}>
                                        🇬🇧 {{ __('settings.london_time') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Settings -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-phone me-1 text-primary"></i>
                                    {{ __('settings.support_phone') }}
                                </label>
                                <input type="text"
                                    class="form-control rounded-3 border-0 bg-light"
                                    name="support_phone"
                                    value="{{ $settings['support_phone'] ?? '' }}"
                                    placeholder="+1 234 567 8900">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-semibold mb-2">
                                    <i class="fas fa-envelope me-1 text-primary"></i>
                                    {{ __('settings.support_email') }}
                                </label>
                                <input type="email"
                                    class="form-control rounded-3 border-0 bg-light"
                                    name="support_email"
                                    value="{{ $settings['support_email'] ?? '' }}"
                                    placeholder="support@example.com">
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-3 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-gradient-primary rounded-pill px-5 py-2">
                            <i class="fas fa-save me-2"></i>{{ __('settings.save_settings') }}
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" id="cancelBtn">
                            <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Cards -->
    <div class="col-lg-4">
        <!-- Info Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3">
                        <i class="fas fa-info-circle text-info fs-4"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">{{ __('settings.info_title') }}</h6>
                </div>
                <p class="text-muted small mb-3">
                    {{ __('settings.info_desc') }}
                </p>
                <div class="alert alert-light rounded-3 mb-0">
                    <i class="fas fa-lightbulb text-warning me-2"></i>
                    <small>{{ __('settings.info_tip') }}</small>
                </div>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="fas fa-eye text-success fs-4"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">{{ __('settings.preview_title') }}</h6>
                </div>
                <div class="preview-box bg-light rounded-3 p-3 text-center">
                    <img id="sidebarPreview"
                        src="{{ asset($settings['app_logo'] ?? 'images/default-logo.png') }}"
                        alt="Logo"
                        style="max-height: 50px; margin-bottom: 10px;">
                    <div class="fw-bold" id="appNamePreview">
                        {{ $settings['app_name'] ?? config('app.name') }}
                    </div>
                    <small class="text-muted" id="currencyPreview">
                        {{ __('settings.currency') }}: {{ $settings['currency'] ?? 'SAR' }}
                    </small>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card border-0 shadow-sm rounded-4 border-danger border-opacity-25">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="fas fa-exclamation-triangle text-danger fs-4"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-danger">{{ __('settings.danger_zone') }}</h6>
                </div>
                <p class="text-muted small mb-3">
                    {{ __('settings.danger_desc') }}
                </p>
                <button type="button" class="btn btn-outline-danger rounded-pill w-100" id="resetAllBtn">
                    <i class="fas fa-arrow-rotate-left me-2"></i>{{ __('settings.reset_all_settings') }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .logo-upload-wrapper {
        cursor: pointer;
    }

    .logo-preview {
        transition: all 0.3s ease;
    }

    .preview-box {
        transition: all 0.3s ease;
    }

    .card {
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    // Logo preview
    document.getElementById('logoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('logoPreview').src = event.target.result;
                document.getElementById('sidebarPreview').src = event.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // App name preview
    document.querySelector('input[name="app_name"]')?.addEventListener('input', function(e) {
        document.getElementById('appNamePreview').textContent = e.target.value || '{{ config("app.name") }}';
    });

    // Currency preview
    document.querySelector('select[name="currency"]')?.addEventListener('change', function(e) {
        document.getElementById('currencyPreview').innerHTML = '{{ __("settings.currency") }}: ' + e.target.value;
    });

    // Reset button
    document.getElementById('resetBtn')?.addEventListener('click', function() {
        if (confirm('{{ __("settings.reset_confirm") }}')) {
            location.reload();
        }
    });

    // Cancel button
    document.getElementById('cancelBtn')?.addEventListener('click', function() {
        if (confirm('{{ __("settings.cancel_confirm") }}')) {
            window.location.href = '{{ route("dashboard") }}';
        }
    });

    // Form submission
    document.getElementById('settingsForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Add your AJAX submission logic here
        alert('{{ __("settings.saved_success") }}');
    });
</script>
@endsection