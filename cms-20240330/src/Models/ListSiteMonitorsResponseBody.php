<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSiteMonitorsResponseBody\siteMonitors;

class ListSiteMonitorsResponseBody extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $pageNumber;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var siteMonitors[]
     */
    public $siteMonitors;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'pageNumber' => 'pageNumber',
        'requestId' => 'requestId',
        'siteMonitors' => 'siteMonitors',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->siteMonitors)) {
            Model::validateArray($this->siteMonitors);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->siteMonitors) {
            if (\is_array($this->siteMonitors)) {
                $res['siteMonitors'] = [];
                $n1 = 0;
                foreach ($this->siteMonitors as $item1) {
                    $res['siteMonitors'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['siteMonitors'])) {
            if (!empty($map['siteMonitors'])) {
                $model->siteMonitors = [];
                $n1 = 0;
                foreach ($map['siteMonitors'] as $item1) {
                    $model->siteMonitors[$n1] = siteMonitors::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
