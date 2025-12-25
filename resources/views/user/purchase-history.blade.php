@extends('layouts/main') 
@section('container')

{{-- @dd($transactions) --}}
<div class="container my-5">
    <h1 class="mb-4">Purchase history</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th colspan="2">Courses</th>
                <th>Date</th>
                <th>Total price</th>
                <th>Payment type</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $transaction)
            <tr>
                <td><i data-feather="shopping-cart"></i></td>
                <td>
                    
                    <a href="#" class="text-primary">{{$transaction->courses->title}}</a>
                </td>
                <td>{{$transaction->payment_date}}</td>
                <td>Rp{{number_format($transaction->amount)}}</td>
                <td>{{$transaction->methods->payment_method}}</td> 
            </tr>           
            @endforeach
        </tbody>
    </table>
</div>
@endsection