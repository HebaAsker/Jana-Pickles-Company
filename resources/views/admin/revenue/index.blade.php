@extends('admin.master')

@section('title', __('keywords.revenue.all'))



@section('content')


@livewireStyles()

@livewire('FilterationRevComponent')

@livewireScripts()

@endsection
