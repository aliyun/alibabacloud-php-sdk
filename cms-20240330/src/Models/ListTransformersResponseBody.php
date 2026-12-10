<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListTransformersResponseBody extends Model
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
    public $requestId;

    /**
     * @var TransformerForView[]
     */
    public $transformerList;
    protected $_name = [
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'requestId' => 'requestId',
        'transformerList' => 'transformerList',
    ];

    public function validate()
    {
        if (\is_array($this->transformerList)) {
            Model::validateArray($this->transformerList);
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

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->transformerList) {
            if (\is_array($this->transformerList)) {
                $res['transformerList'] = [];
                $n1 = 0;
                foreach ($this->transformerList as $item1) {
                    $res['transformerList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['transformerList'])) {
            if (!empty($map['transformerList'])) {
                $model->transformerList = [];
                $n1 = 0;
                foreach ($map['transformerList'] as $item1) {
                    $model->transformerList[$n1] = TransformerForView::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
