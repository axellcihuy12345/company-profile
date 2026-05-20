@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')


<div
    x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 150)"
    class="bg-zinc-950 text-white min-h-screen overflow-hidden"
>

    {{-- Navbar --}}
   <nav x-data="{ open: false }"
     class="fixed top-0 w-full z-50 border-b border-white/10 bg-zinc-950/80 backdrop-blur-lg"
>

    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        {{-- Logo --}}
        <h1 class="text-2xl font-bold tracking-tight">
            Axell<span class="text-indigo-500">.</span>
        </h1>

        {{-- Desktop Menu --}}
        <div class="hidden md:flex items-center gap-8 text-sm text-zinc-300">

           <a href="#hero" class="hover:text-white transition">Home</a>
<a href="#services" class="hover:text-white transition">Services</a>
<a href="#projects" class="hover:text-white transition">Projects</a>
<a href="#testimonials" class="hover:text-white transition">Testimonials</a>

        </div>

        {{-- Desktop Button --}}
        <a href="#"
           class="hidden md:inline-flex bg-indigo-600 hover:bg-indigo-500 transition px-5 py-2 rounded-xl text-sm font-medium">

            Contact

        </a>

        {{-- Mobile Button --}}
        <button
            @click="open = !open"
            class="md:hidden text-white"
        >

            ☰

        </button>

    </div>

    {{-- Mobile Menu --}}
   <div
    x-cloak
    x-show="open"
    x-transition.opacity
    class="md:hidden absolute top-full left-0 w-full bg-zinc-950 border-t border-white/10"
>
    <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col gap-5 text-zinc-300">

        <a href="#hero" @click="open = false" class="hover:text-white transition">
            Home
        </a>

        <a href="#services" @click="open = false" class="hover:text-white transition">
            Services
        </a>

        <a href="#projects" @click="open = false" class="hover:text-white transition">
            Projects
        </a>

        <a href="#testimonials" @click="open = false" class="hover:text-white transition">
            Testimonials
        </a>

        <a href="#"
           @click="open = false"
           class="bg-indigo-600 hover:bg-indigo-500 transition px-5 py-3 rounded-xl text-center font-medium text-white">
            Contact
        </a>

    </div>
</div>

</nav>

    {{-- Hero Section --}}
    <section id="hero" class="relative min-h-screen flex items-center">

        {{-- Gradient Blur --}}
        <div class="absolute top-40 left-20 w-72 h-72 bg-indigo-500/30 rounded-full blur-3xl"></div>

        <div class="absolute bottom-20 right-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center relative z-10">

            {{-- Left --}}
           <div
    class="transition-all duration-1000 ease-out"
    :class="show ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-16'"
>

                <p class="text-indigo-400 font-medium mb-4">
                    Laravel Developer
                </p>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight tracking-tight mb-6">

                    Build Modern <br>
                    Website & CMS

                </h1>

                <p class="text-zinc-400 text-lg leading-relaxed max-w-xl mb-10">

                    I create modern website experiences with Laravel,
                    Tailwind CSS, and powerful CMS systems.

                </p>

                <div class="flex items-center gap-4">

                    <a href="#"
                      class="bg-indigo-600 hover:bg-indigo-500 hover:scale-105 transition-all duration-300 px-5 py-3 md:px-7 md:py-4 rounded-2xl font-medium">

                        Explore Projects

                    </a>

                    <a href="#"
                       class="border border-white/10 hover:border-white/30 transition px-7 py-4 rounded-2xl font-medium">

                        Contact Me

                    </a>

                </div>

            </div>

            {{-- Right --}}
           <div
    class="transition-all duration-1000 ease-out"
    :class="show ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-16'"
>

                <div class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl">

                    <img
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                        class="rounded-2xl w-full h-[300px] md:h-[400px] lg:h-[450px] object-cover"
                    >

                </div>

            </div>

        </div>

    </section>

    {{-- Services --}}
<section id="services" class="py-20 lg:py-32">

    <div class="max-w-7xl mx-auto px-6">

        {{-- Heading --}}
        <div class="mb-16">

            <p class="text-indigo-400 font-medium mb-4">
                Services
            </p>

            <h2 class="text-4xl lg:text-5xl font-bold tracking-tight mb-6">

                What I Can Help You With

            </h2>

            <p class="text-zinc-400 max-w-2xl text-lg">

                Modern website development with clean UI,
                scalable backend, and responsive experiences.

            </p>

        </div>

        {{-- Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($services as $service)

                <div
    data-aos="fade-up"
    data-aos-duration="1000"
    class="group bg-white/5 border border-white/10 rounded-3xl p-8 hover:border-indigo-500/40 hover:-translate-y-2 transition-all duration-500"
>

                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center mb-6">

                        <span class="text-2xl">
                            🚀
                        </span>

                    </div>

                    <h3 class="text-2xl font-semibold mb-4">

                        {{ $service->title }}

                    </h3>

                    <p class="text-zinc-400 leading-relaxed">

                        {{ $service->description }}

                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>

{{-- Projects --}}
<section id="projects" class="py-20 lg:py-32">

    <div class="max-w-7xl mx-auto px-6">

        {{-- Heading --}}
        <div class="flex items-end justify-between mb-16">

            <div>

                <p class="text-indigo-400 font-medium mb-4">
                    Projects
                </p>

                <h2 class="text-4xl lg:text-5xl font-bold tracking-tight mb-6">

                    Featured Projects

                </h2>

                <p class="text-zinc-400 max-w-2xl text-lg">

                    Selected projects showcasing modern web
                    development and CMS solutions.

                </p>

            </div>

        </div>

        {{-- Grid --}}
        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-6">
            @foreach ($projects as $project)

                <div
    data-aos="zoom-in"
    data-aos-duration="1000"
    class="group bg-white/5 border border-white/10 rounded-3xl overflow-hidden hover:border-indigo-500/40 hover:-translate-y-2 transition-all duration-500"
>

                    {{-- Image --}}
                    <div class="overflow-hidden">

                        <img
                            src="{{ asset('storage/' . $project->image) }}"
                            class="w-full h-[180px] object-cover group-hover:scale-105 transition duration-500"
                        >

                    </div>

                    {{-- Content --}}
                    <div class="p-5">

                        <div class="flex items-center gap-3 mb-4">

                            <span class="text-[11px] bg-indigo-500/10 text-indigo-400 px-2 py-1 rounded-full">
                                {{ $project->client }}
                            </span>

                        </div>

                        <h3 class="text-xl font-bold mb-3">

                            {{ $project->title }}

                        </h3>

                        <p class="text-zinc-400 leading-relaxed mb-8">

                            {{ Str::limit($project->description, 70) }}

                        </p>

                        <a
                            href="{{ $project->url }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 text-indigo-400 hover:text-indigo-300 transition"
                        >

                            View Project →

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

{{-- Testimonials --}}
<section id="testimonials" class="py-20 lg:py-32">

    {{-- Blur --}}
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-500/10 blur-3xl rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">

        {{-- Heading --}}
        <div class="text-center mb-20">

            <p class="text-indigo-400 font-medium mb-4">
                Testimonials
            </p>

            <h2 class="text-4xl lg:text-5xl font-bold tracking-tight mb-6">

                What Clients Say

            </h2>

            <p class="text-zinc-400 max-w-2xl mx-auto text-lg">

                Feedback from clients and collaborations
                on recent projects and services.

            </p>

        </div>

        {{-- Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($testimonials as $testimonial)

                <div
    data-aos="fade-up"
    data-aos-duration="1000"
    class="bg-white/5 border border-white/10 rounded-3xl p-8 hover:border-indigo-500/30 hover:-translate-y-2 transition-all duration-500"
>

                    {{-- Stars --}}
                    <div class="flex items-center gap-1 mb-6 text-yellow-400">

                        ★ ★ ★ ★ ★

                    </div>

                    {{-- Message --}}
                    <p class="text-zinc-300 leading-relaxed mb-8">

                        "{{ $testimonial->message }}"

                    </p>

                    {{-- User --}}
                    <div class="flex items-center gap-4">

                        <img
                            src="{{ asset('storage/' . $testimonial->photo) }}"
                            class="w-14 h-14 rounded-full object-cover"
                        >

                        <div>

                            <h4 class="font-semibold">

                                {{ $testimonial->name }}

                            </h4>

                            <p class="text-sm text-zinc-400">

                                {{ $testimonial->job }}

                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

{{-- CTA + Footer --}}
<section class="pt-32 pb-10 border-t border-white/10">

    <div class="max-w-7xl mx-auto px-6">

        {{-- CTA --}}
        <div class="bg-white/5 border border-white/10 rounded-[40px] p-10 lg:p-16 mb-20 relative overflow-hidden">

            {{-- Blur --}}
            <div class="absolute top-0 right-0 w-72 h-72 bg-indigo-500/20 blur-3xl rounded-full"></div>

            <div class="relative z-10 grid lg:grid-cols-2 gap-10 items-center">

                <div>

                    <p class="text-indigo-400 font-medium mb-4">
                        Let's Work Together
                    </p>

                    <h2 class="text-4xl lg:text-5xl font-bold tracking-tight mb-6 leading-tight">

                        Have a project in mind?

                    </h2>

                    <p class="text-zinc-400 text-lg max-w-xl">

                        Let's build modern and powerful digital experiences together.

                    </p>

                </div>

                <div class="lg:text-right">

                    <a href="#"
                       class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-500 transition px-8 py-5 rounded-2xl font-medium text-lg">

                        Contact Me

                    </a>

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <footer class="flex flex-col md:flex-row items-center justify-between gap-6">

            <div>

                <h3 class="text-2xl font-bold mb-2">

                    Axell<span class="text-indigo-500">.</span>

                </h3>

                <p class="text-zinc-500">

                    Modern Laravel Developer Portfolio.

                </p>

            </div>

            <div class="flex items-center gap-6 text-zinc-400 text-sm">

                <a href="#" class="hover:text-white transition">
                    Instagram
                </a>

                <a href="#" class="hover:text-white transition">
                    GitHub
                </a>

                <a href="#" class="hover:text-white transition">
                    LinkedIn
                </a>

            </div>

        </footer>

    </div>

</section>

</div>

@endsection