@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        {{-- Stock Price Quote --}} Search Result
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="javascript:void(0);">{{-- Company --}} Search Result</a></li>
                            {{-- <li><a>Stock Price Quote</a></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="strock-info-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    @if(isset($data['nse']) && count($data['nse']) > 0)
                        @foreach($data['nse'] as $nse_stock)
                            <div class="strock-info-text">
                                <h1><a href="{{ route('company_details', ['slug' => Illuminate\Support\Str::slug($nse_stock['S_Name']), 'fin_code' => $nse_stock['FINCODE']]) }}">{{ $nse_stock['compname'] }}</a></h1>
                                <ul class="strock-info-list">
                                    <li><b>BSE : </b> @if(isset($data['bse']) && count($data['bse']) > 0) {{ 'Available' }} @else {{ 'NA' }} @endif</li>
                                    <li><b>SYMBOL : </b> @if($nse_stock['SYMBOL']) {{ $nse_stock['SYMBOL'] }} @else {{ 'NA' }} @endif</li>
                                    <li><b>FIN CODE : </b> @if($nse_stock['FINCODE']) {{ $nse_stock['FINCODE'] }} @else {{ 'NA' }} @endif</li>
                                    <li><b>SCRIP CODE : </b> @if($nse_stock['SCRIPCODE']) {{ $nse_stock['SCRIPCODE'] }} @else {{ 'NA' }} @endif</li>
                                    <li><b>ISIN CODE : </b> @if($nse_stock['ISIN']) {{ $nse_stock['ISIN'] }} @else {{ 'NA' }} @endif</li>
                                </ul>
                            </div>
                        @endforeach
                    @else
                        <div class="strock-info-text text-center">
                            <h1>No Result Found!</h1>
                        </div>
                    @endif

                    {{-- @if(isset($data['bse']) && count($data['bse']) > 0)
                        @foreach($data['bse'] as $bse_stock)
                            <div class="strock-info-text">
                                <h1>{{ $bse_stock['compname'] }}</h1>
                                <ul class="strock-info-list">
                                    <li><b>SYMBOL : </b> {{ $bse_stock['SYMBOL'] ?? 'NA' }}</li>
                                    <li><b>FIN CODE : </b> {{ $bse_stock['FINCODE'] }}</li>
                                    <li><b>SCRIP CODE : </b> {{ $bse_stock['SCRIPCODE'] }}</li>
                                    <li><b>ISIN CODE : </b> {{ $bse_stock['ISIN'] }}</li>
                                </ul>
                            </div>
                        @endforeach
                    @endif --}}
                </div>
            </div>
        </div>
    </section>
@endsection