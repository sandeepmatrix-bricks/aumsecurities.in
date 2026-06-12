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
												<a href="{{route('admin.show_set_commission', ['id' => $list_astrologer_request_ind->id])}}" class="btn btn-sm btn-secondary" title="Set Amount & Commission">Set Amount & Commission</a>

												<a href="#" class="btn btn-sm btn-success" title="Approve" onclick="confirm_approve({{$list_astrologer_request_ind->id}})">Approve</a>

												<a href="#" class="btn btn-sm btn-danger" title="Reject" onclick="confirm_reject({{$list_astrologer_request_ind->id}})">Reject</a>

												<script>
													function confirm_approve(id) 
													{
														var approve_confirmation = confirm("Are you sure you want to accept astrologer request?");
														
														if(approve_confirmation)
														{
															window.location.href = "{{ route('admin.approve_astrologer', ':id') }}".replace(':id', id);
														}
													}

													function confirm_reject(id) 
													{
														var reject_confirmation = confirm("Are you sure you want to reject astrologer request?");
														
														if(reject_confirmation)
														{
															window.location.href = "{{ route('admin.reject_astrologer', ':id') }}".replace(':id', id);
														}
													}
												</script>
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
				
