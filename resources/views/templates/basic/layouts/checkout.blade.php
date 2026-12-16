@extends('Template::layouts.master')

@section('content')
    <div class="container py-60">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                @if (!empty($pageTitle))
                    <div class="mb-4 pb-3 border-bottom" style="border-color: #EAD8D4 !important;">
                        <h1 class="mb-0" style="font-family: 'Cormorant', Georgia, serif; font-size: 32px; font-weight: 600; color: #23181C;">
                            {{ __($pageTitle) }}
                        </h1>
                    </div>
                @endif

                @yield('blade')
            </div>
        </div>
    </div>
@endsection
