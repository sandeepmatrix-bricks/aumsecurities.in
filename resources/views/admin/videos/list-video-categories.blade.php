@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Video Categories</h4>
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
								@if(COUNT($list_video_categories) > 0)
									@foreach($list_video_categories as $list_video_categories_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_video_categories_ind->name}}</td>
											<td>
												<a href="{{route('admin.list_videos',['id' => $list_video_categories_ind->id])}}" class="btn btn-xs btn-primary" title="List Videos"><i class="fa fa-list" aria-hidden="true"></i></a>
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
				
