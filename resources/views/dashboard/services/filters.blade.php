<div class="card mb-3 collapse {{ request()->has('search') ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard.services.index') }}" id="filtersForm">
            <div class="row g-3">
                <!-- Search -->
                <div class="col-md-8">
                    <label for="search" class="form-label">{{ __('Search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text"
                               class="form-control"
                               id="search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="{{ __('Search by title or slug') }}">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="col-md-4 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bx bx-filter me-1"></i>{{ __('Apply Filters') }}
                        </button>
                        @if(request()->has('search'))
                            <a href="{{ route('dashboard.services.index') }}" class="btn btn-secondary">
                                <i class="bx bx-x me-1"></i>{{ __('Clear') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

