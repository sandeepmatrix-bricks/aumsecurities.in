@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Astrolger Categories</h4>
					<div class="card-content">
						<form action="{{route('admin.add_astrologer_categories')}}" method="post">
						{{csrf_field()}}
							<div class="form-group row">
								<div class="col-md-10">
									<label>Name <span class="text-danger"> *</span></label>
									<input type="text" class="form-control" name="name" id="name">
									<input type="hidden" class="form-control" name="slug" id="slug">
									
									@if ($errors->has('name'))
										<span class="text-danger">{{ $errors->first('name') }}</span>
									@endif
								</div>
								<div class="col-md-2">
									<button type="submit" name="submit" class="btn btn-primary" style="margin-top:19%;">Add</button>
								</div>
							</div>
						</form>
					</div>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Name</th>
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_astrologer_categories) > 0)
									@foreach($list_astrologer_categories as $list_astrologer_categories_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_astrologer_categories_ind->name}}</td>
											<td>
												<a href="{{route('admin.view_astrologer_categories_details')}}/{{$list_astrologer_categories_ind->id}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_astrologer_categories_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												@if($list_astrologer_categories_ind->status == 1)
													<a href="{{route('admin.deactivate_astrologer_categories')}}/{{$list_astrologer_categories_ind->id}}" class="btn btn-xs btn-danger" title="Deactivate"><i class="fa fa-thumbs-down" aria-hidden="true"></i></a>
												@else
													<a href="{{route('admin.activate_astrologer_categories')}}/{{$list_astrologer_categories_ind->id}}" class="btn btn-xs btn-success" title="Activate"><i class="fa fa-thumbs-up" aria-hidden="true"></i></a>
												@endif

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this category?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_astrologer_categories')}}/"+id;
														}
													}
												</script>
											</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="3" class="text-danger text-center">List Is Empty!</td>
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
<script>
	document.addEventListener("DOMContentLoaded", function() {
		const titleInput = document.getElementById("name");
		const slugInput = document.getElementById("slug");
		
		titleInput.addEventListener("input", function() {
			const titleValue = titleInput.value;
			const slugValue = titleValue
			.toLowerCase()
			.replace(/ /g, "-")
			.replace(/[^\w-]/g, "");
			
			slugInput.value = slugValue;
		});
	});
</script>

<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
