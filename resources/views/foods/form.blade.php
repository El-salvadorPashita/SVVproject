@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Add Food</div>

                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST" action="{{ route('foodStore')}}">
                            @csrf
                            <div class="form-group">
                                <label for="foodName">Name</label>
                                <textarea name="name" id="name" class="form-control" required=""></textarea>
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="foodPrice">Price N$</label>
                                <input type="number" id="price" name="price" class="form-control" required="">
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="foodPrice">End Date</label>
                                <input type="date" id="eDate" name="eDate" class="form-control" required="">
                            </div>
                            <br>
                            <br>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
