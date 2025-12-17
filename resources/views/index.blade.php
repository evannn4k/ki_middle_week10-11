<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Week10and11</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-secondary-subtle">

    <div class="container">
        <div class="m-5">
            <div class="p-4 bg-white rounded-4 d-flex flex-column gap-4">
                @if(session("success"))
                <div class="alert alert-success" role="alert">
                    {{ session("success") }}
                </div>
                @endif

                @if ($errors->any())
                <div class="d-flex flex-column gap-1">
                    @foreach ($errors->all() as $error)
                    <div class="alert alert-danger m-0" role="alert">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}
                    </div>
                    @endforeach
                </div>
                @endif

                <h3>Agents</h3>

                <div class="d-flex justify-content-between">
                    <div class="d-flex gap-3">
                        <form action="{{ route("search") }}" method="get">
                            <div class="d-flex gap-3">
                                <input type="text" name="keyword" class="form-control" style="width: 320px" placeholder="Search...">
                                <button class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>
                        </form>

                        @if (isset($_GET["keyword"]))
                        <a href="{{ route("index") }}" class="btn btn-danger"><i class="fa-solid fa-x"></i></a>
                        @endif
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="fa-solid fa-user-plus"></i> Add New Agent
                    </button>
                </div>

                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Release Year</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $no =1;
                        @endphp
                        @forelse($agents as $agent)
                        <tr>
                            <td class="align-middle">{{ $no++ }}</td>
                            <td class="align-middle"><img src="{{ asset("storage/images/$agent->image") }}" alt="" class="rounded-2" style="height: 50px;"></td>
                            <td class="align-middle">{{ $agent->id }}</td>
                            <td class="align-middle">{{ $agent->name }}</td>
                            <td class="align-middle">{{ $agent->description }}</td>
                            <td class="align-middle">{{ $agent->release_date }}</td>
                            <td class="align-middle">{{ $agent->created_at }}</td>
                            <td class="align-middle">
                                <div class="d-flex gap-2">
                                    <button
                                        data-id="{{ $agent->id }}"
                                        data-name="{{ $agent->name }}"
                                        data-description="{{ $agent->description }}"
                                        data-release-date="{{ $agent->release_date->format("Y-m-d") }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#updateModal"
                                        class="btn btn-success update-btn"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <form action="{{ route("agent.delete") }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $agent->id }}">
                                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                <div class="">
                    {{ $agents->links("pagination::bootstrap-5") }}
                </div>
            </div>
        </div>
    </div>

    <!-- create modal -->
    <div class="modal fade" tabindex="-1" id="createModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Agents</h4>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route("agent.create") }}" method="POST" id="create" enctype="multipart/form-data">
                        @csrf
                        <div class="d-flex flex-column gap-3">
                            <div class="">
                                <label for="createName" class="form-label">Name</label>
                                <input type="text" name="name" id="createName" class="form-control" placeholder="add name">
                            </div>
                            <div class="">
                                <label for="createDescription" class="form-label">Description</label>
                                <textarea name="description" id="createDescription" class="form-control" placeholder="add description" rows="5" style="resize: none"></textarea>
                            </div>
                            <div class="">
                                <label for="createReleaseDate" class="form-label">Release Year</label>
                                <input type="date" name="release_date" id="createReleaseDate" class="form-control">
                            </div>
                            <div class="">
                                <label for="createImage" class="form-label">Picture</label>
                                <input type="file" name="image" id="createImage" class="form-control">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="create" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- create modal -->
    <div class="modal fade" tabindex="-1" id="updateModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Data Agent</h4>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route("agent.update") }}" method="POST" id="update" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="updateId">
                        <div class="d-flex flex-column gap-3">
                            <div class="">
                                <label for="updateName" class="form-label">Name</label>
                                <input type="text" name="name" id="updateName" class="form-control" placeholder="add name">
                            </div>
                            <div class="">
                                <label for="updateDescription" class="form-label">Description</label>
                                <textarea name="description" id="updateDescription" class="form-control" placeholder="add description" rows="5" style="resize: none"></textarea>
                            </div>
                            <div class="">
                                <label for="updateReleaseDate" class="form-label">Release Year</label>
                                <input type="date" name="release_date" id="updateReleaseDate" class="form-control">
                            </div>
                            <div class="">
                                <label for="updateImage" class="form-label">Picture</label>
                                <input type="file" name="image" id="updateImage" class="form-control">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="update" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll(".update-btn").forEach(button => {
            button.addEventListener("click", function() {
                console.log(button.getAttribute("data-release-date"));

                document.getElementById("updateId").value = button.getAttribute("data-id")
                document.getElementById("updateName").value = button.getAttribute("data-name")
                document.getElementById("updateDescription").value = button.getAttribute("data-description")
                document.getElementById("updateReleaseDate").value = button.getAttribute("data-release-date")
            });
        })
    </script>

    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>