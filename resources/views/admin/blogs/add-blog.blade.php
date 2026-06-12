@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Add Blog</u></h4>
						<div class="card-content">
							<form action="{{route('admin.add_blog')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-8">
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
												<label>Blog By <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="blog_by" placeholder="Enter Blog By">

												@if ($errors->has('blog_by'))
													<span class="text-danger">{{ $errors->first('blog_by') }}</span>
												@endif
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
									<div class="col-md-4">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Image <span class="text-danger"> *</span></label>
												<input type="file" class="form-control" id="img_src" name="img_src" accept="image/*">

												@if ($errors->has('img_src'))
													<span class="text-danger">{{ $errors->first('img_src') }}</span>
												@endif

												<div class="image-preview" id="img_preview">
													<img src="{{asset('public/assets/images/placeholder-image.webp')}}" alt="Blog Image">
												</div>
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

		<script>
			document.addEventListener('DOMContentLoaded', function () {
				const img_src = document.getElementById('img_src');
				const img_preview = document.getElementById('img_preview');

				img_src.addEventListener('change', function () {
					preview_image(img_src, img_preview);
				});

				function preview_image(input, preview) 
				{
					if(input.files && input.files[0]) 
					{
						const reader = new FileReader();
						reader.onload = function(e){
							preview.querySelector('img').setAttribute('src', e.target.result);
						};
						reader.readAsDataURL(input.files[0]);
					}
				}
			});
		</script>
		
		<style>
			.image-preview 
			{
				width: 100%;
				height: 200px;
				margin-top: 10px;
			}

			.image-preview img 
			{
				max-width: 100%;
				max-height: 100%;
				border: 1px solid #ccc;
			}
		</style>
