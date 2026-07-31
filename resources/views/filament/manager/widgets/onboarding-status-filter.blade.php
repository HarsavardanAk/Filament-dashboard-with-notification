@php
    $currentStatus = request('status');
@endphp

<div class="flex flex-wrap gap-2">
    <a href="{{ url()->current() }}?status=pending_hr"
       class="px-4 py-2 rounded font-bold 
              {{ $currentStatus === 'pending_hr' ? 'bg-yellow-500 text-black' : 'bg-gray-300 text-black' }}">
        Pending HR
    </a>

    <a href="{{ url()->current() }}?status=pending_manager"
       class="px-4 py-2 rounded font-bold 
              {{ $currentStatus === 'pending_manager' ? 'bg-blue-500 text-black' : 'bg-gray-300 text-black' }}">
        Pending Manager
    </a>

    <a href="{{ url()->current() }}?status=pending_director"
       class="px-4 py-2 rounded font-bold 
              {{ $currentStatus === 'pending_director' ? 'bg-gray-500 text-black' : 'bg-gray-300 text-black' }}">
        Pending Director
    </a>

    <a href="{{ url()->current() }}?status=approved"
       class="px-4 py-2 rounded font-bold 
              {{ $currentStatus === 'approved' ? 'bg-green-500 text-black' : 'bg-gray-300 text-black' }}">
        Approved
    </a>

    <a href="{{ url()->current() }}?status=rejected"
       class="px-4 py-2 rounded font-bold 
              {{ $currentStatus === 'rejected' ? 'bg-red-500 text-black' : 'bg-gray-300 text-black' }}">
        Rejected
    </a>
</div>
