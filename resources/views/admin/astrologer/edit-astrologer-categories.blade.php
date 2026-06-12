@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Edit Astrologer Categories</u></h4>
						<div class="card-content">
							<form action="{{route('admin.edit_astrologer_categories')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<input type="hidden" name="category_id" value="{{$fetch_astrologer_categories_details->id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="name" id="name" value="{{$fetch_astrologer_categories_details->name}}">
												<input type="hidden" class="form-control" name="slug" id="slug" value="{{$fetch_astrologer_categories_details->slug}}">

												@if ($errors->has('name'))
													<span class="text-danger">{{ $errors->first('name') }}</span>
												@endif
											</div>
										</div>	
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
									</div>
								</div>
							</form>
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