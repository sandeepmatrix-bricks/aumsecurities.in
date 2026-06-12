@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Astrolgers</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Name</th>
									<th>Mobile No.</th> 
									<th>Email</th>
									<th>Wallet Amount</th>
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_astrologers) > 0)
									@foreach($list_astrologers as $list_astrologers_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_astrologers_ind->name}}</td>
											<td>{{$list_astrologers_ind->mobile_no}}</td> 
											<td>{{$list_astrologers_ind->email}}</td>
											<td>Rs.{{round($list_astrologers_ind->wallet_amount)}}</td>
											<td>
											    @if($list_astrologers_ind->is_most_popular == 0)
												    <a href="{{route('admin.make_most_popular', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-success" title="Make Most Popular">Make Most Popular</a>
                                                @else
												    <a href="{{route('admin.remove_most_popular', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-info" title="Remove Most Popular">Remove Most Popular</a>
											    @endif
											    
											    <a href="{{route('admin.list_followers', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-primary" title="List Followers">List Followers</a>

												<a href="{{route('admin.list_reviews', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-primary" title="List Reviews">List Reviews</a>
											    
											    <a href="{{route('admin.show_set_commission', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-secondary" title="Set Amount & Commission">Set Amount & Commission</a>
											    
											    @php
											        $list_astrologers_block_request = DB::table('astrologer_block_request')
                                                        	                        ->where('astrologer_id','=',$list_astrologers_ind->id)
                                                            						->where('status','=','1')
                                                            						->get();
											    @endphp
											    
											    @if(COUNT( $list_astrologers_block_request) > 0)
											        <a href="{{route('admin.list_astrologers_block_request', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-info" title="List Block Request">List Block Request</a>
											        <a href="{{route('admin.block_astrologer', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-danger" title="Block Astrologer">Block Astrologer</a>
											    @endif

												<a href="{{route('admin.show_send_notice', ['id' => $list_astrologers_ind->id])}}" class="btn btn-sm btn-warning" title="Send Notice">Send Notice</a>

												<a href="#" class="btn btn-sm btn-danger" title="Delete Astrologer" onclick="confirm_delete({{$list_astrologers_ind->id}})">Delete Astrologer</a>
											</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="6" class="text-danger text-center">List Is Empty!</td>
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
<div id="delete_astrologer_modal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Delete Astrologer</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="delete_astrologer_form" method="POST">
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
    function confirm_delete(id) 
	{
        // Show the modal
        $('#delete_astrologer_modal').modal('show');
        
        var actionUrl = "{{ route('admin.delete_astrologer', ':id') }}";
        actionUrl = actionUrl.replace(':id', id);
        $('#delete_astrologer_form').attr('action', actionUrl);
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
				
