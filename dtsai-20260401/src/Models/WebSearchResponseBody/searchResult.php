<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models\WebSearchResponseBody;

use AlibabaCloud\Dara\Model;

class searchResult extends Model
{
    /**
     * @var string
     */
    public $originalUrl;

    /**
     * @var string
     */
    public $searchEngine;

    /**
     * @var string
     */
    public $searchEngineUrl;

    /**
     * @var string
     */
    public $snippet;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'originalUrl' => 'OriginalUrl',
        'searchEngine' => 'SearchEngine',
        'searchEngineUrl' => 'SearchEngineUrl',
        'snippet' => 'Snippet',
        'title' => 'Title',
        'url' => 'Url',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->originalUrl) {
            $res['OriginalUrl'] = $this->originalUrl;
        }

        if (null !== $this->searchEngine) {
            $res['SearchEngine'] = $this->searchEngine;
        }

        if (null !== $this->searchEngineUrl) {
            $res['SearchEngineUrl'] = $this->searchEngineUrl;
        }

        if (null !== $this->snippet) {
            $res['Snippet'] = $this->snippet;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['OriginalUrl'])) {
            $model->originalUrl = $map['OriginalUrl'];
        }

        if (isset($map['SearchEngine'])) {
            $model->searchEngine = $map['SearchEngine'];
        }

        if (isset($map['SearchEngineUrl'])) {
            $model->searchEngineUrl = $map['SearchEngineUrl'];
        }

        if (isset($map['Snippet'])) {
            $model->snippet = $map['Snippet'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
