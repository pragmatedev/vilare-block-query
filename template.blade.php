<div
    {{
        $attributes
            ->class(['block-query'])
            ->style([
                "--columns: {$columns}",
            ])
            ->merge([
                'x-data' => 'block_query',
            ])
    }}
>
    @if (! empty($title))
        <x-header
            theme="black"
            title="{{ $title }}"
        />
    @endif

    @if (! empty($query->posts))
        <div class="block-query__grid">
            @foreach ($query->posts as $post)
                <div class="post">
                    <a
                        class="text-h5"
                        href="{{ get_the_permalink($post->ID) }}"
                    >
                        {{ html_entity_decode(get_the_title($post->ID), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="block-query__empty">
            <p>{{ __('No posts found for this query.', 'vilare') }}</p>
        </div>
    @endif

    @if (! empty($pagination['items']))
        <nav class="block-query__pagination">
            @foreach ($pagination['items'] as $item)
                @if (! empty($item['url']))
                    <a
                        href="{!! esc_url($item['url']) !!}"
                        @class([
                            'block-query__page',
                            '-prev' => in_array('prev', $item['tags']),
                            '-next' => in_array('next', $item['tags']),
                        ])
                        aria-label="{{ sprintf(__('go to page %d', 'vilare'), $item['label']) }}"
                    >
                        {{ esc_html($item['label']) }}
                    </a>
                @else
                    <span
                        @class([
                            'block-query__page',
                            '-current' => in_array('current', $item['tags']),
                            '-hellip' => in_array('hellip', $item['tags']),
                        ])
                    >
                        {!! esc_html($item['label']) !!}
                    </span>
                @endif
            @endforeach
        </nav>
    @endif
</div>
