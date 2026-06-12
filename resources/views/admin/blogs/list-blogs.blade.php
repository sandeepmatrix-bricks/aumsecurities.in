@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Blogs</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Image</th>
									<th>Title</th>
									<th>Blog By</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_blogs) > 0)
									@foreach($list_blogs as $list_blogs_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td><img src="{{asset('public/assets/images/blogs/'.$list_blogs_ind->img_src)}}" style="width: 150px; height:100px;"></td>
											<td>{{$list_blogs_ind->title}}</td>
											<td>{{$list_blogs_ind->blog_by}}</td> 
											<td>
												<a href="{{route('admin.view_blog_details')}}/{{$list_blogs_ind->id}}" class="btn btn-xs btn-warning" title="Edit Blog"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete Blog" onclick="confirm_delete({{$list_blogs_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this blog?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_blog')}}/"+id;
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
				
