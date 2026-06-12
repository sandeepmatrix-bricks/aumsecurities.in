@extends('layouts.app')
@section('title', 'Investor Forms and Formats – Account & Compliance Documents | AUM Securities')

@section('meta_description', 'Downloadable account opening, KYC, and compliance forms required for trading and investment activities. Official templates approved under regulatory guidelines.')

@section('meta')
    <meta name="description" content="Downloadable account opening, KYC, and compliance forms required for trading and investment activities. Official templates approved under regulatory guidelines.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Forms &amp; Formats
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Forms &amp; Formats</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Investor Forms & Mandatory Compliance Formats</h1>

    <!-- Documents Section -->
    <section class="documents-wrap py-5">
        <div class="container">
            <h2 class="text-left mb-5" style="font-size: 32px; font-weight: 700; color: #116a9a;">
                Forms &amp; Formats
            </h2>            

            <ul class="custom-doc-list">
                <li><a href="{{ asset('/public/assets/documents/closure Form 12.09.2025.pdf') }}" target="_blank">Closure Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/dematerialisation-request-form.pdf') }}" target="_blank">Dematerialisation Request Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/freeze-unfreeze-form.pdf') }}" target="_blank">Freeze / Unfreeze Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/pledge-request-form.pdf') }}" target="_blank">Pledge Request Form (PRF)</a></li>
                <li><a href="{{ asset('/public/assets/documents/unpledge-request-form.pdf') }}" target="_blank">Unpledge Request Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/Individual-forms.pdf') }}" target="_blank">Individual Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/Non-Individual-forms.pdf') }}" target="_blank">Non Individual Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/account-details-modification-form.pdf') }}" target="_blank">Account Details Addition / Modification / Deletion Request Form</a></li>
                <li><a href="{{ asset('/public/assets/documents/Request for Delivery Instruction Booklet.pdf') }}" target="_blank">Request for Delivery Instruction Booklet</a></li>
                <li><a href="{{ asset('/public/assets/documents/Saral-Account-Opening-Form.pdf') }}" target="_blank">Saral Account Opening Form</a></li>
            </ul>


        </div>
    </section>

    <style>
        .custom-doc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .custom-doc-list li {
            font-size: 18px; /* between 20-22px */
            color: #116a9a;
            margin-bottom: 12px;
            position: relative;
            padding-left: 28px;
        }
        .custom-doc-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #116a9a;
            font-size: 26px;
            line-height: 1;
        }
        .custom-doc-list a {
            text-decoration: none;
            color: #116a9a;
            transition: color 0.3s ease;
        }
        .custom-doc-list a:hover {
            color: #0d4d6e;
            text-decoration: underline;
        }
    </style>
@endsection
