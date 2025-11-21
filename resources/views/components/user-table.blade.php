@props(["users"])


<table class="table table-striped table-bordered shadow">
    <thead class="text-center">
        <th>ID</th>
        <th>name </th>
        <th>job</th>
    </thead>
    @foreach ($users as $user )
        <tr>
            <td> {{ $user['id'] }} </td>
            <td> {{ $user['name'] }} </td>
            <td> {{ $user['job'] }} </td>
        </tr>
    @endforeach
</table>