<div class="card-content">
	<form action="{{route('admin.update_collaboration_basic_details')}}" method="post">
	{{csrf_field()}}
		@if (!empty($collaboration_basic_details))
			<div class="form-group row">
				<div class="col-md-12">
					<label>Description <span class="text-danger"> *</span></label>
					<textarea class="form-control editor" name="description">{{$collaboration_basic_details->description}}</textarea>

					@if ($errors->has('description'))
						<span class="text-danger">{{ $errors->first('description') }}</span>
					@endif
				</div>
			</div>
		@else
			<div class="form-group row">
				<div class="col-md-12">
					<label>Description <span class="text-danger"> *</span></label>
					<textarea class="form-control editor" name="description"></textarea>

					@if ($errors->has('description'))
						<span class="text-danger">{{ $errors->first('description') }}</span>
					@endif
				</div>
			</div>
		@endif
			
		<div class="form-group row">
			<div class="col-md-12">
				<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
			</div>
		</div>
	</form>
</div>

<script>
	$(() => {
		  CKEDITOR.config.toolbar = [
			{ name: 'clipboard', groups: [ 'clipboard', 'undo' ], items: [ 'Undo', 'Redo' ] },
			{ name: 'links', items: [ 'Link', 'Unlink'] },
			{ name: 'insert', items: [ 'Image', 'Table' ] },
			{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline'] },
			{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
			{ name: 'styles', items: [ 'FontSize' ] },
			{ name: 'colors', items: [ 'TextColor' ] },
			{ name: 'others', items: [ '-' ] },
			{ name: 'document', items : [ 'Source'] },
		  ];  
		  
		  CKEDITOR.on( 'dialogDefinition', function( ev ) {
			var dialogName = ev.data.name;
			var dialogDefinition = ev.data.definition;
			
			if ( dialogName == 'link' ) 
			{
				var targetTab = dialogDefinition.getContents( 'target' );
				var targetField = targetTab.elements[0].children[0];
			
				targetField['items'] = [["New Window (_blank)", "_blank"]];
				targetField['default'] = '_blank';
				  
				var advancedtab = dialogDefinition.getContents( "advanced" );
				  advancedtab['hidden'] = true;
		 
			} 
			else if(dialogName === 'image')
			{
				  var imageInfo = dialogDefinition.getContents('info');
				  console.log('ccc', imageInfo)
			}
		});
		  document.querySelectorAll('.editor').forEach((element) => {
			  CKEDITOR.replace(element, {
				filebrowserUploadUrl: 'ckeditor/ck_upload.php',
				filebrowserUploadMethod: 'form'
			});
		});
	});

	// Add event listener for when a file is selected
	function fileSelected(element) {
		const file = element.files[0];
		const reader = new FileReader();

		reader.onload = function(event) {
			const img = CKEDITOR.dom.element.createFromHtml(`<img src="${event.target.result}" />`);
			const editor = CKEDITOR.instances[element.getAttribute('id')];
			editor.insertElement(img);
		};

		reader.readAsDataURL(file);
	}
</script>
					