
@extends('admins.layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Edit Data UMKM</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.umkms.update', $umkm->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admins.umkms._form')
            </form>
        </div>
    </div>
</div>
@endsection
