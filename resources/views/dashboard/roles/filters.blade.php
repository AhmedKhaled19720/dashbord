<div class="card mb-3 collapse {{ request()->hasAny(['search', 'date_from', 'date_to']) ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
            <form method="GET" action="{{ route('dashboard.roles.index') }}" id="filtersForm">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label for="search" class="form-label">{{ __('Search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" 
                                   class="form-control" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="{{ __('Search by role name') }}">
                        </div>
                    </div>

                    <!-- Date From -->
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">{{ __('Date From') }}</label>
                        <input type="date" 
                               class="form-control" 
                               id="date_from" 
                               name="date_from" 
                               value="{{ request('date_from') }}">
                    </div>

                    <!-- Date To -->
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">{{ __('Date To') }}</label>
                        <input type="date" 
                               class="form-control" 
                               id="date_to" 
                               name="date_to" 
                               value="{{ request('date_to') }}">
                    </div>

                    <!-- Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-filter me-1"></i>{{ __('Apply Filters') }}
                            </button>
                            @if(request()->hasAny(['search', 'date_from', 'date_to']))
                                <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-x me-1"></i>{{ __('Clear Filters') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
    </div>
</div>

