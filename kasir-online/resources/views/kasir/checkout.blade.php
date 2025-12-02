@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2>Pembayaran</h2>
    
    <div class="row">
        <div class="col-md-8">
            <h4>Rincian Belanja</h4>
            <table class="table">
                @foreach($cart as $id => $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>Rp {{ number_format($item['price']) }} × {{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($item['price'] * $item['quantity']) }}</td>
                </tr>
                @endforeach
                <tr class="table-success">
                    <th colspan="2">Total Belanja</th>
                    <th>Rp {{ number_format($total) }}</th>
                </tr>
            </table>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pos.checkout') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Uang Dibayar</label>
                            <input type="number" name="paid_amount" class="form-control form-control-lg text-end" 
                                   required min="{{ $total }}" value="{{ $total }}">
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            BAYAR & CETAK STRUK
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection