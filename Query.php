<?php

namespace Vilare\Blocks;

use Vilare\Core\Blocks\Block;

class Query extends Block
{
    public function __construct()
    {
        $this->setId('query');
        $this->setTitle('Query');
        $this->setSchema(
            [
                'title' => 'nullable|string',
                'columns' => 'required|integer|min:1|max:5',
                'query' => [
                    'required',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        if (! is_a($value, 'WP_Query')) {
                            $fail(__('The :attribute attribute is not valid WP_Query.', 'vilare'));
                        }
                    },
                ],
                'pagination' => 'required|array',
                'pagination.total' => 'present|integer',
                'pagination.current' => 'present|integer',
                'pagination.items' => 'present|array',
                'pagination.items.*.label' => 'required|string',
                'pagination.items.*.url' => 'present|string',
                'pagination.items.*.tags' => 'present|array|in:prev,next,current,hellip,page',
            ]
        );
        $this->setData(
            [
                'title' => '',
                'columns' => 5,
                'query' => null,
                'pagination' => [
                    'total' => 0,
                    'current' => 0,
                    'items' => [],
                ],
            ]
        );
    }

    /**
     * @filter vilare_blocks_query_data 1
     */
    public function setQuery(array $data): array
    {
        if (is_archive() || is_home() || is_search()) {
            global $wp_query; // phpcs:ignore Squiz.NamingConventions.ValidVariableName.NotCamelCaps

            $data['query'] = $wp_query; // phpcs:ignore Squiz.NamingConventions.ValidVariableName.NotCamelCaps
        } else {
            $data['query'] = new \WP_Query(
                [
                    'post_type' => 'post',
                    'posts_per_page' => 10,
                ]
            );
        }

        return $data;
    }

    /**
     * @filter vilare_blocks_query_data 2
     */
    public function setPagination(array $data): array
    {
        $data['pagination']['total'] = (int) $data['query']->max_num_pages;
        $data['pagination']['current'] = ! empty($data['query']->get('paged')) ? (int) $data['query']->get('paged') : 1;
        $data['pagination']['items'] = array_values(
            array_filter(
                array_map(
                    function ($item) {
                        if (preg_match('/<a[^>]*class=["\'][^"\']*prev page-numbers[^"\']*["\'][^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/i', $item, $matches)) { // phpcs:ignore Generic.Files.LineLength.TooLong
                            return [
                                'label' => $matches[2],
                                'url' => $matches[1],
                                'tags' => ['prev'],
                            ];
                        }

                        if (preg_match('/<a[^>]*class=["\'][^"\']*next page-numbers[^"\']*["\'][^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/i', $item, $matches)) { // phpcs:ignore Generic.Files.LineLength.TooLong
                            return [
                                'label' => $matches[2],
                                'url' => $matches[1],
                                'tags' => ['next'],
                            ];
                        }

                        if (preg_match('/<a[^>]*href=["\']([^"\']+)["\'][^>]*>([\d,]+)<\/a>/i', $item, $matches)) { // phpcs:ignore Generic.Files.LineLength.TooLong
                            return [
                                'label' => $matches[2],
                                'url' => $matches[1],
                                'tags' => ['page'],
                            ];
                        }

                        if (preg_match('/<span[^>]*aria-current=["\']page["\'][^>]*>([\d,]+)<\/span>/i', $item, $matches)) { // phpcs:ignore Generic.Files.LineLength.TooLong
                            return [
                                'label' => $matches[1],
                                'url' => '',
                                'tags' => ['current'],
                            ];
                        }

                        if (strpos($item, '&hellip;') !== false) {
                            return [
                                'label' => '&hellip;',
                                'url' => '',
                                'tags' => ['hellip'],
                            ];
                        }

                        return $item;
                    },
                    paginate_links(
                        [
                            'type' => 'array',
                            'total' => $data['pagination']['total'],
                            'current' => $data['pagination']['current'],
                            'show_all' => false,
                            'end_size' => 2,
                            'mid_size' => 2,
                            'prev_next' => true,
                            'prev_text' => __('Previous', 'vilare'),
                            'next_text' => __('Next', 'vilare'),
                        ]
                    ) ?: []
                ),
                'is_array'
            )
        );

        return $data;
    }
}
