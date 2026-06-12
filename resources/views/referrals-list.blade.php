@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
<h1>Refer a Friend List Data</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Refer a Friend List Data</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <style>
    .card-header .border-start {
    border-color: rgba(255,255,255,0.5); /* semi-transparent white */
}
</style>

<section class="contact-section alternat-2 sec-pad centred pt-0" style="background:#f9f9f9; padding:60px 0;">
    <div class="" style="max-width:1157px; margin:0 auto;">
        <div class="sec-title text-center mb-4">
            <br>
            <h2 style="font-size:28px; font-weight:700; color:#333;">Referrals List</h2>
            <p style="color:#666;">Below are the latest referrals submitted.</p>
        </div>

        <!-- Export Button -->
        <div class="text-right mb-3">
            <a href="{{ route('export_referrals') }}" class="btn btn-success" 
               style="background: linear-gradient(333deg, #1C6A9D 0%, #7A356B 98%); color:#fff; padding: 15px; width: 22%;">
                <i class="fa fa-download"></i> Export CSV
            </a>
        </div>

        @forelse($users as $key => $user)
            <!-- Main User -->
            <div class="table-responsive">
    <table class="table table-bordered referal-list align-middle text-center">
        <thead style="background:#1C6A9D; color:#fff;">
            <tr>
<td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->client_code }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->mobile_no }}</td>
                <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
            </tr>
        </thead>
        <tbody>
           
            <tr>
                <td colspan="5">
                    @if($user->referrals->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead style="background:#7A356B; color:#fff;">
                                    <tr>
                                        <th>#</th>
                                        <th>Referral Name</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Referred Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->referrals as $index => $ref)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ $ref->name }}</td>
                                            <td>{{ $ref->mobile_no }}</td>
                                            <td>{{ $ref->email }}</td>
                                            <td>{{ \Carbon\Carbon::parse($ref->created_at)->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No referrals added yet.</p>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="card mb-4">
  
    <!--<div class="card-header" style="background:#1C6A9D; color:#fff;">-->
    <!--    <div class="row text-center align-items-center">-->
    <!--        <div class="col-md-3">-->
    <!--            <strong>{{ $user->name }}</strong>-->
    <!--        </div>-->
    <!--        <div class="col-md-3 border-start">-->
    <!--            <span>{{ $user->client_code }}</span>-->
    <!--        </div>-->
    <!--        <div class="col-md-3 border-start">-->
    <!--            <span>{{ $user->email }}</span>-->
    <!--        </div>-->
    <!--        <div class="col-md-2 border-start">-->
    <!--            <span>{{ $user->mobile_no }}</span>-->
    <!--        </div>-->
    <!--        <div class="col-md-1 border-start text-right">-->
    <!--            <span>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</span>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->



<!--    <div class="card-body">-->
        <!-- Referrals of this user -->
<!--        @if($user->referrals->count())-->
<!--            <div class="table-responsive">-->
<!--                <table class="table table-bordered table-striped align-middle">-->
<!--                    <thead style="background: #7A356B; color:#fff;">-->
<!--                        <tr>-->
<!--                            <th>#</th>-->
<!--                            <th>Referral Name</th>-->
<!--                            <th>Mobile</th>-->
<!--                            <th>Email</th>-->
<!--                            <th>Referred Date</th>-->
<!--                        </tr>-->
<!--                    </thead>-->
<!--                    <tbody>-->
<!--                        @foreach($user->referrals as $index => $ref)-->
<!--                            <tr>-->
<!--                                <td>{{ $index+1 }}</td>-->
<!--                                <td>{{ $ref->name }}</td>-->
<!--                                <td>{{ $ref->mobile_no }}</td>-->
<!--                                <td>{{ $ref->email }}</td>-->
<!--                                <td>{{ \Carbon\Carbon::parse($ref->created_at)->format('d M Y') }}</td>-->
<!--                            </tr>-->
<!--                        @endforeach-->
<!--                    </tbody>-->
<!--                </table>-->
<!--            </div>-->
<!--        @else-->
<!--            <p class="text-muted">No referrals added yet.</p>-->
<!--        @endif-->
<!--    </div>-->
<!--</div>-->
        @empty
            <p class="text-center text-muted">No referrals found.</p>
        @endforelse

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</section>


@endsection