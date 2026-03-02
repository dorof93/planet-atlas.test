@inject('helper', '\App\Helpers\Helper')
<x-layout>
	<x-slot:title>
		{{ $satellite->name }}
	</x-slot>
   
    <div class="breadcrumbs"><a href="/">Спутники</a> / {{ $satellite->name }}</div>
    <div class="satellite">
        <h1 class="title-page title-page_{{ $satellite->slug }}">
            <span>{{ $satellite->name }}</span>
            <span>{!! $satellite->symbol !!}</span>
        </h1>
        <div class="content satellite__content">
            <div class="gallery satellite__gallery">
                @if(!empty($satellite->map))
                    <p class="gallery__map">
                        <a href="{{ Storage::url($satellite->map) }}">Физическая карта</a> &raquo;
                    </p>
                @endif
                @foreach($satellite->images->sortBy('sort, id') as $image)
                    <a href="{{ Storage::url($image->path) }}">
                        <img src="{{ Storage::url($image->path) }}" alt="{{ $satellite->name }}"><br />
                        <p class="gallery__img-capture">{{ $image->capture }}</p>
                    </a>
                @endforeach
            </div>
            <div class="data satellite__data">
                @if($satellite->planet)
                    <div class="data-item">
                        <span class="data-item__title">Планета</span>
                        <span class="data-item__value">
                            <a href="{{ route('planets.show', $satellite->planet->slug) }}">{{ $satellite->planet->name }}</a>
                        </span>
                    </div>
                @endif
                @if(!empty($satellite->diameter))
                    <div class="data-item">
                        <span class="data-item__title">Диаметр</span>
                        <span class="data-item__value">{{ $helper->formatNumber($satellite->diameter) }} км {{ $helper->compareMoonDiameter($satellite->diameter) }}</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">Длина экватора</span>
                        <span class="data-item__value">{{ $helper->formatNumber(round($satellite->diameter * pi())) }} км</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">Площадь поверхности</span>
                        <span class="data-item__value">{{ $helper->wordNumber(round($satellite->diameter ** 2 * pi(), 0)) }} км<sup>2</sup></span>
                    </div>
                @endif
                @if(!empty($satellite->dist_planet_min) || !empty($satellite->dist_planet_max))
                    <div class="data-item data-item-group">
                        <span class="data-item__title">Расстояние от планеты</span>
                        @if(!empty($satellite->dist_planet_min))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Минимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($satellite->dist_planet_min) }} км</span>
                            </div>
                        @endif
                        @if(!empty($satellite->dist_planet_max))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Максимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($satellite->dist_planet_max) }} км</span>
                            </div>
                        @endif
                    </div>
                @endif
                @if(!empty($satellite->day))
                    <div class="data-item">
                        <span class="data-item__title">Сутки / время оборота вокруг планеты</span>
                        <span class="data-item__value">
                        {{ $helper->hoursToYMDHM($satellite->day * 24) }} 
                        </span>
                    </div>
                @endif
                @if($satellite->temp_min !== null || $satellite->temp_avg !== null || $satellite->temp_max !== null)
                    <div class="data-item data-item-group">
                        <span class="data-item__title">Температура</span>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Минимальная</span>
                            <span class="data-item__value">{{ $satellite->temp_min !== null ? $helper->tempNumber($satellite->temp_min) : 'н/д' }}</span>
                        </div>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Средняя</span>
                            <span class="data-item__value">{{ $satellite->temp_avg !== null ? $helper->tempNumber($satellite->temp_avg) : 'н/д' }}</span>
                        </div>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Максимальная</span>
                            <span class="data-item__value">{{ $satellite->temp_max !== null ? $helper->tempNumber($satellite->temp_max) : 'н/д' }}</span>
                        </div>
                    </div>
                @endif
                <div class="data-item">
                    <span class="data-item__title">Атмосфера</span>
                    <span class="data-item__value">{!! nl2br(e($satellite->atm ?: 'нет')) !!}</span>
                </div>
                <div class="data-item">
                    <span class="data-item__title">Атмосферное давление</span>
                    <span class="data-item__value">{{ $satellite->atm_press !== null ? $helper->formatNumber($satellite->atm_press) . ' мм рт. ст.' : 'н/д' }}</span>
                </div>
                @if(!empty($satellite->axial_tilt))
                    <div class="data-item">
                        <span class="data-item__title">Наклон оси</span>
                        <span class="data-item__value">{{ $satellite->axial_tilt }}°</span>
                    </div>
                @endif
                @if(!empty($satellite->ap_magnitude))
                    <div class="data-item">
                        <span class="data-item__title">Видимость с Земли</span>
                        <span class="data-item__value">{{ $satellite->ap_magnitude }}</span>
                    </div>
                @endif
                @if(!empty($satellite->mass))
                    <div class="data-item">
                        <span class="data-item__title">Масса</span>
                        <span class="data-item__value">{{ $helper->formatNumber($satellite->mass) }} триллионов тонн {{ $helper->compareMoonMass($satellite->mass) }}</span>
                    </div>
                @endif
                @if(!empty($satellite->g))
                    <div class="data-item">
                        <span class="data-item__title">Сила тяготения</span>
                        <span class="data-item__value">{{ $satellite->g }}g</span>
                    </div>
                @endif
                @if(!empty($satellite->diameter && !empty($satellite->mass)))
                    <div class="data-item">
                        <span class="data-item__title">1-я космическая скорость</span>
                        <span class="data-item__value">{{ round(sqrt(6.67E-11 * ($satellite->mass * 10 ** 15) / ($satellite->diameter / 2 * 1000)) / 1000, 2) }} км/сек</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">2-я космическая скорость</span>
                        <span class="data-item__value">{{ round(sqrt(2 * 6.67E-11 * ($satellite->mass * 10 ** 15) / ($satellite->diameter / 2 * 1000)) / 1000, 2) }} км/сек</span>
                    </div>
                @endif
                @if(!empty($satellite->disc_author) || !empty($satellite->disc_time))
                    <div class="data-item">
                        <span class="data-item__title">Первооткрыватель</span>
                        <span class="data-item__value">{{ $satellite->disc_author }} {{ $satellite->disc_time ? ' - ' . $helper->formatDate($satellite->disc_time) : '' }}</span>
                    </div>
                @endif
                @if(!empty($satellite->description))
                    <div class="satellite__description">
                        <h2 class="section-title">Факты</h2>
                        {!! nl2br($satellite->description) !!}
                    </div>
                @endif
            </div>
        </div>
        @if(!empty($satellite->note))
            <div class="planet__note">
                <h2 class="section-title">Примечания</h2>
                {!! nl2br($satellite->note) !!}
            </div>
        @endif
    </div>

</x-layout>