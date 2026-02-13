@extends('admin.layout.app')
@section('content')

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>Experience List</h1>
            </div>
        </section>

        <section class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Experiences</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped projects">
                        <thead>
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 20%">Caption</th>
                            <th style="width: 20%">Topic</th>
                            <th style="width: 10%">Active</th>
                            <th style="width: 20%">Created At</th>
                            <th style="width: 19%"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($experience) && $experience->count() > 0)
                            @php $counter = 1; @endphp
                            @foreach($experience as $exp)
                                <tr>
                                    <td>{{ $counter }}</td>
                                    <td>{{ $exp->caption }}</td>
                                    <td>{{ Str::limit($exp->topic, 50) }}</td>
                                    <td>{{ $exp->is_active ? 'Yes' : 'No' }}</td>
                                    <td>{{ $exp->created_at->format('d.m.Y') }}</td>
                                    <td class="project-actions text-right">
                                        <a href="#" class="btn btn-info btn-sm editExpBtn"
                                           data-id="{{ $exp->id }}"
                                           data-caption="{{ $exp->caption }}"
                                           data-topic="{{ $exp->topic }}"
                                           data-is_active="{{ $exp->is_active }}"
                                           data-url="{{ route('experience.update', $exp->id) }}">
                                            <i class="fas fa-pencil-alt"></i> Edit
                                        </a>
                                        <form class="delete-form" data-exp-id="{{ $exp->id }}"
                                              action="{{ route('experience.destroy', $exp->id) }}"
                                              method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @php $counter++; @endphp
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center">No experiences added yet.</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal: Experience Edit -->
            <div class="modal fade" id="editExpModal" tabindex="-1" aria-labelledby="editExpModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editExpModalLabel">Edit Experience</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editExpForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id" id="editExpId">

                                <div class="mb-3">
                                    <label for="editExpCaption" class="form-label">Caption</label>
                                    <input type="text" class="form-control" id="editExpCaption" name="caption">
                                </div>
                                <div class="mb-3">
                                    <label for="editExpTopic" class="form-label">Topic</label>
                                    <textarea class="form-control" id="editExpTopic" name="topic" rows="4"></textarea>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="editExpActive" name="is_active">
                                    <label class="form-check-label" for="editExpActive">Active</label>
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
            // Delete
            $('.delete-form').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form.serialize() + '&_method=DELETE',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function () {
                        form.closest('tr').remove();

                        reorderNumbers();

                        Swal.fire({        //sweet allert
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
                // Tablodaki her bir blog satırını seçiyo
                $('table.projects tbody tr').each(function () {
                    $(this).find('td:first').text(counter); //ilk sayı
                    counter++;
                });
            }



            // Open Edit Modal
            $(document).on('click', '.editExpBtn', function (e) {
                e.preventDefault();

                var expid = $(this).data('id');
                var caption = $(this).data('caption');
                var topic = $(this).data('topic');
                var is_active = $(this).data('is_active');
                var updateUrl = $(this).data('url');

                $('#editExpId').val(expid);
                $('#editExpCaption').val(caption);
                $('#editExpTopic').val(topic);
                $('#editExpActive').prop('checked', is_active == 1);
                $('#editExpForm').attr('action', updateUrl);

                $('#editExpModal').modal('show');
            });

            // Submit Edit
            $('#editExpForm').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');
                var formData = form.serialize();
                var isActiveValue = $('#editExpActive').prop('checked') ? 1 : 0;

                formData += '&is_active=' + isActiveValue;

                $.ajax({
                    url: url,
                    type: 'PUT',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#editExpModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Update failed'
                        });
                    }
                });
            });
        });
    </script>

@endsection
