@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List SEO Tags</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Page Name</th>
									<th>Date</th> 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_seo_tags) > 0)
									@foreach($list_seo_tags as $list_seo_tags_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_seo_tags_ind->page_name}}</td>
											<td>{{date('d M Y', strtotime($list_seo_tags_ind->created_at))}}</td> 
											<td>
												<a href="{{route('admin.view_seo_tag_details',['id' => $list_seo_tags_ind->id])}}" class="btn btn-xs btn-primary" title="Edit SEO Tag">Edit SEO Tag</a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete SEO Tag" onclick="confirm_delete({{$list_seo_tags_ind->id}})">Delete SEO Tag</a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this SEO tag?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_seo_tag')}}/"+id;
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
				
