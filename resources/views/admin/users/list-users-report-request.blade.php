@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Report Request</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Astrologer Name</th>
									<th>User Name</th>
									<th>Mobile No.</th> 
									<th>Email</th> 
									<th>Gender</th> 
									<th>Question</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_users_report_request) > 0)
									@foreach($list_users_report_request as $list_users_report_request_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_users_report_request_ind->astrologer_name}}</td>
											<td>{{$list_users_report_request_ind->name}}</td>
											<td>{{$list_users_report_request_ind->mobile_no}}</td> 
											<td>{{$list_users_report_request_ind->email}}</td> 
											<td>{{$list_users_report_request_ind->gender}}</td> 
											<td>{{$list_users_report_request_ind->question}}</td> 
											<td>
												<a href="{{route('admin.accept_report_request', ['id' => $list_users_report_request_ind->id])}}" class="btn btn-sm btn-success" title="Accept Request">Accept Request</a>
											</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="8" class="text-danger text-center">List Is Empty!</td>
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
				
