@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Astrolgers Feeback</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Astrologer Name</th>
									<th>Message</th>
									<th>Date</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_astrologers_feedback) > 0)
									@foreach($list_astrologers_feedback as $list_astrologers_feedback_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_astrologers_feedback_ind->astrologer_name}}</td>
											<td>{{$list_astrologers_feedback_ind->message}}</td>
											<td>{{date('d-m-Y', strtotime($list_astrologers_feedback_ind->created_at))}}</td> 
											<td>
												<a href="javascript:void(0);" class="btn btn-sm btn-danger" title="Delete" onclick="confirm_delete({{$list_astrologers_feedback_ind->id}})">Delete</a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this feedback?");
														
														if(confirmation)
														{
															window.location.href = "{{ route('admin.delete_astrologer_feedback', ':id') }}".replace(':id', id);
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

<div id="rejectModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Reject Price Change</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="remark">Remark:</label>
                        <input type="text" class="form-control" name="remark" placeholder="Enter Remark" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirm_reject(id) 
	{
        // Show the modal
        $('#rejectModal').modal('show');
        
        var actionUrl = "{{ route('admin.reject_astrologer_price_change_request', ':id') }}";
        actionUrl = actionUrl.replace(':id', id);
        $('#rejectForm').attr('action', actionUrl);
    }
</script>

<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
