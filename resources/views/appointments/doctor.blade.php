@extends('layouts.main')

@section('content')
<div class="max-w-4xl mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">My Appointments</h2>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow rounded">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Patient</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Date</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Time</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Status</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($appointments as $appointment)
                    <tr>
                        <td class="px-4 py-2">{{ $appointment->patient->name }}</td>
                        <td class="px-4 py-2">{{ $appointment->appointment_date }}</td>
                        <td class="px-4 py-2">{{ $appointment->appointment_time }}</td>
                        <td class="px-4 py-2 capitalize">{{ $appointment->status }}</td>
                        <td class="px-4 py-2">
                            <form method="POST" action="{{ route('appointments.updateStatus', $appointment->id) }}" class="flex gap-2">
                                @csrf
                                <select name="status" class="border p-1 rounded dark:bg-gray-700 dark:text-gray-100">
                                    <option value="approved">Approve</option>
                                    <option value="cancelled">Cancel</option>
                                    <option value="completed">Completed</option>
                                </select>
                                <button type="submit" class="px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
