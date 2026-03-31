<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Monitoring Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-4">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 border">UUID</th>
                            <th class="p-2 border">Job Name</th>
                            <th class="p-2 border">Status</th>
                            <th class="p-2 border">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td class="p-2 border text-xs">{{ $job->uuid }}</td>
                                <td class="p-2 border">{{ $job->name }}</td>
                                <td class="p-2 border">
                                    @if ($job->status->value === 'pending')
                                        <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">
                                            Pending
                                        </span>
                                    @elseif($job->status->value === 'running')
                                        <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded">
                                            Running
                                        </span>
                                    @elseif($job->status->value === 'failed')
                                        <button onclick="showException(`{{ addslashes($job->exception) }}`)"
                                            class="px-2 py-1 bg-red-200 text-red-800 rounded underline">
                                            Failed
                                        </button>
                                    @else
                                        <span class="px-2 py-1 bg-green-200 text-green-800 rounded">
                                            Succeeded
                                        </span>
                                    @endif
                                </td>
                                <td class="p-2 border">
                                    {{ $job->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">
                                    No jobs yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Exception Modal --}}
    <div id="exceptionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded shadow-lg max-w-lg w-full p-4">
            <h3 class="text-lg font-semibold mb-2">Exception Details</h3>
            <pre id="exceptionText" class="bg-gray-100 p-2 text-sm overflow-auto max-h-64"></pre>
            <div class="text-right mt-3">
                <button onclick="closeModal()" class="px-3 py-1 bg-gray-300 rounded">
                    Close
                </button>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        // auto refresh every 5 seconds
        setTimeout(() => {
            window.location.reload();
        }, 5000);

        function showException(text) {
            document.getElementById('exceptionText').innerText =
                text || 'No exception details available';
            document.getElementById('exceptionModal').classList.remove('hidden');
            document.getElementById('exceptionModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('exceptionModal').classList.add('hidden');
            document.getElementById('exceptionModal').classList.remove('flex');
        }
    </script>
</x-app-layout>
