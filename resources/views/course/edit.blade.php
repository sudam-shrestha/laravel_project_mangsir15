<x-layout>

    <section>
        <div class="container py-10">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold">Edit Course</h1>

                <a href="{{ route('course.index') }}" class="bg-emerald-900 text-white px-4 py-1 rounded-full">
                    go back
                </a>
            </div>


            <form action="{{ route('course.update', $course->id) }}" method="post">
                @method("patch")
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="name">Enter course name</label>
                        <input type="text" name="name" id="name" class="border w-full p-2 rounded"
                            value="{{ $course->name }}">
                    </div>

                    <div>
                        <label for="price">Enter course price</label>
                        <input type="text" name="price" id="price" class="border w-full p-2 rounded"
                            value="{{ $course->price }}">
                    </div>

                    <div class="col-span-2">
                        <label for="description">Enter course description</label>
                        <textarea name="description" id="description" rows="6" class="border w-full p-2 rounded">{{ $course->description }}</textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-emerald-900 text-white px-8 py-2 rounded-md">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </section>

</x-layout>
