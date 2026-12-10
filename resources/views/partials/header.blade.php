<header class="mx-auto flex w-full max-w-300 items-center justify-between gap-3 py-4 pr-4 pl-5 md:gap-6 md:px-8 md:py-6 lg:shrink-0 lg:py-fit-edge">
    <a href="/" class="flex items-center gap-2.5 rounded-xl md:gap-3" aria-label="vremeto.be — начало">
        <img src="assets/logo-mark.svg" alt="" width="40" height="40" class="size-8 md:size-10">
        <span class="text-xl font-black tracking-tight text-ink md:text-2xl">vremeto<span class="font-semibold text-brand">.be</span></span>
    </a>

    <div class="flex items-center gap-1 md:gap-7">
        <nav aria-label="Основна навигация">
            <ul class="flex">
                <li><a href="/karta" class="flex h-11 items-center px-2.5 text-[15px] font-bold text-ink-soft hover:text-ink md:px-0">Карта</a></li>
            </ul>
        </nav>

        <!-- On mobile the search is a round button that widens when focused; on desktop it is always open -->
        <search>
            <form action="/tarsene" method="get" class="group flex h-11 w-11 items-center rounded-full bg-white transition-[width] duration-300 focus-within:w-52 focus-within:ring-2 focus-within:ring-brand md:h-11.5 md:w-65 md:focus-within:w-65">
                <label for="city-search" class="flex size-11 shrink-0 cursor-pointer items-center justify-center text-ink md:w-auto md:pr-2.5 md:pl-4.5 md:text-ink-muted">
                    <i class="icon-search text-lg leading-none" aria-hidden="true"></i>
                    <span class="sr-only">Търси град в България</span>
                </label>
                <input id="city-search" name="q" type="search" placeholder="Търси град" autocomplete="off"
                       class="w-0 min-w-0 flex-1 bg-transparent pr-4 text-[15px] text-ink outline-none placeholder:text-ink-muted md:w-full">
            </form>
        </search>
    </div>
</header>
