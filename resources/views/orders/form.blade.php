@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Add Order</div>

                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST" action="{{ route('orderStore')}}">
                            @csrf
                            <select class="form-group" name="name" required id="name">
                                <option value="option_select" disabled selected>food options</option>
                                @foreach ($foodAll as $foods)
                                    <option value="{{ $foods->name}}">
                                        {{ $foods->name.' N$ '.$foods->price}}</option>
                                @endforeach
                            </select>
                            <br>
                            <br>
                            <div class="form-group">
                                <label for="foodPrice">Quantity</label>
                                <input type="number" id="Quantity" name="Quantity" class="form-control" required="">
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
