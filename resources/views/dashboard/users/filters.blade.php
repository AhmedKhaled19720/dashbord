<div class="card mb-3 collapse {{ request()->hasAny(['search', 'role', 'status', 'date_from', 'date_to']) ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
            <form method="GET" action="{{ route('dashboard.users.index') }}" id="filtersForm">
                <div class="row g-3">
                    <!-- Search -->
                    @include('dashboard.components.inputs.text', [
                        'name' => 'search',
                        'label' => __('Search'),
                        'width' => 4,
                        'value' => request('search'),
                        'placeholder' => __('Search by name, email, code, or phone'),
                        'inputGroup' => true,
                        'inputGroupIcon' => 'bx bx-search',
                        'inputGroupPosition' => 'start'
                    ])

                    <!-- Role -->
                    @include('dashboard.components.inputs.select', [
                        'name' => 'role',
                        'label' => __('Role'),
                        'width' => 'col-md-2',
                        'value' => request('role'),
                        'placeholder' => __('All Roles'),
                        'options' => array_merge(
                            ['' => __('All Roles')],
                            collect($roles)->mapWithKeys(function($role) {
                                return [$role->id => ucfirst(str_replace('_', ' ', $role->name))];
                            })->toArray()
                        ),
                        'class' => '',
                        'id' => 'role',
                        'style' => 'accent-color: ' . dashboard_color('secondary') . ';'
                    ])

                    <!-- Status -->
                    @include('dashboard.components.inputs.select', [
                        'name' => 'status',
                        'label' => __('Status'),
                        'width' => 'col-md-2',
                        'value' => request('status'),
                        'placeholder' => __('All'),
                        'options' => [
                            '' => __('All'),
                            '1' => __('Active'),
                            '0' => __('Inactive')
                        ],
                        'class' => '',
                        'id' => 'status',
                        'style' => 'accent-color: ' . dashboard_color('secondary') . ';'
                    ])

                    <!-- Date From -->
                    @include('dashboard.components.inputs.text', [
                        'name' => 'date_from',
                        'label' => __('Date From'),
                        'width' => 2,
                        'type' => 'date',
                        'value' => request('date_from')
                    ])

                    <!-- Date To -->
                    @include('dashboard.components.inputs.text', [
                        'name' => 'date_to',
                        'label' => __('Date To'),
                        'width' => 2,
                        'type' => 'date',
                        'value' => request('date_to')
                    ])

                    <!-- Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            @include('dashboard.components.button', [
                                'type' => 'submit',
                                'variant' => 'primary',
                                'icon' => 'bx bx-search',
                                'label' => __('Search'),
                                'class' => ''
                            ])
                            @include('dashboard.components.button', [
                                'type' => 'link',
                                'variant' => 'secondary',
                                'icon' => 'bx bx-x',
                                'label' => __('Clear Filters'),
                                'href' => route('dashboard.users.index'),
                                'class' => ''
                            ])
                        </div>
                    </div>
                </div>
            </form>
    </div>
</div>

