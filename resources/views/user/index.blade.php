<x-app>
    <div class="card">
        <div class="card-body">
            <x-alert />
            <div class="card-header">
                <a href="{{ url('user/create') }}" class="btn btn-primary"> ADD USER
                    <i class="fa-solid fa-user-plus"></i>
                </a>
            </div>
            <div class="table-responsive mt-3">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>*****</td>
                                <td>{{ $user->role }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">
                                        <li class="fa fa-eye"></li>
                                    </button>
                                    <a href="{{ route('user', $user->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $user->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app>
