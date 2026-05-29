@push('scripts')
    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dataTableOptions = {
                searchable: true,
                perPage: 10,
                perPageSelect: [10, 25, 50, 100],
                fixedHeight: false,
                labels: {
                    placeholder: 'Search...',
                    perPage: 'rows per page',
                    noRows: 'No data available in table',
                    noResults: 'No data matches your search'
                }
            };

            const initWithDataTablesV2 = function(table) {
                if (!window.DataTable) {
                    return false;
                }

                new window.DataTable(table, {
                    responsive: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    paging: true,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    autoWidth: false,
                    language: {
                        search: 'Search:',
                        lengthMenu: 'Show _MENU_ rows',
                        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                        paginate: {
                            previous: 'Prev',
                            next: 'Next'
                        },
                        emptyTable: 'No data available in table'
                    }
                });

                return true;
            };

            const initWithSimpleDataTables = function(table) {
                const SimpleDataTable = window.simpleDatatables && window.simpleDatatables.DataTable ?
                    window.simpleDatatables.DataTable :
                    null;

                if (!SimpleDataTable) {
                    return false;
                }

                new SimpleDataTable(table, dataTableOptions);
                return true;
            };

            const initDataTables = function() {
                document.querySelectorAll('[data-datatable]').forEach(function(table) {
                    if (table.dataset.dtInitialized) {
                        return;
                    }

                    const initialized = initWithDataTablesV2(table) || initWithSimpleDataTables(table);
                    if (initialized) {
                        table.dataset.dtInitialized = 'true';
                    }
                });

                return document.querySelectorAll('[data-datatable][data-dt-initialized="true"]').length > 0;
            };

            if (initDataTables()) {
                return;
            }

            let retry = 0;
            const maxRetry = 10;
            const timer = setInterval(function() {
                retry++;
                if (initDataTables() || retry >= maxRetry) {
                    clearInterval(timer);
                }
            }, 200);
        });
    </script>
@endpush
