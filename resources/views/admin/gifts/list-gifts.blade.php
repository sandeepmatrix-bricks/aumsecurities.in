@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Gifts</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Image</th>
									<th>Name</th>
									<th>Amount</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_gifts) > 0)
									@foreach($list_gifts as $list_gifts_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td><img src="{{asset('public/assets/images/gifts/'.$list_gifts_ind->img_src)}}" style="width: 35px; height:30px;"></td>
											<td>{{$list_gifts_ind->name}}</td>
											<td>{{round($list_gifts_ind->amount)}}</td> 
											<td>
												<a href="{{route('admin.view_gift_details')}}/{{$list_gifts_ind->id}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_gifts_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this gift?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_gift')}}/"+id;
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
				
