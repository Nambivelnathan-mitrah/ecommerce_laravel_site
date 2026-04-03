
@extends('admin.dashboard')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inactive_user</title>
</head>
<style>
    h2{
        font-size:30px;
        font-weight:600;
        margin-top:60px;
        margin-bottom:60px;
    }

/*
table, td, th {
  border: 1px solid black;
    padding:8px;
}

table {
  border-collapse: collapse;
  width: 100%;
  text-align:center;
  font-size:16px;
  font-weight:normal;
} */
td a{
    text-decoration:none;
    color:white;
}
.button{
    display:inline;
    background:#24a0ed;
    border-radius:6px;
    padding:7px;
}
</style>
<body>

<form action="/admin/inactive-users" method="POST">
        @csrf
<h2><i class="fa-solid fa-user-xmark"></i> Inactive Users</h2>
  <div class="card shadow-sm">
        <div class="card-body">

<table  id="example" class="table table-striped table-hover">
    <thead class="table">
<tr>
    <th>S.No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    
</tr>
</thead>

@foreach($users as $user)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->mobile }}</td>
</tr>
@endforeach

</table>
@endsection
</form>
@push('scripts')
<script>
    $(document).ready(function () {
        $('#example').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            language: {
                search: " Search Users:",
                lengthMenu: "Show _MENU_ users",
                info: "Showing _START_ to _END_ of _TOTAL_ users",
                paginate: {
                    next: "Next",
                    previous: "Prev"
                }
            }
        });
    });
</script>
@endpush

</body>
</html>