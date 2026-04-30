@extends('layouts.admin')

@section('admin_content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Manage Users</h1>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #EEE;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">User</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Joined Date</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Role</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 2.5px solid #F1F5F9; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 700; color: #1E293B; font-size: 0.95rem; line-height: 1.2;">{{ $user->name }}</span>
                                    <span style="font-size: 0.8rem; color: #64748B; margin-top: 2px;">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; color: #475569; font-size: 0.9rem;">{{ $user->created_at->format('M d, Y') }}</td>
                        <td style="padding: 1rem;">
                            @if($user->is_admin)
                                <span style="background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Admin</span>
                            @else
                                <span style="background: #F0F9FF; color: #0369A1; border: 1px solid #BAE6FD; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">User</span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            @if(!$user->is_admin)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: #EF4444; background: #FEF2F2; border: 1px solid #FEE2E2; cursor: pointer; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.85rem;">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 3rem; text-align: center; color: #94A3B8;">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
