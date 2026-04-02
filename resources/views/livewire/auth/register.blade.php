<div>
    <!-- Card -->
    <div
        class="flex flex-col dark:bg-neutral-800 bg-card border dark:border-b-gray-600 border-card-line rounded-xl shadow-2xs w-xl mx-auto p-6 sm:p-8 lg:p-10 mt-12">
        <h2 class="text-xl font-semibold dark:text-white text-foreground">
            Register Account
        </h2>

        <form >
            <div class="mt-6 grid gap-4 lg:gap-6">
                <!-- Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
                    <div>
                        <label for="hs-name-hire-us-1"
                            class="block mb-2 text-sm dark:text-neutral-500 text-foreground font-medium">Name</label>
                        <input
                        type="text"
                        name="hs-name-hire-us-1"
                        id="hs-name-hire-us-1"
                        class="py-2.5 sm:py-3 px-4 block w-full border border-layer-line bg-layer rounded-lg sm:text-sm dark:text-neutral-500 text-foreground placeholder:text-muted-foreground-1
                                    focus:border-primary-focus focus:ring focus:ring-primary-focus dark:border-neutral-400 dark:focus:border-neutral-400 dark:focus:ring-neutral-400
                                    disabled:opacity-50 disabled:pointer-events-none">

                        {{-- @error()
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror --}}
                    </div>

                    <div>
                        <label for="hs-email-hire-us-1"
                            class="block mb-2 text-sm dark:text-neutral-500 text-foreground font-medium">Email</label>
                        <input
                        type="email"
                        name="hs-email-hire-us-1"
                        id="hs-email-hire-us-1"
                        wire:model.defer="email"
                        class="py-2.5 sm:py-3 px-4 block w-full border border-layer-line bg-layer rounded-lg sm:text-sm dark:text-neutral-500 text-foreground placeholder:text-muted-foreground-1
                                    focus:border-primary-focus focus:ring focus:ring-primary-focus dark:border-neutral-400 dark:focus:border-neutral-400 dark:focus:ring-neutral-400
                                    disabled:opacity-50 disabled:pointer-events-none">
                        {{-- @error()
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror --}}
                    </div>
                </div>
                <!-- End Grid -->

                <div>
                    <label for="hs-work-password-hire-us-1"
                        class="block mb-2 text-sm dark:text-neutral-500 text-foreground font-medium">Password</label>
                    <input
                        type="password"
                        name="hs-work-password-hire-us-1"
                        id="hs-work-password-hire-us-1"
                        wire:model.defer="password"
                        autocomplete="email" class="py-2.5 sm:py-3 px-4 block w-full border border-layer-line bg-layer rounded-lg sm:text-sm dark:text-neutral-500 text-foreground placeholder:text-muted-foreground-1
                                    focus:border-primary-focus focus:ring focus:ring-primary-focus dark:border-neutral-400 dark:focus:border-neutral-400 dark:focus:ring-neutral-400
                                    disabled:opacity-50 disabled:pointer-events-none">
                        {{-- @error()
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror --}}

                </div>

                <div>
                    <label for="hs-work-confirm-password-hire-us-2"
                        class="block mb-2 text-sm dark:text-neutral-500 text-foreground font-medium">Confirm
                        Password</label>
                    <input
                        type="password"
                        name="hs-work-confirm-password-hire-us-2"
                        id="hs-work-confirm-password-hire-us-2"
                        wire:model.defer="password_confirmation"
                        autocomplete="email"
                        class="py-2.5 sm:py-3 px-4 block w-full border border-layer-line bg-layer rounded-lg sm:text-sm dark:text-neutral-500 text-foreground placeholder:text-muted-foreground-1
                                    focus:border-primary-focus focus:ring focus:ring-primary-focus dark:border-neutral-400 dark:focus:border-neutral-400 dark:focus:ring-neutral-400
                                    disabled:opacity-50 disabled:pointer-events-none">
                        {{-- @error()
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror --}}
                </div>


                <button type="submit"
                    class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg bg-layer border border-layer-line dark:text-neutral-500 text-layer-foreground shadow-2xs hover:bg-layer-hover disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-layer-focus">Send
                    inquiry</button>

            </div>
        </form>
        <!-- End Grid -->

    </div>
    <!-- End Card -->
</div>
