<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody\responseRuleExecutionLogs;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody\summary;

class ListResponseRuleExecutionLogsResponseBody extends Model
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
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var responseRuleExecutionLogs[]
     */
    public $responseRuleExecutionLogs;

    /**
     * @var summary
     */
    public $summary;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'requestId' => 'RequestId',
        'responseRuleExecutionLogs' => 'ResponseRuleExecutionLogs',
        'summary' => 'Summary',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->responseRuleExecutionLogs)) {
            Model::validateArray($this->responseRuleExecutionLogs);
        }
        if (null !== $this->summary) {
            $this->summary->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->responseRuleExecutionLogs) {
            if (\is_array($this->responseRuleExecutionLogs)) {
                $res['ResponseRuleExecutionLogs'] = [];
                $n1 = 0;
                foreach ($this->responseRuleExecutionLogs as $item1) {
                    $res['ResponseRuleExecutionLogs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->summary) {
            $res['Summary'] = null !== $this->summary ? $this->summary->toArray($noStream) : $this->summary;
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
        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResponseRuleExecutionLogs'])) {
            if (!empty($map['ResponseRuleExecutionLogs'])) {
                $model->responseRuleExecutionLogs = [];
                $n1 = 0;
                foreach ($map['ResponseRuleExecutionLogs'] as $item1) {
                    $model->responseRuleExecutionLogs[$n1] = responseRuleExecutionLogs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Summary'])) {
            $model->summary = summary::fromMap($map['Summary']);
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
