@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="banner-section">
						<h4 class="box-title">List Videos</h4>
						<button class="btn btn-xs btn-primary" onclick="window.location.href = '{{route('admin.show_add_video', ['id' => $video_category_id])}}'">Add Video</button>
					</div>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Title</th>
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_videos) > 0)
									@foreach($list_videos as $list_videos_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_videos_ind->title}}</td>
											<td>
												<a href="{{route('admin.view_video_details')}}/{{$list_videos_ind->id}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_videos_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this video?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_video')}}/"+id;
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

<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
