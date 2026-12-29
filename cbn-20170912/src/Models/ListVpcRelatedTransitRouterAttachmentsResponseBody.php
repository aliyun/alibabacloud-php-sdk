<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cbn\V20170912\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cbn\V20170912\Models\ListVpcRelatedTransitRouterAttachmentsResponseBody\relatedTransitRouterAttachments;

class ListVpcRelatedTransitRouterAttachmentsResponseBody extends Model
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
     * @var relatedTransitRouterAttachments[]
     */
    public $relatedTransitRouterAttachments;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'relatedTransitRouterAttachments' => 'RelatedTransitRouterAttachments',
        'requestId' => 'RequestId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->relatedTransitRouterAttachments)) {
            Model::validateArray($this->relatedTransitRouterAttachments);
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

        if (null !== $this->relatedTransitRouterAttachments) {
            if (\is_array($this->relatedTransitRouterAttachments)) {
                $res['RelatedTransitRouterAttachments'] = [];
                $n1 = 0;
                foreach ($this->relatedTransitRouterAttachments as $item1) {
                    $res['RelatedTransitRouterAttachments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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

        if (isset($map['RelatedTransitRouterAttachments'])) {
            if (!empty($map['RelatedTransitRouterAttachments'])) {
                $model->relatedTransitRouterAttachments = [];
                $n1 = 0;
                foreach ($map['RelatedTransitRouterAttachments'] as $item1) {
                    $model->relatedTransitRouterAttachments[$n1] = relatedTransitRouterAttachments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
