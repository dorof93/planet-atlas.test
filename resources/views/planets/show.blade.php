@inject('helper', '\App\Helpers\Helper')
<x-layout>
	<x-slot:title>
		{{ $planet->name }}
	</x-slot>
   
    <div class="breadcrumbs"><a href="/">Планеты</a> / {{ $planet->name }}</div>
    <div class="planet">
        <h1 class="title-page title-page_{{ $planet->slug }}">
            <span>{{ $planet->name }}</span>
            <span>{!!$planet->symbol !!}</span>
        </h1>
        <div class="content planet__content">
            <div class="gallery planet__gallery">
                @if(!empty($planet->map))
                    <p class="gallery__map">
                        <a href="{{ Storage::url($planet->map) }}">Физическая карта</a> &raquo;
                    </p>
                @endif
                @foreach($planet->images->sortBy('sort, id') as $image)
                    <a href="{{ Storage::url($image->path) }}">
                        <img src="{{ Storage::url($image->path) }}" alt="{{ $planet->name }}"><br />
                        <p class="gallery__img-capture">{{ $image->capture }}</p>
                    </a>
                @endforeach
            </div>
            <div class="data planet__data">
                @if(!empty($planet->num))
                    <div class="data-item">
                        <span class="data-item__title">Порядковый номер</span>
                        <span class="data-item__value">{{ $planet->num }}</span>
                    </div>
                @endif
                @if(!empty($planet->diameter))
                    <div class="data-item">
                        <span class="data-item__title">Диаметр</span>
                        <span class="data-item__value">{{ $helper->formatNumber($planet->diameter) }} км {{ $helper->compareEarthDiameter($planet->diameter) }}</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">Длина экватора</span>
                        <span class="data-item__value">{{ $helper->formatNumber(round($planet->diameter * pi())) }} км</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">Площадь поверхности</span>
                        <span class="data-item__value">{{ $helper->wordNumber(round($planet->diameter ** 2 * pi(), 0)) }} км<sup>2</sup></span>
                    </div>
                @endif
                @if(!empty($planet->dist_sun_min) || !empty($planet->dist_sun_max))
                    <div class="data-item data-item-group">
                        <span class="data-item__title">Расстояние от Солнца</span>
                        @if(!empty($planet->dist_sun_min))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Минимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($planet->dist_sun_min) }} км {{ $helper->compareEarthDistSun($planet->dist_sun_min) }}</span>
                            </div>
                        @endif
                        @if(!empty($planet->dist_sun_max))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Максимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($planet->dist_sun_max) }} км {{ $helper->compareEarthDistSun($planet->dist_sun_max) }}</span>
                            </div>
                        @endif
                    </div>
                @endif
                @if(!empty($planet->dist_earth_min) || !empty($planet->dist_earth_max))
                    <div class="data-item data-item-group">
                        <span class="data-item__title">Расстояние от Земли</span>
                        @if(!empty($planet->dist_earth_min))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Минимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($planet->dist_earth_min) }} км</span>
                            </div>
                        @endif
                        @if(!empty($planet->dist_earth_max))
                            <div class="data-item data-item-sub">
                                <span class="data-item__title data-item__title-sub">Максимальное</span>
                                <span class="data-item__value">{{ $helper->wordNumber($planet->dist_earth_max) }} км</span>
                            </div>
                        @endif
                    </div>
                @endif
                @if(!empty($planet->day))
                    <div class="data-item">
                        <span class="data-item__title">Сутки</span>
                        <span class="data-item__value">
                        {{ $planet->day >= 24 ? $helper->declension($planet->day, ['час', 'часа', 'часов']) : $helper->hoursToYMDHM($planet->day) }} 
                        {{ $planet->day >= 24 ? '(' . $helper->hoursToYMDHM($planet->day) . ')' :  '' }} 
                        </span>
                    </div>
                @endif
                @if(!empty($planet->year))
                    <div class="data-item">
                        <span class="data-item__title">Год (время оборота вокруг Солнца)</span>
                        <span class="data-item__value">{{ $helper->declension($planet->year, ['день', 'дня', 'дней']) }} ({{ $helper->daysToYMD($planet->year) }})</span>
                    </div>
                @endif
                @if($planet->temp_min !== null || $planet->temp_avg !== null || $planet->temp_max !== null)
                    <div class="data-item data-item-group">
                        <span class="data-item__title">Температура</span>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Минимальная</span>
                            <span class="data-item__value">{{ $planet->temp_min !== null ? $helper->tempNumber($planet->temp_min) : 'н/д' }}</span>
                        </div>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Средняя</span>
                            <span class="data-item__value">{{ $planet->temp_avg !== null ? $helper->tempNumber($planet->temp_avg) : 'н/д' }}</span>
                        </div>
                        <div class="data-item data-item-sub">
                            <span class="data-item__title data-item__title-sub">Максимальная</span>
                            <span class="data-item__value">{{ $planet->temp_max !== null ? $helper->tempNumber($planet->temp_max) : 'н/д' }}</span>
                        </div>
                    </div>
                @endif
                <div class="data-item">
                    <span class="data-item__title">Атмосфера</span>
                    <span class="data-item__value">{!! nl2br(e($planet->atm ?: 'нет')) !!}</span>
                </div>
                <div class="data-item">
                    <span class="data-item__title">Атмосферное давление</span>
                    <span class="data-item__value">{{ $planet->atm_press !== null ? $helper->formatNumber($planet->atm_press) . ' мм рт. ст.' : 'н/д' }}</span>
                </div>
                <div class="data-item data-item-group">
                    <span class="data-item__title">Спутники</span>
                    <div class="data-item data-item-sub">
                        <span class="data-item__title data-item__title-sub">Большие</span>
                        <span class="data-item__value">{{ $planet->qty_sat_lg ?? 0 }}</span>
                    </div>
                    <div class="data-item data-item-sub">
                        <span class="data-item__title data-item__title-sub">Малые</span>
                        <span class="data-item__value">{{ $planet->qty_sat_sm ?? 0 }}</span>
                    </div>
                </div>
                @if(!empty($planet->axial_tilt))
                    <div class="data-item">
                        <span class="data-item__title">Наклон оси</span>
                        <span class="data-item__value">{{ $planet->axial_tilt }}°</span>
                    </div>
                @endif
                @if(!empty($planet->ap_magnitude))
                    <div class="data-item">
                        <span class="data-item__title">Видимость с Земли</span>
                        <span class="data-item__value">{{ $planet->ap_magnitude }}</span>
                    </div>
                @endif
                @if(!empty($planet->mass))
                    <div class="data-item">
                        <span class="data-item__title">Масса</span>
                        <span class="data-item__value">{{ $helper->formatNumber($planet->mass) }} квадриллионов тонн {{ $helper->compareEarthMass($planet->mass) }}</span>
                    </div>
                @endif
                @if(!empty($planet->g))
                    <div class="data-item">
                        <span class="data-item__title">Сила тяготения</span>
                        <span class="data-item__value">{{ $planet->g }}g</span>
                    </div>
                @endif
                @if(!empty($planet->diameter && !empty($planet->mass)))
                    <div class="data-item">
                        <span class="data-item__title">1-я космическая скорость</span>
                        <span class="data-item__value">{{ round(sqrt(6.67E-11 * ($planet->mass * 10 ** 18) / ($planet->diameter / 2 * 1000)) / 1000, 2) }} км/сек</span>
                    </div>
                    <div class="data-item">
                        <span class="data-item__title">2-я космическая скорость</span>
                        <span class="data-item__value">{{ round(sqrt(2 * 6.67E-11 * ($planet->mass * 10 ** 18) / ($planet->diameter / 2 * 1000)) / 1000, 2) }} км/сек</span>
                    </div>
                @endif
                @if(!empty($planet->disc_author) || !empty($planet->disc_time))
                    <div class="data-item">
                        <span class="data-item__title">Первооткрыватель</span>
                        <span class="data-item__value">{{ $planet->disc_author }} {{ $planet->disc_time ? ' - ' . $helper->formatDate($planet->disc_time) : '' }}</span>
                    </div>
                @endif
                @if(!empty($planet->type_name))
                    <div class="data-item">
                        <span class="data-item__title">Тип</span>
                        <span class="data-item__value">{{ $planet->type_name }}</span>
                    </div>
                @endif
                @if(!empty($planet->description))
                    <div class="planet__description">
                        <h2 class="section-title">Факты</h2>
                        {!! nl2br($planet->description) !!}
                    </div>
                @endif
                @if($planet->satellites->count() > 0)
                    <div class="planet__satellites">
                        <h2>Спутники</h2>
                        <ul>
                            @foreach($planet->satellites as $satellite)
                                <li><a href="{{ route('satellites.show', $satellite->slug) }}">{{ $satellite->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
        @if(!empty($planet->note))
            <div class="planet__note">
                <h2 class="section-title">Примечания</h2>
                {!! nl2br($planet->note) !!}
            </div>
        @endif
    </div>

</x-layout>