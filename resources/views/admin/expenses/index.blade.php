@extends('admin.master')

@section('title', __('keywords.expense.all'))



@section('content')


@livewireStyles()

@livewire('FilterationComponent')

@livewireScripts()

@endsection
