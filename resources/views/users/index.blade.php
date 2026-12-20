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
                    <h1 class="mb-0 fs-3">Users</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Users</li>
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
                                data-bs-target="#createUserModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                USER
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

                            <div id="user-table" aria-label="Users"></div>
                            <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                        </div>

                        <div class="card-footer">Master Data Users</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
@endsection

@section('modal')
    @include('users.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    <script>
        let userTable;

        function openEditUser(id) {
            const row = userTable.getRow(id);
            if (!row) return;
            const data = row.getData();

            document.getElementById('editUserForm').action = "{{ url('users') }}/" + data.id;
            document.getElementById('edit_name').value = data.name ?? '';
            document.getElementById('edit_email').value = data.email ?? '';
            document.getElementById('edit_role').value = data.role ?? 'kasir';
            document.getElementById('edit_password').value = '';

            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            modal.show();
        }

        function deleteUser(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) return;

            fetch("{{ url('users') }}/" + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    userTable.setData();
                } else {
                    alert('Gagal menghapus user.');
                }
            })
            .catch(() => alert('Terjadi kesalahan saat menghapus user.'));
        }

        document.addEventListener('DOMContentLoaded', () => {
            userTable = new Tabulator('#user-table', {
                ajaxURL: "{{ route('users.api') }}",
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
                        width: 80,
                        headerSort: true
                    },
                    {
                        title: 'Name',
                        field: 'name'
                    },
                    {
                        title: 'Email',
                        field: 'email'
                    },
                    {
                        title: 'Role',
                        field: 'role',
                        width: 120,
                        formatter: function (cell) {
                            const role = cell.getValue() || 'kasir';
                            const badgeClass = role === 'admin' ? 'bg-primary' : 'bg-info';
                            return `<span class="badge ${badgeClass} text-uppercase">${role}</span>`;
                        }
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        formatter: function (cell) {
                            const id = cell.getValue();
                            return `
                                <button type="button" onclick="openEditUser(${id})" class="btn btn-sm btn-success">Edit</button>
                                <button type="button" onclick="deleteUser(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
                        },
                        headerSort: false,
                        width: 180,
                        hozAlign: 'center'
                    }
                ]
            });

            userTable.on('tableBuilt', () => {
                const grid = document.getElementById('user-table');
                grid.removeAttribute('aria-owns');
                grid.querySelector('.tabulator-tableholder').setAttribute('role', 'rowgroup');
                grid.querySelector('.tabulator-table').setAttribute('role', 'presentation');
            });

            userTable.on('renderComplete', () => {
                document.querySelectorAll('#table-pagination button').forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
            });

            document.getElementById('table-filter').addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    userTable.setFilter([
                        [
                            { field: 'name', type: 'like', value: value },
                            { field: 'email', type: 'like', value: value }
                        ]
                    ]);
                } else {
                    userTable.clearFilter();
                }
            });

            document.getElementById('export-csv').addEventListener('click', () => userTable.download('csv', 'users.csv'));
            document.getElementById('export-json').addEventListener('click', () => userTable.download('json', 'users.json'));
            document.getElementById('print-table').addEventListener('click', () => userTable.print(false, true));
        });
    </script>
@endpush
