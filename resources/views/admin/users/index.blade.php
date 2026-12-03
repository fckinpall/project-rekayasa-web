@extends('admin.template')
@section('title', 'Halaman User')
@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Data User</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" id="btnAdd">Tambah Data</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="tb_user">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1" aria-labelledby="modalUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUser">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUserLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password <small class="text-muted" id="passwordHint">(Wajib diisi)</small></label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const baseUrl = "{{ url('/api/users') }}";

        function showUserModal() {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUser')).show();
            } else if (typeof $.fn.modal === 'function') {
                $('#modalUser').modal('show');
            } else {
                toastr.error('Plugin modal Bootstrap tidak ditemukan di template.');
            }
        }

        function hideUserModal() {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUser')).hide();
            } else if (typeof $.fn.modal === 'function') {
                $('#modalUser').modal('hide');
            }
        }

        const table = $('#tb_user').DataTable({
            ajax: {
                url: '{{ route("list-users") }}',
                dataSrc: "data",
                method: "GET",
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal memuat data user.';
                    toastr.error(msg);
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name', defaultContent: '-' },
                { data: 'email', defaultContent: '-' },
                { data: 'phone', defaultContent: '-' },
                { data: 'address', defaultContent: '-' },
                { data: 'role', defaultContent: '-' },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `
                            <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ],
            initComplete: function(settings, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            }
        });

        function fillFormUser(user) {
            $('#name').val(user.name ?? '');
            $('#email').val(user.email ?? '');
            $('#phone').val(user.phone ?? '');
            $('#address').val(user.address ?? '');
            $('#role').val(user.role ?? '');
            showUserModal();
        }

        $('#btnAdd').on('click', function() {
            $('#formUser')[0].reset();
            $('#user_id').val('');
            $('#modalUserLabel').text('Tambah User');
            $('#password').attr('required', true);
            $('#passwordHint').text('(Wajib diisi)');
            showUserModal();
        });

        $('#tb_user').on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            const rowData = table.row($(this).closest('tr')).data();

            $('#formUser')[0].reset();
            $('#user_id').val(id);
            $('#modalUserLabel').text('Edit User');
            $('#password').removeAttr('required');
            $('#passwordHint').text('(Kosongkan jika tidak ingin mengubah)');

            $.ajax({
                url: `${baseUrl}/${id}`,
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                success: function(res) {
                    fillFormUser(res.data ?? res);
                },
                error: function() {
                    if (rowData) {
                        fillFormUser(rowData);
                    } else {
                        toastr.error('Gagal mengambil detail user.');
                    }
                }
            });
        });

        $('#formUser').on('submit', function(e) {
            e.preventDefault();

            const id = $('#user_id').val();
            const isEdit = Boolean(id);
            const url = isEdit ? `${baseUrl}/${id}` : baseUrl;
            const method = isEdit ? 'PUT' : 'POST';

            const payload = {
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                address: $('#address').val(),
                role: $('#role').val()
            };

            const passwordVal = $('#password').val();
            if (passwordVal) {
                payload.password = passwordVal;
            }

            $('#btnSave').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: url,
                method: method,
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                data: payload,
                success: function(res) {
                    hideUserModal();
                    table.ajax.reload(null, false);
                    toastr.success(res.message || (isEdit ? 'User berhasil diperbarui.' : 'User berhasil ditambahkan.'));
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        toastr.error(errors.join('<br>'));
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data.');
                    }
                },
                complete: function() {
                    $('#btnSave').prop('disabled', false).text('Simpan');
                }
            });
        });

        $('#tb_user').on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            if (!confirm('Yakin ingin menghapus user ini?')) return;

            $.ajax({
                url: `${baseUrl}/${id}`,
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                success: function(res) {
                    table.ajax.reload(null, false);
                    toastr.success(res.message || 'User berhasil dihapus.');
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Gagal menghapus user.');
                }
            });
        });
    });
</script>
@endpush
