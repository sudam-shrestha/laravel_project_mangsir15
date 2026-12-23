 <header class="bg-emerald-900 text-white sticky top-0 z-10">
     <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
         <a href="/" class="text-xl font-bold tracking-tight">Sunrise Secondary School</a>

         <button id="menu-btn" class="md:hidden rounded p-2 focus:outline-2 focus:outline-amber-300"
             aria-label="Toggle menu" aria-expanded="false">
             <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                 <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
             </svg>
         </button>

         <nav id="menu" class="hidden md:block">
             <ul class="flex flex-col gap-1 md:flex-row md:gap-8">
                 <li><a href="{{ route('home') }}" class="font-semibold text-amber-300">Home</a></li>
                 <li><a href="{{ route('about') }}" class="hover:text-amber-300">About</a></li>
                 <li><a href="{{route('course.index')}}" class="hover:text-amber-300">Courses</a></li>
                 <li><a href="{{route('contact.index')}}" class="hover:text-amber-300">Contact</a></li>
                 <li><a href="{{route('admission.index')}}" class="hover:text-amber-300">Admission</a></li>
             </ul>
         </nav>
     </div>
 </header>
