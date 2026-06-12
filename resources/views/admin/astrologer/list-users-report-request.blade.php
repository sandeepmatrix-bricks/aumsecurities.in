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
									<th>Name</th>
									<th>Mobile No.</th> 
									<th>Email</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_astrologer_request) > 0)
									@foreach($list_astrologer_request as $list_astrologer_request_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_astrologer_request_ind->name}}</td>
											<td>{{$list_astrologer_request_ind->mobile_no}}</td> 
											<td>{{$list_astrologer_request_ind->email}}</td> 
											<td>
												<a href="{{route('admin.approve_astrologer', ['id' => $list_astrologer_request_ind->id])}}" class="btn btn-sm btn-success" title="Approve"><i class="fa fa-thumbs-up" aria-hidden="true"> Approve</i></a>

												<a href="{{route('admin.reject_astrologer', ['id' => $list_astrologer_request_ind->id])}}" class="btn btn-sm btn-danger" title="Reject"><i class="fa fa-thumbs-down" aria-hidden="true"> Reject</i></a>
											</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="5" class="text-danger text-center">List Is Empty!</td>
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
				
