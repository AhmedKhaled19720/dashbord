<div class="card mb-3 collapse {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard.master-data.index', $key) }}" id="filtersForm">
            <div class="row g-3">
                <!-- Search -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'search',
                    'label' => __('Search'),
                    'width' => 4,
                    'value' => request('search'),
                    'placeholder' => __('Search by name, description, or value'),
                    'inputGroup' => true,
                    'inputGroupIcon' => 'bx bx-search',
                    'inputGroupPosition' => 'start'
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
                    'width' => 3,
                    'type' => 'date',
                    'value' => request('date_from')
                ])

                <!-- Date To -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'date_to',
                    'label' => __('Date To'),
                    'width' => 3,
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
                            'href' => route('dashboard.master-data.index', $key),
                            'class' => ''
                        ])
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

