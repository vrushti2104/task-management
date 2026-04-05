<!DOCTYPE html>
<html>

<head>
    <title>Task Management</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container py-5">
        <h2 class="mb-4 text-center">Tasks</h2>

        <div class="card card-sm mb-4">
            <div class="card-header"> Create Tasks</div>
            <div class="card-body">
                <form id="tasksForm" class="row g-3">

                    <div class="col-md-6">
                        <label for="form-label requierd">Title</label>
                        <input type="text" name="title" placeholder="Title" class="form-control">
                        <div id="error-title" class="text-danger small"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="description">Description</label>
                        <textarea name="description" placeholder="Description" class="form-control"></textarea>
                        <div id="error-description" class="text-danger small"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="priority">Priority</label>
                        <select name="priority" class="form-control">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <div id="error-priority" class="text-danger small"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="form-label required">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                        <div id="error-due_date" class="text-danger small"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card card-sm mb-4">
        <div class="card-header"> Tasks</div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="taskList"></tbody>
            </table>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            const api = "/api/tasks";

            function tasks(api) {
                fetch(api)
                    .then(response => response.json())
                    .then(data => {
                        let html = '';
                        data.data.forEach((task, index) => {
                            html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${task.title}</td>
                        <td>${task.description ?? ''}</td>
                        <td><select onChange="updateStatus(${task.id}, this.value)" name="status">
                                <option></option>
                                <option value="todo" ${task.status == 'todo' ? 'selected' : ''}>To Do</option>
                                <option value="in_progress" ${task.status == 'in_progress' ? 'selected' : ''}>In Progress</option>
                                <option value="done" ${task.status == 'done' ? 'selected' : ''}> Done </option>
                                </select>
                        </td>
                        <td>${task.priority ?? ''}</td>
                        <td>${task.due_date}</td>
                        <td>
                            ${task.deleted_at == null ? `<button onClick="deleteTasks(${task.id})" class="btn btn-danger btn-sm">Delete</button>` : ''}
                            ${task.deleted_at ? `<button onClick="recoverTasks(${task.id})" class="btn btn-warning btn-sm">Recover</button>` : ''}
                        </td>
                        </tr>
                    `;
                        });
                        html += `<div class="d-flex justify-content-center mt-3 gap-2">
                        ${data.prev_page_url ? `<button onclick="tasks('${data.prev_page_url}')" class="btn btn-primary btn-sm">Prev</button>` : ''}
                        ${data.next_page_url ? `<button onclick="tasks('${data.next_page_url}')" class="btn btn-primary btn-sm">Next</button>` : ''}
                        </div> `;
                        document.getElementById('taskList').innerHTML = html;
                    });
            }

            document.getElementById('tasksForm').addEventListener('submit', function (e) {
                e.preventDefault();

                document.querySelectorAll('.text-danger').forEach(el => el.innerText = '');

                const formData = new FormData(this);
                fetch(api, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData,
                }).then(async response => {
                    const data = await response.json();

                    if (!response.ok) {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(element => {
                                document.getElementById(`error-${element}`).innerText = data.errors[element][0];
                            });
                        }
                        return;
                    }
                    tasks(api);
                    tasksForm.reset();
                })
            });

            function updateStatus(id, status) {
                fetch(`${api}/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        status: status
                    })
                }).then(response => response.json())
                    .then((data) => {
                        if (data.error) {
                            Swal.fire({
                                title: "Error!",
                                text: data.error,
                                icon: "danger",
                                confirmButtonColor: "#3085d6",
                            });
                        }
                        tasks(api);
                    });
            }

            function deleteTasks(id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "Do You want to Delete this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed)

                        fetch(`${api}/${id}`, {
                            method: 'DELETE',
                        })

                            .then(response => response.json())
                            .then(() => {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "Your file has been deleted.",
                                    icon: "success"
                                });
                                tasks(api)
                            });

                });
            }

            function recoverTasks(id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you want to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Revert it!"
                }).then((result) => {
                    if (result.isConfirmed)

                        fetch(`${api}/${id}/recover`, {
                            method: 'POST',
                        })

                            .then(response => response.json())
                            .then(() => {
                                Swal.fire({
                                    title: "Recoverd!",
                                    text: "Your file has been recoverd.",
                                    icon: "success"
                                });
                                tasks(api)
                            });

                });
            }
            tasks(api)
        </script>
</body>

</html>