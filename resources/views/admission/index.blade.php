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
                    {{-- @foreach ($courses as $c)
                        <tr>
                            <td class="border py-1">{{ $loop->iteration }}</td>
                            <td class="border py-1">{{ $c->name }}</td>
                            <td class="border py-1">Rs.{{ $c->price }}/-</td>
                            <td class="border py-1 flex gap-2 justify-center items-center">
                                <a href="{{route('admission.edit', $c->id)}}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{route('admission.delete', $c->id)}}" method="post">
                                    @method("delete")
                                    <button type="submit"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach --}}
                </tbody>
            </table>

        </div>
    </section>

</x-layout>
