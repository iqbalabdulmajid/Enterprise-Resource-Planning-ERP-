<nav class="pc-sidebar">
    @php
        $user = Auth::user();
        $role = $user?->roleValue() ?? 'admin';
        $roleLabel = $user?->roleLabel() ?? 'Admin';
        $homeRoute = $user?->homeRouteName() ?? 'admin.dashboard';

        $menuByRole = [
            'admin' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'admin.dashboard',
                            'active' => 'admin.dashboard',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_system_setup',
                    'items' => [
                        [
                            'label' => 'nav.company_branch',
                            'icon' => 'ti ti-building',
                            'children' => [
                                [
                                    'label' => 'nav.company_profile',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'company_profile'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.branches',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'branches'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.departments',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'departments'],
                                    'active' => 'admin.ui',
                                ],
                            ],
                        ],
                        [
                            'label' => 'nav.workflow',
                            'icon' => 'ti ti-route',
                            'children' => [
                                [
                                    'label' => 'nav.approval_matrix',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'approval_matrix'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.document_numbering',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'document_numbering'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.notification_rules',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'notification_rules'],
                                    'active' => 'admin.ui',
                                ],
                            ],
                        ],
                        [
                            'label' => 'nav.system_settings',
                            'icon' => 'ti ti-settings',
                            'children' => [
                                [
                                    'label' => 'nav.general_settings',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'general_settings'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.email_smtp',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'email_smtp'],
                                    'active' => 'admin.ui',
                                ],
                                [
                                    'label' => 'nav.security_settings',
                                    'route' => 'admin.ui',
                                    'params' => ['feature' => 'settings', 'tab' => 'security_settings'],
                                    'active' => 'admin.ui',
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_access_control',
                    'items' => [
                        [
                            'label' => 'nav.users',
                            'icon' => 'ti ti-users',
                            'route' => 'admin.ui',
                            'params' => ['feature' => 'users'],
                            'active' => 'admin.ui',
                        ],
                        [
                            'label' => 'nav.roles',
                            'icon' => 'ti ti-shield-lock',
                            'route' => 'admin.ui',
                            'params' => ['feature' => 'roles'],
                            'active' => 'admin.ui',
                        ],
                        [
                            'label' => 'nav.permissions',
                            'icon' => 'ti ti-key',
                            'route' => 'admin.ui',
                            'params' => ['feature' => 'permissions'],
                            'active' => 'admin.ui',
                        ],
                        [
                            'label' => 'nav.audit_logs',
                            'icon' => 'ti ti-file-search',
                            'route' => 'admin.ui',
                            'params' => ['feature' => 'audit-logs'],
                            'active' => 'admin.ui',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_business_modules',
                    'items' => [
                        [
                            'label' => 'nav.master_data',
                            'icon' => 'ti ti-database',
                            'route' => 'master.products.index',
                            'active' => 'master.*',
                        ],
                        [
                            'label' => 'nav.sales',
                            'icon' => 'ti ti-shopping-cart',
                            'route' => 'sales.orders.index',
                            'active' => 'sales.*',
                        ],
                        [
                            'label' => 'nav.procurement',
                            'icon' => 'ti ti-shopping-cart',
                            'route' => 'procurement.index',
                            'active' => 'procurement.*',
                        ],
                        [
                            'label' => 'nav.inventory',
                            'icon' => 'ti ti-package',
                            'route' => 'inventory.index',
                            'active' => 'inventory.*',
                        ],
                        [
                            'label' => 'nav.finance',
                            'icon' => 'ti ti-report-money',
                            'route' => 'finance.index',
                            'active' => 'finance.*',
                        ],
                    ],
                ],
            ],
            'master' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'master.dashboard',
                            'active' => 'master.dashboard',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_master_data',
                    'items' => [
                        [
                            'label' => 'nav.products',
                            'icon' => 'ti ti-box',
                            'route' => 'master.products.index',
                            'active' => 'master.products.*',
                        ],
                        [
                            'label' => 'nav.customers',
                            'icon' => 'ti ti-users',
                            'route' => 'master.customers.index',
                            'active' => 'master.customers.*',
                        ],
                        [
                            'label' => 'nav.suppliers',
                            'icon' => 'ti ti-building-store',
                            'route' => 'master.suppliers.index',
                            'active' => 'master.suppliers.*',
                        ],
                        [
                            'label' => 'nav.categories',
                            'icon' => 'ti ti-tag',
                            'route' => 'master.categories.index',
                            'active' => 'master.categories.*',
                        ],
                        [
                            'label' => 'nav.units',
                            'icon' => 'ti ti-ruler-2',
                            'route' => 'master.units.index',
                            'active' => 'master.units.*',
                        ],
                        [
                            'label' => 'nav.warehouses',
                            'icon' => 'ti ti-building-warehouse',
                            'route' => 'master.warehouses.index',
                            'active' => 'master.warehouses.*',
                        ],
                        [
                            'label' => 'nav.taxes',
                            'icon' => 'ti ti-receipt-tax',
                            'route' => 'master.taxes.index',
                            'active' => 'master.taxes.*',
                        ],
                    ],
                ],
            ],
            'sales' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'sales.dashboard',
                            'active' => 'sales.dashboard',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_sales_flow',
                    'items' => [
                        [
                            'label' => 'nav.quotations',
                            'icon' => 'ti ti-file-text',
                            'route' => 'sales.quotations.index',
                            'active' => 'sales.quotations.*',
                        ],
                        [
                            'label' => 'nav.sales_orders',
                            'icon' => 'ti ti-shopping-cart',
                            'route' => 'sales.orders.index',
                            'active' => 'sales.orders.*',
                        ],
                        [
                            'label' => 'nav.deliveries',
                            'icon' => 'ti ti-truck',
                            'route' => 'sales.deliveries.index',
                            'active' => 'sales.deliveries.*',
                        ],
                        [
                            'label' => 'nav.invoices',
                            'icon' => 'ti ti-receipt',
                            'route' => 'sales.invoices.index',
                            'active' => 'sales.invoices.*',
                        ],
                        [
                            'label' => 'nav.payments',
                            'icon' => 'ti ti-cash',
                            'route' => 'sales.payments.index',
                            'active' => 'sales.payments.*',
                        ],
                        [
                            'label' => 'nav.returns',
                            'icon' => 'ti ti-arrow-back-up',
                            'route' => 'sales.returns.index',
                            'active' => 'sales.returns.*',
                        ],
                    ],
                ],
            ],
            'procurement' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'procurement.index',
                            'active' => 'procurement.index',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_procurement_flow',
                    'items' => [
                        [
                            'label' => 'nav.purchase_requests',
                            'icon' => 'ti ti-list-check',
                            'route' => 'procurement.requests.index',
                            'active' => 'procurement.requests.*',
                        ],
                        [
                            'label' => 'nav.rfq',
                            'icon' => 'ti ti-file-invoice',
                            'route' => 'procurement.rfqs.index',
                            'active' => 'procurement.rfqs.*',
                        ],
                        [
                            'label' => 'nav.purchase_orders',
                            'icon' => 'ti ti-shopping-cart-plus',
                            'route' => 'procurement.orders.index',
                            'active' => 'procurement.orders.*',
                        ],
                        [
                            'label' => 'nav.receipts',
                            'icon' => 'ti ti-truck-delivery',
                            'route' => 'procurement.receipts.index',
                            'active' => 'procurement.receipts.*',
                        ],
                        [
                            'label' => 'nav.vendor_bills',
                            'icon' => 'ti ti-receipt',
                            'route' => 'procurement.vendor-bills.index',
                            'active' => 'procurement.vendor-bills.*',
                        ],
                        [
                            'label' => 'nav.returns',
                            'icon' => 'ti ti-arrow-forward-up',
                            'route' => 'procurement.returns.index',
                            'active' => 'procurement.returns.*',
                        ],
                    ],
                ],
            ],
            'inventory' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'inventory.index',
                            'active' => 'inventory.index',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_stock_control',
                    'items' => [
                        [
                            'label' => 'nav.stocks',
                            'icon' => 'ti ti-stack-2',
                            'route' => 'inventory.stocks.index',
                            'active' => 'inventory.stocks.*',
                        ],
                        [
                            'label' => 'nav.transfers',
                            'icon' => 'ti ti-exchange',
                            'route' => 'inventory.transfers.index',
                            'active' => 'inventory.transfers.*',
                        ],
                        [
                            'label' => 'nav.adjustments',
                            'icon' => 'ti ti-adjustments-horizontal',
                            'route' => 'inventory.adjustments.index',
                            'active' => 'inventory.adjustments.*',
                        ],
                        [
                            'label' => 'nav.stock_opnames',
                            'icon' => 'ti ti-clipboard-check',
                            'route' => 'inventory.opnames.index',
                            'active' => 'inventory.opnames.*',
                        ],
                        [
                            'label' => 'nav.reorder_rules',
                            'icon' => 'ti ti-route',
                            'route' => 'inventory.reorder-rules.index',
                            'active' => 'inventory.reorder-rules.*',
                        ],
                    ],
                ],
            ],
            'finance' => [
                [
                    'caption' => 'nav.caption_overview',
                    'items' => [
                        [
                            'label' => 'nav.dashboard',
                            'icon' => 'ti ti-layout-dashboard',
                            'route' => 'finance.index',
                            'active' => 'finance.index',
                        ],
                    ],
                ],
                [
                    'caption' => 'nav.caption_accounting',
                    'items' => [
                        [
                            'label' => 'nav.chart_of_accounts',
                            'icon' => 'ti ti-notebook',
                            'route' => 'finance.coas.index',
                            'active' => ['finance.coas.index', 'finance.coas.create', 'finance.coas.edit'],
                        ],
                        [
                            'label' => 'nav.journals',
                            'icon' => 'ti ti-notebook',
                            'route' => 'finance.journals.index',
                            'active' => 'finance.journals.*',
                        ],
                        [
                            'label' => 'nav.ledgers',
                            'icon' => 'ti ti-book',
                            'route' => 'finance.ui',
                            'params' => ['feature' => 'ledgers'],
                            'active' => 'finance.ui',
                        ],
                        [
                            'label' => 'nav.receivables',
                            'icon' => 'ti ti-wallet',
                            'route' => 'finance.receivables.index',
                            'active' => 'finance.receivables.*',
                        ],
                        [
                            'label' => 'nav.payables',
                            'icon' => 'ti ti-cash-banknote',
                            'route' => 'finance.payables.index',
                            'active' => 'finance.payables.*',
                        ],
                        [
                            'label' => 'nav.bank_reconciliations',
                            'icon' => 'ti ti-building-bank',
                            'route' => 'finance.ui',
                            'params' => ['feature' => 'bank-reconciliations'],
                            'active' => 'finance.ui',
                        ],
                        [
                            'label' => 'nav.reports',
                            'icon' => 'ti ti-chart-bar',
                            'route' => 'finance.reports.index',
                            'active' => 'finance.reports.*',
                        ],
                    ],
                ],
            ],
        ];

        $sections = $menuByRole[$role] ?? $menuByRole['admin'];

        $isActive = function (array $item): bool {
            if (isset($item['label']) && $item['label'] === 'nav.ledgers' && request()->routeIs('finance.coas.show')) {
                return true;
            }

            if (!isset($item['active']) || !request()->routeIs($item['active'])) {
                return false;
            }

            if (isset($item['params']['feature'])) {
                if (request()->route('feature') !== $item['params']['feature']) {
                    return false;
                }
                if (isset($item['params']['tab']) && request()->query('tab') !== $item['params']['tab']) {
                    return false;
                }
            }

            return true;
        };

        $menuUrl = function (array $item): string {
            return isset($item['params']) ? route($item['route'], $item['params']) : route($item['route']);
        };
    @endphp

    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route($homeRoute) }}" class="b-brand text-primary">
                ERP V 1.0
                <span class="badge bg-light-primary rounded-pill ms-2">{{ $roleLabel }}</span>
            </a>
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">
                @foreach ($sections as $section)
                    <li class="pc-item pc-caption">
                        <label>{{ __($section['caption']) }}</label>
                    </li>

                    @foreach ($section['items'] as $item)
                        @if (!empty($item['children']))
                            @php
                                $isParentActive = false;
                                foreach ($item['children'] as $child) {
                                    if ($isActive($child)) {
                                        $isParentActive = true;
                                        break;
                                    }
                                }
                            @endphp
                            <li class="pc-item pc-hasmenu {{ $isParentActive ? 'active pc-trigger' : '' }}">
                                <a href="javascript:void(0);" class="pc-link {{ $isParentActive ? 'active' : '' }}">
                                    <span class="pc-micon"><i class="{{ $item['icon'] }}"></i></span>
                                    <span class="pc-mtext">{{ __($item['label']) }}</span>
                                    <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                                </a>
                                <ul class="pc-submenu">
                                    @foreach ($item['children'] as $child)
                                        <li class="pc-item">
                                            <a href="{{ $menuUrl($child) }}" class="pc-link {{ $isActive($child) ? 'active' : '' }}">
                                                <span class="pc-mtext">{{ __($child['label']) }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="pc-item">
                                <a href="{{ $menuUrl($item) }}" class="pc-link {{ $isActive($item) ? 'active' : '' }}">
                                    <span class="pc-micon"><i class="{{ $item['icon'] }}"></i></span>
                                    <span class="pc-mtext">{{ __($item['label']) }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endforeach
            </ul>
        </div>
    </div>
</nav>