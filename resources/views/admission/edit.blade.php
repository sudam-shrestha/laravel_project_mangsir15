<x-layout>

    <section>
        <div class="container py-10">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold">Edit Admission</h1>

                <a href="{{ route('admission.index') }}" class="bg-emerald-900 text-white px-4 py-1 rounded-full">
                    go back
                </a>
            </div>


            <form action="{{ route('admission.update', $admission->id) }}" method="post">
                @method("patch")
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="name">Enter admission name</label>
                        <input type="text" name="name" id="name" class="border w-full p-2 rounded"
                            value="{{ $admission->name }}">
                    </div>

                    <div>
                        <label for="price">Enter admission price</label>
                        <input type="text" name="price" id="price" class="border w-full p-2 rounded"
                            value="{{ $admission->price }}">
                    </div>

                    <div class="col-span-2">
                        <label for="description">Enter admission description</label>
                        <textarea name="description" id="description" rows="6" class="border w-full p-2 rounded">{{ $admission->description }}</textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-emerald-900 text-white px-8 py-2 rounded-md">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </section>

</x-layout>
