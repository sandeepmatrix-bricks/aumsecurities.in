@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Reviews</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>User Name</th>
									<th>Review</th>
									<th>Star</th> 
									<th>Date</th> 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_reviews) > 0)
									@foreach($list_reviews as $list_reviews_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_reviews_ind->user_name}}</td>
											<td>{{$list_reviews_ind->comment}}</td>
											<td>{{$list_reviews_ind->no_of_stars}}</td> 
											<td>{{date('d M Y', strtotime($list_reviews_ind->created_dt))}}</td>
											<td>
											    @if($list_reviews_ind->is_admin_approved == 0)
												    <a href="{{route('admin.approve_review', ['id' => $list_reviews_ind->id])}}" class="btn btn-sm btn-success" title="Approve Review">Approve Review</a>
                                                @else
												    <a href="{{route('admin.remove_review', ['id' => $list_reviews_ind->id])}}" class="btn btn-sm btn-info" title="Remove Review">Remove Review</a>
											    @endif

												<a href="javascript:void(0);" class="btn btn-sm btn-danger" title="Delete Review" onclick="confirm_delete({{$list_reviews_ind->id}})">Delete Review</a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this review?");
														
														if(confirmation)
														{
															window.location.href = "{{ route('admin.delete_review', ':id') }}".replace(':id', id);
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
				
