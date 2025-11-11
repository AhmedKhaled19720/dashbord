<div class="card mb-3 collapse {{ request()->has('search') ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
            <form method="GET" action="{{ route('dashboard.permissions.index') }}" id="filtersForm">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-6">
                        <label for="search" class="form-label">{{ __('Search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" 
                                   class="form-control" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="{{ __('Search by permission name') }}">
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-filter me-1"></i>{{ __('Apply Filters') }}
                            </button>
                            @if(request()->has('search'))
                                <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-x me-1"></i>{{ __('Clear Filters') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
    </div>
</div>

