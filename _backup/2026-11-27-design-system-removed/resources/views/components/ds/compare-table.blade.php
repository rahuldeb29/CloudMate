{{--
| Design-system comparison table: the one table every page will share.
|
| columns: [['name' => 'VPS Pro', 'price' => '₹1,699', 'period' => '/mo', 'url' => '…',
|            'cta' => 'Order now', 'featured' => true], …]  (price, period, url, cta, featured optional)
| rows:    [['label' => 'RAM', 'icon' => 'fa-solid fa-memory', 'values' => ['2 GB', '4 GB', …]], …]
|          A value of true shows a tick, false shows a dash, anything else is printed.
| label:   accessible name for the scrolling region. corner / corner-note: top-left cell text.
--}}
@props([
    'columns',
    'rows',
    'label' => 'Plan comparison',
    'corner' => 'Features',
    'cornerNote' => null,
])

<div {{ $attributes->class(['ds-table-scroll']) }} role="region" aria-label="{{ $label }}" tabindex="0">
    <table class="ds-table" style="--ds-table-cols: {{ count($columns) }}">
        <thead>
            <tr>
                <th scope="col" class="ds-table__corner">
                    <strong>{{ $corner }}</strong>
                    @if ($cornerNote)
                        <small>{{ $cornerNote }}</small>
                    @endif
                </th>
                @foreach ($columns as $column)
                    <th scope="col" @class(['is-featured' => $column['featured'] ?? false])>
                        <div class="ds-table__head">
                            <span class="ds-table__name">{{ $column['name'] }}</span>
                            @isset($column['price'])
                                <span class="ds-table__price">{{ $column['price'] }}<small>{{ $column['period'] ?? '' }}</small></span>
                            @endisset
                            @isset($column['url'])
                                <x-ds.button :href="$column['url']" variant="outline">{{ $column['cta'] ?? 'Order now' }}</x-ds.button>
                            @endisset
                        </div>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <th scope="row">
                        <span class="ds-table__feature">
                            @isset($row['icon'])
                                <i class="{{ $row['icon'] }}" aria-hidden="true"></i>
                            @endisset
                            {{ $row['label'] }}
                        </span>
                    </th>
                    @foreach ($columns as $index => $column)
                        @php $value = $row['values'][$index] ?? null; @endphp
                        <td @class(['is-featured' => $column['featured'] ?? false])>
                            @if ($value === true)
                                <i class="fa-solid fa-circle-check ds-table__yes" role="img" aria-label="Included"></i>
                            @elseif ($value === false || $value === null)
                                <i class="fa-solid fa-minus ds-table__no" role="img" aria-label="Not included"></i>
                            @else
                                {{ $value }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
