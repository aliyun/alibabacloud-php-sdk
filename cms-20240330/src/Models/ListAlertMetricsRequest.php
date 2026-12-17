<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertMetricsRequest extends Model
{
    /**
     * @var string
     */
    public $alertMetricId;

    /**
     * @var string
     */
    public $group;

    /**
     * @var bool
     */
    public $includeDetails;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'alertMetricId' => 'alertMetricId',
        'group' => 'group',
        'includeDetails' => 'includeDetails',
        'lang' => 'lang',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertMetricId) {
            $res['alertMetricId'] = $this->alertMetricId;
        }

        if (null !== $this->group) {
            $res['group'] = $this->group;
        }

        if (null !== $this->includeDetails) {
            $res['includeDetails'] = $this->includeDetails;
        }

        if (null !== $this->lang) {
            $res['lang'] = $this->lang;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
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
        if (isset($map['alertMetricId'])) {
            $model->alertMetricId = $map['alertMetricId'];
        }

        if (isset($map['group'])) {
            $model->group = $map['group'];
        }

        if (isset($map['includeDetails'])) {
            $model->includeDetails = $map['includeDetails'];
        }

        if (isset($map['lang'])) {
            $model->lang = $map['lang'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        return $model;
    }
}
