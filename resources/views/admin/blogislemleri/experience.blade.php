@extends('admin.layout.app')
@section('content')

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | General Form Elements</title>

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{URL::asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <form method="POST" action="{{route('experience')}}">
        @csrf
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Create Experience</h1>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main content -->
            <section class="content">
                <div>
                    <div class="col-md-12">
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title">New Experience</h3>
                            </div>
                            <div class="card-body">
                                <input class="form-control form-control-lg" type="text"
                                       placeholder="Caption" name="caption" required>
                                <br>
                                <input class="form-control" type="text" placeholder="Topic"
                                       name="topic" required>
                                <br>
                                <div class="form-check">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                        </div>
                        <div class="row" style="display: flex; justify-content: space-between; width: 100%;
                                margin-bottom: 10px; margin-left: 1px">
                            <div class="col-12">
                                <input style="margin-left: auto;" type="submit" value="Create"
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

<script src="{{URL::asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{URL::asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script src="{{URL::asset('dist/js/adminlte.min.js')}}"></script>

<script>
    $(function () {
        bsCustomFileInput.init();
    });
</script>
</body>
</html>


@endsection
