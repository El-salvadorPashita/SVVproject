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
                    <div class="card-header">Update Order: {{ $order->id }}</div>

                    <div class="card-body">
                        <form name="add-blog-post-form" id="add-blog-post-form" method="POST"
                            action="{{ route('order.update') }}">
                            @csrf
                            <br>
                            <div class="form-group">
                                <input type="number" id="id" name="id" class="form-control" required=""
                                    hidden value="{{ $order->id }}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Owner</label>
                                <input type="text" id="owner" name="owner" class="form-control" required=""
                                    readonly value="{{ $order->created_by}}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" id="name" name="name" class="form-control" required=""
                                    readonly value="{{ $order->name }}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" id="price" name="price" class="form-control" required=""
                                   readonly value="{{ $order->price }}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" id="quantity" name="quantity" class="form-control" required=""
                                    readonly value="{{ $order->quantity }}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Outstanding</label>
                                <input type="number" id="outstanding" name="outstanding" class="form-control"
                                    required="" readonly value="{{ $order->outstanding }}">
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-group" name="status" required="" id="status">
                                    <option value="" disabled>{{ $order->status }}</option>
                                    <option value="Confirmed">Confirmed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>
                            <br>
                            @hasanyrole('admin|agent')
                              <div class="form-group">
                                <label>Pay Type</label>
                                <select class="form-group" name="paytype" id="paytype">
                                    <option value="" disabled>{{ $order->paytype }}</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Swipe">Swipe</option>
                                </select>
                            </div>
                            <br>
                            <div class="form-group">
                                <label>Paid</label>
                                <input type="number" id="paid" name="paid" class="form-control" 
                                    value="">
                            </div>
                            <br>
                            @endrole
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
