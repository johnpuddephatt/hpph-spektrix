@extends('layouts.default', ['header_class' => 'text-black'])

@section('content')
    <div class="container flex flex-row items-end justify-between bg-sand pb-6 pt-36">
        <h1 class="type-medium lg:type-large">Signup</h1>
    </div>

    @include('blocks.signup-form', ['form' => $form])
@endsection
