@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<div class="banner-section">
							<h4 class="box-title">List Banners</h4>
						</div>
						<div class="table-responsive">
							<table class="table datatable table-bordered">
								<thead> 
									<tr> 
										<th>Sr No.</th>
										<th>Image</th>
										<th>Title</th> 
										<th>Action</th> 
									</tr> 
								</thead> 
								<tbody> 
									<?php $i = 1; ?>
									@if(COUNT($list_banners) > 0)
										@foreach($list_banners as $list_banners_ind)
											<tr> 
												<th scope="row">{{$i++}}</th>
												<td><img src="{{asset('public/assets/images/banners/'.$list_banners_ind->img_src)}}" style="width: 150px; height:100px;"></td>
												<td>{{$list_banners_ind->title}}</td> 
												<td>
													<a href="{{route('admin.view_banner_details')}}/{{$list_banners_ind->id}}" class="btn btn-xs btn-warning" title="Edit Banner"><i class="fa fa-pencil" aria-hidden="true"></i></a>

													<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete Banner" onclick="confirm_delete({{$list_banners_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

													<script>
														function confirm_delete(id) 
														{
															var confirmation = confirm("Are you sure you want to delete this banner?");
															
															if(confirmation)
															{
																window.location.href = "{{route('admin.delete_banner')}}/"+id;
															}
														}
													</script>
												</td> 
											</tr> 
										@endforeach
									@else
										<tr>
											<td colspan="4" class="text-danger text-center">List Is Empty!</td>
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
</div>

<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
