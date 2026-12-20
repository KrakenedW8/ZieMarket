@extends('templates.layoutApp')

@push('style')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Members</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Members</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#createMemberModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                MEMBER
                            </button>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 16rem">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input id="table-filter" type="search" class="form-control"
                                        placeholder="Filter rows&hellip;" aria-label="Filter rows" />
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex gap-2 mb-3">
                                <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                    Export CSV
                                </button>
                                <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                                    Export JSON
                                </button>
                                <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                    Print
                                </button>
                            </div>

                            <div id="member-table" aria-label="Members"></div>
                            <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                        </div>

                        <div class="card-footer">Master Data Members</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
@endsection

@section('modal')
    @include('members.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    <script>
        let memberTable;

        function openEditMember(id) {
            const row = memberTable.getRow(id);
            if (!row) return;
            const data = row.getData();

            document.getElementById('editMemberForm').action = "{{ url('members') }}/" + data.id;
            document.getElementById('edit_member_code').value = data.member_code ?? '';
            document.getElementById('edit_name').value = data.name ?? '';
            document.getElementById('edit_phone').value = data.phone ?? '';
            document.getElementById('edit_email').value = data.email ?? '';
            document.getElementById('edit_address').value = data.address ?? '';
            document.getElementById('edit_points').value = data.points ?? 0;

            const modal = new bootstrap.Modal(document.getElementById('editMemberModal'));
            modal.show();
        }

        function deleteMember(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus member ini?')) return;

            fetch("{{ url('members') }}/" + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    memberTable.setData();
                } else {
                    alert('Gagal menghapus member.');
                }
            })
            .catch(() => alert('Terjadi kesalahan saat menghapus member.'));
        }

        document.addEventListener('DOMContentLoaded', () => {
            memberTable = new Tabulator('#member-table', {
                ajaxURL: "{{ route('members.api') }}",
                index: 'id',
                layout: 'fitColumns',
                pagination: true,
                paginationMode: 'local',
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    {
                        title: 'ID',
                        field: 'id',
                        width: 70,
                        headerSort: true
                    },
                    {
                        title: 'Member Code',
                        field: 'member_code',
                        width: 140
                    },
                    {
                        title: 'Name',
                        field: 'name'
                    },
                    {
                        title: 'Phone',
                        field: 'phone',
                        formatter: (cell) => cell.getValue() || '-'
                    },
                    {
                        title: 'Email',
                        field: 'email',
                        formatter: (cell) => cell.getValue() || '-'
                    },
                    {
                        title: 'Points',
                        field: 'points',
                        width: 100,
                        hozAlign: 'center'
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        formatter: function (cell) {
                            const id = cell.getValue();
                            return `
                                <button type="button" onclick="openEditMember(${id})" class="btn btn-sm btn-success">Edit</button>
                                <button type="button" onclick="deleteMember(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
                        },
                        headerSort: false,
                        width: 170,
                        hozAlign: 'center'
                    }
                ]
            });

            memberTable.on('tableBuilt', () => {
                const grid = document.getElementById('member-table');
                grid.removeAttribute('aria-owns');
                grid.querySelector('.tabulator-tableholder').setAttribute('role', 'rowgroup');
                grid.querySelector('.tabulator-table').setAttribute('role', 'presentation');
            });

            memberTable.on('renderComplete', () => {
                document.querySelectorAll('#table-pagination button').forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
            });

            document.getElementById('table-filter').addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    memberTable.setFilter([
                        [
                            { field: 'name', type: 'like', value: value },
                            { field: 'member_code', type: 'like', value: value },
                            { field: 'phone', type: 'like', value: value }
                        ]
                    ]);
                } else {
                    memberTable.clearFilter();
                }
            });

            document.getElementById('export-csv').addEventListener('click', () => memberTable.download('csv', 'members.csv'));
            document.getElementById('export-json').addEventListener('click', () => memberTable.download('json', 'members.json'));
            document.getElementById('print-table').addEventListener('click', () => memberTable.print(false, true));
        });
    </script>
@endpush
