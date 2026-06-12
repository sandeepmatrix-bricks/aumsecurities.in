@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Add Footer Blog</u></h4>
						<div class="card-content">
							<form action="{{route('admin.add_footer_blog')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Title <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="title" id="title" placeholder="Enter Blog Title">
												<input type="hidden" class="form-control" name="slug" id="slug">

												@if ($errors->has('title'))
													<span class="text-danger">{{ $errors->first('title') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-6">
												<label>Blog By</label>
												<input type="text" class="form-control" name="blog_by" placeholder="Enter Blog By">
											</div>
											<div class="col-md-6">
												<label>Publish Date <span class="text-danger"> *</span></label>
												<input type="text" class="form-control custom-datepicker" name="publish_date" placeholder="Select Publish Date" readonly>

												@if ($errors->has('publish_date'))
													<span class="text-danger">{{ $errors->first('publish_date') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Tags <span class="text-danger"> *</span></label>
												<input type="text" class="form-control tags-input" name="tags" placeholder="Enter Blog Tags" data-role="tagsinput">

												@if ($errors->has('tags'))
													<span class="text-danger">{{ $errors->first('tags') }}</span>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Description <span class="text-danger"> *</span></label>
												<textarea class="form-control editor" name="description" placeholder="Enter Blog Description"></textarea>

												@if ($errors->has('description'))
													<span class="text-danger">{{ $errors->first('description') }}</span>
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
                const titleInput = document.getElementById("title");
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
