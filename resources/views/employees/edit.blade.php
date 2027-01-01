@extends('layouts.app')
@section('title','Edit Karyawan')
@section('page-heading','Edit Karyawan')
@section('content')<div class="page-intro"><div><h2>Perbarui data karyawan</h2><p>{{ $employee->employee_code }} · {{ $employee->full_name }}</p></div></div><section class="panel form-panel"><form method="POST" action="{{ route('employees.update',$employee) }}">@method('PUT')@include('employees._form')</form></section>@endsection
