<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-bold uppercase tracking-wide text-orange-600">
                    Creator
                </p>

                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    Create a new project
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Show the community what you built, upload your screenshots,
                    and ask for honest feedback.
                </p>

            </div>

            <a
                href="{{ route('creator.projects.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            >
                ← My Projects
            </a>

        </div>

    </x-slot>


    <div class="py-8 sm:py-10">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Errors --}}
            @if($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <div class="flex gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                            !
                        </div>

                        <div>

                            <p class="font-black text-red-800">
                                Please fix the following
                            </p>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            <form
                method="POST"
                action="{{ route('creator.projects.store') }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf


                {{-- =====================================================
                     PROJECT INFORMATION
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                01
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Project Information
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Start with the basics of your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="space-y-5 p-6 sm:p-8">

                        {{-- Title --}}
                        <div>

                            <label
                                for="title"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Project title
                            </label>

                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                required
                                maxlength="255"
                                placeholder="e.g. Campus Event Booking System"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                        </div>


                        {{-- Description --}}
                        <div>

                            <div class="flex items-center justify-between gap-3">

                                <label
                                    for="description"
                                    class="mb-2 block text-sm font-bold text-slate-700"
                                >
                                    Description
                                </label>

                                <span class="text-xs text-slate-400">
                                    Tell people what you built
                                </span>

                            </div>

                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                required
                                maxlength="20000"
                                placeholder="Explain what your project is, what problem it solves, and what you built..."
                                class="w-full resize-y rounded-xl border-slate-200 bg-white px-4 py-3 text-sm leading-6 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >{{ old('description') }}</textarea>

                        </div>


                        {{-- Category --}}
                        <div>

                            <label
                                for="category_id"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Category
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                                <option value="">
                                    Select a category
                                </option>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    PROJECT GALLERY
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                    02
                                </div>

                                <div>

                                    <h2 class="font-black text-slate-900">
                                        Project Gallery
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Add multiple screenshots of your project.
                                    </p>

                                </div>

                            </div>

                            <span
                                id="image-count"
                                class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-500"
                            >
                                0 / 8
                            </span>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        {{-- =================================================
                            DROP ZONE
                        ================================================== --}}

                        <div
                            id="drop-zone"
                            class="group cursor-pointer rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-8 text-center transition duration-200 hover:border-orange-300 hover:bg-orange-50/40 sm:p-10"
                        >

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-100 text-orange-600 transition group-hover:scale-105">

                                <svg
                                    class="h-7 w-7"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 16V4m0 0L8 8m4-4l4 4M5 20h14a2 2 0 002-2v-1a2 2 0 00-2-2h-2m-10 0H5a2 2 0 00-2 2v1a2 2 0 002 2z"
                                    />
                                </svg>

                            </div>

                            <p class="mt-4 font-black text-slate-900">
                                Drop your screenshots here
                            </p>

                            <p
                                id="drop-message"
                                class="mt-1 text-sm text-slate-500"
                            >
                                Or click to browse your computer
                            </p>

                            <p class="mt-4 text-xs text-slate-400">
                                JPG, PNG or WebP · Maximum 5 MB each · Up to 8 images
                            </p>

                            <input
                                id="images"
                                type="file"
                                name="images[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                class="hidden"
                            >

                        </div>


                        {{-- =================================================
                            SELECTED IMAGES
                        ================================================== --}}

                        <div
                            id="image-preview"
                            class="mt-6 hidden"
                        >

                            <div class="mb-4 flex items-center justify-between gap-3">

                                <div>

                                    <h3 class="text-sm font-black text-slate-900">
                                        Selected screenshots
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Your first image will be used as the project cover.
                                    </p>

                                </div>

                                <button
                                    id="clear-images"
                                    type="button"
                                    class="rounded-lg px-3 py-2 text-xs font-bold text-red-500 transition hover:bg-red-50"
                                >
                                    Clear all
                                </button>

                            </div>


                            <div
                                id="image-grid"
                                class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
                            ></div>

                        </div>


                        {{-- Empty state --}}
                        <div
                            id="image-empty"
                            class="mt-5 rounded-2xl bg-slate-50 px-5 py-4 text-center"
                        >

                            <p class="text-xs font-semibold text-slate-500">
                                No screenshots selected yet.
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                You can choose more images later without replacing your current selection.
                            </p>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     LINKS
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                03
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Project Links
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Give reviewers somewhere to explore your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">

                        <div>

                            <label
                                for="live_url"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Live project URL
                            </label>

                            <input
                                id="live_url"
                                type="url"
                                name="live_url"
                                value="{{ old('live_url') }}"
                                placeholder="https://your-project.com"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                        </div>


                        <div>

                            <label
                                for="repository_url"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Repository URL
                            </label>

                            <input
                                id="repository_url"
                                type="url"
                                name="repository_url"
                                value="{{ old('repository_url') }}"
                                placeholder="https://github.com/username/project"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     FEEDBACK
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                04
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Ask for Feedback
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Tell reviewers what you want them to focus on.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        <textarea
                            id="feedback_request"
                            name="feedback_request"
                            rows="4"
                            maxlength="5000"
                            placeholder="Example: Please focus on UI/UX, mobile responsiveness, navigation, and whether the overall experience feels intuitive."
                            class="w-full resize-y rounded-xl border-slate-200 bg-white px-4 py-3 text-sm leading-6 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                        >{{ old('feedback_request') }}</textarea>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                UI / UX
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Design
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Usability
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Overall experience
                            </span>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     TAGS
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                05
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Tags
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Help people discover what your project is about.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        <div class="flex flex-wrap gap-3">

                            @foreach($tags as $tag)

                                <label class="cursor-pointer">

                                    <input
                                        type="checkbox"
                                        name="tag_ids[]"
                                        value="{{ $tag->id }}"
                                        class="peer sr-only"
                                        @checked(
                                            in_array(
                                                $tag->id,
                                                old('tag_ids', [])
                                            )
                                        )
                                    >

                                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-orange-300 hover:bg-orange-50 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700">

                                        #{{ $tag->name }}

                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     VISIBILITY
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                06
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Visibility
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Decide who can discover your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8">

                        {{-- Public --}}
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="visibility"
                                value="public"
                                class="peer sr-only"
                                @checked(old('visibility', 'public') === 'public')
                            >

                            <div class="rounded-2xl border border-slate-200 p-5 transition peer-checked:border-orange-500 peer-checked:bg-orange-50">

                                <div class="flex items-start gap-3">

                                    <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                        🌎
                                    </div>

                                    <div>

                                        <p class="font-black text-slate-900">
                                            Public
                                        </p>

                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            Anyone in Roastora can discover, rate, and review your project after you publish it.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>


                        {{-- Private --}}
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="visibility"
                                value="private"
                                class="peer sr-only"
                                @checked(old('visibility') === 'private')
                            >

                            <div class="rounded-2xl border border-slate-200 p-5 transition peer-checked:border-orange-500 peer-checked:bg-orange-50">

                                <div class="flex items-start gap-3">

                                    <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                        🔒
                                    </div>

                                    <div>

                                        <p class="font-black text-slate-900">
                                            Private
                                        </p>

                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            Keep the project hidden until you're ready to share it.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>

                    </div>

                </section>


                {{-- =====================================================
                     ACTIONS
                ====================================================== --}}

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs leading-5 text-slate-400">
                        Your project starts as a draft.
                        You can publish it after reviewing everything.
                    </p>

                    <div class="flex gap-3">

                        <a
                            href="{{ route('creator.projects.index') }}"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="roast-button"
                        >
                            Create Project
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <script>
        const imageInput = document.getElementById('images');
        const dropZone = document.getElementById('drop-zone');
        const dropMessage = document.getElementById('drop-message');

        const imagePreview = document.getElementById('image-preview');
        const imageGrid = document.getElementById('image-grid');
        const imageCount = document.getElementById('image-count');
        const imageEmpty = document.getElementById('image-empty');
        const clearImages = document.getElementById('clear-images');

        const MAX_IMAGES = 8;
        const MAX_FILE_SIZE = 5 * 1024 * 1024;

        /*
        |--------------------------------------------------------------------------
        | Keep our own FileList
        |--------------------------------------------------------------------------
        |
        | File inputs replace their FileList whenever the user selects again.
        | DataTransfer lets us maintain one combined selection.
        |
        */

        let selectedFiles = [];


        /*
        |--------------------------------------------------------------------------
        | Helpers
        |--------------------------------------------------------------------------
        */

        function isValidImage(file) {
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            return (
                allowedTypes.includes(file.type) &&
                file.size <= MAX_FILE_SIZE
            );
        }


        function fileKey(file) {
            return [
                file.name,
                file.size,
                file.lastModified
            ].join('_');
        }


        function syncInput() {

            const dataTransfer = new DataTransfer();

            selectedFiles.forEach((file) => {
                dataTransfer.items.add(file);
            });

            imageInput.files = dataTransfer.files;
        }


        function updateCounter() {

            imageCount.textContent =
                `${selectedFiles.length} / ${MAX_IMAGES}`;

            if (selectedFiles.length > 0) {

                imagePreview.classList.remove('hidden');
                imageEmpty.classList.add('hidden');

            } else {

                imagePreview.classList.add('hidden');
                imageEmpty.classList.remove('hidden');

            }
        }


        /*
        |--------------------------------------------------------------------------
        | Render thumbnails
        |--------------------------------------------------------------------------
        */

        function renderImages() {

            imageGrid.innerHTML = '';

            selectedFiles.forEach((file, index) => {

                const reader = new FileReader();

                reader.onload = function (event) {

                    const wrapper = document.createElement('div');

                    wrapper.className =
                        'group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm';


                    wrapper.innerHTML = `
                        <div class="relative overflow-hidden">

                            <img
                                src="${event.target.result}"
                                alt="Project screenshot ${index + 1}"
                                class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105"
                            >

                            ${
                                index === 0
                                    ? `
                                        <span class="absolute left-3 top-3 rounded-full bg-orange-500 px-2.5 py-1.5 text-[10px] font-black text-white shadow-sm">
                                            COVER
                                        </span>
                                    `
                                    : ''
                            }

                            <button
                                type="button"
                                data-remove-index="${index}"
                                class="remove-image absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-slate-900/80 text-sm font-bold text-white backdrop-blur transition hover:bg-red-600"
                                title="Remove image"
                            >
                                ×
                            </button>

                        </div>

                        <div class="px-3 py-3">

                            <p class="truncate text-xs font-bold text-slate-700">
                                ${file.name}
                            </p>

                            <p class="mt-1 text-[11px] text-slate-400">
                                ${(file.size / 1024 / 1024).toFixed(2)} MB
                            </p>

                        </div>
                    `;

                    imageGrid.appendChild(wrapper);
                };

                reader.readAsDataURL(file);

            });

            updateCounter();
        }


        /*
        |--------------------------------------------------------------------------
        | Add files
        |--------------------------------------------------------------------------
        */

        function addFiles(files) {

            const incomingFiles = Array.from(files);

            let validFiles = [];
            let rejected = [];

            incomingFiles.forEach((file) => {

                if (!isValidImage(file)) {
                    rejected.push(file);
                    return;
                }

                const alreadyExists = selectedFiles.some(
                    existingFile =>
                        fileKey(existingFile) === fileKey(file)
                );

                if (alreadyExists) {
                    return;
                }

                validFiles.push(file);
            });


            const remainingSlots =
                MAX_IMAGES - selectedFiles.length;

            if (remainingSlots <= 0) {

                alert(
                    `You already have ${MAX_IMAGES} images selected.`
                );

                return;
            }


            validFiles = validFiles.slice(
                0,
                remainingSlots
            );


            if (validFiles.length < incomingFiles.length) {

                /*
                | Not every incoming file necessarily needs to show
                | an error because duplicates are silently ignored.
                */

            }


            if (rejected.length > 0) {

                alert(
                    'Some files were skipped. Please use JPG, PNG, or WebP images under 5 MB.'
                );
            }


            selectedFiles = [
                ...selectedFiles,
                ...validFiles
            ];


            syncInput();
            renderImages();
        }


        /*
        |--------------------------------------------------------------------------
        | Normal file selection
        |--------------------------------------------------------------------------
        */

        imageInput.addEventListener('change', function () {

            addFiles(this.files);

            /*
            | Reset the input so selecting the same file again
            | still fires the change event.
            */

            this.value = '';

        });


        /*
        |--------------------------------------------------------------------------
        | Click dropzone
        |--------------------------------------------------------------------------
        */

        dropZone.addEventListener('click', function () {

            imageInput.click();

        });


        /*
        |--------------------------------------------------------------------------
        | Prevent browser from opening dropped images
        |--------------------------------------------------------------------------
        */

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(
            eventName => {

                dropZone.addEventListener(
                    eventName,
                    function (event) {

                        event.preventDefault();
                        event.stopPropagation();

                    }
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Drag state
        |--------------------------------------------------------------------------
        */

        ['dragenter', 'dragover'].forEach(
            eventName => {

                dropZone.addEventListener(
                    eventName,
                    function () {

                        dropZone.classList.add(
                            'border-orange-400',
                            'bg-orange-50'
                        );

                        dropMessage.textContent =
                            'Release to add your screenshots';

                    }
                );

            }
        );


        ['dragleave', 'drop'].forEach(
            eventName => {

                dropZone.addEventListener(
                    eventName,
                    function () {

                        dropZone.classList.remove(
                            'border-orange-400',
                            'bg-orange-50'
                        );

                        dropMessage.textContent =
                            'Or click to browse your computer';

                    }
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Drop files
        |--------------------------------------------------------------------------
        */

        dropZone.addEventListener('drop', function (event) {

            addFiles(
                event.dataTransfer.files
            );

        });


        /*
        |--------------------------------------------------------------------------
        | Remove single image
        |--------------------------------------------------------------------------
        */

        imageGrid.addEventListener('click', function (event) {

            const button =
                event.target.closest('.remove-image');

            if (!button) {
                return;
            }

            const index = Number(
                button.dataset.removeIndex
            );

            selectedFiles.splice(index, 1);

            syncInput();
            renderImages();

        });


        /*
        |--------------------------------------------------------------------------
        | Clear all
        |--------------------------------------------------------------------------
        */

        clearImages.addEventListener('click', function () {

            selectedFiles = [];

            syncInput();
            renderImages();

        });


        /*
        |--------------------------------------------------------------------------
        | Initial state
        |--------------------------------------------------------------------------
        */

        updateCounter();
    </script>

</x-app-layout>