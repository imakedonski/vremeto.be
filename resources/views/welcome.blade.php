@extends('layouts.app')

@section('content')
    <div class="grid gap-7 rounded-card-sm bg-brand px-5 pt-8 pb-6 text-white md:rounded-card md:p-12 lg:min-h-0 lg:flex-1 lg:grid-cols-2 lg:items-center lg:gap-12 lg:p-fit-card">

        <!-- Current weather -->
        <section aria-labelledby="current-title" class="flex flex-col items-center gap-1.5 text-center md:gap-3 lg:justify-center lg:gap-fit-stack">
            <h1 id="current-title" class="flex items-center gap-1.5 text-xl font-extrabold md:gap-2 md:text-2xl">
                <i class="icon-map-pin text-lg leading-none md:text-xl" aria-hidden="true"></i>
                София
            </h1>
            <p class="text-sm text-brand-pale md:text-base">
                <time datetime="2026-12-09T21:40">Сряда, 9 декември · 21:40</time>
            </p>

            <p class="mt-1 flex items-center justify-center gap-3 md:mt-2 md:gap-6">
                <i class="icon-cloud text-[56px] leading-none md:text-[80px] lg:text-icon-fit" aria-hidden="true"></i>
                <span class="sr-only">Температура в момента:</span>
                <data value="3" class="text-temp font-extrabold tracking-[-0.05em] md:text-temp-lg lg:text-temp-fit">3°</data>
            </p>
            <p class="text-xl font-bold text-brand-pale md:text-2xl">Усеща се като −1°</p>
            <p class="mt-0.5 text-[26px] font-extrabold md:mt-1 md:text-[32px]">Облачно</p>
            <p class="text-[15px] text-brand-pale md:text-[17px]">Макс. 5° / Мин. −2°</p>

            <!-- Details: 2×2 tiles on mobile, pills on desktop -->
            <dl class="mt-4.5 grid w-full grid-cols-2 gap-2 text-left md:mt-6 md:flex md:flex-wrap md:justify-center md:gap-2.5 lg:mt-fit-block">
                <div class="flex flex-col gap-1 rounded-row-sm bg-white/15 px-3.5 py-3 md:flex-row md:items-center md:gap-2.5 md:rounded-full md:px-5">
                    <dt class="flex flex-col items-start gap-1 text-[13px] text-brand-pale md:flex-row md:items-center md:gap-2.5 md:text-[15px]">
                        <i class="icon-droplet text-lg leading-none text-white md:text-xl" aria-hidden="true"></i>Влажност
                    </dt>
                    <dd class="text-base font-extrabold md:text-[15px]">78%</dd>
                </div>
                <div class="flex flex-col gap-1 rounded-row-sm bg-white/15 px-3.5 py-3 md:flex-row md:items-center md:gap-2.5 md:rounded-full md:px-5">
                    <dt class="flex flex-col items-start gap-1 text-[13px] text-brand-pale md:flex-row md:items-center md:gap-2.5 md:text-[15px]">
                        <i class="icon-wind text-lg leading-none text-white md:text-xl" aria-hidden="true"></i>Вятър
                    </dt>
                    <dd class="text-base font-extrabold md:text-[15px]">12 км/ч СЗ</dd>
                </div>
                <div class="flex flex-col gap-1 rounded-row-sm bg-white/15 px-3.5 py-3 md:flex-row md:items-center md:gap-2.5 md:rounded-full md:px-5">
                    <dt class="flex flex-col items-start gap-1 text-[13px] text-brand-pale md:flex-row md:items-center md:gap-2.5 md:text-[15px]">
                        <i class="icon-gauge text-lg leading-none text-white md:text-xl" aria-hidden="true"></i>Налягане
                    </dt>
                    <dd class="text-base font-extrabold md:text-[15px]">1018 hPa</dd>
                </div>
                <div class="flex flex-col gap-1 rounded-row-sm bg-white/15 px-3.5 py-3 md:flex-row md:items-center md:gap-2.5 md:rounded-full md:px-5">
                    <dt class="flex flex-col items-start gap-1 text-[13px] text-brand-pale md:flex-row md:items-center md:gap-2.5 md:text-[15px]">
                        <i class="icon-sunrise text-lg leading-none text-white md:text-xl" aria-hidden="true"></i>Изгрев / Залез
                    </dt>
                    <dd class="text-base font-extrabold md:text-[15px]">
                        <time datetime="07:43">07:43</time> / <time datetime="16:52">16:52</time>
                    </dd>
                </div>
            </dl>
        </section>

        <!-- 5-day forecast -->
        <section aria-labelledby="forecast-title" class="flex flex-col gap-3.5 border-t border-white/20 pt-6 md:gap-5 lg:gap-fit-block lg:border-t-0 lg:pt-0">
            <header class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <h2 id="forecast-title" class="text-[22px] font-black md:text-[26px]">Прогноза за 5 дни</h2>
                <p class="text-[13px] text-brand-pale md:text-sm">Обновено в <time datetime="21:30">21:30</time></p>
            </header>

            <ol class="flex flex-col gap-2 md:gap-2.5 lg:gap-fit-list">
                <li class="grid grid-cols-[28px_1fr_auto_34px] items-center gap-x-3 gap-y-0.5 rounded-row-sm bg-lilac-soft px-3.5 py-3 text-ink md:grid-cols-[136px_30px_1fr_auto_40px] md:gap-x-4 md:rounded-row md:px-4.5 md:py-3.5 lg:py-fit-row">
                    <h3 class="col-start-2 row-start-1 text-base font-extrabold md:col-start-1 md:flex md:flex-col md:text-[17px]">
                        <time datetime="2026-12-10">Утре</time>
                        <span class="text-[13px] font-semibold text-ink-muted">Четвъртък, 10 дек</span>
                    </h3>
                    <i class="icon-cloud-snow col-start-1 row-span-2 row-start-1 text-[28px] leading-none text-brand md:col-start-2 md:row-span-1 md:text-[30px]" aria-hidden="true"></i>
                    <p class="col-start-2 row-start-2 text-sm text-ink-muted md:col-start-3 md:row-start-1 md:text-[15px]">Слаб сняг</p>
                    <p class="col-start-3 row-span-2 row-start-1 text-xl font-extrabold md:col-start-4 md:row-span-1 md:text-[22px]"><span class="sr-only">Максимална:</span> 2°</p>
                    <p class="col-start-4 row-span-2 row-start-1 text-right text-base font-semibold text-ink-muted md:col-start-5 md:row-span-1 md:text-left md:text-[17px]"><span class="sr-only">Минимална:</span> −3°</p>
                </li>
                <li class="grid grid-cols-[28px_1fr_auto_34px] items-center gap-x-3 gap-y-0.5 rounded-row-sm bg-lilac-soft px-3.5 py-3 text-ink md:grid-cols-[136px_30px_1fr_auto_40px] md:gap-x-4 md:rounded-row md:px-4.5 md:py-3.5 lg:py-fit-row">
                    <h3 class="col-start-2 row-start-1 text-base font-extrabold md:col-start-1 md:flex md:flex-col md:text-[17px]">
                        <time datetime="2026-12-11">Петък</time>
                        <span class="text-[13px] font-semibold text-ink-muted">11 дек</span>
                    </h3>
                    <i class="icon-cloud col-start-1 row-span-2 row-start-1 text-[28px] leading-none text-brand md:col-start-2 md:row-span-1 md:text-[30px]" aria-hidden="true"></i>
                    <p class="col-start-2 row-start-2 text-sm text-ink-muted md:col-start-3 md:row-start-1 md:text-[15px]">Облачно</p>
                    <p class="col-start-3 row-span-2 row-start-1 text-xl font-extrabold md:col-start-4 md:row-span-1 md:text-[22px]"><span class="sr-only">Максимална:</span> 4°</p>
                    <p class="col-start-4 row-span-2 row-start-1 text-right text-base font-semibold text-ink-muted md:col-start-5 md:row-span-1 md:text-left md:text-[17px]"><span class="sr-only">Минимална:</span> −1°</p>
                </li>
                <li class="grid grid-cols-[28px_1fr_auto_34px] items-center gap-x-3 gap-y-0.5 rounded-row-sm bg-lilac-soft px-3.5 py-3 text-ink md:grid-cols-[136px_30px_1fr_auto_40px] md:gap-x-4 md:rounded-row md:px-4.5 md:py-3.5 lg:py-fit-row">
                    <h3 class="col-start-2 row-start-1 text-base font-extrabold md:col-start-1 md:flex md:flex-col md:text-[17px]">
                        <time datetime="2026-12-12">Събота</time>
                        <span class="text-[13px] font-semibold text-ink-muted">12 дек</span>
                    </h3>
                    <i class="icon-cloud-sun col-start-1 row-span-2 row-start-1 text-[28px] leading-none text-brand md:col-start-2 md:row-span-1 md:text-[30px]" aria-hidden="true"></i>
                    <p class="col-start-2 row-start-2 text-sm text-ink-muted md:col-start-3 md:row-start-1 md:text-[15px]">Разкъсана облачност</p>
                    <p class="col-start-3 row-span-2 row-start-1 text-xl font-extrabold md:col-start-4 md:row-span-1 md:text-[22px]"><span class="sr-only">Максимална:</span> 6°</p>
                    <p class="col-start-4 row-span-2 row-start-1 text-right text-base font-semibold text-ink-muted md:col-start-5 md:row-span-1 md:text-left md:text-[17px]"><span class="sr-only">Минимална:</span> 0°</p>
                </li>
                <li class="grid grid-cols-[28px_1fr_auto_34px] items-center gap-x-3 gap-y-0.5 rounded-row-sm bg-lilac-soft px-3.5 py-3 text-ink md:grid-cols-[136px_30px_1fr_auto_40px] md:gap-x-4 md:rounded-row md:px-4.5 md:py-3.5 lg:py-fit-row">
                    <h3 class="col-start-2 row-start-1 text-base font-extrabold md:col-start-1 md:flex md:flex-col md:text-[17px]">
                        <time datetime="2026-12-13">Неделя</time>
                        <span class="text-[13px] font-semibold text-ink-muted">13 дек</span>
                    </h3>
                    <i class="icon-sun col-start-1 row-span-2 row-start-1 text-[28px] leading-none text-brand md:col-start-2 md:row-span-1 md:text-[30px]" aria-hidden="true"></i>
                    <p class="col-start-2 row-start-2 text-sm text-ink-muted md:col-start-3 md:row-start-1 md:text-[15px]">Слънчево</p>
                    <p class="col-start-3 row-span-2 row-start-1 text-xl font-extrabold md:col-start-4 md:row-span-1 md:text-[22px]"><span class="sr-only">Максимална:</span> 7°</p>
                    <p class="col-start-4 row-span-2 row-start-1 text-right text-base font-semibold text-ink-muted md:col-start-5 md:row-span-1 md:text-left md:text-[17px]"><span class="sr-only">Минимална:</span> −2°</p>
                </li>
                <li class="grid grid-cols-[28px_1fr_auto_34px] items-center gap-x-3 gap-y-0.5 rounded-row-sm bg-lilac-soft px-3.5 py-3 text-ink md:grid-cols-[136px_30px_1fr_auto_40px] md:gap-x-4 md:rounded-row md:px-4.5 md:py-3.5 lg:py-fit-row">
                    <h3 class="col-start-2 row-start-1 text-base font-extrabold md:col-start-1 md:flex md:flex-col md:text-[17px]">
                        <time datetime="2026-12-14">Понеделник</time>
                        <span class="text-[13px] font-semibold text-ink-muted">14 дек</span>
                    </h3>
                    <i class="icon-cloud-rain col-start-1 row-span-2 row-start-1 text-[28px] leading-none text-brand md:col-start-2 md:row-span-1 md:text-[30px]" aria-hidden="true"></i>
                    <p class="col-start-2 row-start-2 text-sm text-ink-muted md:col-start-3 md:row-start-1 md:text-[15px]">Дъжд</p>
                    <p class="col-start-3 row-span-2 row-start-1 text-xl font-extrabold md:col-start-4 md:row-span-1 md:text-[22px]"><span class="sr-only">Максимална:</span> 8°</p>
                    <p class="col-start-4 row-span-2 row-start-1 text-right text-base font-semibold text-ink-muted md:col-start-5 md:row-span-1 md:text-left md:text-[17px]"><span class="sr-only">Минимална:</span> 3°</p>
                </li>
            </ol>
        </section>

    </div>
@endsection
