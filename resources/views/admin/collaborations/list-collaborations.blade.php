
<h4 class="box-title">List Collaborations</h4>
<a href="{{route('admin.show_add_collaboration')}}" class="btn btn-xs btn-primary" style="float:right;margin-top:-4%;">Add Collaboration</a>

<div class="table-responsive">
	<table class="table datatable table-bordered">
		<thead> 
			<tr> 
				<th>Sr No.</th>
				<th>Image</th>
				<th>Name</th>
				<th>Sub-Title</th> 
				<th>Action</th> 
			</tr> 
		</thead> 
		<tbody> 
			<?php $i = 1; ?>
			@if(COUNT($list_collaborations) > 0)
				@foreach($list_collaborations as $list_collaborations_ind)
					<tr> 
						<th scope="row">{{$i++}}</th>
						<td><img src="{{asset('public/assets/images/collaborations/'.$list_collaborations_ind->img_src)}}" style="width: 150px; height:100px;"></td>
						<td>{{$list_collaborations_ind->name}}</td>
						<td>{{$list_collaborations_ind->sub_title}}</td> 
						<td>
							<a href="{{route('admin.view_collaboration_details',['id' => $list_collaborations_ind->id])}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

							<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_collaborations_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

							<script>
								function confirm_delete(id) 
								{
									var confirmation = confirm("Are you sure you want to delete this collaboration?");
									
									if(confirmation)
									{
										window.location.href = "{{route('admin.delete_collaboration')}}/"+id;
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
				
