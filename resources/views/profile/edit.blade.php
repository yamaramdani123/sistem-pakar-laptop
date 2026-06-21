@extends('layouts.admin')
@section('title', 'Profile')
@section('page-title', 'Profile')

@section('content')
<div class="row">
    <div class="col-md-6">
        @include('profile.partials.update-profile-information-form')
    </div>
    <div class="col-md-6">
        @include('profile.partials.update-password-form')
        <div class="mt-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
