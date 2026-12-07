@extends('layouts.admin')

@section('content')
@php
    use Carbon\Carbon;
@endphp
<div class="row row-cols-1 row-cols-sm-3 g-3 pt-2 mt-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Customers</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['usersCount'] }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                            <i class="fa-solid fa-user text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Completion Rate</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['percentage'] }}%
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                            <i class="fa-solid fa-percent text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Customers Finished</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['completedUsers'] }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                            <i class="fa-solid fa-circle-check text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-3 g-3 mt-1">
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Today's Customer</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['userToday'] }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                            <i class="fa-solid fa-calendar-day text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Today's Completion Rate</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['dailyPercentage'] }}%
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-dark shadow-dark text-center rounded-circle">
                            <i class="fa-solid fa-chart-line text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Customers Finished Today</p>
                            <h5 class="font-weight-bolder">
                                {{ $data['completedToday'] }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-info shadow-info text-center rounded-circle">
                            <i class="fa-solid fa-flag-checkered text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4 row">
    <div class="mb-4 col-lg-12 mb-lg-0">
        <div class="card table-card py-3">
            {{-- <div class="p-3 pb-0 card-header">
                <div class="d-flex justify-content-between">
                    <h6 class="mb-2">Customer</h6>
                </div>
            </div> --}}
            <div class="p-3 px-4">
                <div class="loader-container">
                    <div class="loader"></div>
                    <p class="mt-2">Loading...</p>
                </div>
                <table id="customer-table" class="display nowrap border" style="display: none; width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fullname</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date of Birth</th>
                            <th>GRC ID</th>
                            <th>Below 18</th>
                            <th>PDPS</th>
                            <th>Biometric Consent</th>
                            <th>Loyalty T&C</th>
                            <th>Guardian Consent</th>
                            <th>Registration Timestamp</th>
                            @foreach ($data['stations'] as $station)
                                <th>{!! strtoupper($station['name']) !!}</th>
                            @endforeach
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="deleteUserForm">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-white text-white">
                    <h5 class="modal-title" id="deleteUserModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="deleteUserName"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalTitle">Export Customers</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exportFileName" class="form-label text-sm fw-bold">File Name</label>
                    <input type="text" id="exportFileName" class="form-control" placeholder="Enter file name">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label for="exportStartDate" class="form-label text-sm fw-bold">Date From</label>
                        <input type="date" id="exportStartDate" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="exportEndDate" class="form-label text-sm fw-bold">Date To</label>
                        <input type="date" id="exportEndDate" class="form-control">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mb-1">
                    <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" id="exportTodayBtn">Today</button>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" id="exportAllDatesBtn">All Dates</button>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="confirmExport" class="btn btn-primary">Export</button>
            </div>
        </div>
    </div>
</div>

<!-- Include DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.7/css/dataTables.dataTables.css">

<!-- Include DataTables Buttons CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.dataTables.css">

<style>
    .sticky-action {
        position: sticky !important;
        left: 0 !important;
        background-color: white !important;
        z-index: 10 !important;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1) !important;
    }

    /* Sticky header for the name column */
    thead .sticky-action {
        background-color: #f8f9fa !important;
        z-index: 11 !important;
    }

    /* Ensure the table wrapper allows horizontal scrolling */
    .custom-table {
        overflow-x: auto !important;
    }

    /* Make sure the sticky column has proper border */
    .sticky-action::after {
        content: '';
        position: absolute;
        right: -1px;
        top: 0;
        bottom: 0;
        width: 1px;
        background-color: #dee2e6;
    }

    /* Ensure minimum width for the name column */
    .sticky-action {
        min-width: 120px !important;
    }

    /* Protected admin button styling */
    .btn-protected {
        background-color: #6c757d !important;
        border-color: #6c757d !important;
        cursor: not-allowed !important;
        opacity: 0.7 !important;
    }

    .btn-protected:hover {
        background-color: #5c636a !important;
        border-color: #565e64 !important;
        transform: none !important;
    }

    /* Admin badge styling */
    .badge.bg-warning {
        font-size: 0.65rem !important;
        padding: 0.25rem 0.4rem !important;
    }

    .badge .fa-crown {
        font-size: 0.6rem !important;
    }

    /* ===== DATATABLE TOOLBAR ALIGNMENT ===== */

    /* Toolbar row: flex-wrap so it wraps on mobile, mb-3 gap from table */
    .dt-layout-row:first-child,
    div.dataTables_wrapper div.dt-buttons {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 6px !important;
        margin-bottom: 12px !important;
    }

    /* Preferred Location column — wider with wrapping */
    #customer-table .preferred-location-col {
        min-width: 220px !important;
        white-space: normal !important;
        word-break: break-word !important;
    }

    /* Increase table body font size */
    #customer-table td {
        font-size: 14px !important;
    }

    #customer-table th {
        font-size: 13px !important;
    }

    /* Uniform style for all toolbar buttons (export + date filter) */
    .dt-buttons .dt-button:not(.d-none),
    .dt-buttons .btn:not(.d-none) {
        height: 30px !important;
        line-height: 1 !important;
        padding: 0 12px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        border-radius: 4px !important;
        border: 1px solid #dee2e6 !important;
        background: #fff !important;
        color: #344767 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        white-space: nowrap !important;
        box-shadow: 0 1px 2px rgba(0,0,0,.08) !important;
        transition: background .15s !important;
        margin-right: 6px !important;
        margin-bottom: 0 !important;
        cursor: pointer !important;
    }

    .dt-buttons .dt-button:not(.d-none):hover,
    .dt-buttons .btn:not(.d-none):hover { background: #f1f3f5 !important; }

    /* CSV icon color */
    .dt-buttons .btn-info i { color: #17a2b8; }

    /* Excel icon color */
    .dt-buttons .btn-success i { color: #28a745; }

    /* ===== DATE FILTER DROPDOWN ===== */
    #date-filter-wrapper {
        position: relative;
        display: inline-block;
        vertical-align: middle;
    }

    #date-filter-btn {
        height: 30px;
        line-height: 1;
        padding: 0 12px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #344767;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 1px 2px rgba(0,0,0,.08);
        transition: background .15s;
    }

    #date-filter-btn:hover { background: #f1f3f5; }

    #date-filter-btn.active {
        background: #e8f4ff;
        border-color: #5e72e4;
        color: #5e72e4;
    }

    #date-filter-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 9999;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
        padding: 16px;
        min-width: 300px;
    }

    #date-filter-dropdown.show { display: block; }

    #date-filter-dropdown label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: #8392a5;
        margin-bottom: 4px;
        display: block;
    }

    #date-filter-dropdown input[type=date] {
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        padding: 5px 8px;
        width: 100%;
        color: #344767;
    }

    .date-filter-actions {
        display: flex;
        gap: 8px;
        margin-top: 14px;
    }

    .date-filter-actions button {
        flex: 1;
        font-size: 12px;
        padding: 6px 0;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    #applyDateFilter  { background: #5e72e4; color: #fff; }
    #applyDateFilter:hover  { background: #4a5fd4; }
    #resetDateFilter  { background: #f1f3f5; color: #344767; }
    #resetDateFilter:hover  { background: #e2e6ea; }
</style>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>

<script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.print.min.js"></script>

<!-- Include DataTables Buttons JS -->

<script>
    $('.loader-container').show();
    $('#customer-table').hide();

    var permissionName = "{{ $permission }}";
    let exportType = 'csv';
    const today = new Date().toISOString().split('T')[0];

    function openExportModal(type) {
        exportType = type || 'csv';
        const typeLabel = exportType === 'excel' ? 'Excel' : 'CSV';
        $('#exportModalTitle').text(`Export Customers (${typeLabel})`);

        if (!$('#exportFileName').val()) {
            $('#exportFileName').val(`customers_${today}`);
        }

        const currentStart = $('#startDate').val() || '';
        const currentEnd   = $('#endDate').val() || '';
        $('#exportStartDate').val(currentStart);
        $('#exportEndDate').val(currentEnd);

        $('#exportModal').modal('show');
    }

    /* ===================== DATATABLE INIT (SERVER-SIDE) ===================== */
    var table = $('#customer-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('users', [], false) }}",
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            data: function (d) {
                const s = $('#startDate').val();
                const e = $('#endDate').val();
                if (s) d.start_date = s;
                if (e) d.end_date = e;
            },
            error: function (xhr, error, code) {
                console.error("DataTables Ajax Error:", xhr, error, code);
                $('.loader-container').hide();
                $('#customer-table').show();
                if (xhr.status === 401 || xhr.status === 419) {
                    window.location.href = '/admin/login';
                }
            }
        },
        dom: "<'row'<'col-12'B>>" +
            "<'row'<'col-sm-12 table-responsive custom-table' tr>>" +
            "<'row'<'d-flex justify-content-start col-sm-12 col-md-6 mt-3'i>" +
            "<'col-sm-12 col-md-6 mt-3 d-flex justify-content-end'p>>",

        buttons: [
            {
                text: '<i class="fa fa-file-csv"></i> CSV',
                className: 'btn btn-info',
                action: function () {
                    openExportModal('csv');
                }
            },
            {
                text: '<i class="fa fa-file-excel"></i> Excel',
                className: 'btn btn-success',
                action: function () {
                    openExportModal('excel');
                }
            }
        ],

        order: [[0, 'desc']],

        columnDefs: [
            {
                orderable: false,
                targets: '_all'
            },
            {
                orderable: true,
                targets: [0, 1, 2, 4, 5, 6]
            },
            {
                targets: 3, // Preferred Location
                width: '220px',
                className: 'preferred-location-col'
            }
        ],

        createdRow: function (row, data, dataIndex) {
            var userId = $(row).find('[data-user-id]').data('user-id');
            if (userId) {
                $(row).attr('data-user-id', userId);
            }
        },

        drawCallback: function () {
            $('.loader-container').hide();
            $('#customer-table').show();
            var tooltipTriggerList = [].slice.call(
                document.querySelectorAll('[data-bs-toggle="tooltip"]')
            );
            tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
        },

        initComplete: function () {
            var api = this.api();
            $('.loader-container').hide();
            $('#customer-table').show();

            // Inject calendar icon button + dropdown beside export buttons
            $('.dt-buttons').append(`
                <div id="date-filter-wrapper">
                    <button id="date-filter-btn" title="Filter by date">
                        <i class="fa fa-calendar-alt"></i>
                        <span id="date-filter-label">All dates</span>
                        <i class="fa fa-chevron-down" style="font-size:10px;opacity:.6;"></i>
                    </button>
                    <div id="date-filter-dropdown">
                        <div class="mb-2">
                            <label>From</label>
                            <input type="date" id="startDate" value="">
                        </div>
                        <div>
                            <label>To</label>
                            <input type="date" id="endDate" value="">
                        </div>
                        <div class="date-filter-actions">
                            <button id="applyDateFilter"><i class="fa fa-check me-1"></i> Apply</button>
                            <button id="resetDateFilter"><i class="fa fa-times me-1"></i> Reset</button>
                        </div>
                    </div>
                </div>
            `);

            // Toggle dropdown
            $(document).on('click', '#date-filter-btn', function (e) {
                e.stopPropagation();
                $('#date-filter-dropdown').toggleClass('show');
                $(this).toggleClass('active');
            });

            // Close on outside click
            $(document).on('click', function (e) {
                if (!$(e.target).closest('#date-filter-wrapper').length) {
                    $('#date-filter-dropdown').removeClass('show');
                    $('#date-filter-btn').removeClass('active');
                }
            });

            function updateFilterLabel() {
                const s = $('#startDate').val();
                const e = $('#endDate').val();
                if (!s && !e) { $('#date-filter-label').text('All dates'); return; }
                const fmt = d => d ? new Date(d + 'T00:00:00').toLocaleDateString('en-GB', {day:'2-digit',month:'short',year:'numeric'}) : '—';
                $('#date-filter-label').text(s === e ? fmt(s) : fmt(s) + ' – ' + fmt(e));
            }

            // Apply
            $(document).on('click', '#applyDateFilter', function () {
                const start = $('#startDate').val();
                const end   = $('#endDate').val();
                if (start && end && end < start) {
                    alert('"To date" cannot be earlier than "From date".');
                    return;
                }
                table.draw();
                updateFilterLabel();
                $('#date-filter-dropdown').removeClass('show');
                $('#date-filter-btn').removeClass('active');
            });

            // Reset
            $(document).on('click', '#resetDateFilter', function () {
                $('#startDate').val('');
                $('#endDate').val('');
                table.draw();
                updateFilterLabel();
                $('#date-filter-dropdown').removeClass('show');
                $('#date-filter-btn').removeClass('active');
            });

            updateFilterLabel();

            // Inject custom search input aligned with the buttons
            $('.dt-buttons').append(`
                <div id="custom-search-wrapper" style="
                    display:inline-flex;
                    align-items:center;
                    height:30px;
                    border:1px solid #dee2e6;
                    border-radius:4px;
                    background:#fff;
                    box-shadow:0 1px 2px rgba(0,0,0,.08);
                    overflow:hidden;
                    margin-left:6px;
                ">
                    <span style="padding:0 8px;color:#8392a5;font-size:12px;display:flex;align-items:center;">
                        <i class="fa fa-search"></i>
                    </span>
                    <input id="custom-dt-search" type="text" placeholder="Search..."
                        style="
                            border:none;
                            outline:none;
                            height:100%;
                            font-size:13px;
                            color:#344767;
                            background:transparent;
                            min-width:200px;
                            padding:0 10px 0 0;
                        ">
                </div>
            `);

            // Wire custom search input with 350ms debounce
            let searchTimeout;
            $('#custom-dt-search').on('input', function () {
                clearTimeout(searchTimeout);
                const val = this.value;
                searchTimeout = setTimeout(function () {
                    table.search(val).draw();
                }, 350);
            });

            // Apply mobile layout via inline styles
            function applyToolbarLayout() {
                var isMobile = window.innerWidth <= 768;
                var $buttons = $('.dt-buttons');
                var $csvBtn  = $buttons.find('.btn-info');
                var $xlsBtn  = $buttons.find('.btn-success');
                var $dateW   = $('#date-filter-wrapper');
                var $dateBtn = $('#date-filter-btn');
                var $searchW = $('#custom-search-wrapper');
                var $searchI = $('#custom-dt-search');

                if (isMobile) {
                    $buttons.css({ display:'flex', flexWrap:'wrap', width:'100%', gap:'0', rowGap:'8px', marginBottom:'12px' });
                    $csvBtn.css({ flex:'0 0 50%', width:'50%', margin:'0', paddingRight:'4px', boxSizing:'border-box', justifyContent:'center' });
                    $xlsBtn.css({ flex:'0 0 50%', width:'50%', margin:'0', paddingLeft:'4px', boxSizing:'border-box', justifyContent:'center' });
                    $dateW.css({ flex:'0 0 100%', width:'100%', margin:'0' });
                    $dateBtn.css({ width:'100%', justifyContent:'space-between', boxSizing:'border-box' });
                    $searchW.css({ flex:'0 0 100%', width:'100%', marginLeft:'0', boxSizing:'border-box', display:'flex' });
                    $searchI.css({ minWidth:'0', width:'100%' });
                } else {
                    $buttons.css({ display:'flex', flexWrap:'', width:'', gap:'', rowGap:'', marginBottom:'12px' });
                    $csvBtn.css({ flex:'', width:'', margin:'', paddingRight:'', boxSizing:'', justifyContent:'' });
                    $xlsBtn.css({ flex:'', width:'', margin:'', paddingLeft:'', boxSizing:'', justifyContent:'' });
                    $dateW.css({ flex:'', width:'', margin:'' });
                    $dateBtn.css({ width:'', justifyContent:'', boxSizing:'' });
                    $searchW.css({ flex:'', width:'', marginLeft:'6px', boxSizing:'', display:'inline-flex' });
                    $searchI.css({ minWidth:'200px', width:'' });
                }
            }

            applyToolbarLayout();
            $(window).on('resize', applyToolbarLayout);

            setTimeout(function () {
                $('[class*="dataTables_info"], [class*="dt-info"]').css('font-size', '13px');
                $('[class*="paginate_button"], [class*="dt-paging-button"], [class*="dataTables_paginate"] a, [class*="dataTables_paginate"] span').css('font-size', '13px');
            }, 100);
        }
    });

    /* ===================== SERVER-SIDE EXPORT ===================== */
    $('#confirmExport').on('click', function () {
        const exportFileName = $('#exportFileName').val().trim();

        if (!exportFileName) {
            alert('Please enter a file name');
            return;
        }

        const startDate = $('#exportStartDate').val() || '';
        const endDate   = $('#exportEndDate').val() || '';

        if (startDate && endDate && endDate < startDate) {
            alert('"Date To" cannot be earlier than "Date From".');
            return;
        }

        const search = $('#custom-dt-search').val() || '';

        const exportUrl = "{{ route('users.export') }}" +
            '?type=' + encodeURIComponent(exportType) +
            '&filename=' + encodeURIComponent(exportFileName) +
            '&start_date=' + encodeURIComponent(startDate) +
            '&end_date=' + encodeURIComponent(endDate) +
            '&search=' + encodeURIComponent(search);

        window.location.href = exportUrl;

        $('#exportModal').modal('hide');
    });

    $(document).on('click', '#exportTodayBtn', function () {
        $('#exportStartDate').val(today);
        $('#exportEndDate').val(today);
    });

    $(document).on('click', '#exportAllDatesBtn', function () {
        $('#exportStartDate').val('');
        $('#exportEndDate').val('');
    });

    /* ===================== ROW CLICK REDIRECT ===================== */
    $('#customer-table tbody').on('click', 'tr', function (e) {
        if ($(e.target).closest('.delete-user-btn, button, a').length) return;

        var userId = $(this).attr('data-user-id');
        if (!userId) return;

        window.location.href = "{{ route('userData', ['user' => ':userId']) }}"
            .replace(':userId', userId);
    });

    /* ===================== DELETE BUTTON ===================== */
    $('#customer-table tbody').on('click', '.delete-user-btn', function (e) {
        e.stopPropagation();

        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');

        let deleteUrl = @json(route('users.destroy', ['id' => ':id']));
        deleteUrl = deleteUrl.replace(':id', userId);

        $('#deleteUserForm').attr('action', deleteUrl);
        $('#deleteUserName').text(userName);
        $('#deleteUserModal').modal('show');
    });
</script>

@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="successToast" class="toast align-items-center bg-success text-white border-0 fade show" role="alert"
        aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center">
                <i class="fa fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('successToast');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toast.show();
        }
    });
</script>
@endif

@if(session('error'))
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="errorToast" class="toast align-items-center bg-danger text-white border-0 fade show" role="alert"
        aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center">
                <i class="fa fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('errorToast');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 5000 });
            toast.show();
        }
    });
</script>
@endif
@endsection