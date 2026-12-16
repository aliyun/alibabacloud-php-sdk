<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestsResponseBody\pagingInfo\gitMergeRequests;

class pagingInfo extends Model
{
    /**
     * @var gitMergeRequests[]
     */
    public $gitMergeRequests;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'gitMergeRequests' => 'GitMergeRequests',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->gitMergeRequests)) {
            Model::validateArray($this->gitMergeRequests);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gitMergeRequests) {
            if (\is_array($this->gitMergeRequests)) {
                $res['GitMergeRequests'] = [];
                $n1 = 0;
                foreach ($this->gitMergeRequests as $item1) {
                    $res['GitMergeRequests'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['GitMergeRequests'])) {
            if (!empty($map['GitMergeRequests'])) {
                $model->gitMergeRequests = [];
                $n1 = 0;
                foreach ($map['GitMergeRequests'] as $item1) {
                    $model->gitMergeRequests[$n1] = gitMergeRequests::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
