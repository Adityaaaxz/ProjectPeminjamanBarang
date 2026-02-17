@extends('layouts.user_type.auth')

@section('content')

<div>
  <div class="row">
    <div class="col-12">
      <div class="card mb-4 mx-4">
        <div class="card-header pb-0">
          <div class="d-flex flex-row justify-content-between">
            <h5 class="mb-0">All Users</h5>
            <button class="btn bg-gradient-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#newUserModal">
              + New User
            </button>
          </div>
        </div>

        {{-- NOTIF --}}
        @if(session('success'))
        <div id="success-alert" class="alert alert-success mx-4 mt-3">
          {{ session('success') }}
        </div>
        @endif

        <script>
          document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
              const alert = document.getElementById('success-alert');
              if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
              }
            }, 2000);
          });
        </script>

        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th class="text-center">Name</th>
                  <th class="text-center">Email</th>
                  <th class="text-center">Role</th>
                  <th class="text-center">Action</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>

              <tbody>
                @foreach($users as $user)
                <tr>
                  <td class="ps-4">{{ $user->id }}</td>

                  <td class="text-center">{{ $user->name }}</td>

                  <td class="text-center">{{ $user->email }}</td>

                  <td class="text-center">
                    <span class="badge bg-gradient-info">
                      {{ $user->role }}
                    </span>
                  </td>

                  <td class="text-center">

                    {{-- EDIT (PAKAI MODAL) --}}
                    <button
                      type="button"
                      class="btn btn-sm bg-gradient-info me-1 d-inline-flex align-items-center"
                      data-bs-toggle="modal"
                      data-bs-target="#editUserModal"
                      data-id="{{ $user->id }}"
                      data-name="{{ $user->name }}"
                      data-email="{{ $user->email }}"
                      data-role="{{ $user->role }}">
                      <i class="fas fa-edit me-1 text-white"></i>
                      <span class="text-white text-xs">Edit</span>
                    </button>

                    {{-- DELETE --}}
                    <form
                      action="{{ route('user.destroy', $user->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus user ini?')">
                      @csrf
                      @method('DELETE')

                      <button
                        type="submit"
                        class="btn btn-sm bg-gradient-danger d-inline-flex align-items-center">
                        <i class="fas fa-trash me-1 text-white"></i>
                        <span class="text-white text-xs">Delete</span>
                      </button>
                    </form>
                  </td>

                </tr>
                @endforeach
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL TAMBAH USER --}}
<div class="modal fade" id="newUserModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title">Tambah User</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
              <option value="">-- Pilih Role --</option>
              <option value="Admin">Admin</option>
              <option value="Creator">Creator</option>
              <option value="Member">Member</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn bg-gradient-primary">Simpan</button>
        </div>

      </form>

    </div>
  </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <form method="POST" id="editUserForm">
        @csrf
        @method('PUT')


        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" id="edit-name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" id="edit-email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Role</label>
            <select name="role" id="edit-role" class="form-select" required>
              <option value="Admin">Admin</option>
              <option value="Creator">Creator</option>
              <option value="Member">Member</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn bg-gradient-info">Update</button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
  const editModal = document.getElementById('editUserModal');

  editModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;

    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    const email = button.getAttribute('data-email');
    const role = button.getAttribute('data-role');

    document.getElementById('edit-name').value = name;
    document.getElementById('edit-email').value = email;
    document.getElementById('edit-role').value = role;

    // 🔥 INI YANG TADI BELUM KESET
    document.getElementById('editUserForm').action =
      `/user-management/${id}`;
  });
</script>


@endsection