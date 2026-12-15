<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models;

use AlibabaCloud\Dara\Model;

class WebSearchRequest extends Model
{
    /**
     * @var string
     */
    public $agentName;

    /**
     * @var bool
     */
    public $includeOriginalUrl;

    /**
     * @var bool
     */
    public $includeScreenshot;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var mixed[]
     */
    public $reserved;

    /**
     * @var string
     */
    public $searchEngine;

    /**
     * @var string
     */
    public $urlScopeDomains;

    /**
     * @var string
     */
    public $urlScopeMode;
    protected $_name = [
        'agentName' => 'AgentName',
        'includeOriginalUrl' => 'IncludeOriginalUrl',
        'includeScreenshot' => 'IncludeScreenshot',
        'maxResults' => 'MaxResults',
        'query' => 'Query',
        'regionId' => 'RegionId',
        'reserved' => 'Reserved',
        'searchEngine' => 'SearchEngine',
        'urlScopeDomains' => 'UrlScopeDomains',
        'urlScopeMode' => 'UrlScopeMode',
    ];

    public function validate()
    {
        if (\is_array($this->reserved)) {
            Model::validateArray($this->reserved);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentName) {
            $res['AgentName'] = $this->agentName;
        }

        if (null !== $this->includeOriginalUrl) {
            $res['IncludeOriginalUrl'] = $this->includeOriginalUrl;
        }

        if (null !== $this->includeScreenshot) {
            $res['IncludeScreenshot'] = $this->includeScreenshot;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->query) {
            $res['Query'] = $this->query;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->reserved) {
            if (\is_array($this->reserved)) {
                $res['Reserved'] = [];
                foreach ($this->reserved as $key1 => $value1) {
                    $res['Reserved'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->searchEngine) {
            $res['SearchEngine'] = $this->searchEngine;
        }

        if (null !== $this->urlScopeDomains) {
            $res['UrlScopeDomains'] = $this->urlScopeDomains;
        }

        if (null !== $this->urlScopeMode) {
            $res['UrlScopeMode'] = $this->urlScopeMode;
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
        if (isset($map['AgentName'])) {
            $model->agentName = $map['AgentName'];
        }

        if (isset($map['IncludeOriginalUrl'])) {
            $model->includeOriginalUrl = $map['IncludeOriginalUrl'];
        }

        if (isset($map['IncludeScreenshot'])) {
            $model->includeScreenshot = $map['IncludeScreenshot'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['Query'])) {
            $model->query = $map['Query'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Reserved'])) {
            if (!empty($map['Reserved'])) {
                $model->reserved = [];
                foreach ($map['Reserved'] as $key1 => $value1) {
                    $model->reserved[$key1] = $value1;
                }
            }
        }

        if (isset($map['SearchEngine'])) {
            $model->searchEngine = $map['SearchEngine'];
        }

        if (isset($map['UrlScopeDomains'])) {
            $model->urlScopeDomains = $map['UrlScopeDomains'];
        }

        if (isset($map['UrlScopeMode'])) {
            $model->urlScopeMode = $map['UrlScopeMode'];
        }

        return $model;
    }
}
