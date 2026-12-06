@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Pengelolaan RBAC (Role-Based Access Control)</h4>
    <p class="text-muted small">Centang hak akses (permissions) yang diizinkan untuk masing-masing Role, lalu klik Simpan.</p>
</div>

<div class="row g-4">
    @foreach($roles as $role)
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                <span>{{ $role->label }}</span>
                <span class="badge bg-warning text-dark">{{ $role->name }}</span>
            </div>
            <form action="{{ route('rbac.update', $role->id) }}" method="POST" class="card-body d-flex flex-column justify-content-between">
                @csrf
                @method('PUT')
                <div>
                    @foreach($permissions as $perm)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="permissions[]"
                               value="{{ $perm->id }}"
                               id="role_{{ $role->id }}_perm_{{ $perm->id }}"
                               {{ $role->permissions->contains($perm->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="role_{{ $role->id }}_perm_{{ $perm->id }}">
                            <strong>{{ $perm->label }}</strong><br>
                            <small class="text-muted"><code>{{ $perm->name }}</code></small>
                        </label>
                    </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-outdoor w-100 mt-3">Simpan Hak Akses {{ $role->label }}</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection