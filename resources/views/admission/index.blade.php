<x-layout>

    <section>
        <div class="container py-10">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold">All Admissions</h1>

                <a href="{{ route('admission.create') }}" class="bg-emerald-900 text-white px-4 py-1 rounded-full">
                    add new
                </a>
            </div>
            <table class="w-full text-center ">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border py-1">SN</th>
                        <th class="border py-1">Name</th>
                        <th class="border py-1">Phone</th>
                        <th class="border py-1">Email</th>
                        <th class="border py-1">Course ID</th>
                        <th class="border py-1">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admissions as $admission)
                        {{-- @php
                            $course = App\Models\Course::find($admission->course_id);
                        @endphp --}}
                        <tr>
                            <td class="border py-1">{{ $loop->iteration }}</td>
                            <td class="border py-1">{{ $admission->name }}</td>
                            <td class="border py-1">{{ $admission->phone }}</td>
                            <td class="border py-1">{{ $admission->email }}</td>
                            {{-- <td class="border py-1">{{ $admission->course_id }}</td> --}}
                            <td class="border py-1">{{ $admission->course->name }}, Rs.{{ $admission->course->price }}</td>
                            <td class="border py-1 flex gap-2 justify-center items-center">
                                <a href="{{ route('admission.edit', $admission->id) }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admission.delete', $admission->id) }}" method="post">
                                    @method('delete')
                                    <button type="submit"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </section>

</x-layout>
