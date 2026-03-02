<x-layout>
	<x-slot:title>
		Атлас планет
	</x-slot>
   
   <ul class="index">
      @foreach ($planets as $planet)
        <li class="index__item index__item_{{ $planet->slug }}">
            @if(!empty($planet->num)) {{ $planet->num . '. ' }} 
            @elseif($planet->type == \App\Models\Planet::TYPE_DWARF ) &bull;&nbsp;&nbsp;
            @elseif($planet->type == \App\Models\Planet::TYPE_HYPOTHETICAL ) ?&nbsp;
            @endif
            <a href="{{ route('planets.show', $planet->slug) }}">{{ $planet->name }}</a>
            @if($planet->satellites->count() > 0)
               <ul>
                  @foreach($planet->satellites as $satellite)
                     <li class="index__item index__item_{{ $satellite->slug }}">
                        <a href="{{ route('satellites.show', $satellite->slug) }}">{{ $satellite->name }}</a>
                     </li>
                  @endforeach
               </ul>
            @endif
        </li>
      @endforeach
   </ul>

</x-layout>