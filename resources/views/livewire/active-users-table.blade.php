<div>
    <h2>Active Users</h2>
    @if ($activeUsers->isEmpty())
        <p>No active users found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Last Activity</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($activeUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    
</div>
