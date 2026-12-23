<x-layout>

    <section>
        <div class="container py-10">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold">Edit Contact</h1>

                <a href="{{ route('contact.index') }}" class="bg-emerald-900 text-white px-4 py-1 rounded-full">
                    go back
                </a>
            </div>

            <form action="{{route('contact.update', $contact->id)}}" method="post">
                @method("patch")
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="name">Enter your name</label>
                        <input type="text" name="name" id="name" class="border w-full p-2 rounded" value="{{$contact->name}}">
                    </div>

                    <div>
                        <label for="phone">Enter your contact no.</label>
                        <input type="text" name="phone" id="phone" class="border w-full p-2 rounded" value="{{$contact->phone}}">
                    </div>

                    <div class="col-span-2">
                        <label for="message">Enter your message</label>
                        <textarea name="message" id="message" rows="6" class="border w-full p-2 rounded">{{$contact->message}}</textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-emerald-900 text-white px-8 py-2 rounded-md">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </section>

</x-layout>
