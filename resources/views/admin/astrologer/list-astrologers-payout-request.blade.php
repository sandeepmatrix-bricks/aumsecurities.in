@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Astrolgers Request</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Astrologer Name</th>
									<th>Request Amount</th> 
									<th>Pending Amount</th>
									<th>Date</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_astrologers_payout_request) > 0)
									@foreach($list_astrologers_payout_request as $list_astrologers_payout_request_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_astrologers_payout_request_ind->astrologer_name}}</td>
											<td>Rs.{{round($list_astrologers_payout_request_ind->request_amount)}}</td>
											<td>Rs.{{round($list_astrologers_payout_request_ind->pending_amount)}}</td> 
											<td>{{date('d M Y', strtotime($list_astrologers_payout_request_ind->created_at))}}</td> 
											<td>
												<a href="{{route('admin.show_pay_amount', ['id' => $list_astrologers_payout_request_ind->id])}}" class="btn btn-sm btn-success" title="Pay Amount">Pay Amount</a>
											</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="6" class="text-danger text-center">List Is Empty!</td>
									</tr>
								@endif
							</tbody> 
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
