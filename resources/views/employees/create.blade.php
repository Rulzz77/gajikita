@extends('layouts.app')
@section('title','Tambah Karyawan')
@section('page-heading','Tambah Karyawan')
@section('content')<div class="page-intro"><div><h2>Tambah karyawan baru</h2><p>Lengkapi informasi dasar karyawan di bawah ini.</p></div></div><section class="panel form-panel"><form method="POST" action="{{ route('employees.store') }}">@include('employees._form')</form></section>@endsection
