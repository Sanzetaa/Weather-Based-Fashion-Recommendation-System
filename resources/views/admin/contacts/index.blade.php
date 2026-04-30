@extends('layouts.admin')

@section('admin_content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Messages</h1>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #EEE;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Name</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Email</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Subject</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Message</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 1rem; color: #64748B; font-size: 0.9rem;">{{ $contact->created_at->format('M d, Y') }}</td>
                        <td style="padding: 1rem; font-weight: 700; color: #1E293B;">{{ $contact->name }}</td>
                        <td style="padding: 1rem;">
                            <a href="mailto:{{ $contact->email }}" style="color: var(--primary); text-decoration: none;">{{ $contact->email }}</a>
                        </td>
                        <td style="padding: 1rem; font-weight: 600; color: #1E293B;">{{ $contact->subject }}</td>
                        <td style="padding: 1rem;" title="{{ $contact->message }}">{{ \Illuminate\Support\Str::limit($contact->message, 50) }}</td>
                        <td style="padding: 1rem;">
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #EF4444; background: none; border: none; cursor: pointer; padding: 0; font-weight: 600;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: #94A3B8;">No messages found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $contacts->links() }}
        </div>
    </div>
@endsection
