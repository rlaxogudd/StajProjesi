@extends('admin.layout.app')
@section('content')
    <link rel="stylesheet" href="{{ URL::asset('../../plugins/summernote/summernote-bs4.min.css')}}">

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Add Blog</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{URL::asset('../../plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('../../dist/css/adminlte.min.css')}}">

</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">

    <form method="POST" action="{{route('blogekle')}}" enctype="multipart/form-data">
        @csrf
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Add Blog</h1>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">General</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="titlee">Blog Name</label>
                                    <input type="text" id="titlee" name="titlee" class="form-control">
                                </div>
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="coverpic">Cover Photo</label>
                                        <input type="file" id="coverpic" name="coverpic" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label for="summernote">İçerik</label>
                                        <textarea name="contentt" id="summernote"
                                                  class="form-control @error('contentt') is-invalid @enderror"
                                                  required>{{ old('contentt') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="display: flex; justify-content: space-between; width: 100%;
                 margin-bottom: 10px; margin-left: 1px">
                            <div class="col-12">
                                <input style="margin-left: auto;" type="submit" value="Create New Blog"
                                       class="btn btn-success float-right">
                                <a href="#" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </form>

</div>


<script src="{{URL::asset('../../plugins/jquery/jquery.min.js')}}"></script>
<script src="{{URL::asset('../../plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('../../dist/js/adminlte.min.js')}}"></script>
<script src="{{URL::asset('../../plugins/summernote/summernote-bs4.min.js')}}"></script>
<script>
    $(function () {
        $('#summernote').summernote();

        // <p> taglarını siliyo
        $('form').on('submit', function () {
            let contents = $('#summernote').summernote('code');
            let cleaned = contents.replace(/^<p>/, '').replace(/<\/p>$/, '');
            $('#summernote').summernote('code', cleaned);
        });

        // CodeMirror
        CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
            mode: "htmlmixed",
            theme: "monokai"
        });
    });
</script>
</body>
</html>
@endsection
