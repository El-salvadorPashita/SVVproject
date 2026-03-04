@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @elseif(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="card-header">Pay Run For All</div>
                    @php
                        $user = Auth::user();
                        $isAdmin = $user->hasRole('admin');
                    @endphp
                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST"
                            action="{{ route('clientsU.update') }}">
                            @csrf
                            <br>
                            <br>
                            <button type="submit" class="btn btn-primary" @if(!$isAdmin) disabled @endif>Submit Pay Run For All</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const isAdmin = @json($isAdmin);
        const button = document.getElementById('submit-button');

        if (isAdmin) {
            const day = new Date().getDate();
            // Enable only on the 15th or 20th
            if (day === 15 || day === 20) {
                button.disabled = false;
            } else {
                button.disabled = true;
            }
        } else {
            // Just in case, ensure it's always disabled for non-admins
            button.disabled = true;
        }
    </script>
@endsection
