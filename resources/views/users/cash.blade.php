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
                    <div class="card-header">Client Pay Run Cash</div>
                    @php
                        $user = Auth::user();
                        $isAdmin = $user->hasRole('admin');
                    @endphp
                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST"
                            action="{{ route('client.cash') }}">
                            @csrf
                            <br>
                            <div class="form-group">
                                <label>Client Name</label>
                                <select class="form-group" name="cname" required id="cname">
                                    <option value="" disabled selected>......</option>
                                    @foreach ($userAll as $clients)
                                        <option value="{{ $clients->name }}">
                                            {{ $clients->name . ' Balance N$ ' . $clients->balance }}</option>
                                    @endforeach
                                </select>
                                <br>
                                <br>
                                <button type="submit" class="btn btn-primary"  id="submit-button" 
                                    @if(!$isAdmin) disabled @endif >Submit</button>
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
       
            button.disabled = false;
     
    } else {
        // Just in case, ensure it's always disabled for non-admins
        button.disabled = true;
    }
</script>
@endsection
