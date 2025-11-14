<div class="card mb-3 collapse {{ request()->hasAny(['start_date', 'end_date', 'type', 'ip', 'endpoint']) ? 'show' : '' }}" id="filtersCollapse">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard.visitors.index') }}" id="filtersForm">
            <div class="row g-3">
                <!-- Start Date -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'start_date',
                    'label' => __('Start Date'),
                    'width' => 3,
                    'type' => 'date',
                    'value' => request('start_date', now()->subDays(30)->format('Y-m-d'))
                ])

                <!-- End Date -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'end_date',
                    'label' => __('End Date'),
                    'width' => 3,
                    'type' => 'date',
                    'value' => request('end_date', now()->format('Y-m-d'))
                ])

                <!-- Type -->
                @include('dashboard.components.inputs.select', [
                    'name' => 'type',
                    'label' => __('Type'),
                    'width' => 'col-md-2',
                    'value' => request('type'),
                    'placeholder' => __('All'),
                    'options' => [
                        '' => __('All'),
                        'api' => __('API'),
                        'web' => __('Web'),
                    ],
                    'class' => '',
                    'id' => 'type',
                    'style' => 'accent-color: ' . dashboard_color('secondary') . ';'
                ])

                <!-- IP Address -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'ip',
                    'label' => __('IP Address'),
                    'width' => 2,
                    'value' => request('ip'),
                    'placeholder' => '192.168.1.1',
                    'inputGroup' => true,
                    'inputGroupIcon' => 'bx bx-network-chart',
                    'inputGroupPosition' => 'start'
                ])

                <!-- Endpoint -->
                @include('dashboard.components.inputs.text', [
                    'name' => 'endpoint',
                    'label' => __('Endpoint'),
                    'width' => 2,
                    'value' => request('endpoint'),
                    'placeholder' => __('Endpoint'),
                    'inputGroup' => true,
                    'inputGroupIcon' => 'bx bx-link',
                    'inputGroupPosition' => 'start'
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
                            'href' => route('dashboard.visitors.index'),
                            'class' => ''
                        ])
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

