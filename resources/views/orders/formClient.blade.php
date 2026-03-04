@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Add Order</div>
                    @php
                        $user = Auth::user();
                        $has24hrAccess = $user->hasRole(['admin', 'agent']); // uses model_has_roles under the hood
                    @endphp
                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST"
                            action="{{ route('orderStoreC') }}">
                            @csrf
                             <label>Food Options</label>
                            <select class="form-group" name="name" required id="name">
                                <option value="" disabled selected>......</option>
                                @foreach ($foodAll as $foods)
                                    <option value="{{ $foods->name }}">
                                        {{ $foods->name . ' N$ ' . $foods->price }}</option>
                                @endforeach
                            </select>
                            <br>
                            <br>
                            <div class="form-group">
                                <label for="foodPrice">Quantity</label>
                                <input type="number" id="Quantity" name="Quantity" class="form-control" required="">
                            </div>
                            <br>
                             <label>Client Name</label>
                                <select class="form-group" name="cname" required id="cname">
                                    <option value="" disabled selected>......</option>
                                    @foreach ($userAll as $clients)
                                        <option value="{{ $clients->name }}">
                                            {{ $clients->name}}</option>
                                    @endforeach
                                </select>
                                <br>
                                <br>
                            <button type="submit" id="time-based-button" class="btn btn-primary"
                                @if (!$has24hrAccess) disabled @endif>Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const has24hrAccess = @json($has24hrAccess); // true or false from backend
        const button = document.getElementById('time-based-button');

        if (!has24hrAccess) {
            const now = new Date();
            const hour = now.getHours();

            // Enable only between 06:00 and 12:00
            if (hour >= 6 && hour < 12) {
                button.disabled = false;
            } else {
                button.disabled = true;
            }
        } else {
            // Always enable for admin/agent
            button.disabled = false;
        }
    </script>
@endsection
