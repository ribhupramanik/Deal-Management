@include('jdmea-admin.include.header')
@include('jdmea-admin.include.navbar')
@include('jdmea-admin.include.sidebar')
@include('jdmea-admin.include.breadcrumbs')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="vd_title-section clearfix">
    <div class="vd_panel-header"
        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <h1 style="margin: 0;">Create New Blog</h1>
        <a href="{{ route('blog.index') }}" class="custom_btnn">Back</a>
    </div>
</div>

<div class="vd_content-section clearfix">
    <div class="panel widget light-widget">
        <div class="panel-body">
            <form class="form-horizontal" id="blogForm" action="{{ route('blog.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <div class="col-md-12 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Title</label>
                        </div>
                        <input type="text" name="title" class="frm_box_style validate-text" placeholder="Blog Title">
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Description</label>
                        </div>
                        <textarea name="description" id="editor" rows="5" class="form-control"
                            placeholder="Write the blog content here..."></textarea>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Upload Image (JPG/PNG)</label>
                        </div>
                        <div class="cursor-upload">
                            <input type="file" id="upload_image" name="image"
                                class="inputfile inputfile-1 validate-image" accept=".jpg,.jpeg,.png">
                            <label class="more-imgs" for="upload_image">Click Here To Upload <img
                                    src="{{asset('jdmea-admin/img/upload.png')}}" alt=""></label>
                        </div>
                        <div class="uploads-images">
                            <img id="imagePreview" src="#" alt="Preview"
                                style="display:none; margin-top:10px; max-height:150px;">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn vd_bg-green vd_white">Create Blog</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Load CKEditor 5 Classic -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>


{{-- JS --}}
<script>
    let ckEditorInstance;

    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: [
                'heading', '|', 'bold', 'italic', 'underline', 'fontSize', 'bulletedList', 'numberedList', '|',
                'undo', 'redo'
            ],
        })
        .then(editor => {
            ckEditorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    document.querySelector('input[name="image"]').addEventListener('change', function () {
        const file = this.files[0];

        if (file && ['image/jpeg', 'image/png'].includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
    });

    document.getElementById('blogForm').addEventListener('submit', function (e) {
        let isValid = true;
        $('.error-message').remove();

        function showError(input, message) {
            $(input).addClass('is-invalid');

            // For file inputs, place the error after the image preview container to avoid layout issues
            if ($(input).attr('type') === 'file') {
                $(input).closest('.form-group').find('.uploads-images').after(
                    '<div class="error-message text-danger mt-1">' + message + '</div>'
                );
            } else {
                $('<div class="error-message text-danger mt-1">' + message + '</div>').insertAfter(input);
            }

            isValid = false;
        }

        // Validate Title
        const titleInput = $('input[name="title"]');
        const titleVal = titleInput.val().trim();
        if (!titleVal) {
            showError(titleInput, 'Title is required.');
        } else if (titleVal.length > 100) {
            showError(titleInput, 'Maximum 100 characters allowed.');
        } else {
            titleInput.removeClass('is-invalid');
        }

        // Validate Description from CKEditor
        const editorData = ckEditorInstance.getData().trim();
        const editorElement = document.querySelector('#editor');
        if (!editorData) {
            showError(editorElement, 'Description is required.');
        } else {
            $(editorElement).removeClass('is-invalid');
        }

        // Validate Image Upload
        const imgInput = document.querySelector('input[name="image"]');
        const file = imgInput.files[0];
        if (!file) {
            showError(imgInput, 'Please upload an image (JPG/PNG).');
            $('#imagePreview').hide(); // hide preview
        } else if (!['image/jpeg', 'image/png'].includes(file.type)) {
            showError(imgInput, 'Only JPG or PNG images are allowed.');
            $('#imagePreview').hide(); // hide preview
        } else {
            $(imgInput).removeClass('is-invalid');
        }


        if (!isValid) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $(".is-invalid").first().offset().top - 100
            }, 500);
        }
    });

</script>
<style>
    .is-invalid {
        border-color: red !important;
    }

    .error-message {
        font-size: 1.2rem;
    }

    .text_area_style {
        padding: 0 !important;
        border: none !important;
    }
</style>


@include('jdmea-admin.include.footer')
@include('sweetalert::alert')