@extends('admin.layout.app')
@section('content')

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Blog List</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Blogs</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped projects">
                        <thead>
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 15%">Cover Photo</th>
                            <th style="width: 15%">Blog Name</th>
                            <th style="width: 25%">Content</th>
                            <th style="width: 20%">Created At</th>

                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($blogs)&& $blogs->count()>0)
                            @php
                                $counter=1;
                            @endphp
                            @foreach($blogs as $blog)
                                <tr>
                                    <td>{{ $counter }}</td>
                                    <td>
                                        <img src="{{ asset($blog->coverpic) }}" style="width: 100px; height: auto;">
                                    </td>
                                    <td>
                                        <a>{{ $blog->title }}</a>
                                    </td>
                                    <td>{{ Str::limit($blog->content, 50) }}</td>

                                    <td>{{ $blog->created_at->format('d.m.Y') }}</td>
                                    <td class="project-actions text-right">
                                        <a href="#" class="btn btn-info btn-sm editBlogBtn"
                                           data-id="{{ $blog->id }}"
                                           data-title="{{ $blog->title }}"
                                           data-content="{{ $blog->content }}"
                                           data-coverpic="{{ $blog->coverpic }}"
                                           data-url="{{ route('blogedit', $blog->id) }}">
                                            <i class="fas fa-pencil-alt"></i> Edit
                                        </a>
                                        <form class="delete-form" data-blog-id="{{ $blog->id }}" action="{{ route('blog.destroy',
                                            $blog->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE') {{-- route'da delete methodunu kullanmaya yarar --}}
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @php
                                    $counter++;
                                @endphp
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center">No blogs added yet.</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Modal: Blog Edit -->
            <div class="modal fade" id="editBlogModal" tabindex="-1" aria-labelledby="editBlogModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editBlogModalLabel">Blog Edit</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editBlogForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id" id="editBlogId">
                                <input type="hidden" name="old_coverpic" id="editBlogOldCoverpic">

                                <div class="mb-3">
                                    <label for="editBlogTitle" class="form-label">Blog Name</label>
                                    <input type="text" class="form-control" id="editBlogTitle" name="title">
                                </div>
                                <div class="mb-3">
                                    <label for="editBlogContent" class="form-label">Content</label>
                                    <textarea class="form-control" id="editBlogContent" name="content"
                                              rows="4"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="editBlogCoverpic" class="form-label">Cover Photo</label>
                                    <div id="currentCoverpicContainer" class="mb-2">
                                        <img src="" id="currentCoverpic"
                                             style="max-width: 200px; max-height: 200px; display: none;">
                                    </div>
                                    <input type="file" class="form-control" id="editBlogCoverpic" name="coverpic">
                                </div>

                                <button type="submit" class="btn btn-success">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('.delete-form').on('submit', function (e) {
                e.preventDefault();

                var form = $(this);
                var url = form.attr('action');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form.serialize() + '&_method=DELETE',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function (response) {
                        form.closest('tr').remove();

                        reorderNumbers();

                        Swal.fire({        //sweet allert çıkıyo
                            position: "center",
                            icon: "success",
                            title: "Deleted",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },

                    error: function (xhr) {
                        Swal.fire({
                            position: "center",
                            icon: "error",
                            title: "Oops...",
                            text: "Bir hata oluştu: " + xhr.responseText
                        });
                    }
                });
            });

            function reorderNumbers() {
                var counter = 1;
                // Tablodaki her bir blog satırını seç
                $('table.projects tbody tr').each(function () {
                    $(this).find('td:first').text(counter);
                    counter++;
                });
            }
        });

        $(document).on('click', '.editBlogBtn', function () {
            var blogId = $(this).data('id');
            var title = $(this).data('title');
            var content = $(this).data('content');
            var coverpic = $(this).data('coverpic');

            $('#editBlogId').val(blogId);
            $('#editBlogTitle').val(title);
            $('#editBlogContent').val(content);

            if (coverpic) {
                $('#editBlogOldCoverpic').val(coverpic);
                $('#currentCoverpic').attr('src', '{{ asset('') }}' + coverpic).show();
                $('#currentCoverpicContainer').show();
            } else {
                $('#currentCoverpic').attr('src', '').hide();
                $('#currentCoverpicContainer').hide();
            }

            $('#editBlogModal').modal('show');
        });


        $('#editBlogForm').on('submit', function (e) {
            e.preventDefault();

            var blogId = $('#editBlogId').val();
            var formData = new FormData(this);
            formData.append('_method', 'PUT');
            //   var formData = $(this).serialize();

            $.ajax({
                url: "{{ url('admin/blogedit') }}/" + blogId,
                type: 'POST',
                data: formData,
                contentType: false, // Dosya yükleme yapıyo
                processData: false,
                success: function (response) {
                    $('#editBlogModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    location.reload();
                }
            });
        });
    </script>

@endsection
