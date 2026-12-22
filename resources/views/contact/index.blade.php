<x-layout>

    <section>
        <div class="container py-10">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold">All Contact</h1>

                <a href="{{ route('contact.create') }}" class="bg-emerald-900 text-white px-4 py-1 rounded-full">
                    add new
                </a>
            </div>

            <table class="w-full text-center ">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border py-1">SN</th>
                        <th class="border py-1">Name</th>
                        <th class="border py-1">Phone</th>
                        <th class="border py-1">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($contacts as $item)
                        <tr>
                            <td class="border py-1">1</td>
                            <td class="border py-1">{{$item->name}}</td>
                            <td class="border py-1">{{$item->phone}}</td>
                            <td class="border py-1">
                                <a href="{{route('contact.edit', $item->id)}}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{route('contact.delete', $item->id)}}" method="post">
                                    @method("delete")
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
