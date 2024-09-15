<x-filament-panels::page>

<div>
    <table class="table-auto w-full">
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>URL</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
                <tr>
                    <td>{{ $activity->id }}</td>
                    <td>{{ $activity->user_id }}</td>
                    <td>{{ $activity->url }}</td>
                    <td>{{ $activity->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</x-filament-panels::page>
