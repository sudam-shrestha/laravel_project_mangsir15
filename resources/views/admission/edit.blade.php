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
                @method('patch')
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="name">Enter admission name</label>
                        <input type="text" name="name" id="name" class="border w-full p-2 rounded"
                            value="{{ $admission->name }}">
                    </div>

                    <div>
                        <label for="phone">Enter admission phone</label>
                        <input type="text" name="phone" id="phone" class="border w-full p-2 rounded"
                            value="{{ $admission->phone }}">
                    </div>

                    <div>
                        <label for="email">Enter admission email</label>
                        <input type="text" name="email" id="email" class="border w-full p-2 rounded"
                            value="{{ $admission->email }}">
                    </div>

                    <div>
                        <label for="phone">Select Course</label>
                        <select name="course_id" id="course_id" class="border w-full p-2 rounded searchable">
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ $course == $admission->course ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="bg-emerald-900 text-white px-8 py-2 rounded-md">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </section>

</x-layout>
